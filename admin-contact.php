<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

$admin_notice = isset($_GET['admin_notice']) ? trim((string) $_GET['admin_notice']) : '';
$admin_error = '';
$is_admin_logged_in = false;

$contacts_admin = [];
$contact_file = __DIR__ . '/config/contact-messages.json';
if (file_exists($contact_file)) {
    $contacts_admin = json_decode(file_get_contents($contact_file), true) ?: [];
}

// Suppression d'un message
if (isset($_POST['delete_msg']) && is_numeric($_POST['delete_msg'])) {
    $delete_index = (int)$_POST['delete_msg'];
    // Les messages sont affichés à l'envers, donc on inverse l'index
    $delete_index = count($contacts_admin) - 1 - $delete_index;
    if (isset($contacts_admin[$delete_index])) {
        array_splice($contacts_admin, $delete_index, 1);
        file_put_contents($contact_file, json_encode($contacts_admin, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header('Location: admin-contact.php');
        exit;
    }
}

?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Contact - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="admin-boutique.css">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="admin-contact-page-body navbar-scrolled">



<?php include 'Header.php'; ?>

<div style="margin-top:4.5rem;"></div>
<nav class="admin-subnav" aria-label="Navigation administration" style="margin-top:7.5rem;">
    <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
    <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
    <a href="admin-services.php" class="admin-subnav-link">Services</a>
    <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
    <a href="admin-contact.php" class="admin-subnav-link is-active">Contact</a>
    <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
    <a href="staff-login.php" class="admin-subnav-link">Connexion</a>
</nav>

<main class="admin-contact-main">
    <h1>Messages de contact reçus</h1>
    <section class="admin-contact-list">
        <?php if (empty($contacts_admin)): ?>
            <p>Aucun message reçu pour le moment.</p>
        <?php else: ?>
            <ul>
                <?php foreach (array_reverse($contacts_admin) as $i => $msg): ?>
                    <li class="admin-contact-msg">
                        <form method="post" action="" style="float:right;margin-left:1rem;">
                            <input type="hidden" name="delete_msg" value="<?php echo $i; ?>">
                            <button type="submit" class="admin-contact-delete-btn" title="Supprimer ce message" onclick="return confirm('Supprimer ce message ?');">✖</button>
                        </form>
                        <strong><?php echo htmlspecialchars($msg['name']); ?></strong> (<a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a>)<br>
                        <em><?php echo htmlspecialchars($msg['subject']); ?></em><br>
                        <span><?php echo nl2br(htmlspecialchars($msg['message'])); ?></span><br>
                        <small>Reçu le <?php echo htmlspecialchars($msg['date']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

<?php include 'Footer.php'; ?>

</body>
</html>
