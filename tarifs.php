<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="tarifs.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="tarifs-page-body">

<?php include 'Header.php'; ?>

<main class="tarifs-page" id="accueil">
    <section class="tarifs-hero" aria-label="Préparez votre séjour">
        <div class="tarifs-hero-banner">
            <img src="images/bureau.png" alt="Accueil du camping" class="tarifs-hero-bg">
            <div class="tarifs-hero-overlay"></div>
            <div class="tarifs-hero-text">
                <h1>Préparez votre séjour<br>en toute simplicité...</h1>
            </div>
        </div>

        <div class="tarifs-hero-card-wrap">
            <div class="tarifs-hero-thumb">
                <img src="images/bureau.png" alt="Bureau d'accueil du camping">
            </div>
            <div class="tarifs-hero-card">
                <p><strong>Accueil</strong><br>Journalier toute l'année</p>
                <p><strong>Emplacements</strong><br>Caractéristiques (6 pers maxi)</p>
            </div>
        </div>
    </section>

    <section class="tarifs-intro">
        <h2 class="tarifs-title">Tarifs</h2>
        <div class="tarifs-category-grid">
            <a href="#tarifs-chalets" class="tarifs-category-card tarifs-category-chalets">
                <img src="images/chalet-ia.png" alt="Tarifs chalets">
                <span>Chalets</span>
            </a>
            <a href="#tarifs-emplacements" class="tarifs-category-card tarifs-category-emplacements">
                <img src="images/tente-ia.png" alt="Tarifs emplacements">
                <span>Emplacements</span>
            </a>
            <a href="#tarifs-supplements" class="tarifs-category-card tarifs-category-supplements">
                <img src="images/chien.png" alt="Tarifs suppléments">
                <span>Suppléments</span>
            </a>
        </div>
    </section>

    <section id="tarifs-chalets" class="tarifs-period-filter tarifs-period-filter-blue" aria-label="Choisir une période chalets">
        <button type="button" class="tarifs-period-btn is-active" data-period="p1">01/01 au<br>30/04</button>
        <button type="button" class="tarifs-period-btn" data-period="p2">01/05 au<br>31/05</button>
        <button type="button" class="tarifs-period-btn" data-period="p3">01/06 au<br>26/06</button>
        <button type="button" class="tarifs-period-btn" data-period="p4">27/06 au<br>10/07</button>
        <button type="button" class="tarifs-period-btn" data-period="p5">11/07 au<br>14/08</button>
        <button type="button" class="tarifs-period-btn" data-period="p6">15/08 au<br>28/08</button>
        <button type="button" class="tarifs-period-btn" data-period="p7">29/08 au<br>30/09</button>
        <button type="button" class="tarifs-period-btn" data-period="p8">01/10 au<br>31/12</button>
    </section>

    <section class="pricing-section pricing-image-section">
        <img src="images/tarifs-c1.png" alt="Tarifs chalets" class="pricing-image">
    </section>

    <section id="tarifs-emplacements" class="tarifs-period-filter tarifs-period-filter-orange" aria-label="Choisir une période emplacements">
        <button type="button" class="tarifs-period-btn is-active" data-period="p1">01/01 au<br>30/04</button>
        <button type="button" class="tarifs-period-btn" data-period="p2">01/05 au<br>31/05</button>
        <button type="button" class="tarifs-period-btn" data-period="p3">01/06 au<br>30/06</button>
        <button type="button" class="tarifs-period-btn" data-period="p4">01/07 au<br>28/08</button>
        <button type="button" class="tarifs-period-btn" data-period="p5">29/08 au<br>30/09</button>
        <button type="button" class="tarifs-period-btn" data-period="p6">01/10 au<br>31/12</button>
    </section>

    <section class="pricing-section pricing-image-section">
        <img src="images/tarifs-e1.png" alt="Tarifs emplacements" class="pricing-image">
    </section>

    <section id="tarifs-supplements" class="tarifs-period-filter tarifs-period-filter-green" aria-label="Choisir une période suppléments">
        <button type="button" class="tarifs-period-btn is-active" data-period="p1">01/01 au<br>30/04</button>
        <button type="button" class="tarifs-period-btn" data-period="p2">01/05 au<br>31/05</button>
        <button type="button" class="tarifs-period-btn" data-period="p3">01/06 au<br>30/06</button>
        <button type="button" class="tarifs-period-btn" data-period="p4">01/07 au<br>28/08</button>
        <button type="button" class="tarifs-period-btn" data-period="p5">29/08 au<br>30/09</button>
        <button type="button" class="tarifs-period-btn" data-period="p6">01/10 au<br>31/12</button>
    </section>

    <section class="pricing-section pricing-image-section">
        <img src="images/tarifs-s.png" alt="Tarifs suppléments" class="pricing-image">
    </section>
