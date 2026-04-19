<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Camping - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="le-camping.css">
    <link rel="stylesheet" href="footer.css">
</head>

<body class="camping-page-body">
<?php include 'Header.php'; ?>

<!-- HERO BANDEAU tout en haut -->
<section class="camping-hero" aria-label="Le Camping Manjastre">
    <img src="images/entree.jpg" alt="Entree du Camping Manjastre" class="camping-hero-bg">
    <div class="camping-hero-overlay"></div>
    <div class="camping-hero-content">
        <h1>Un camping, une<br>histoire, des souvenirs</h1>
    </div>
</section>

<main class="camping-page" id="accueil">

    <!-- HISTOIRE -->
    <section class="camping-history" id="camping">
        <h2 class="camping-script-title">Histoire</h2>
        <div class="history-grid">
            <div class="history-img"><img src="images/Famille1.png" alt="Ancienne entrée du camping"></div>
            <div class="history-txt">
                <h3>Bienvenue chez nous</h3>
                <p>Le Camping Manjastre est ouvert toute l’année et vous offre sur la côte d’azur, à 5 km de la Méditerranée, un séjour très agréable, bénéficiant du calme des collines ensoleillées et de la beauté des vignes qui nous entourent.</p>
            </div>
            <div class="history-txt">
                <h3>Depuis plus de 50 ans...</h3>
                <p>Le Camping Manjastre accueille ses clients dans un cadre exceptionnel, au cœur du massif des Maures, niché entre forêt domaniale et collines, l’une des plus belles et les plus préservées du Sud de la France.</p>
            </div>
            <div class="history-img"><img src="images/Famille2.png" alt="Equipe familiale du camping"></div>
            <div class="history-img"><img src="images/Famille3.png" alt="Ambiance festive au camping"></div>
            <div class="history-txt">
                <h3>3 générations</h3>
                <p>Initialement créé en 1968 par Mr et Mme Biersteker il est toujours resté dans la famille. Le camping Manjastre abrite trois générations de la famille. Nous parlons le français, le néerlandais et l’anglais.</p>
            </div>
            <div class="history-txt">
                <h3>Ambiance familiale</h3>
                <p>Beaucoup de clients reviennent année après année, pour profiter d’une météo agréable, des promenades, de la beauté de la mer Méditerranée, et profiter de l’ambiance chaleureuse et familiale du Camping Manjastre.</p>
            </div>
            <div class="history-img"><img src="images/Famille4.png" alt="Soirée conviviale au camping"></div>
        </div>
        <div class="history-cta-wrap">
            <a href="#destination" class="btn-footer-reserve">Galerie photo</a>
        </div>
    </section>

    <!-- VALEURS -->
    <section class="camping-values" id="valeurs">
        <h2 class="camping-script-title">Les Valeurs</h2>
        <div class="values-grid no-card">
            <div class="value-block">
                <img src="images/v1.svg" alt="Convivial" class="value-svg">
                <h3>Convivial</h3>
                <p>La convivialité du Camping Manjastre crée une ambiance détendue et des moments partagés, dans le respect de chacun.</p>
            </div>
            <div class="value-block">
                <img src="images/v2.svg" alt="Chaleureux" class="value-svg">
                <h3>Chaleureux</h3>
                <p>Le camping propose un accueil chaleureux et attentif, pour que chacun se sente à l’aise et en confiance.</p>
            </div>
            <div class="value-block">
                <img src="images/v3.svg" alt="Familial" class="value-svg">
                <h3>Familial</h3>
                <p>Le camping offre un cadre familial, sécurisé et accessible, adapté à toutes les générations, dans une atmosphère calme et bienveillante.</p>
            </div>
            <div class="value-block">
                <img src="images/v4.svg" alt="Calme" class="value-svg">
                <h3>Calme</h3>
                <p>Le Camping Manjastre privilégie le calme et la tranquillité, offrant un cadre paisible pour se reposer et se détendre après une journée d’activités.</p>
            </div>
            <div class="value-block">
                <img src="images/v5.svg" alt="Respect Nature" class="value-svg">
                <h3>Respect Nature</h3>
                <p>Le camping s’engage à préserver son environnement forestier à travers une gestion responsable, le respect des règles écologiques et une démarche de tourisme durable.</p>
            </div>
        </div>
    </section>

    <!-- PETIT TRUC EN PLUS -->
    <section class="camping-plus" id="plus">
        <h2 class="camping-script-title">Notre petit truc en plus...</h2>
        <div class="plus-block">
            <img src="images/vendange.png" alt="Vignes du camping" class="plus-img">
            <div class="plus-text">
                <h3>Les vignes du camping</h3>
                <p>Chaque année, une belle tradition rassemble les campeurs autour des vendanges et de la dégustation du vin local. Le Camping Manjastre s’ouvre sur un terroir exceptionnel, entre vignes et collines, et propose à ses vacanciers de découvrir les saveurs du Sud. Le camping produit également son propre vin, à découvrir sur place ou en séjour.</p>
            </div>
        </div>
    </section>

    <!-- AVIS -->
    <!-- ===== AVIS (identique à index) ===== -->
    <section id="avis" class="pg-section avis-section">
        <h2 class="camping-script-title">Avis</h2>
        <div class="avis-grid">
            <?php
            $reviews = [
                ['author' => 'Véronique S.', 'rating' => 5, 'text' => 'Messages : Très beau camping, propre et familial. Accueil irréprochable, sanitaires impeccables. Très bon séjour malgré la piscine fermée en hiver.'],
                ['author' => 'ton762', 'rating' => 4, 'text' => 'Messages : Camping calme et bien situé au milieu des vignes, avec de grands emplacements ombragés. Belle piscine et snack agréable. Séjour reposant malgré des sanitaires peu propres.'],
                ['author' => 'Katell B.', 'rating' => 5, 'text' => 'Messages : Séjour très agréable avec un emplacement pratique. Sanitaires propres et chauffés, personnel à l’écoute. Merci pour l’accueil chaleureux et la bonne ambiance.'],
                ['author' => 'Jimmy', 'rating' => 5, 'text' => 'Messages : Séjour très agréable avec un emplacement pratique. Sanitaires propres et chauffés, personnel à l’écoute. Merci pour l’accueil chaleureux et la bonne ambiance.'],
            ];
            foreach ($reviews as $review): ?>
            <?php $rating = max(0, min(5, (int) ($review['rating'] ?? 0))); ?>
            <div class="avis-card">
                <div class="avis-score"><?php echo $rating; ?>&nbsp;/&nbsp;5</div>
                <div class="avis-peaks" aria-hidden="true">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <img src="images/avis.svg" alt="" class="<?php echo $i <= $rating ? '' : 'is-empty'; ?>">
                    <?php endfor; ?>
                </div>
                <span class="avis-author-pill"><?php echo htmlspecialchars($review['author']); ?></span>
                <p><?php echo htmlspecialchars($review['text']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="avis.php" class="btn-outline-orange avis-btn">Laisser un avis</a>
    </section>

    <!-- GALERIE PHOTO -->
    <section class="camping-gallery" id="destination" aria-label="Galerie photo">
        <div class="gallery-grid">
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
            <span class="gallery-block"></span>
        </div>
    </section>
</main>

<?php include 'Footer.php'; ?>

</body>
</html>
