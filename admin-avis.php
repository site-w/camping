<?php
session_start();
// Charger les avis depuis un fichier JSON ou la base de données
$avis = [];
if (file_exists('config/avis.json')) {
    $avis = json_decode(file_get_contents('config/avis.json'), true);
}
// Suppression d'un avis
if (isset($_POST['delete_avis']) && is_numeric($_POST['delete_avis'])) {
    $delete_index = (int)$_POST['delete_avis'];
    if (isset($avis[$delete_index])) {
        array_splice($avis, $delete_index, 1);
        file_put_contents('config/avis.json', json_encode($avis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header('Location: admin-avis.php');
        exit;
    }
}
// Vérifier si l'utilisateur est connecté comme admin
if (!isset($_SESSION['employee_username']) || !isset($_SESSION['employee_role']) || strtolower($_SESSION['employee_role']) !== 'admin') {
    header('Location: staff-login.php');
    exit();
}

// Charger les sources de connaissance
$sources = [];
if (file_exists('config/avis-sources.json')) {
    $sources = json_decode(file_get_contents('config/avis-sources.json'), true);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Avis</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-boutique.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="admin-boutique-body admin-avis-page">
<?php include 'Header.php'; ?>

<nav class="admin-subnav" aria-label="Navigation administration" style="margin-top:7.5rem;">
    <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
    <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
    <a href="admin-services.php" class="admin-subnav-link">Services</a>
    <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
    <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
    <a href="admin-avis.php" class="admin-subnav-link is-active">Avis</a>
    <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
</nav>
<main class="admin-avis-main">
    <h1>Gestion des avis</h1>
    <section class="admin-avis-list">
        <h2>Liste des avis clients</h2>
        <table class="admin-avis-table">
            <thead>
                <tr>
                    <th>Pseudo</th>
                    <th>Note</th>
                    <th>Avis</th>
                    <th>Email</th>
                    <th>Source</th>
                    <th>Date</th>
                       <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                    <?php if (!empty($avis)) : foreach ($avis as $i => $a) : ?>
                <tr>
                    <td><?= htmlspecialchars($a['pseudo']) ?></td>
                    <td><?= intval($a['note']) ?> / 5</td>
                    <td><?= nl2br(htmlspecialchars($a['review'])) ?></td>
                    <td><?= htmlspecialchars($a['email']) ?></td>
                    <td><?= htmlspecialchars($a['source']) ?></td>
                    <td><?= htmlspecialchars($a['date'] ?? '') ?></td>
                        <td>
                            <form method="post" action="" onsubmit="return confirm('Supprimer cet avis ?');" style="display:inline;">
                                <input type="hidden" name="delete_avis" value="<?= $i ?>">
                                <button type="submit" style="background:#e18964;color:#fff;border:none;border-radius:6px;padding:0.3rem 0.7rem;cursor:pointer;">✖</button>
                            </form>
                        </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6">Aucun avis pour le moment.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>
<?php include 'Footer.php'; ?>
</body>
</html>
