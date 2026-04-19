<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

$admin_notice = isset($_GET['admin_notice']) ? trim((string) $_GET['admin_notice']) : '';
$admin_error = '';
$services_admin = [];
$edit_service = null;
$is_admin_logged_in = false;
$all_categories = [
    'Accueil',
    'Sejour',
    'Sanitaire & Confort',
    'Piscine',
    'Restauration',
    'Sports & Loisirs',
    'Epicerie'
];

function storeServiceImage(array $file, string $title, string $suffix): array
{
    if (!isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
        return [false, ''];
    }

    $tmp_name = (string) ($file['tmp_name'] ?? '');
    $original_name = (string) ($file['name'] ?? '');
    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($extension, $allowed_extensions, true)) {
        return [false, 'Format image non autorise.'];
    }

    $upload_relative_dir = 'images/services';
    $upload_absolute_dir = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'services';

    if (!is_dir($upload_absolute_dir) && !mkdir($upload_absolute_dir, 0775, true) && !is_dir($upload_absolute_dir)) {
        return [false, 'Impossible de creer le dossier des images services.'];
    }

    $safe_title = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    if ($safe_title === '') {
        $safe_title = 'service';
    }

    $file_name = $safe_title . '-' . $suffix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extension;
    $target_absolute_path = $upload_absolute_dir . DIRECTORY_SEPARATOR . $file_name;

    if (!move_uploaded_file($tmp_name, $target_absolute_path)) {
        return [false, 'Echec lors de l\'upload de l\'image.'];
    }

    return [true, $upload_relative_dir . '/' . $file_name];
}

try {
    $pdo = getDatabaseConnection();
} catch (Throwable $exception) {
    $pdo = null;
    $admin_error = 'Connexion a la base de donnees indisponible.';
}

if ($pdo instanceof PDO) {
    $session_username = isset($_SESSION['employee_username']) ? (string) $_SESSION['employee_username'] : '';

    if ($session_username !== '') {
        $statement = $pdo->prepare('SELECT username, role, is_active FROM employees WHERE username = :username AND LOWER(role) = :role LIMIT 1');
        $statement->execute([
            'username' => $session_username,
            'role' => 'admin',
        ]);
        $employee = $statement->fetch();

        if (is_array($employee) && (int) $employee['is_active'] === 1) {
            $is_admin_logged_in = true;
        }
    }

    try {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(140) NOT NULL,
                category VARCHAR(100) NOT NULL DEFAULT "Accueil",
                icon_path VARCHAR(255) NOT NULL DEFAULT "",
                front_image_path VARCHAR(255) NOT NULL DEFAULT "",
                back_image_path VARCHAR(255) NOT NULL DEFAULT "",
                point_1 VARCHAR(255) NOT NULL DEFAULT "",
                point_2 VARCHAR(255) NOT NULL DEFAULT "",
                point_3 VARCHAR(255) NOT NULL DEFAULT "",
                back_text TEXT NOT NULL,
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    } catch (Throwable $exception) {
        $admin_error = 'Impossible de preparer la table services.';
    }
}

if (!$is_admin_logged_in) {
    header('Location: staff-login.php');
    exit;
}

