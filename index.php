<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>

<?php include 'Header.php'; ?>

<!-- ===== HERO ===== -->
<section class="hero" id="accueil">
    <video autoplay muted loop playsinline>
        <source src="images/video-test.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Ressourcez-vous au<br>c&oelig;ur des vignes</h1>
        <p class="hero-sub">OUVERT TOUTE L&rsquo;ANN&Eacute;E</p>
        <div class="hero-btns">
            <a href="sejour.php"   class="btn-hero-outline">S&eacute;jour</a>
            <a href="#reservation" class="btn-hero-fill">R&eacute;server</a>
            <a href="boutique.php"    class="btn-hero-outline">Boutique</a>
        </div>
        <a href="#sejour-anchor" class="hero-arrow" aria-label="Defiler">&#8964;</a>
    </div>
</section>

    <div id="sejour-anchor" class="hero-scroll-anchor" aria-hidden="true"></div>

<!-- ===== SEJOUR ===== -->
<section id="sejour" class="pg-section sejour-section">
    <h2 class="pg-title">S&eacute;jour</h2>
    <p class="pg-lead"><strong>Toutes nos locations de camping disponibles</strong></p>
    <p class="pg-desc">Entre chalets cosy ou emplacements en pleine nature, tentes, caravanes<br>
    et camping-car, &agrave; chacun son coin de paradis&nbsp;!</p>
    <div class="sejour-cards">
        <a href="sejour.php#hebergements" class="sejour-flower-card sejour-flower-blue">
            <span class="sejour-flower-bg" aria-hidden="true">
                <img src="images/fleur-bleu.svg" alt="">
            </span>
            <h3 class="sejour-label">Chalets<br>Confort</h3>
            <div class="sejour-mosaic">
                <img src="images/entree.jpg" alt="Chalets Confort" class="mosaic-main">
                <div class="mosaic-side">
                    <img src="images/entree.jpg" alt="Chalet vue exterieure">
                    <img src="images/entree.jpg" alt="Chalet vue interieure">
                </div>
            </div>
        </a>

        <a href="sejour.php#emplacements" class="sejour-flower-card sejour-flower-orange">
            <span class="sejour-flower-bg" aria-hidden="true">
                <img src="images/fleur-orange.svg" alt="">
            </span>
            <h3 class="sejour-label">Camping<br>Traditionnel</h3>
            <div class="sejour-mosaic">
                <img src="images/entree.jpg" alt="Camping Traditionnel" class="mosaic-main">
                <div class="mosaic-side">
                    <img src="images/entree.jpg" alt="Tente camping">
                    <img src="images/entree.jpg" alt="Caravane camping">
                </div>
            </div>
        </a>
    </div>
</section>

<!-- ===== LE CAMPING ===== -->
<section id="camping" class="pg-section camping-section">
    <h2 class="pg-title">Le Camping</h2>
    <div class="camping-inner">
        <div class="camping-img-wrap">
            <a href="le-camping.php"><img src="images/entree.jpg" alt="Le Camping Manjastre"></a>
        </div>
        <div class="camping-text">
            <h3>Bienvenue chez nous</h3>
            <p>Le Camping Manjastre est ouvert toute l&rsquo;ann&eacute;e et vous offre sur la c&ocirc;te d&rsquo;azur
            &agrave; 5&nbsp;km de la M&eacute;diterran&eacute;e un s&eacute;jour tr&egrave;s agr&eacute;able,
            b&eacute;n&eacute;ficiant du calme des collines ensoleill&eacute;es et la beaut&eacute; des vignes qui nous entourent.</p>
            <h3>Camping Familial</h3>
            <p>Depuis trois g&eacute;n&eacute;rations, le Camping Manjastre est dans la famille. Nous vous
            accueillons en fran&ccedil;ais, en anglais et en n&eacute;erlandais pour un s&eacute;jour en toute
            simplicit&eacute;.</p>
            <a href="le-camping.php" class="btn-camping">Notre histoire&nbsp;&hellip;</a>
        </div>
    </div>
</section>

