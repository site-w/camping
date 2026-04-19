<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejour - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="sejour.css">
    <link rel="stylesheet" href="footer.css">
    <script src="carousel.js" defer></script>
</head>
<body>

<?php include 'Header.php'; ?>

<main class="sejour-page" id="accueil">
    <section class="sejour-banner" aria-label="Banniere d'entree">
        <img src="images/séjour-ban.jpg" alt="Camping Manjastre" class="sejour-banner-image">
        <div class="sejour-banner-overlay"></div>
        <div class="sejour-banner-content">
            <h1>R&eacute;servez chez nous,<br>on s&rsquo;occupe du reste...</h1>
            <div class="sejour-banner-actions">
                <a href="#reservation" class="sejour-banner-btn">R&eacute;server</a>
                <a href="tarifs.php" class="sejour-banner-btn">Tarifs</a>
            </div>
        </div>
    </section>

    <section class="plan-section">
        <div class="plan-wrap">
            <div class="plan-canvas" aria-label="Plan du camping">
                <img src="images/plan.png" alt="Plan du camping" class="plan-image">
                <p class="plan-fallback">Plan du camping</p>
            </div>
            <ul class="plan-legend">
                <li><span class="dot dot-canadiennes"></span> Canadiennes</li>
                <li><span class="dot dot-tentes"></span> Tentes</li>
                <li><span class="dot dot-standard"></span> Emplacements<br>Standard</li>
                <li><span class="dot dot-confort"></span> Emplacements<br>Confort</li>
                <li><span class="dot dot-grand-confort"></span> Emplacements<br>Grand confort</li>
                <li><span class="dot dot-locations"></span> Locations</li>
                <li><span class="dot dot-prive"></span> Prive</li>
            </ul>
        </div>
    </section>

    <section class="switch-section" id="hebergements">
        <a href="#hebergements" class="sejour-pill">Hebergements</a>
        <a href="#emplacements" class="sejour-pill">Emplacements</a>
    </section>

    <h2 class="pg-title">Hébergements</h2>

    <section class="title-section blue-bg">
        <h3>Chalets</h3>
        <div class="placeholder-grid real-grid">
            <img src="images/chalet-ia.png" alt="Chalet 1" class="carousel-img" data-group="chalets">
            <img src="images/Famille1.png" alt="Chalet 2" class="carousel-img" data-group="chalets">
            <img src="images/Famille2.png" alt="Chalet 3" class="carousel-img" data-group="chalets">
            <img src="images/Famille3.png" alt="Chalet 4" class="carousel-img" data-group="chalets">
            <img src="images/Famille4.png" alt="Chalet 5" class="carousel-img" data-group="chalets">
            <img src="images/loc.png" alt="Chalet 6" class="carousel-img" data-group="chalets">
        </div>
        <p>6 chalets: 4x4 places, 1x6 places, 1x5 places.<br>Chaque chalet est equipe de son espace prive avec terrasse, parking et emplacement plante.</p>
    </section>

    <!-- Décalage de l'ancre pour Emplacements -->
    <div id="emplacements" style="position: relative; top: -80px;"></div>
    <section class="title-section">
        <h2 class="pg-title">Emplacements</h2>
        <div class="zone-tabs">
            <a href="#zone-a" class="sejour-pill">Zone A</a>
            <a href="#zone-b" class="sejour-pill">Zone B</a>
            <a href="#zone-c" class="sejour-pill">Zone C</a>
            <a href="#zone-d" class="sejour-pill">Zone D</a>
            <a href="#zone-e" class="sejour-pill">Zone E</a>
            <a href="#zone-v" class="sejour-pill">Zone V</a>
        </div>
    </section>

    <?php
    $zones = [
        ['id' => 'zone-a', 'name' => 'Zone A', 'desc' => "Idealement situee a 200 m de nos etangs. Les emplacements de la A sont tres apprecies pour les pecheurs, le calme et la verdure.", 'images' => true],
        ['id' => 'zone-b', 'name' => 'Zone B', 'desc' => "La zone B beneficie d'emplacements de 70 a 110 m2 tres apprecies des campeurs en tente, caravane ou van.", 'images' => false],
        ['id' => 'zone-c', 'name' => 'Zone C', 'desc' => "En contrebas, abritee des pins et plus proche de la mer, la zone C est ombragee pendant la saison.", 'images' => false],
        ['id' => 'zone-d', 'name' => 'Zone D', 'desc' => "Cette zone est plus en hauteur. Cote privilegie avec vue sur les vignes.", 'images' => false],
        ['id' => 'zone-e', 'name' => 'Zone E', 'desc' => "Les emplacements en zone E sont parfaits pour profiter de beaux couchers de soleil et de la douceur du climat.", 'images' => false],
        ['id' => 'zone-v', 'name' => 'Zone V', 'desc' => "Une zone de passage, au calme, pour caravanes, vans ou camping-cars, a l'ombre et tres bien ventilee.", 'images' => false],
    ];

    foreach ($zones as $index => $zone):
        $bgClass = $index % 2 === 0 ? 'blue-bg' : 'grey-bg';
    ?>
        <!-- Décalage de l'ancre pour chaque zone -->
        <div id="<?php echo htmlspecialchars($zone['id']); ?>" style="position: relative; top: -80px;"></div>
        <section class="zone-section <?php echo $bgClass; ?>">
            <h3><?php echo htmlspecialchars($zone['name']); ?></h3>
            <div class="placeholder-grid <?php echo $zone['images'] ? 'real-grid' : ''; ?>">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <img src="images/entree.jpg" alt="<?php echo htmlspecialchars($zone['name']); ?> - emplacement <?php echo $i + 1; ?>" class="carousel-img" data-group="<?php echo htmlspecialchars($zone['id']); ?>">
                <?php endfor; ?>
            </div>
            <p><?php echo htmlspecialchars($zone['desc']); ?></p>
        </section>
    <?php endforeach; ?>
</main>

<a href="#accueil" class="sejour-top" aria-label="Remonter en haut">&#8963;</a>

<?php include 'Footer.php'; ?>

</body>
</html>