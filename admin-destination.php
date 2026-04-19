<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

$admin_notice = isset($_GET['admin_notice']) ? trim((string) $_GET['admin_notice']) : '';
$admin_error = '';
$destinations_admin = [];
$edit_destination = null;
$is_admin_logged_in = false;
$all_categories = [
    'Essentiels Bormes',
    'Escales Littorales',
    'Nature & Terroir',
    'Experiences & Immersion',
    'Loisirs & Sensations',
    'Activites Nautiques',
    'Activites Sportives',
    'Activites Famille',
    'Formules'
];

function storeUploadedImage(array $file, string $title): array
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

    $upload_relative_dir = 'images/destinations';
    $upload_absolute_dir = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'destinations';

    if (!is_dir($upload_absolute_dir) && !mkdir($upload_absolute_dir, 0775, true) && !is_dir($upload_absolute_dir)) {
        return [false, 'Impossible de creer le dossier de destination des images.'];
    }

    $safe_title = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    if ($safe_title === '') {
        $safe_title = 'destination';
    }

    $file_name = $safe_title . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extension;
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
            'CREATE TABLE IF NOT EXISTS destinations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(140) NOT NULL,
                category VARCHAR(100) NOT NULL DEFAULT "Essentiels Bormes",
                summary TEXT NOT NULL,
                detailed_description LONGTEXT NOT NULL DEFAULT "",
                image_path VARCHAR(255) NOT NULL DEFAULT "",
                gallery_images JSON DEFAULT NULL,
                link_url VARCHAR(255) NOT NULL DEFAULT "",
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    } catch (Throwable $exception) {
        $admin_error = 'Impossible de preparer la table destinations.';
    }

    try {
        $pdo->exec('ALTER TABLE destinations ADD COLUMN category VARCHAR(100) NOT NULL DEFAULT "Essentiels Bormes" AFTER title');
    } catch (Throwable $e) {
    }
    try {
        $pdo->exec('ALTER TABLE destinations ADD COLUMN detailed_description LONGTEXT NOT NULL DEFAULT "" AFTER summary');
    } catch (Throwable $e) {
    }
    try {
        $pdo->exec('ALTER TABLE destinations ADD COLUMN gallery_images JSON DEFAULT NULL AFTER image_path');
    } catch (Throwable $e) {
    }
}

if (!$is_admin_logged_in) {
    header('Location: staff-login.php');
    exit;
}

