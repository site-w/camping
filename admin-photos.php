<?php
session_start();
$is_admin = isset($_SESSION['employee_username']);
$upload_dir = __DIR__ . '/images/galerie/';
$upload_url = 'images/galerie/';
$upload_error = '';
// Suppression
if ($is_admin && isset($_POST['delete_photo'])) {
    $to_delete = basename($_POST['delete_photo']);
    $file_path = $upload_dir . $to_delete;
    if (is_file($file_path)) {
        unlink($file_path);
        header('Location: admin-photos.php?deleted=1');
        exit;
    }
}
// Upload multiple
if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photos'])) {
    $files = $_FILES['photos'];
    $allowed = ['jpg','jpeg','png','webp','gif'];
    $success = false;
    for ($i = 0; $i < count($files['name']); $i++) {
        $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $files['error'][$i] === UPLOAD_ERR_OK) {
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0775, true);
            $name = 'galerie-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
            move_uploaded_file($files['tmp_name'][$i], $upload_dir . $name);
            $success = true;
        }
    }
    if ($success) {
        header('Location: admin-photos.php?success=1');
        exit;
    } else {
        $upload_error = "Format non autorisé ou erreur d'upload.";
    }
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Galerie photos</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-destination.css">
    <link rel="stylesheet" href="galerie.css">
    <link rel="stylesheet" href="footer.css">
    <style>
        .admin-photos-form {margin:2.5rem auto 2rem;max-width:420px;padding:2rem 2.2rem;background:#fff;border-radius:14px;box-shadow:0 4px 18px rgba(30,40,60,0.08);}
        .admin-photos-form label {font-family:'Montserrat',sans-serif;font-weight:700;display:block;margin-bottom:0.7rem;}
        .admin-photos-form input[type=file] {margin-bottom:1.2rem;}
        .admin-photos-form button {background:#e18964;color:#fff;font-family:'Montserrat',sans-serif;font-weight:700;font-size:1.1rem;border:none;border-radius:8px;padding:0.6rem 2.2rem;cursor:pointer;}
        .admin-photos-form .error {color:#b33c1a;margin-bottom:1rem;}
        .admin-photos-form .success {color:#2a8c3c;margin-bottom:1rem;}
    </style>
</head>
<body class="admin-photos-page">
<?php include 'Header.php'; ?>
<main class="galerie-page" style="margin-top:6.5rem;">
    <nav class="admin-subnav" aria-label="Navigation administration">
        <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
        <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
        <a href="admin-services.php" class="admin-subnav-link">Services</a>
        <a href="admin-photos.php" class="admin-subnav-link is-active">Photos</a>
        <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
        <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
        <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
    </nav>
    <h1 class="galerie-title">Admin Galerie photos</h1>
    <form class="admin-photos-form" method="post" enctype="multipart/form-data">
        <?php if ($upload_error): ?><div class="error"><?php echo htmlspecialchars($upload_error); ?></div><?php endif; ?>
        <?php if (isset($_GET['success'])): ?><div class="success">Photo ajoutée !</div><?php endif; ?>
        <label for="photos">Ajouter des photos à la galerie</label>
        <input type="file" name="photos[]" id="photos" accept=".jpg,.jpeg,.png,.webp,.gif" multiple required>
        <button type="submit">Ajouter</button>
    </form>
    <div class="galerie-grid">
        <?php
        if (is_dir($upload_dir)) {
            foreach (scandir($upload_dir) as $file) {
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp','gif'])) {
                    echo '<div class="galerie-item" style="position:relative;">';
                    echo '<img src="' . htmlspecialchars($upload_url . $file) . '" alt="Photo galerie admin">';
                    echo '<form method="post" style="margin:0.5rem 0 0;text-align:center;">';
                    echo '<input type="hidden" name="delete_photo" value="' . htmlspecialchars($file) . '">';
                    echo '<button type="submit" style="background:#e18964;color:#fff;border:none;border-radius:6px;padding:0.3rem 1.1rem;font-size:0.98rem;cursor:pointer;">Supprimer</button>';
                    echo '</form>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
</main>
<?php include 'Footer.php'; ?>
</body>
</html>
