<?php
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infos pratiques - Camping Manjastre</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="footer.css">
    <style>
        .infos-page { max-width: 1100px; margin: 0 auto; padding: 7rem 1rem 2.5rem; background: #fff; }
        .infos-title { text-align: center; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; font-weight: 800; color: #e18964; margin-bottom: 2.2rem; }
        .infos-section { margin-bottom: 2.5rem; }
        .infos-section h2 { color: #b35f30; font-family: 'Montserrat', sans-serif; font-size: 1.4rem; margin-bottom: 0.7rem; }
        .infos-list { list-style: none; padding: 0; margin: 0; }
        .infos-list li { margin-bottom: 0.5rem; font-size: 1.08rem; color: #1f2a30; }
        .infos-table { width: 100%; border-collapse: collapse; margin-top: 1.2rem; }
        .infos-table th, .infos-table td { border: 1px solid #e18964; padding: 0.7rem 1rem; text-align: left; }
        .infos-table th { background: #f7fbfe; color: #b35f30; font-weight: 700; }
        .infos-table td { background: #fff; }
        @media (max-width: 700px) {
            .infos-page { padding-top: 5.5rem; }
            .infos-table th, .infos-table td { font-size: 0.98rem; padding: 0.5rem 0.5rem; }
        }
    </style>
</head>
<body>
<?php include 'Header.php'; ?>
<main class="infos-page">
    <h1 class="infos-title">Infos pratiques</h1>

    <section class="infos-section">
        <h2>Horaires d'ouverture</h2>
        <ul class="infos-list">
            <li>Accueil : 8h00 - 20h00 (tous les jours)</li>
            <li>Bar/Snack : 8h00 - 23h00 (haute saison)</li>
            <li>Piscine : 9h00 - 19h30</li>
            <li>Arrivées : à partir de 14h00</li>
            <li>Départs : avant 12h00</li>
        </ul>
    </section>

    <section class="infos-section">
        <h2>Accès & coordonnées</h2>
        <ul class="infos-list">
            <li>Adresse : 150 chemin des Girolles, 83230 Bormes-les-Mimosas</li>
            <li>Téléphone : 04 94 71 03 28</li>
            <li>Email : campingmanjastre@gmail.com</li>
            <li>GPS : 43.1687, 6.3542</li>
        </ul>
    </section>

    <section class="infos-section">
        <h2>Services sur place</h2>
        <ul class="infos-list">
            <li>Wi-Fi gratuit à l'accueil</li>
            <li>Épicerie de dépannage</li>
            <li>Location de réfrigérateur</li>
            <li>Barbecue collectif</li>
            <li>Animaux acceptés (tenus en laisse)</li>
        </ul>
    </section>

    <section class="infos-section">
        <h2>Tableau des tarifs principaux</h2>
        <table class="infos-table">
            <tr><th>Prestation</th><th>Basse saison</th><th>Haute saison</th></tr>
            <tr><td>Emplacement tente/van</td><td>18 €</td><td>28 €</td></tr>
            <tr><td>Adulte supplémentaire</td><td>4 €</td><td>6 €</td></tr>
            <tr><td>Enfant (moins de 10 ans)</td><td>2 €</td><td>3 €</td></tr>
            <tr><td>Électricité</td><td>4 €</td><td>4 €</td></tr>
            <tr><td>Animal</td><td>2 €</td><td>2 €</td></tr>
        </table>
    </section>

    <section class="infos-section">
        <h2>À savoir</h2>
        <ul class="infos-list">
            <li>Les mineurs doivent être accompagnés d'un adulte responsable.</li>
            <li>Le port du bracelet est obligatoire dans l'enceinte du camping.</li>
            <li>Les barbecues électriques et à gaz sont autorisés (charbon interdit).</li>
            <li>Respect du calme après 23h00.</li>
        </ul>
    </section>
</main>
<?php include 'Footer.php'; ?>
</body>
</html>