if ($pdo instanceof PDO && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    $admin_action = (string) $_POST['admin_action'];
    $destination_id = isset($_POST['destination_id']) ? (int) $_POST['destination_id'] : 0;

    if ($admin_action === 'delete' && $destination_id > 0) {
        $statement = $pdo->prepare('DELETE FROM destinations WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $destination_id]);
        header('Location: admin-destination.php?admin_notice=' . rawurlencode('Destination supprimee.'));
        exit;
    }

    if ($admin_action === 'create' || $admin_action === 'update') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Essentiels Bormes'));
        $summary = trim((string) ($_POST['summary'] ?? ''));
        $detailed_description = trim((string) ($_POST['detailed_description'] ?? ''));
        $image_path = trim((string) ($_POST['existing_image_path'] ?? ''));
        $link_url = trim((string) ($_POST['link_url'] ?? ''));
        $display_order = isset($_POST['display_order']) ? (int) $_POST['display_order'] : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $existing_gallery_images_json = (string) ($_POST['existing_gallery_images'] ?? '');
        $existing_gallery_images = [];

        if ($existing_gallery_images_json !== '') {
            $decoded_gallery = json_decode($existing_gallery_images_json, true);
            if (is_array($decoded_gallery)) {
                $existing_gallery_images = $decoded_gallery;
            }
        }

        if (isset($_FILES['main_image']) && is_array($_FILES['main_image']) && (int) $_FILES['main_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$main_upload_ok, $main_upload_result] = storeUploadedImage($_FILES['main_image'], $title . '-cover');
            if (!$main_upload_ok) {
                $admin_error = $main_upload_result;
            } else {
                $image_path = $main_upload_result;
            }
        }

        $gallery_images = $existing_gallery_images;
        if (isset($_FILES['gallery_uploads']) && is_array($_FILES['gallery_uploads']['name'] ?? null)) {
            $gallery_count = count($_FILES['gallery_uploads']['name']);
            for ($index = 0; $index < $gallery_count; $index++) {
                $file_error = (int) ($_FILES['gallery_uploads']['error'][$index] ?? UPLOAD_ERR_NO_FILE);
                if ($file_error === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                $gallery_file = [
                    'name' => $_FILES['gallery_uploads']['name'][$index] ?? '',
                    'type' => $_FILES['gallery_uploads']['type'][$index] ?? '',
                    'tmp_name' => $_FILES['gallery_uploads']['tmp_name'][$index] ?? '',
                    'error' => $file_error,
                    'size' => $_FILES['gallery_uploads']['size'][$index] ?? 0,
                ];

                [$gallery_upload_ok, $gallery_upload_result] = storeUploadedImage($gallery_file, $title . '-gallery-' . ($index + 1));
                if (!$gallery_upload_ok) {
                    $admin_error = $gallery_upload_result;
                    break;
                }

                $gallery_images[] = $gallery_upload_result;
            }
        }

        $gallery_images = array_values(array_unique(array_filter($gallery_images, static function ($path) {
            return trim((string) $path) !== '';
        })));
        $gallery_images_json = count($gallery_images) > 0 ? json_encode($gallery_images) : null;

        if (!in_array($category, $all_categories, true)) {
            $category = 'Essentiels Bormes';
        }

        if ($admin_error === '' && ($title === '' || $summary === '' || $detailed_description === '' || $image_path === '')) {
            $admin_error = 'Titre, image principale, description courte et description detaillee sont obligatoires.';
        } elseif ($admin_error === '' && $admin_action === 'create') {
            $statement = $pdo->prepare('INSERT INTO destinations (title, category, summary, detailed_description, image_path, gallery_images, link_url, display_order, is_active) VALUES (:title, :category, :summary, :detailed_description, :image_path, :gallery_images, :link_url, :display_order, :is_active)');
            $statement->execute([
                'title' => $title,
                'category' => $category,
                'summary' => $summary,
                'detailed_description' => $detailed_description,
                'image_path' => $image_path,
                'gallery_images' => $gallery_images_json,
                'link_url' => $link_url,
                'display_order' => $display_order,
                'is_active' => $is_active,
            ]);

            header('Location: admin-destination.php?admin_notice=' . rawurlencode('Destination ajoutee.'));
            exit;
        } elseif ($admin_error === '' && $destination_id > 0) {
            $statement = $pdo->prepare('UPDATE destinations SET title = :title, category = :category, summary = :summary, detailed_description = :detailed_description, image_path = :image_path, gallery_images = :gallery_images, link_url = :link_url, display_order = :display_order, is_active = :is_active WHERE id = :id LIMIT 1');
            $statement->execute([
                'title' => $title,
                'category' => $category,
                'summary' => $summary,
                'detailed_description' => $detailed_description,
                'image_path' => $image_path,
                'gallery_images' => $gallery_images_json,
                'link_url' => $link_url,
                'display_order' => $display_order,
                'is_active' => $is_active,
                'id' => $destination_id,
            ]);

            header('Location: admin-destination.php?admin_notice=' . rawurlencode('Destination modifiee.'));
            exit;
        }
    }
}

if ($pdo instanceof PDO) {
    $edit_destination_id = isset($_GET['edit_destination']) ? (int) $_GET['edit_destination'] : 0;

    if ($edit_destination_id > 0) {
        $statement = $pdo->prepare('SELECT id, title, category, summary, detailed_description, image_path, gallery_images, link_url, display_order, is_active FROM destinations WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $edit_destination_id]);
        $found_destination = $statement->fetch();

        if (is_array($found_destination)) {
            $edit_destination = $found_destination;
        }
    }

    $statement = $pdo->query('SELECT id, title, category, summary, image_path, gallery_images, display_order, is_active, updated_at FROM destinations ORDER BY display_order ASC, id DESC');
    $destinations_admin = $statement->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Destination - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-destination.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="admin-destination-body">

<?php include 'Header.php'; ?>

<main class="admin-destination-page">
    <nav class="admin-subnav" aria-label="Navigation administration">
        <a href="admin-destination.php" class="admin-subnav-link is-active">Destination</a>
        <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
        <a href="admin-services.php" class="admin-subnav-link">Services</a>
        <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
        <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
        <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
        <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
    </nav>

    <section id="destination-admin" class="admin-destination-panel" aria-labelledby="destinationAdminTitle">
        <header class="admin-title-wrap">
            <h1 id="destinationAdminTitle">Gestion des destinations</h1>
            <p>Espace administration</p>
        </header>

        <?php if ($admin_notice !== ''): ?>
            <div class="staff-success" role="status"><?php echo htmlspecialchars($admin_notice); ?></div>
        <?php endif; ?>

        <?php if ($admin_error !== ''): ?>
            <div class="staff-alert" role="alert"><?php echo htmlspecialchars($admin_error); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-form" enctype="multipart/form-data">
            <input type="hidden" name="admin_action" value="<?php echo $edit_destination ? 'update' : 'create'; ?>">
            <input type="hidden" name="destination_id" value="<?php echo $edit_destination ? (int) $edit_destination['id'] : 0; ?>">
            <input type="hidden" name="existing_image_path" value="<?php echo htmlspecialchars((string) ($edit_destination['image_path'] ?? '')); ?>">
            <input type="hidden" name="existing_gallery_images" value="<?php echo htmlspecialchars((string) ($edit_destination['gallery_images'] ?? '')); ?>">

            <div class="admin-form-grid">
                <label for="destination_title">Titre</label>
                <input id="destination_title" name="title" type="text" required value="<?php echo htmlspecialchars((string) ($edit_destination['title'] ?? '')); ?>" placeholder="Ex : Port de Bormes">

                <label for="destination_category">Categorie</label>
                <select id="destination_category" name="category" required>
                    <?php foreach ($all_categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ((string) ($edit_destination['category'] ?? 'Essentiels Bormes') === $category) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="destination_summary">Description courte</label>
                <textarea id="destination_summary" name="summary" rows="3" required placeholder="Texte de la carte destination"><?php echo htmlspecialchars((string) ($edit_destination['summary'] ?? '')); ?></textarea>

                <label for="destination_detailed_description">Description detaillee</label>
                <textarea id="destination_detailed_description" name="detailed_description" rows="5" required placeholder="Texte long pour la page detail destination"><?php echo htmlspecialchars((string) ($edit_destination['detailed_description'] ?? '')); ?></textarea>

                <label for="destination_image">Image principale (upload)</label>
                <input id="destination_image" name="main_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" <?php echo $edit_destination ? '' : 'required'; ?>>
                <?php if (!empty($edit_destination['image_path'])): ?>
                    <small>Image actuelle: <?php echo htmlspecialchars((string) $edit_destination['image_path']); ?></small>
                <?php endif; ?>

                <label for="destination_gallery_images">Images secondaires (upload multiple)</label>
                <input id="destination_gallery_images" name="gallery_uploads[]" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" multiple>
                <?php
                $existing_gallery_count = 0;
                if (isset($edit_destination['gallery_images']) && (string) $edit_destination['gallery_images'] !== '') {
                    $existing_gallery_items = json_decode((string) $edit_destination['gallery_images'], true);
                    if (is_array($existing_gallery_items)) {
                        $existing_gallery_count = count($existing_gallery_items);
                    }
                }
                ?>
                <?php if ($existing_gallery_count > 0): ?>
                    <small><?php echo (int) $existing_gallery_count; ?> image(s) secondaire(s) deja enregistree(s). Les nouveaux uploads seront ajoutes.</small>
                <?php endif; ?>

                <label for="destination_link">Lien (optionnel)</label>
                <input id="destination_link" name="link_url" type="text" value="<?php echo htmlspecialchars((string) ($edit_destination['link_url'] ?? '')); ?>" placeholder="https://... ou #">

                <label for="destination_order">Ordre d'affichage</label>
                <input id="destination_order" name="display_order" type="number" value="<?php echo (int) ($edit_destination['display_order'] ?? 0); ?>">

                <label class="admin-checkbox">
                    <input name="is_active" type="checkbox" value="1" <?php echo ((int) ($edit_destination['is_active'] ?? 1) === 1) ? 'checked' : ''; ?>>
                    Visible sur le site
                </label>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-btn"><?php echo $edit_destination ? 'Mettre a jour' : 'Ajouter destination'; ?></button>
                <?php if ($edit_destination): ?>
                    <a href="admin-destination.php" class="admin-btn">Annuler modification</a>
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
                    <?php if (count($destinations_admin) === 0): ?>
                        <tr>
                            <td colspan="7">Aucune destination pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($destinations_admin as $destination): ?>
                            <tr>
                                <td><?php echo (int) $destination['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars((string) $destination['title']); ?></strong>
                                    <p><?php echo htmlspecialchars((string) $destination['summary']); ?></p>
                                </td>
                                <td><?php echo htmlspecialchars((string) $destination['category']); ?></td>
                                <td><?php echo (int) $destination['display_order']; ?></td>
                                <td><?php echo ((int) $destination['is_active'] === 1) ? 'Active' : 'Masquee'; ?></td>
                                <td><?php echo htmlspecialchars((string) $destination['updated_at']); ?></td>
                                <td>
                                    <div class="admin-row-actions">
                                        <a class="admin-btn" href="admin-destination.php?edit_destination=<?php echo (int) $destination['id']; ?>">Modifier</a>
                                        <form method="post" onsubmit="return confirm('Supprimer cette destination ?');">
                                            <input type="hidden" name="admin_action" value="delete">
                                            <input type="hidden" name="destination_id" value="<?php echo (int) $destination['id']; ?>">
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
