<footer id="contact" class="site-footer">
    <a href="index.php#top" class="footer-logo-badge" aria-label="Accueil">
        <img src="images/logo.png" alt="Logo Camping Manjastre" class="footer-logo-img footer-logo-default">
        <img src="images/logo-hover.png" alt="" class="footer-logo-img footer-logo-hover" aria-hidden="true">
    </a>

    <div class="footer-inner">
        <div class="footer-left">
            <div class="footer-contact">
                <a href="contact.php#hero" class="footer-contact-pill"><span class="contact-text">Contact</span></a>
                <address>
                    83230, 150 chemin des Girolles<br>
                    <a href="mailto:campingmanjastre@gmail.com">campingmanjastre@gmail.com</a><br>
                    <a href="tel:+33494710328">+33 (0)4 94 71 03 28</a>
                </address>
            </div>

            <div class="footer-social" aria-label="R&eacute;seaux sociaux">
                <a href="https://www.instagram.com/manjastre_camping?igsh=MXFkdnRlbW04cmw1bQ%3D%3D&utm_source=qr" class="social-icon" aria-label="Instagram">
                    <img src="images/insta.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/insta2.svg" alt="" class="social-icon-img social-icon-hover">
                </a>
                <a href="https://www.tiktok.com/@camping_manjastre" class="social-icon" aria-label="TikTok">
                    <img src="images/tiktok.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/tiktok2.svg" alt="" class="social-icon-img social-icon-hover">
                </a>
                <a href="#" class="social-icon" aria-label="Facebook">
                    <img src="images/facebook.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/facebook2.svg" alt="" class="social-icon-img social-icon-hover">
                </a>
            </div>
        </div>

        <div class="footer-center">
            <a href="#reservation" class="btn-footer-reserve">RESERVER</a>
            <div class="footer-legal-wrap">
                <a href="mentions-legales.php#top" class="footer-legal">Mentions l&eacute;gales</a>
                <p class="footer-copy">&copy; 2026 Camping Manjastre</p>
                <a href="staff-login.php#top" class="footer-staff-link" aria-label="Acces personnel">Acc&egrave;s personnel</a>
            </div>
        </div>

        <div class="footer-links">
            <div class="footer-col">
                <h4>Infos</h4>
                <ul>
                    <li><a href="infos-pratiques.php#hero">Infos pratiques</a></li>
                    <li><a href="le-camping.php#hero">Le camping</a></li>
                    <li><a href="sejour.php#hero">S&eacute;jour</a></li>
                    <li><a href="destination.php#hero">Destination</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Petit Plus</h4>
                <ul>
                    <li><a href="boutique.php#hero">Boutique</a></li>
                    <li><a href="galerie.php#hero">Galerie photo</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var footer = document.querySelector('.site-footer');
    if (!footer) {
        return;
    }

    var internalLinks = footer.querySelectorAll('a[href$="#top"], a[href$="#accueil"], a.footer-logo-badge, a.footer-contact-pill, a.footer-legal, a.footer-staff-link');

    internalLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            var targetUrl = new URL(link.href, window.location.href);
            var isSamePage = targetUrl.pathname === window.location.pathname;

            if (!isSamePage) {
                return;
            }

            var targetHash = targetUrl.hash || '#top';
            var targetElement = document.querySelector(targetHash);

            event.preventDefault();

            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            if (window.history && typeof window.history.replaceState === 'function') {
                window.history.replaceState({}, '', targetUrl.pathname + targetUrl.search + targetHash);
            }
        });
    });

    if ((window.location.hash === '#top' || window.location.hash === '#accueil') && window.scrollY > 4) {
        var initialTarget = document.querySelector(window.location.hash);
        if (initialTarget) {
            initialTarget.scrollIntoView({ behavior: 'auto', block: 'start' });
        } else {
            window.scrollTo(0, 0);
        }
    }
});
</script>
