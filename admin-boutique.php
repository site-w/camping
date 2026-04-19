<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

$admin_notice = isset($_GET['admin_notice']) ? trim((string) $_GET['admin_notice']) : '';
$admin_error = '';
$products_admin = [];
$edit_product = null;
$is_admin_logged_in = false;
$all_categories = ['Vetements', 'Goodies', 'Produits locaux'];

function storeBoutiqueImage(array $file, string $title, string $suffix): array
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

    $upload_relative_dir = 'images/boutique';
    $upload_absolute_dir = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'boutique';

    if (!is_dir($upload_absolute_dir) && !mkdir($upload_absolute_dir, 0775, true) && !is_dir($upload_absolute_dir)) {
        return [false, 'Impossible de creer le dossier des images boutique.'];
    }

    $safe_title = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    if ($safe_title === '') {
        $safe_title = 'produit';
    }

    $file_name = $safe_title . '-' . $suffix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extension;
    $target_absolute_path = $upload_absolute_dir . DIRECTORY_SEPARATOR . $file_name;

    if (!move_uploaded_file($tmp_name, $target_absolute_path)) {
        return [false, 'Echec lors de l upload de l image.'];
    }

    return [true, $upload_relative_dir . '/' . $file_name];
}

function storeBoutiqueSecondaryImages(array $files, string $title): array
{
    $stored_paths = [];

    if (!isset($files['name']) || !is_array($files['name'])) {
        return [true, $stored_paths];
    }

    $total = count($files['name']);

    for ($i = 0; $i < $total; $i++) {
        $error = isset($files['error'][$i]) ? (int) $files['error'][$i] : UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $single_file = [
            'name' => (string) ($files['name'][$i] ?? ''),
            'type' => (string) ($files['type'][$i] ?? ''),
            'tmp_name' => (string) ($files['tmp_name'][$i] ?? ''),
            'error' => $error,
            'size' => (int) ($files['size'][$i] ?? 0),
        ];

        [$ok, $result] = storeBoutiqueImage($single_file, $title, 'gallery-' . ($i + 1));
        if (!$ok) {
            return [false, $result];
        }

        if ($result !== '') {
            $stored_paths[] = $result;
        }
    }

    return [true, $stored_paths];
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
            'CREATE TABLE IF NOT EXISTS boutique_products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(140) NOT NULL,
                accroche VARCHAR(255) NOT NULL DEFAULT "",
                alternatives TEXT NOT NULL DEFAULT "",
                category VARCHAR(100) NOT NULL DEFAULT "Vetements",
                main_image_path VARCHAR(255) NOT NULL DEFAULT "",
                secondary_images_json LONGTEXT NOT NULL,
                rating DECIMAL(2,1) NOT NULL DEFAULT 0.0,
                price DECIMAL(10,2) NOT NULL DEFAULT 0,
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    } catch (Throwable $exception) {
        $admin_error = 'Impossible de preparer la table boutique_products.';
    }
}

if (!$is_admin_logged_in) {
    header('Location: staff-login.php');
    exit;
}

