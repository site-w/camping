<?php
session_start();
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre panier - Boutique Camping Manjastre</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="boutique.css">
    <link rel="stylesheet" href="footer.css">
    <style>
        .cart-page { max-width: 900px; margin: 0 auto; padding: 7rem 1rem 2.5rem; background: #fff; }
        .cart-title { text-align: center; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; font-weight: 800; color: #e18964; margin-bottom: 2.2rem; }
        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 2.2rem; }
        .cart-table th, .cart-table td { border: 1px solid #e18964; padding: 0.8rem 1rem; text-align: left; }
        .cart-table th { background: #f7fbfe; color: #b35f30; font-weight: 700; }
        .cart-table td { background: #fff; }
        .cart-total-row td { font-weight: 700; font-size: 1.15rem; color: #e18964; }
        .cart-empty { color: #888; font-size: 1.15rem; text-align: center; margin: 2.5rem 0; }
        .cart-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        @media (max-width: 700px) {
            .cart-page { padding-top: 5.5rem; }
            .cart-table th, .cart-table td { font-size: 0.98rem; padding: 0.5rem 0.5rem; }
            .cart-img { width: 40px; height: 40px; }
        }
    </style>
</head>
<body>
<?php include 'Header.php'; ?>
<main class="cart-page">
    <h1 class="cart-title">Votre panier</h1>
    <div id="cartContent"></div>
</main>
<?php include 'Footer.php'; ?>
<script>
function renderCartPage() {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    if (!cart.length) {
        document.getElementById('cartContent').innerHTML = '<div class="cart-empty">Votre panier est vide.</div>';
        return;
    }
    let total = 0;
    let html = '<table class="cart-table"><thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead><tbody>';
    cart.forEach((item, idx) => {
        let price = parseFloat(item.price || 0);
        let subtotal = price * (item.qty || 1);
        total += subtotal;
        html += `<tr>
            <td><img src="${item.img}" class="cart-img" alt=""> ${item.title}</td>
            <td>${price.toFixed(2)} €</td>
            <td>
                <button class="cart-qty-btn" onclick="updateQty(${idx}, -1)">-</button>
                <input type="number" min="1" max="99" value="${item.qty || 1}" onchange="setQty(${idx}, this.value)" style="width:38px;text-align:center;">
                <button class="cart-qty-btn" onclick="updateQty(${idx}, 1)">+</button>
            </td>
            <td>${subtotal.toFixed(2)} €</td>
            <td><button class="cart-remove-btn" onclick="removeFromCart(${idx})" title="Supprimer">🗑️</button></td>
        </tr>`;
    });
    html += `</tbody><tfoot><tr class="cart-total-row"><td colspan="4">Total</td><td>${total.toFixed(2)} €</td></tr></tfoot></table>`;
    document.getElementById('cartContent').innerHTML = html;
}

function updateQty(idx, delta) {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    if (!cart[idx]) return;
    cart[idx].qty = Math.max(1, Math.min(99, (cart[idx].qty || 1) + delta));
    localStorage.setItem('boutique_cart', JSON.stringify(cart));
    renderCartPage();
}
function setQty(idx, val) {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    if (!cart[idx]) return;
    let qty = parseInt(val, 10);
    if (isNaN(qty) || qty < 1) qty = 1;
    if (qty > 99) qty = 99;
    cart[idx].qty = qty;
    localStorage.setItem('boutique_cart', JSON.stringify(cart));
    renderCartPage();
}
function removeFromCart(idx) {
    let cart = JSON.parse(localStorage.getItem('boutique_cart') || '[]');
    cart.splice(idx, 1);
    localStorage.setItem('boutique_cart', JSON.stringify(cart));
    renderCartPage();
}
renderCartPage();
</script>
</body>
</html>
