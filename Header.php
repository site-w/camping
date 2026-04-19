<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$navbar_items = [
    ['label' => 'Séjour',      'href' => 'sejour.php'],
    ['label' => 'Tarifs',      'href' => 'tarifs.php'],
    ['label' => 'Services',    'href' => 'service.php'],
    ['label' => 'Destination', 'href' => 'destination.php'],
    ['label' => 'Contact',     'href' => 'contact.php#contact-top'],
];

$is_admin_logged_in = isset($_SESSION['employee_username'], $_SESSION['employee_role'])
    && strtolower((string) $_SESSION['employee_role']) === 'admin';

if ($is_admin_logged_in) {
    $navbar_items[] = ['label' => 'Connexion', 'href' => 'staff-login.php'];
}
?>

<div id="top" aria-hidden="true"></div>

<header class="navbar">
    <div class="navbar-container">

        <a href="index.php" class="navbar-logo" aria-label="Retour a l'accueil">
            <img src="images/logo-blanc.png" alt="Logo Camping Manjastre" class="logo-img logo-transparent">
            <img src="images/logo.png"       alt="Logo Camping Manjastre" class="logo-img logo-solid">
            <img src="images/logo-hover.png" alt="Logo Camping Manjastre" class="logo-img logo-hover">
        </a>

        <nav class="navbar-menu">
            <?php foreach ($navbar_items as $item): ?>
                <a href="<?php echo htmlspecialchars($item['href']); ?>" class="navbar-link">
                    <?php echo htmlspecialchars($item['label']); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="navbar-right">

            <div class="lang-selector">
                <button type="button" class="lang-current" aria-expanded="false" aria-label="Changer de langue">
                    <img src="images/tente-fr.png" alt="Français" class="lang-img">
                    <span class="arrow-down">▼</span>
                </button>
                <ul class="lang-dropdown">
                    <li>
                        <a href="?lang=en">
                            <img src="images/tente-en.png" alt="English" class="lang-img">
                        </a>
                    </li>
                    <li>
                        <a href="?lang=de">
                            <img src="images/tente-nr.png" alt="Deutsch" class="lang-img">
                        </a>
                    </li>
                </ul>
            </div>

            <button class="btn-reserve" onclick="window.location.href='#reservation';">
                <div class="btn-icon-container">
                    <img src="images/calendrier1.png" alt="Calendrier" class="btn-icon icon-default">
                    <img src="images/calendrier2.png" alt="Calendrier Hover" class="btn-icon icon-hover">
                </div>
                <span>RESERVER</span>
            </button>
        </div>

    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var navbar = document.querySelector('.navbar');
    var langSelector = document.querySelector('.lang-selector');
    var langToggle = langSelector ? langSelector.querySelector('.lang-current') : null;

    // Scroll effect uniquement si ce n'est PAS une page admin
    var isAdmin = document.body.className.indexOf('admin-') === 0;
    if (!isAdmin && navbar) {
        function updateNavbarOnScroll() {
            if (window.scrollY > 60) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        }
        updateNavbarOnScroll();
        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
    } else if (navbar) {
        navbar.classList.add('navbar-scrolled');
    }

    if (!langSelector || !langToggle) {
        return;
    }

    function setLangMenuOpen(isOpen) {
        langSelector.classList.toggle('open', isOpen);
        langToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    langToggle.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setLangMenuOpen(!langSelector.classList.contains('open'));
    });

    document.addEventListener('click', function (event) {
        if (!langSelector.contains(event.target)) {
            setLangMenuOpen(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setLangMenuOpen(false);
        }
    });
});
</script>