if ($pdo instanceof PDO && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    $admin_action = (string) $_POST['admin_action'];
    $product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;

    if ($admin_action === 'delete' && $product_id > 0) {
        $statement = $pdo->prepare('DELETE FROM boutique_products WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $product_id]);
        header('Location: admin-boutique.php?admin_notice=' . rawurlencode('Produit supprime.'));
        exit;
    }

    if ($admin_action === 'create' || $admin_action === 'update') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $accroche = trim((string) ($_POST['accroche'] ?? ''));
        $alternatives = trim((string) ($_POST['alternatives'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Vetements'));
        $price = isset($_POST['price']) ? (float) str_replace([',', ' '], ['.', ''], $_POST['price']) : 0;
        $rating = isset($_POST['rating']) ? (float) $_POST['rating'] : 0;
        $display_order = isset($_POST['display_order']) ? (int) $_POST['display_order'] : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $main_image_path = trim((string) ($_POST['existing_main_image_path'] ?? ''));
        $existing_secondary_json = (string) ($_POST['existing_secondary_images_json'] ?? '[]');
        $existing_secondary_images = json_decode($existing_secondary_json, true);
        if (!is_array($existing_secondary_images)) {
            $existing_secondary_images = [];
        }

        if (!in_array($category, $all_categories, true)) {
            $all_categories[] = $category;
        }

        $rating = max(0, min(5, $rating));

        if (isset($_FILES['main_image']) && is_array($_FILES['main_image']) && (int) $_FILES['main_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            [$main_upload_ok, $main_upload_result] = storeBoutiqueImage($_FILES['main_image'], $title, 'main');
            if (!$main_upload_ok) {
                $admin_error = $main_upload_result;
            } else {
                $main_image_path = $main_upload_result;
            }
        }

        $secondary_images = $existing_secondary_images;

        if (isset($_FILES['secondary_images']) && is_array($_FILES['secondary_images'])) {
            [$gallery_upload_ok, $gallery_upload_result] = storeBoutiqueSecondaryImages($_FILES['secondary_images'], $title);
            if (!$gallery_upload_ok) {
                $admin_error = (string) $gallery_upload_result;
            } elseif (count($gallery_upload_result) > 0) {
                $secondary_images = $gallery_upload_result;
            }
        }

        if ($admin_error === '' && ($title === '' || $main_image_path === '')) {
            $admin_error = 'Le titre et l image principale sont obligatoires.';
        } elseif ($admin_error === '' && $admin_action === 'create') {
            $statement = $pdo->prepare('INSERT INTO boutique_products (title, accroche, alternatives, category, main_image_path, secondary_images_json, rating, price, display_order, is_active) VALUES (:title, :accroche, :alternatives, :category, :main_image_path, :secondary_images_json, :rating, :price, :display_order, :is_active)');
            $statement->execute([
                'title' => $title,
                'accroche' => $accroche,
                'alternatives' => $alternatives,
                'category' => $category,
                'main_image_path' => $main_image_path,
                'secondary_images_json' => json_encode(array_values($secondary_images), JSON_UNESCAPED_SLASHES),
                'rating' => $rating,
                'price' => $price,
                'display_order' => $display_order,
                'is_active' => $is_active,
            ]);

            header('Location: admin-boutique.php?admin_notice=' . rawurlencode('Produit ajoute.'));
            exit;
        } elseif ($admin_error === '' && $product_id > 0) {
            $statement = $pdo->prepare('UPDATE boutique_products SET title = :title, accroche = :accroche, alternatives = :alternatives, category = :category, main_image_path = :main_image_path, secondary_images_json = :secondary_images_json, rating = :rating, price = :price, display_order = :display_order, is_active = :is_active WHERE id = :id LIMIT 1');
            $statement->execute([
                'title' => $title,
                'accroche' => $accroche,
                'alternatives' => $alternatives,
                'category' => $category,
                'main_image_path' => $main_image_path,
                'secondary_images_json' => json_encode(array_values($secondary_images), JSON_UNESCAPED_SLASHES),
                'rating' => $rating,
                'price' => $price,
                'display_order' => $display_order,
                'is_active' => $is_active,
                'id' => $product_id,
            ]);

            header('Location: admin-boutique.php?admin_notice=' . rawurlencode('Produit modifie.'));
            exit;
        }
    }
}

if ($pdo instanceof PDO) {
    $edit_product_id = isset($_GET['edit_product']) ? (int) $_GET['edit_product'] : 0;

    if ($edit_product_id > 0) {
        $statement = $pdo->prepare('SELECT id, title, category, main_image_path, secondary_images_json, rating, display_order, is_active FROM boutique_products WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $edit_product_id]);
        $found_product = $statement->fetch();

        if (is_array($found_product)) {
            $edit_product = $found_product;
        }
    }

    $statement = $pdo->query('SELECT id, title, category, rating, display_order, is_active, updated_at FROM boutique_products ORDER BY category ASC, display_order ASC, id DESC');
    $products_admin = $statement->fetchAll();
}

$edit_secondary_images = [];
if ($edit_product && isset($edit_product['secondary_images_json'])) {
    $decoded_secondary_images = json_decode((string) $edit_product['secondary_images_json'], true);
    if (is_array($decoded_secondary_images)) {
        $edit_secondary_images = $decoded_secondary_images;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Boutique - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-boutique.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="admin-boutique-body">

<?php include 'Header.php'; ?>

<main class="admin-boutique-page">
    <nav class="admin-subnav" aria-label="Navigation administration">
        <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
        <a href="admin-boutique.php" class="admin-subnav-link is-active">Boutique</a>
        <a href="admin-services.php" class="admin-subnav-link">Services</a>
        <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
        <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
        <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
        <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
    </nav>

    <section class="admin-boutique-panel" aria-labelledby="boutiqueAdminTitle">
        <header class="admin-title-wrap">
            <h1 id="boutiqueAdminTitle">Gestion de la boutique</h1>
            <p>Espace administration</p>
        </header>

        <?php if ($admin_notice !== ''): ?>
            <div class="staff-success" role="status"><?php echo htmlspecialchars($admin_notice); ?></div>
        <?php endif; ?>

        <?php if ($admin_error !== ''): ?>
            <div class="staff-alert" role="alert"><?php echo htmlspecialchars($admin_error); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-form" enctype="multipart/form-data">
            <input type="hidden" name="admin_action" value="<?php echo $edit_product ? 'update' : 'create'; ?>">
            <input type="hidden" name="product_id" value="<?php echo $edit_product ? (int) $edit_product['id'] : 0; ?>">
            <input type="hidden" name="existing_main_image_path" value="<?php echo htmlspecialchars((string) ($edit_product['main_image_path'] ?? '')); ?>">
            <input type="hidden" name="existing_secondary_images_json" value="<?php echo htmlspecialchars((string) ($edit_product['secondary_images_json'] ?? '[]')); ?>">

            <div class="admin-form-grid">
                <label for="product_title">Titre du produit</label>
                <input id="product_title" name="title" type="text" required value="<?php echo htmlspecialchars((string) ($edit_product['title'] ?? '')); ?>" placeholder="Ex : T-shirt Manjastre">

                <label for="product_accroche">Phrase d'accroche</label>
                <input id="product_accroche" name="accroche" type="text" maxlength="255" value="<?php echo htmlspecialchars((string) ($edit_product['accroche'] ?? '')); ?>" placeholder="Ex : Votre émotion change. Votre parfum aussi.">

                <label for="product_alternatives">Alternatives (autres variantes, séparées par une virgule)</label>
                <input id="product_alternatives" name="alternatives" type="text" value="<?php echo htmlspecialchars((string) ($edit_product['alternatives'] ?? '')); ?>" placeholder="Ex : Miel d'acacia, Miel de lavande">

                <label for="product_category">Categorie</label>
                <select id="product_category" name="category" required>
                    <?php foreach ($all_categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ((string) ($edit_product['category'] ?? 'Vetements') === $category) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="product_main_image">Image principale</label>
                <input id="product_main_image" name="main_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" <?php echo $edit_product ? '' : 'required'; ?>>
                <?php if (!empty($edit_product['main_image_path'])): ?>
                    <small>Image actuelle: <?php echo htmlspecialchars((string) $edit_product['main_image_path']); ?></small>
                <?php endif; ?>

                <label for="product_secondary_images">Images secondaires (plusieurs possibles)</label>
                <input id="product_secondary_images" name="secondary_images[]" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" multiple>
                <?php if (count($edit_secondary_images) > 0): ?>
                    <small>Images actuelles: <?php echo htmlspecialchars(implode(' | ', $edit_secondary_images)); ?></small>
                <?php endif; ?>


                <label for="product_price">Prix (€)</label>
                <input id="product_price" name="price" type="number" min="0" step="0.01" value="<?php echo htmlspecialchars((string) ($edit_product['price'] ?? '')); ?>" required placeholder="Ex : 6.50">

                <label for="product_rating">Note (de 0 a 5)</label>
                <input id="product_rating" name="rating" type="number" min="0" max="5" step="0.1" value="<?php echo htmlspecialchars((string) ($edit_product['rating'] ?? '0')); ?>" required>

                <label for="product_order">Ordre d affichage</label>
                <input id="product_order" name="display_order" type="number" value="<?php echo (int) ($edit_product['display_order'] ?? 0); ?>">

                <label class="admin-checkbox">
                    <input name="is_active" type="checkbox" value="1" <?php echo ((int) ($edit_product['is_active'] ?? 1) === 1) ? 'checked' : ''; ?>>
                    Visible sur le site
                </label>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-btn"><?php echo $edit_product ? 'Mettre a jour' : 'Ajouter produit'; ?></button>
                <?php if ($edit_product): ?>
                    <a href="admin-boutique.php" class="admin-btn">Annuler modification</a>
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
                        <th>Note</th>
                        <th>Ordre</th>
                        <th>Statut</th>
                        <th>Modification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products_admin) === 0): ?>
                        <tr>
                            <td colspan="8">Aucun produit pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products_admin as $product): ?>
                            <tr>
                                <td><?php echo (int) $product['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars((string) $product['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars((string) $product['category']); ?></td>
                                <td><?php echo number_format((float) $product['rating'], 1, ',', ''); ?>/5</td>
                                <td><?php echo (int) $product['display_order']; ?></td>
                                <td><?php echo ((int) $product['is_active'] === 1) ? 'Actif' : 'Masque'; ?></td>
                                <td><?php echo htmlspecialchars((string) $product['updated_at']); ?></td>
                                <td>
                                    <div class="admin-row-actions">
                                        <a class="admin-btn" href="admin-boutique.php?edit_product=<?php echo (int) $product['id']; ?>">Modifier</a>
                                        <form method="post" onsubmit="return confirm('Supprimer ce produit ?');">
                                            <input type="hidden" name="admin_action" value="delete">
                                            <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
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