<!-- ===== NOS SERVICES ===== -->
<section id="services" class="pg-section services-section">
    <h2 class="pg-title">Nos services</h2>
    <div class="services-grid">
        <div class="service-item">
            <div class="service-circle service-circle-1"><img src="images/entree.jpg" alt="Pain"></div>
            <h4>Pain</h4>
            <p>D&eacute;p&ocirc;t de pain frais et de viennoiseries tous les matins</p>
        </div>
        <div class="service-item">
            <div class="service-circle service-circle-2"><img src="images/entree.jpg" alt="Vin"></div>
            <h4>Vin</h4>
            <p>Vente et d&eacute;gustation du vin Camping Manjastre</p>
        </div>
        <div class="service-item service-highlight">
            <div class="service-circle service-circle-3"><img src="images/entree.jpg" alt="Piscine"></div>
            <h4 class="text-blue">Piscine</h4>
            <p>Piscine &agrave; d&eacute;bordement, vue panoramique sur nos vignes</p>
        </div>
        <div class="service-item">
            <div class="service-circle service-circle-4"><img src="images/entree.jpg" alt="Velo"></div>
            <h4>V&eacute;lo</h4>
            <p>Location de v&eacute;los &eacute;lectriques, piste cyclable accessible depuis le camping</p>
        </div>
        <div class="service-item">
            <div class="service-circle service-circle-5"><img src="images/entree.jpg" alt="Bar"></div>
            <h4>Bar</h4>
            <p>Bar ouvert &agrave; l&rsquo;ann&eacute;e, Restaurant ouvert de mai &agrave; septembre</p>
        </div>
    </div>
    <a href="service.php" class="btn-outline-orange services-btn">En d&eacute;couvrir plus&nbsp;&hellip;</a>
</section>

<!-- ===== OU NOUS TROUVER ===== -->
<section id="localisation" class="pg-section location-section">
    <h2 class="pg-title">O&ugrave; nous trouver&nbsp;?</h2>
    <div class="location-grid">
        <div class="location-france-card">
            <div class="france-shape">
                <img src="images/carte-france.png" alt="Carte de la France avec localisation du camping">
            </div>
            <p class="location-coords">GPS L:N43&deg;9&rsquo;45&rdquo; I:E6&deg;19&rsquo;18&rdquo;</p>
        </div>

        <div class="location-map-card" aria-label="Carte Google Maps du camping">
            <iframe
                src="https://maps.google.com/maps?q=150%20chemin%20des%20girolles%2C%20France%2083230&z=15&output=embed"
                title="Google Maps - Camping Manjastre"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<!-- ===== DESTINATION ===== -->
<section id="destination" class="pg-section destination-section">
    <h2 class="pg-title">Destination</h2>
    <div class="destination-grid">
        <div class="destination-card no-dest-btn">
            <img src="images/entree.jpg" alt="Village de Bormes">
            <div class="destination-overlay">
                <div class="destination-text-block">
                    <h3>Village de Bormes</h3>
                    <p>Perch&eacute; &agrave; flanc de colline, ce village m&eacute;di&eacute;val fleuri vous s&eacute;duira.</p>
                </div>
            </div>
        </div>
        <div class="destination-card">
            <img src="images/entree.jpg" alt="Les iles d'or">
            <div class="destination-overlay">
                <div class="destination-text-block">
                    <h3>Les &icirc;les d&rsquo;or</h3>
                    <p>Porquerolles, Port-Cros et l&rsquo;&icirc;le du Levant, un archipel paradisiaque.</p>
                </div>
            </div>
        </div>
        <div class="destination-card">
            <img src="images/entree.jpg" alt="Presqu'ile de Giens">
            <div class="destination-overlay">
                <div class="destination-text-block">
                    <h3>Presqu&rsquo;&icirc;le de Giens</h3>
                    <p>Un site naturel unique entre mer et lagune &agrave; quelques kilom&egrave;tres.</p>
                </div>
            </div>
        </div>
    </div>
    <a href="destination.php" class="btn-outline-orange destination-btn">Voir plus&nbsp;&hellip;</a>
</section>

<!-- ===== AVIS ===== -->
<section id="avis" class="pg-section avis-section">
    <h2 class="pg-title">Avis</h2>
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

<!-- ===== BOUTIQUE ===== -->
<section id="boutique" class="boutique-section">
    <div class="boutique-banner">
        <img src="images/boutique.svg" alt="Boutique du Camping Manjastre" class="boutique-banner-img">
        <div class="boutique-banner-overlay">
            <a href="boutique.php" class="btn-boutique">D&eacute;couvrir nos<br>produits</a>
        </div>
    </div>
</section>

<a href="#accueil" class="hero-arrow back-to-top-arrow" aria-label="Remonter au hero">&#8963;</a>

<!-- ===== FOOTER ===== -->
<?php include 'Footer.php'; ?>

</body>
</html>