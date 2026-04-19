<?php
session_start();

require_once __DIR__ . '/config/database.php';

$products = [];
$all_categories = ['Vetements', 'Goodies', 'Produits locaux'];
$selected_category = isset($_GET['categorie']) ? trim((string) $_GET['categorie']) : 'all';

try {
    $pdo = getDatabaseConnection();


    // Ajout du champ price
    $statement = $pdo->query('SELECT id, title, category, main_image_path, rating, price FROM boutique_products WHERE is_active = 1 ORDER BY category ASC, display_order ASC, id ASC');
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $db_category = isset($product['category']) ? (string) $product['category'] : '';
        if ($db_category !== '' && !in_array($db_category, $all_categories, true)) {
            $all_categories[] = $db_category;
        }
    }
} catch (Throwable $exception) {
    // Keep boutique page accessible even if DB is unavailable.
}

if ($selected_category !== 'all' && !in_array($selected_category, $all_categories, true)) {
    $selected_category = 'all';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="boutique.css">
    <link rel="stylesheet" href="footer.css">
</head>

<style>
.cart-btn {
    position: fixed;
    top: 1.2rem;
    right: 1.2rem;
    z-index: 1200;
    background: #fff;
    border: 2px solid #e18964;
    border-radius: 50%;
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 18px rgba(30,40,60,0.10);
    cursor: pointer;
    transition: box-shadow 0.2s;
}
.cart-btn:hover { box-shadow: 0 8px 32px rgba(30,40,60,0.18); }
.cart-btn svg { width: 28px; height: 28px; fill: #e18964; }
.cart-count {
    position: absolute;
    top: 6px;
    right: 6px;
    background: #e18964;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(30,40,60,0.12);
}
.cart-dropdown {
    display: none;
    position: fixed;
    top: 4.5rem;
    right: 1.2rem;
    width: 320px;
    background: #fff;
    border: 2px solid #e18964;
    border-radius: 14px;
    box-shadow: 0 8px 32px rgba(30,40,60,0.18);
    z-index: 1300;
    padding: 1.2rem 1.2rem 1rem 1.2rem;
}
.cart-dropdown.active { display: block; }
.cart-dropdown-title { font-family: 'Montserrat',sans-serif; font-weight:700; color:#e18964; font-size:1.2rem; margin-bottom:0.7rem; }
.cart-dropdown-empty { color:#888; font-size:1.05rem; text-align:center; margin:1.2rem 0; }
</style>
<body class="boutique-page-body">

<!-- Panier sticky -->
<button class="cart-btn" id="cartBtn" aria-label="Voir le panier">
    <svg viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.16 15h9.45c.75 0 1.41-.41 1.75-1.03l3.24-6.16a1 1 0 0 0-.89-1.45H6.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 18.37 5.48 20 7 20h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.24-6.16a1 1 0 0 0-.89-1.45H6.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 18.37 5.48 20 7 20h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63z"></path></svg>
    <span class="cart-count" id="cartCount">0</span>
</button>
<div class="cart-dropdown" id="cartDropdown">
    <div class="cart-dropdown-title">Votre panier</div>
    <div class="cart-dropdown-empty">Le panier est vide.</div>
</div>

<?php include 'Header.php'; ?>

<main class="boutique-page" id="accueil">
    <section class="boutique-hero" aria-label="Boutique du camping">
        <div class="boutique-carousel-container">
            <div class="boutique-carousel" role="region" aria-label="Carrousel principal boutique" aria-live="polite">
                <div class="boutique-carousel-slide" style="background-image: url('images/entree.jpg');">
                    <div class="boutique-carousel-overlay"></div>
                    <div class="boutique-carousel-content">
                        <h1>Bienvenue à la<br>Boutique</h1>
                    </div>
                </div>
                <div class="boutique-carousel-slide" style="background-image: url('images/entree.jpg');">
                    <div class="boutique-carousel-overlay"></div>
                    <div class="boutique-carousel-content">
                        <h1>Découvrez nos<br>Articles</h1>
                    </div>
                </div>
                <div class="boutique-carousel-slide" style="background-image: url('images/entree.jpg');">
                    <div class="boutique-carousel-overlay"></div>
                    <div class="boutique-carousel-content">
                        <h1>Souvenirs &<br>Cadeaux</h1>
                    </div>
                </div>
            </div>

            <div class="boutique-carousel-indicators">
                <button class="boutique-indicator active" data-slide="0" aria-label="Aller au slide 1" aria-pressed="true"></button>
                <button class="boutique-indicator" data-slide="1" aria-label="Aller au slide 2" aria-pressed="false"></button>
                <button class="boutique-indicator" data-slide="2" aria-label="Aller au slide 3" aria-pressed="false"></button>
            </div>
        </div>
    </section>

    <section class="boutique-products" aria-labelledby="boutiqueProductsTitle">

        <nav class="boutique-product-filters" aria-label="Filtre des produits">
            <a href="boutique.php?categorie=all" data-category="all" class="boutique-filter-chip<?php echo $selected_category === 'all' ? ' is-active' : ''; ?>">Tous les produits</a>
            <?php foreach ($all_categories as $category): ?>
                <a href="boutique.php?categorie=<?php echo rawurlencode($category); ?>" data-category="<?php echo htmlspecialchars($category); ?>" class="boutique-filter-chip<?php echo $selected_category === $category ? ' is-active' : ''; ?>"><?php echo htmlspecialchars($category); ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="boutique-product-grid">
            <?php if (count($products) === 0): ?>
                <article class="boutique-empty-state" aria-live="polite">
                    Aucun produit dans cette categorie pour le moment.
                </article>
            <?php else: ?>
                <article class="boutique-empty-state boutique-empty-state-filtered" aria-live="polite" hidden>
                    Aucun produit dans cette categorie pour le moment.
                </article>
                <?php foreach ($products as $product): ?>
                    <?php
                    $rating_value = max(0, min(5, (float) ($product['rating'] ?? 0)));
                    $rating_stars = str_repeat('★', (int) round($rating_value));
                    $price = isset($product['price']) ? (float)$product['price'] : 0;
                    $euros = floor($price);
                    $cents = sprintf('%02d', round(($price - $euros) * 100));
                    ?>
                    <a class="boutique-product-card<?php echo ($selected_category !== 'all' && (string) $product['category'] !== $selected_category) ? ' is-hidden' : ''; ?>" data-category="<?php echo htmlspecialchars((string) $product['category']); ?>" href="boutique-detail.php?id=<?php echo (int) $product['id']; ?>" aria-label="Voir le detail du produit <?php echo htmlspecialchars((string) $product['title']); ?>">
                        <div class="boutique-product-image-wrap">
                            <img src="<?php echo htmlspecialchars((string) $product['main_image_path']); ?>" alt="<?php echo htmlspecialchars((string) $product['title']); ?>">
                        </div>
                        <div class="boutique-product-content boutique-product-content-new">
                            <p class="boutique-product-category-new">Produit local</p>
                            <div class="boutique-product-row">
                                <div class="boutique-product-info">
                                    <span class="boutique-product-title-new"><?php echo htmlspecialchars((string) $product['title']); ?></span>
                                    <span class="boutique-product-price">
                                        <span class="boutique-product-euro"><?php echo $euros; ?>€</span><span class="boutique-product-cents"><?php echo $cents; ?></span>
                                    </span>
                                </div>
                                <div class="boutique-product-rating-new" aria-label="Note <?php echo number_format($rating_value, 1, '.', ''); ?> sur 5">
                                    <span class="boutique-product-star">★</span>
                                    <span class="boutique-product-rating-value"><?php echo number_format($rating_value, 1, ',', ''); ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

</main>

<script>
// Panier JS minimal (stockage local, pas de PHP)
const cartBtn = document.getElementById('cartBtn');
const cartDropdown = document.getElementById('cartDropdown');
const cartCount = document.getElementById('cartCount');

cartBtn.addEventListener('click', function(e) {
    cartDropdown.classList.toggle('active');
});
document.addEventListener('click', function(e) {
    if (!cartBtn.contains(e.target) && !cartDropdown.contains(e.target)) {
        cartDropdown.classList.remove('active');
    }
});
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    cartCount.textContent = cart.length;
    cartDropdown.querySelector('.cart-dropdown-empty').style.display = cart.length === 0 ? '' : 'none';
}
updateCartCount();
</script>

<?php include 'Footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('.boutique-carousel');
    const slides = document.querySelectorAll('.boutique-carousel-slide');
    const indicators = document.querySelectorAll('.boutique-indicator');
    let currentSlide = 0;
    let autoPlayInterval;

    const goToSlide = (index) => {
        currentSlide = index % slides.length;
        const offset = -currentSlide * 100;
        carousel.style.transform = `translateX(${offset}%)`;

        indicators.forEach((indicator, idx) => {
            if (idx === currentSlide) {
                indicator.classList.add('active');
                indicator.setAttribute('aria-pressed', 'true');
            } else {
                indicator.classList.remove('active');
                indicator.setAttribute('aria-pressed', 'false');
            }
        });
    };

    const nextSlide = () => {
        goToSlide(currentSlide + 1);
    };

    const startAutoPlay = () => {
        autoPlayInterval = setInterval(nextSlide, 5000);
    };

    const stopAutoPlay = () => {
        clearInterval(autoPlayInterval);
    };

    const filterChips = document.querySelectorAll('.boutique-filter-chip[data-category]');
    const productCards = document.querySelectorAll('.boutique-product-card[data-category]');
    const filteredEmptyState = document.querySelector('.boutique-empty-state-filtered');

    const applyFilter = (category) => {
        let visibleCount = 0;

        productCards.forEach((card) => {
            const cardCategory = card.getAttribute('data-category') || '';
            const showCard = category === 'all' || cardCategory === category;

            card.classList.toggle('is-hidden', !showCard);
            if (showCard) {
                visibleCount += 1;
            }
        });

        if (filteredEmptyState) {
            filteredEmptyState.hidden = visibleCount > 0;
        }

        filterChips.forEach((chip) => {
            const chipCategory = chip.getAttribute('data-category') || 'all';
            chip.classList.toggle('is-active', chipCategory === category);
        });
    };

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', () => {
            stopAutoPlay();
            goToSlide(parseInt(indicator.dataset.slide, 10));
            startAutoPlay();
        });
    });

    filterChips.forEach((chip) => {
        chip.addEventListener('click', (event) => {
            event.preventDefault();

            const category = chip.getAttribute('data-category') || 'all';
            applyFilter(category);

            const nextUrl = new URL(window.location.href);
            nextUrl.searchParams.set('categorie', category);
            window.history.replaceState({}, '', nextUrl.toString());
        });
    });

    applyFilter('<?php echo addslashes($selected_category); ?>');

    carousel.addEventListener('mouseenter', stopAutoPlay);
    carousel.addEventListener('mouseleave', startAutoPlay);

    startAutoPlay();
});
</script>

</body>
</html>
