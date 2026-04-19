<?php
session_start();

require_once __DIR__ . '/config/database.php';

$all_categories = [
    'Accueil',
    'Sejour',
    'Sanitaire & Confort',
    'Piscine',
    'Restauration',
    'Sports & Loisirs',
    'Epicerie'
];

$category_mapping = [
    'Accueil' => ['accueil', 'Accueil & Services pratiques'],
    'Sejour' => ['sejour', 'Sejour'],
    'Sanitaire & Confort' => ['sanitaire', 'Sanitaire & Confort'],
    'Piscine' => ['piscine', 'Piscine'],
    'Restauration' => ['restauration', 'Restauration'],
    'Sports & Loisirs' => ['sports', 'Sports & Loisirs'],
    'Epicerie' => ['epicerie', 'Epicerie'],
];

$services_by_category = [];
foreach ($all_categories as $category) {
    $services_by_category[$category] = [];
}

try {
    $pdo = getDatabaseConnection();
    $statement = $pdo->prepare('SELECT id, title, category, icon_path, front_image_path, back_image_path, point_1, point_2, point_3, back_text, display_order FROM services WHERE is_active = 1 ORDER BY category ASC, display_order ASC, id ASC');
    $statement->execute();
    $all_services = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach ($all_services as $service) {
        $category = isset($service['category']) ? (string) $service['category'] : 'Accueil';
        if (!isset($services_by_category[$category])) {
            $services_by_category[$category] = [];
        }
        $services_by_category[$category][] = $service;
    }
} catch (Throwable $exception) {
    // Keep page accessible even if DB is unavailable.
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="service.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="service-page-body">

<?php include 'Header.php'; ?>

<main class="service-page" id="accueil">
    <section class="service-hero" aria-label="Nos services">
        <div class="service-hero-banner">
            <img src="images/bureau.png" alt="Nos services" class="service-hero-bg">
            <div class="service-hero-overlay"></div>
            <div class="service-hero-text">
                <h1>Découvrez nos<br>services...</h1>
            </div>
        </div>
    </section>

    <nav class="service-filter-bar" aria-label="Filtres services">
        <?php foreach ($all_categories as $category): ?>
            <?php
            $mapping = isset($category_mapping[$category]) ? $category_mapping[$category] : [$category, $category];
            $anchor_id = $mapping[0];
            ?>
            <a href="#<?php echo htmlspecialchars($anchor_id); ?>" class="service-filter-link"><?php echo htmlspecialchars($category); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($all_categories as $category): ?>
        <?php
        if (count($services_by_category[$category]) === 0) {
            continue;
        }
        $mapping = isset($category_mapping[$category]) ? $category_mapping[$category] : [$category, $category];
        $anchor_id = $mapping[0];
        $category_title = $mapping[1];
        ?>
        <section id="<?php echo htmlspecialchars($anchor_id); ?>" class="service-category-section" aria-label="<?php echo htmlspecialchars($category_title); ?>">
            <header class="service-category-banner">
                <h2><?php echo htmlspecialchars($category_title); ?></h2>
            </header>

            <div class="service-cards-grid">
                <?php foreach ($services_by_category[$category] as $service): ?>
                    <article class="service-card">
                        <div class="service-card-inner">
                            <div class="service-card-face service-card-front">
                                <img src="<?php echo htmlspecialchars((string) $service['front_image_path']); ?>" alt="<?php echo htmlspecialchars((string) $service['title']); ?>" class="service-card-image">
                                <div class="service-card-front-overlay"></div>
                                <h3 data-title="<?php echo htmlspecialchars((string) $service['title']); ?>"><?php echo htmlspecialchars((string) $service['title']); ?></h3>

                                <div class="service-card-icon-wrap">
                                    <img src="<?php echo htmlspecialchars((string) $service['icon_path']); ?>" alt="Icone <?php echo htmlspecialchars((string) $service['title']); ?>" class="service-card-icon">
                                </div>

                                <ul class="service-card-points">
                                    <li><?php echo htmlspecialchars((string) $service['point_1']); ?></li>
                                    <li><?php echo htmlspecialchars((string) $service['point_2']); ?></li>
                                    <li><?php echo htmlspecialchars((string) $service['point_3']); ?></li>
                                </ul>
                            </div>

                            <div class="service-card-face service-card-back">
                                <img src="<?php echo htmlspecialchars((string) $service['back_image_path']); ?>" alt="Detail <?php echo htmlspecialchars((string) $service['title']); ?>" class="service-card-image">
                                <div class="service-card-back-overlay"></div>
                                <div class="service-card-back-content">
                                    <p><?php echo nl2br(htmlspecialchars((string) $service['back_text'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>

<?php include 'Footer.php'; ?>

</body>
</html>
