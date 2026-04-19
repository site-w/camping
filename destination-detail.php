<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destination - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="destination-detail.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="destination-detail-page-body">

<?php include 'Header.php'; ?>

<main class="destination-detail-page">
    <?php
    // Get destination ID from URL
    $destination_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $destination = null;
    $error = 'Destination non trouvee.';

    if ($destination_id > 0) {
        try {
            require_once __DIR__ . '/config/database.php';
            $pdo = getDatabaseConnection();

            $statement = $pdo->prepare('SELECT id, title, category, summary, detailed_description, image_path, gallery_images, link_url, is_active FROM destinations WHERE id = :id AND is_active = 1 LIMIT 1');
            $statement->execute(['id' => $destination_id]);
            $destination = $statement->fetch(PDO::FETCH_ASSOC);

            if ($destination) {
                $error = null;
            }
        } catch (Throwable $e) {
            $error = 'Erreur lors du chargement de la destination.';
        }
    }

    if ($error):
    ?>
        <section class="detail-error" aria-label="Erreur de chargement">
            <p><?php echo htmlspecialchars($error); ?></p>
            <a href="destination.php" class="detail-back-link">Retour aux destinations</a>
        </section>
    <?php
    else:
        $gallery_images = [];
        if ($destination['gallery_images']) {
            $gallery_images = json_decode($destination['gallery_images'], true) ?? [];
        }

        // Add main image as first image if not in gallery
        $all_images = [];
        if ($destination['image_path']) {
            $all_images[] = $destination['image_path'];
        }
        $all_images = array_merge($all_images, $gallery_images);
        $all_images = array_unique($all_images);
    ?>

        <header class="detail-header">
            <a href="destination.php" class="detail-back-link">&larr; Retour</a>
            <h1><?php echo htmlspecialchars((string) $destination['title']); ?></h1>
            <p class="detail-category"><?php echo htmlspecialchars((string) $destination['category']); ?></p>
        </header>

        <section class="detail-gallery-section" aria-label="Galerie d'images">
            <div class="detail-gallery-container">
                <figure class="detail-main-image-wrapper">
                    <img id="detailMainImage" src="<?php echo htmlspecialchars((string) $destination['image_path']); ?>" alt="<?php echo htmlspecialchars((string) $destination['title']); ?>" class="detail-main-image">
                </figure>

                <?php if (count($all_images) > 1): ?>
                    <div class="detail-thumbnails">
                        <?php foreach ($all_images as $index => $image_path): ?>
                            <button class="detail-thumbnail <?php echo $index === 0 ? 'is-active' : ''; ?>" 
                                    data-image="<?php echo htmlspecialchars($image_path); ?>"
                                    aria-label="Image <?php echo ($index + 1); ?>"
                                    type="button">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Miniature <?php echo ($index + 1); ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="detail-content-section" aria-label="Contenu sur la destination">
            <div class="detail-text-wrapper">
                <h2>Description</h2>
                <p class="detail-summary"><?php echo htmlspecialchars((string) $destination['summary']); ?></p>

                <?php if ($destination['detailed_description']): ?>
                    <div class="detail-description">
                        <?php echo nl2br(htmlspecialchars((string) $destination['detailed_description'])); ?>
                    </div>
                <?php endif; ?>

                <?php if ($destination['link_url']): ?>
                    <div class="detail-actions">
                        <a href="<?php echo htmlspecialchars((string) $destination['link_url']); ?>" class="detail-link-btn" <?php echo (strpos($destination['link_url'], 'http') === 0) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            En savoir plus
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    <?php endif; ?>
</main>

<?php include 'Footer.php'; ?>

<script>
    // Gallery thumbnail click handler
    document.addEventListener('DOMContentLoaded', function() {
        const thumbnails = document.querySelectorAll('.detail-thumbnail');
        const mainImage = document.getElementById('detailMainImage');

        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function(e) {
                e.preventDefault();
                const imageSource = this.getAttribute('data-image');
                
                // Update main image
                mainImage.src = imageSource;
                
                // Update active thumbnail
                thumbnails.forEach(t => t.classList.remove('is-active'));
                this.classList.add('is-active');
            });
        });
    });
</script>

</body>
</html>
