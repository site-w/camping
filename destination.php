<?php
session_start();

require_once __DIR__ . '/config/database.php';

$destinations_by_category = [];
$all_categories = [
    'Essentiels Bormes',
    'Escales Littorales',
    'Nature & Terroir',
    'Experiences & Immersion',
    'Loisirs & Sensations',
    'Activites Nautiques',
    'Activites Sportives',
    'Activites Famille',
];

foreach ($all_categories as $category) {
    $destinations_by_category[$category] = [];
}

try {
    $pdo = getDatabaseConnection();
    $statement = $pdo->prepare('SELECT id, title, category, summary, image_path FROM destinations WHERE is_active = 1 ORDER BY category ASC, display_order ASC, id ASC');
    $statement->execute();
    $all_destinations = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach ($all_destinations as $destination) {
        $category = isset($destination['category']) ? (string) $destination['category'] : 'Essentiels Bormes';
        if (!isset($destinations_by_category[$category])) {
            $destinations_by_category[$category] = [];
        }
        $destinations_by_category[$category][] = $destination;
    }
} catch (Throwable $exception) {
    // Keep page accessible even if DB is unavailable.
}

$category_mapping = [
    'Essentiels Bormes' => ['essentiels-bormes', 'Les Incontournables', 'de Bormes'],
    'Escales Littorales' => ['escales-littorales', 'Escales', 'Littorales'],
    'Nature & Terroir' => ['nature-terroir', 'Nature', '& Terroir'],
    'Experiences & Immersion' => ['experiences-immersion', 'Experiences', '& Immersion'],
    'Loisirs & Sensations' => ['loisirs-sensations', 'Loisirs', '& Sensations'],
    'Activites Nautiques' => ['activites-nautiques', 'Activites', 'Nautiques'],
    'Activites Sportives' => ['activites-sportives', 'Activites', 'Sportives'],
    'Activites Famille' => ['activites-famille', 'Activites', 'Famille'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="destination.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="destination-page-body">

<?php include 'Header.php'; ?>

<main class="destination-page" id="accueil">
    <section class="destination-hero" aria-label="Partir a la decouverte des alentours">
        <img src="images/entree.jpg" alt="Paysage de la region" class="destination-hero-bg">
        <div class="destination-hero-overlay"></div>
        <div class="destination-hero-content">
            <h1>Partez a la decouverte<br>des alentours !</h1>
            <div class="destination-hero-actions">
                <a href="#essentiels-bormes" class="destination-btn">Visites et activites</a>
                <a href="#formules" class="destination-btn">Formule</a>
            </div>
        </div>
    </section>

    <nav class="destination-filter-bar" aria-label="Filtres destination">
        <a href="#essentiels-bormes" class="destination-filter-link">Essentiels Bormes /</a>
        <a href="#escales-littorales" class="destination-filter-link">Escales Littorales /</a>
        <a href="#nature-terroir" class="destination-filter-link">Nature &amp; Terroir /</a>
        <a href="#experiences-immersion" class="destination-filter-link">Experiences &amp; Immersion /</a>
        <a href="#loisirs-sensations" class="destination-filter-link">Loisirs &amp; Sensations /</a>
        <a href="#activites-nautiques" class="destination-filter-link">Activites Nautiques /</a>
        <a href="#activites-sportives" class="destination-filter-link">Activites Sportives /</a>
        <a href="#activites-famille" class="destination-filter-link">Activites Famille</a>
    </nav>

    <?php foreach ($all_categories as $category): ?>
        <?php
        if (count($destinations_by_category[$category]) === 0) {
            continue;
        }
        $mapping = isset($category_mapping[$category]) ? $category_mapping[$category] : [$category, $category, ''];
        $anchor_id = $mapping[0];
        $title_part_1 = $mapping[1];
        $title_part_2 = $mapping[2];
        ?>
        <section id="<?php echo htmlspecialchars($anchor_id); ?>" class="destination-gallery-section" aria-label="<?php echo htmlspecialchars($category); ?>">
            <header class="destination-gallery-title-wrap">
                <span class="destination-title-main"><?php echo htmlspecialchars($title_part_1); ?></span>
                <?php if ($title_part_2 !== ''): ?>
                    <span class="destination-title-sub"><?php echo htmlspecialchars($title_part_2); ?></span>
                <?php endif; ?>
            </header>

            <?php $dest_count = count($destinations_by_category[$category]); ?>
            <?php if ($dest_count > 3): ?>
                <div class="destination-carousel-wrap">
                    <button class="destination-carousel-btn destination-carousel-prev" aria-label="Destination précédente">
                        &lt;
                    </button>
                    <div class="destination-gallery-grid destination-carousel" data-carousel-id="<?php echo htmlspecialchars($anchor_id); ?>">
                        <?php foreach ($destinations_by_category[$category] as $destination): ?>
                            <a href="destination-detail.php?id=<?php echo (int) $destination['id']; ?>" class="destination-card destination-link">
                                <img src="<?php echo htmlspecialchars((string) $destination['image_path']); ?>" alt="<?php echo htmlspecialchars((string) $destination['title']); ?>">
                                <div class="destination-overlay">
                                    <div class="destination-text-block">
                                        <h3><?php echo htmlspecialchars((string) $destination['title']); ?></h3>
                                        <p><?php echo htmlspecialchars((string) $destination['summary']); ?></p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <button class="destination-carousel-btn destination-carousel-next" aria-label="Destination suivante">
                        &gt;
                    </button>
                </div>
            <?php else: ?>
                <div class="destination-gallery-grid">
                    <?php foreach ($destinations_by_category[$category] as $destination): ?>
                        <a href="destination-detail.php?id=<?php echo (int) $destination['id']; ?>" class="destination-card destination-link">
                            <img src="<?php echo htmlspecialchars((string) $destination['image_path']); ?>" alt="<?php echo htmlspecialchars((string) $destination['title']); ?>">
                            <div class="destination-overlay">
                                <div class="destination-text-block">
                                    <h3><?php echo htmlspecialchars((string) $destination['title']); ?></h3>
                                    <p><?php echo htmlspecialchars((string) $destination['summary']); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>

<?php include 'Footer.php'; ?>

<script>
document.querySelectorAll('.destination-carousel').forEach(carousel => {
    const wrap = carousel.parentElement;
    const prevBtn = wrap.querySelector('.destination-carousel-prev');
    const nextBtn = wrap.querySelector('.destination-carousel-next');
    if (!prevBtn || !nextBtn) return;
    const cardWidth = 350;
    const gap = 32;
    const scrollAmount = cardWidth + gap;
    const updateButtons = () => {
        const scrollLeft = carousel.scrollLeft;
        const maxScroll = carousel.scrollWidth - carousel.clientWidth;
        if (scrollLeft <= 0) {
            prevBtn.classList.add('disabled');
        } else {
            prevBtn.classList.remove('disabled');
        }
        if (scrollLeft >= maxScroll - 10) {
            nextBtn.classList.add('disabled');
        } else {
            nextBtn.classList.remove('disabled');
        }
    };
    updateButtons();
    prevBtn.addEventListener('click', () => {
        carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        setTimeout(updateButtons, 300);
    });
    nextBtn.addEventListener('click', () => {
        carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        setTimeout(updateButtons, 300);
    });
    carousel.addEventListener('scroll', updateButtons);
});
</script>

</body>
</html>