</main>

<a href="#accueil" class="tarifs-top" aria-label="Remonter en haut">&#8963;</a>

<?php include 'Footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var periodFilters = document.querySelectorAll('.tarifs-period-filter');

    periodFilters.forEach(function (filter) {
        var periodButtons = filter.querySelectorAll('.tarifs-period-btn');

        periodButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                periodButtons.forEach(function (btn) { btn.classList.remove('is-active'); });
                button.classList.add('is-active');
            });
        });
    });

    // Changement d'image pour les tarifs chalets
    var chaletsSection = document.querySelector('#tarifs-chalets');
    if (chaletsSection) {
        var chaletsBtns = chaletsSection.querySelectorAll('.tarifs-period-btn');
        // Trouver la section image correspondante (juste après la section filtres chalets)
        var chaletsImgSection = chaletsSection.nextElementSibling;
        if (chaletsImgSection && chaletsImgSection.querySelector('img.pricing-image')) {
            var chaletsImg = chaletsImgSection.querySelector('img.pricing-image');
            chaletsBtns.forEach(function (btn, idx) {
                btn.addEventListener('click', function () {
                    chaletsImg.src = 'images/tarifs-c' + (idx + 1) + '.png';
                });
            });
        }
    }

    // Changement d'image pour les tarifs emplacements
    var emplacementsSection = document.querySelector('#tarifs-emplacements');
    if (emplacementsSection) {
        var emplacementBtns = emplacementsSection.querySelectorAll('.tarifs-period-btn');
        // Trouver la section image correspondante (juste après la section filtres emplacements)
        var emplacementImgSection = emplacementsSection.nextElementSibling;
        if (emplacementImgSection && emplacementImgSection.querySelector('img.pricing-image')) {
            var emplacementImg = emplacementImgSection.querySelector('img.pricing-image');
            emplacementBtns.forEach(function (btn, idx) {
                btn.addEventListener('click', function () {
                    emplacementImg.src = 'images/tarifs-e' + (idx + 1) + '.png';
                });
            });
        }
    }
    // Changement d'image pour les tarifs suppléments
    var supplementsSection = document.querySelector('#tarifs-supplements');
    if (supplementsSection) {
        var supplementsBtns = supplementsSection.querySelectorAll('.tarifs-period-btn');
        // Trouver la section image correspondante (juste après la section filtres suppléments)
        var supplementsImgSection = supplementsSection.nextElementSibling;
        if (supplementsImgSection && supplementsImgSection.querySelector('img.pricing-image')) {
            var supplementsImg = supplementsImgSection.querySelector('img.pricing-image');
            // Afficher la première image par défaut
            supplementsImg.src = 'images/tarifs-s1.png';
            supplementsBtns.forEach(function (btn, idx) {
                btn.addEventListener('click', function () {
                    supplementsImg.src = 'images/tarifs-s' + (idx + 1) + '.png';
                });
            });
        }
    }
});
</script>

</body>
</html>