<?php
$photos_dir = __DIR__ . '/images/galerie';
$photos_url = 'images/galerie/';
$photos = [];
if (is_dir($photos_dir)) {
    foreach (scandir($photos_dir) as $file) {
        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp','gif'])) {
            $photos[] = $photos_url . $file;
        }
    }
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie photos - Camping</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="galerie.css">
    <link rel="stylesheet" href="footer.css">
    <script src="carousel.js" defer></script>
</head>
<body>
<?php include 'Header.php'; ?>
<main class="galerie-page">
    <h1 class="galerie-title">Galerie photos</h1>
    <div class="galerie-grid">
        <?php foreach ($photos as $photo): ?>
            <div class="galerie-item">
                <img src="<?php echo htmlspecialchars($photo); ?>" alt="Photo du camping" class="carousel-img" data-group="galerie">
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'Footer.php'; ?>
</body>
</html>