if ($pdo instanceof PDO && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    $admin_action = (string) $_POST['admin_action'];
    $service_id = isset($_POST['service_id']) ? (int) $_POST['service_id'] : 0;

    if ($admin_action === 'delete' && $service_id > 0) {
        $statement = $pdo->prepare('DELETE FROM services WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $service_id]);
        header('Location: admin-services.php?admin_notice=' . rawurlencode('Service supprime.'));
        exit;
    }

    if ($admin_action === 'create' || $admin_action === 'update') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Accueil'));
        $point_1 = trim((string) ($_POST['point_1'] ?? ''));
        $point_2 = trim((string) ($_POST['point_2'] ?? ''));
        $point_3 = trim((string) ($_POST['point_3'] ?? ''));
        $back_text = trim((string) ($_POST['back_text'] ?? ''));
        $display_order = isset($_POST['display_order']) ? (int) $_POST['display_order'] : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $icon_path = trim((string) ($_POST['existing_icon_path'] ?? ''));
        $front_image_path = trim((string) ($_POST['existing_front_image_path'] ?? ''));
        $back_image_path = trim((string) ($_POST['existing_back_image_path'] ?? ''));

        if (isset($_FILES['icon_image']) && is_array($_FILES['icon_image']) && (int) $_FILES['icon_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$icon_upload_ok, $icon_upload_result] = storeServiceImage($_FILES['icon_image'], $title, 'icon');
            if (!$icon_upload_ok) {
                $admin_error = $icon_upload_result;
            } else {
                $icon_path = $icon_upload_result;
            }
        }

        if (isset($_FILES['front_image']) && is_array($_FILES['front_image']) && (int) $_FILES['front_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$front_upload_ok, $front_upload_result] = storeServiceImage($_FILES['front_image'], $title, 'front');
            if (!$front_upload_ok) {
                $admin_error = $front_upload_result;
            } else {
                $front_image_path = $front_upload_result;
            }
        }

        if (isset($_FILES['back_image']) && is_array($_FILES['back_image']) && (int) $_FILES['back_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$back_upload_ok, $back_upload_result] = storeServiceImage($_FILES['back_image'], $title, 'back');
            if (!$back_upload_ok) {
                $admin_error = $back_upload_result;
            } else {
                $back_image_path = $back_upload_result;
            }
        }

        if (!in_array($category, $all_categories, true)) {
            $category = 'Accueil';
        }

        if ($admin_error === '' && ($title === '' || $icon_path === '' || $front_image_path === '' || $back_image_path === '' || $point_1 === '' || $point_2 === '' || $point_3 === '' || $back_text === '')) {
            $admin_error = 'Titre, icone, image principale, image retournee, les 3 points et le texte retour sont obligatoires.';
        } elseif ($admin_error === '' && $admin_action === 'create') {
            $statement = $pdo->prepare('INSERT INTO services (title, category, icon_path, front_image_path, back_image_path, point_1, point_2, point_3, back_text, display_order, is_active) VALUES (:title, :category, :icon_path, :front_image_path, :back_image_path, :point_1, :point_2, :point_3, :back_text, :display_order, :is_active)');
            $statement->execute([
                'title' => $title,
                'category' => $category,
                'icon_path' => $icon_path,
                'front_image_path' => $front_image_path,
                'back_image_path' => $back_image_path,
                'point_1' => $point_1,
                'point_2' => $point_2,
                'point_3' => $point_3,
                'back_text' => $back_text,
                'display_order' => $display_order,
                'is_active' => $is_active,
            ]);

            header('Location: admin-services.php?admin_notice=' . rawurlencode('Service ajoute.'));
            exit;
        } elseif ($admin_error === '' && $service_id > 0) {
            $statement = $pdo->prepare('UPDATE services SET title = :title, category = :category, icon_path = :icon_path, front_image_path = :front_image_path, back_image_path = :back_image_path, point_1 = :point_1, point_2 = :point_2, point_3 = :point_3, back_text = :back_text, display_order = :display_order, is_active = :is_active WHERE id = :id LIMIT 1');
            $statement->execute([
                'title' => $title,
                'category' => $category,
                'icon_path' => $icon_path,
                'front_image_path' => $front_image_path,
                'back_image_path' => $back_image_path,
                'point_1' => $point_1,
                'point_2' => $point_2,
                'point_3' => $point_3,
                'back_text' => $back_text,
                'display_order' => $display_order,
                'is_active' => $is_active,
                'id' => $service_id,
            ]);

            header('Location: admin-services.php?admin_notice=' . rawurlencode('Service modifie.'));
            exit;
        }
    }
}

if ($pdo instanceof PDO) {
    $edit_service_id = isset($_GET['edit_service']) ? (int) $_GET['edit_service'] : 0;

    if ($edit_service_id > 0) {
        $statement = $pdo->prepare('SELECT id, title, category, icon_path, front_image_path, back_image_path, point_1, point_2, point_3, back_text, display_order, is_active FROM services WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $edit_service_id]);
        $found_service = $statement->fetch();

        if (is_array($found_service)) {
            $edit_service = $found_service;
        }
    }

    $statement = $pdo->query('SELECT id, title, category, point_1, point_2, point_3, display_order, is_active, updated_at FROM services ORDER BY category ASC, display_order ASC, id DESC');
    $services_admin = $statement->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Services - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-services.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="admin-services-body">

<?php include 'Header.php'; ?>

<main class="admin-services-page">
    <nav class="admin-subnav" aria-label="Navigation administration">
        <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
        <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
        <a href="admin-services.php" class="admin-subnav-link is-active">Services</a>
        <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
        <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
        <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
        <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
    </nav>

    <section id="services-admin" class="admin-services-panel" aria-labelledby="servicesAdminTitle">
        <header class="admin-title-wrap">
            <h1 id="servicesAdminTitle">Gestion des services</h1>
            <p>Espace administration</p>
        </header>

        <?php if ($admin_notice !== ''): ?>
            <div class="staff-success" role="status"><?php echo htmlspecialchars($admin_notice); ?></div>
        <?php endif; ?>

        <?php if ($admin_error !== ''): ?>
            <div class="staff-alert" role="alert"><?php echo htmlspecialchars($admin_error); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-form" enctype="multipart/form-data">
            <input type="hidden" name="admin_action" value="<?php echo $edit_service ? 'update' : 'create'; ?>">
            <input type="hidden" name="service_id" value="<?php echo $edit_service ? (int) $edit_service['id'] : 0; ?>">
            <input type="hidden" name="existing_icon_path" value="<?php echo htmlspecialchars((string) ($edit_service['icon_path'] ?? '')); ?>">
            <input type="hidden" name="existing_front_image_path" value="<?php echo htmlspecialchars((string) ($edit_service['front_image_path'] ?? '')); ?>">
            <input type="hidden" name="existing_back_image_path" value="<?php echo htmlspecialchars((string) ($edit_service['back_image_path'] ?? '')); ?>">

            <div class="admin-form-grid">
                <label for="service_title">Titre du service</label>
                <input id="service_title" name="title" type="text" required value="<?php echo htmlspecialchars((string) ($edit_service['title'] ?? '')); ?>" placeholder="Ex : Reception">

                <label for="service_category">Categorie</label>
                <select id="service_category" name="category" required>
                    <?php foreach ($all_categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ((string) ($edit_service['category'] ?? 'Accueil') === $category) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="service_order">Place de la carte (0, 1, 2, 3...)</label>
                <input id="service_order" name="display_order" type="number" value="<?php echo (int) ($edit_service['display_order'] ?? 0); ?>">

                <label for="service_icon">Icone (upload)</label>
                <input id="service_icon" name="icon_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" <?php echo $edit_service ? '' : 'required'; ?>>
                <?php if (!empty($edit_service['icon_path'])): ?>
                    <small>Icone actuelle: <?php echo htmlspecialchars((string) $edit_service['icon_path']); ?></small>
                <?php endif; ?>

                <label for="service_front_image">Image principale (carte face)</label>
                <input id="service_front_image" name="front_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" <?php echo $edit_service ? '' : 'required'; ?>>
                <?php if (!empty($edit_service['front_image_path'])): ?>
                    <small>Image actuelle: <?php echo htmlspecialchars((string) $edit_service['front_image_path']); ?></small>
                <?php endif; ?>

                <label for="service_back_image">Image secondaire (carte retournee)</label>
                <input id="service_back_image" name="back_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" <?php echo $edit_service ? '' : 'required'; ?>>
                <?php if (!empty($edit_service['back_image_path'])): ?>
                    <small>Image actuelle: <?php echo htmlspecialchars((string) $edit_service['back_image_path']); ?></small>
                <?php endif; ?>

                <label for="service_point_1">Point 1 (face)</label>
                <input id="service_point_1" name="point_1" type="text" required value="<?php echo htmlspecialchars((string) ($edit_service['point_1'] ?? '')); ?>" placeholder="Ex : Ouvert toute l'annee">

                <label for="service_point_2">Point 2 (face)</label>
                <input id="service_point_2" name="point_2" type="text" required value="<?php echo htmlspecialchars((string) ($edit_service['point_2'] ?? '')); ?>" placeholder="Ex : Accueil chaleureux">

                <label for="service_point_3">Point 3 (face)</label>
                <input id="service_point_3" name="point_3" type="text" required value="<?php echo htmlspecialchars((string) ($edit_service['point_3'] ?? '')); ?>" placeholder="Ex : Accueil multilingue">

                <label for="service_back_text">Texte de la carte retournee</label>
                <textarea id="service_back_text" name="back_text" rows="5" required placeholder="Informations detaillees affichees au survol de la carte..."><?php echo htmlspecialchars((string) ($edit_service['back_text'] ?? '')); ?></textarea>

                <label class="admin-checkbox">
                    <input name="is_active" type="checkbox" value="1" <?php echo ((int) ($edit_service['is_active'] ?? 1) === 1) ? 'checked' : ''; ?>>
                    Visible sur le site
                </label>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-btn"><?php echo $edit_service ? 'Mettre a jour' : 'Ajouter service'; ?></button>
                <?php if ($edit_service): ?>
                    <a href="admin-services.php" class="admin-btn">Annuler modification</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Categorie</th>
                        <th>Ordre</th>
                        <th>Statut</th>
                        <th>Modification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($services_admin) === 0): ?>
                        <tr>
                            <td colspan="7">Aucun service pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($services_admin as $service): ?>
                            <tr>
                                <td><?php echo (int) $service['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars((string) $service['title']); ?></strong>
                                    <p>• <?php echo htmlspecialchars((string) $service['point_1']); ?><br>• <?php echo htmlspecialchars((string) $service['point_2']); ?><br>• <?php echo htmlspecialchars((string) $service['point_3']); ?></p>
                                </td>
                                <td><?php echo htmlspecialchars((string) $service['category']); ?></td>
                                <td><?php echo (int) $service['display_order']; ?></td>
                                <td><?php echo ((int) $service['is_active'] === 1) ? 'Active' : 'Masque'; ?></td>
                                <td><?php echo htmlspecialchars((string) $service['updated_at']); ?></td>
                                <td>
                                    <div class="admin-row-actions">
                                        <a class="admin-btn" href="admin-services.php?edit_service=<?php echo (int) $service['id']; ?>">Modifier</a>
                                        <form method="post" onsubmit="return confirm('Supprimer ce service ?');">
                                            <input type="hidden" name="admin_action" value="delete">
                                            <input type="hidden" name="service_id" value="<?php echo (int) $service['id']; ?>">
                                            <button type="submit" class="admin-btn">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include 'Footer.php'; ?>

</body>
</html>
