<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

$product = null;
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$secondary_images = [];

if ($product_id > 0) {
    try {
        $pdo = getDatabaseConnection();
        $statement = $pdo->prepare('SELECT id, title, accroche, alternatives, category, main_image_path, secondary_images_json, rating, price FROM boutique_products WHERE id = :id AND is_active = 1 LIMIT 1');
        $statement->execute(['id' => $product_id]);
        $found_product = $statement->fetch(PDO::FETCH_ASSOC);

        if (is_array($found_product)) {
            $product = $found_product;
            $decoded_secondary_images = json_decode((string) ($product['secondary_images_json'] ?? '[]'), true);
            if (is_array($decoded_secondary_images)) {
                $secondary_images = array_values(array_filter($decoded_secondary_images, static function ($image_path): bool {
                    return is_string($image_path) && trim($image_path) !== '';
                }));
            }
        }
    } catch (Throwable $exception) {
        $product = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail produit - Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="boutique-detail.css">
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
<body class="boutique-detail-body">

<!-- Panier sticky -->
<button class="cart-btn" id="cartBtn" aria-label="Voir le panier" onclick="window.location.href='panier.php'; return false;">
    <svg viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.16 15h9.45c.75 0 1.41-.41 1.75-1.03l3.24-6.16a1 1 0 0 0-.89-1.45H6.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 18.37 5.48 20 7 20h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.24-6.16a1 1 0 0 0-.89-1.45H6.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 18.37 5.48 20 7 20h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63z"></path></svg>
    <span class="cart-count" id="cartCount">0</span>
</button>
<div class="cart-dropdown" id="cartDropdown">
    <div class="cart-dropdown-title">Votre panier</div>
    <div class="cart-dropdown-empty">Le panier est vide.</div>
</div>

<?php include 'Header.php'; ?>

<main class="boutique-detail-page">
    <a class="boutique-back-link" href="boutique.php">Retour boutique</a>

    <?php if (!$product): ?>
        <section class="boutique-detail-empty" aria-live="polite">
            Produit introuvable ou indisponible pour le moment.
        </section>
    <?php else: ?>
        <?php
        $rating_value = max(0, min(5, (float) ($product['rating'] ?? 0)));
        $rating_stars = str_repeat('★', (int) round($rating_value));
        $accroche = isset($product['accroche']) ? $product['accroche'] : '';
        $alternatives = isset($product['alternatives']) ? $product['alternatives'] : '';
        $price = isset($product['price']) ? $product['price'] : '';
        ?>
        <article class="boutique-detail-card" aria-labelledby="boutiqueDetailTitle">
            <div>
                <img
                    id="boutiqueMainImage"
                    class="boutique-detail-main-image"
                    src="<?php echo htmlspecialchars((string) $product['main_image_path']); ?>"
                    alt="<?php echo htmlspecialchars((string) $product['title']); ?>"
                >
                <?php if (count($secondary_images) > 0): ?>
                    <div class="boutique-detail-gallery" aria-label="Galerie images secondaires">
                        <?php foreach ($secondary_images as $index => $image_path): ?>
                            <img
                                class="boutique-detail-thumb<?php echo $index === 0 ? ' is-active' : ''; ?>"
                                src="<?php echo htmlspecialchars((string) $image_path); ?>"
                                alt="Vue secondaire du produit"
                                data-image-path="<?php echo htmlspecialchars((string) $image_path); ?>"
                            >
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="boutique-detail-info">
                <h1 id="boutiqueDetailTitle"><?php echo htmlspecialchars((string) $product['title']); ?></h1>
                <?php if ($accroche): ?>
                    <div class="boutique-detail-accroche"><?php echo htmlspecialchars($accroche); ?></div>
                <?php endif; ?>
                <div class="boutique-detail-meta">
                    <p class="boutique-detail-category"><?php echo htmlspecialchars((string) $product['category']); ?></p>
                    <p class="boutique-detail-rating">
                        <?php echo $rating_stars !== '' ? $rating_stars : '☆'; ?>
                        <span class="boutique-detail-rating-value"><?php echo number_format($rating_value, 1, ',', ''); ?>/5</span>
                        <a href="#boutique-avis" class="boutique-detail-avis-link">Laisser un avis</a>
                    </p>
                </div>

                <div class="boutique-detail-price">
                    <?php echo number_format((float)$price, 2, ',', ''); ?> €
                </div>

                <?php if ($alternatives): ?>
                    <div class="boutique-detail-alternatives">
                        <span>Autres variantes :</span>
                        <?php foreach (explode(',', $alternatives) as $alt): ?>
                            <span class="boutique-detail-alternative-chip"><?php echo htmlspecialchars(trim($alt)); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="boutique-detail-cart-form" id="addToCartForm" onsubmit="return false;">
                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                    <div class="boutique-detail-qty-wrap">
                        <button type="button" class="qty-btn" id="qty-minus">-</button>
                        <input type="number" name="quantity" id="qty-input" value="1" min="1" max="99" readonly>
                        <button type="button" class="qty-btn" id="qty-plus">+</button>
                    </div>
                    <button type="button" class="boutique-detail-cart-btn" id="addToCartBtn">Ajouter au panier</button>
                </form>
                <div class="boutique-detail-livraison">Livraison offerte</div>
            </div>
        </article>
        <section id="boutique-avis" class="boutique-detail-avis-section">
            <!-- Ici, tu pourras intégrer le module d'avis -->
        </section>
    <?php endif; ?>

</main>

<script>

// Panier JS minimal (stockage local, pas de PHP)
const cartCount = document.getElementById('cartCount');
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    cartCount.textContent = cart.length;
    const cartDropdown = document.getElementById('cartDropdown');
    if (cartDropdown) {
        cartDropdown.querySelector('.cart-dropdown-empty').style.display = cart.length === 0 ? '' : 'none';
    }
}
updateCartCount();

// Ajout au panier : redirige vers panier.php après ajout
function addToCart(product) {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    // Vérifie si déjà présent (id unique)
    let found = cart.find(item => item.id === product.id);
    if (found) {
        found.qty = (found.qty || 1) + (product.qty || 1);
    } else {
        cart.push(product);
    }
    localStorage.setItem('boutique_cart', JSON.stringify(cart));
    updateCartCount();
    window.location.href = 'panier.php';
}

// Ajout au panier depuis la fiche produit
document.addEventListener('DOMContentLoaded', function () {
    const addBtn = document.getElementById('addToCartBtn');
    if (addBtn) {
        addBtn.addEventListener('click', function () {
            const qty = parseInt(document.getElementById('qty-input').value, 10) || 1;
            addToCart({
                id: <?php echo (int)$product['id']; ?>,
                title: <?php echo json_encode((string)$product['title']); ?>,
                price: <?php echo json_encode((float)$product['price']); ?>,
                img: <?php echo json_encode((string)$product['main_image_path']); ?>,
                qty: qty
            });
        });
    }
});
</script>

<?php include 'Footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Galerie
    const mainImage = document.getElementById('boutiqueMainImage');
    const thumbs = document.querySelectorAll('.boutique-detail-thumb');
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const imagePath = thumb.getAttribute('data-image-path');
            if (!imagePath || !mainImage) return;
            mainImage.src = imagePath;
            thumbs.forEach((item) => item.classList.remove('is-active'));
            thumb.classList.add('is-active');
        });
    });
    // Quantité
    const qtyInput = document.getElementById('qty-input');
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');
    if (qtyInput && qtyMinus && qtyPlus) {
        qtyMinus.addEventListener('click', function () {
            let val = parseInt(qtyInput.value, 10);
            if (val > 1) qtyInput.value = val - 1;
        });
        qtyPlus.addEventListener('click', function () {
            let val = parseInt(qtyInput.value, 10);
            if (val < 99) qtyInput.value = val + 1;
        });
    }
});
</script>

</body>
</html>
