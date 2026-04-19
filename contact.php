<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body id="contact-top" class="contact-page-body">

<?php include 'Header.php'; ?>

<main class="contact-page-main">
    <section class="contact-hero-section" aria-labelledby="contact-page-title">
        <div class="contact-title-band">
            <h1 id="contact-page-title">Envoyez nous un message</h1>
        </div>
        <div class="contact-hero-media" aria-hidden="true"></div>

        <div class="contact-hero-form-wrap">
            <div class="contact-form-card">
                <h2>Formulaire Contact</h2>
                <?php
                // Traitement du formulaire de contact
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = trim($_POST['name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $subject = trim($_POST['subject'] ?? '');
                    $message = trim($_POST['message'] ?? '');
                    $date = date('d/m/Y H:i');
                    if ($name === '' || $email === '' || $subject === '' || $message === '') {
                        $error = 'Merci de remplir tous les champs.';
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $error = 'Merci de saisir une adresse mail valide.';
                    } else {
                        $contact_file = __DIR__ . '/config/contact-messages.json';
                        $messages = file_exists($contact_file) ? json_decode(file_get_contents($contact_file), true) : [];
                        $messages[] = [
                            'name' => $name,
                            'email' => $email,
                            'subject' => $subject,
                            'message' => $message,
                            'date' => $date
                        ];
                        file_put_contents($contact_file, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                        // Envoi de l'email à l'admin
                        $to = 'estellebonneau@laposte.net';
                        $mail_subject = 'Nouveau message de contact : ' . $subject;
                        $mail_headers = "From: " . $email . "\r\n";
                        $mail_headers .= "Reply-To: " . $email . "\r\n";
                        $mail_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                        $mail_body = "Vous avez reçu un nouveau message depuis le formulaire de contact du site :\n\n";
                        $mail_body .= "Nom: $name\n";
                        $mail_body .= "Email: $email\n";
                        $mail_body .= "Objet: $subject\n";
                        $mail_body .= "Message:\n$message\n\n";
                        $mail_body .= "Reçu le $date";
                        @mail($to, $mail_subject, $mail_body, $mail_headers);

                        // Envoi d'un mail de confirmation à l'expéditeur
                        $confirm_subject = 'Confirmation de réception de votre message - Camping Manjastre';
                        $confirm_headers = "From: estellebonneau@laposte.net\r\n";
                        $confirm_headers .= "Reply-To: estellebonneau@laposte.net\r\n";
                        $confirm_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                        $confirm_body = "Bonjour $name,\n\n";
                        $confirm_body .= "Nous avons bien reçu votre message envoyé via le formulaire de contact du Camping Manjastre.\n";
                        $confirm_body .= "Nous vous répondrons dans les plus brefs délais.\n\n";
                        $confirm_body .= "Récapitulatif de votre message :\n";
                        $confirm_body .= "Objet : $subject\n";
                        $confirm_body .= "Message :\n$message\n\n";
                        $confirm_body .= "Merci et à bientôt !\nL'équipe du Camping Manjastre";
                        @mail($email, $confirm_subject, $confirm_body, $confirm_headers);

                        $success = true;
                    }
                }
                ?>
                <?php if (!empty($success)): ?>
                    <div class="contact-success">Votre message a bien été envoyé !</div>
                <?php elseif (!empty($error)): ?>
                    <div class="contact-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form action="" method="post" class="contact-form" novalidate autocomplete="off">
                    <input type="text" name="name" placeholder="Nom / Prenom" aria-label="Nom et prenom" required>
                    <input type="email" name="email" placeholder="Adresse mail" aria-label="Adresse mail" required pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                    <input type="text" name="subject" placeholder="Objet" aria-label="Objet" required>
                    <textarea name="message" rows="5" placeholder="Message..." aria-label="Message" required></textarea>
                    <button type="submit">Envoyer</button>
                </form>
            </div>
        </div>
    </section>

    <section class="contact-panel-section">
        <div class="contact-panel">
            <div class="contact-info-wrap">
                <img src="images/logo-complet.png" alt="Logo Camping Manjastre" class="contact-logo">

                <div class="contact-info-list">
                    <p class="contact-line"><span class="contact-icon" aria-hidden="true"><img src="images/loc.png" alt="" class="contact-icon-img"></span>150 chemin des Girolles,<br> Bormes les Mimosas, 83230 <br> Provence Alpes Cote d'Azur,<br> FRANCE</p>
                    <p class="contact-line"><span class="contact-icon" aria-hidden="true"><img src="images/tel.png" alt="" class="contact-icon-img"></span>Tel: +33 (0)4 94 71 03 28</p>
                    <p class="contact-line"><span class="contact-icon" aria-hidden="true"><img src="images/courrier.png" alt="" class="contact-icon-img"></span>Email: <a href="mailto:campingmanjastre@gmail.com">campingmanjastre@gmail.com</a></p>
                </div>
            </div>

            <div class="contact-social-row" aria-label="Reseaux sociaux">
                <a href="https://www.instagram.com/manjastre_camping?igsh=MXFkdnRlbW04cmw1bQ%3D%3D&utm_source=qr" class="contact-social-link" aria-label="Instagram">
                    <img src="images/insta.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/insta2.svg" alt="" class="social-icon-img social-icon-hover" aria-hidden="true">
                </a>
                <a href="https://www.tiktok.com/@camping_manjastre" class="contact-social-link" aria-label="TikTok">
                    <img src="images/tiktok.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/tiktok2.svg" alt="" class="social-icon-img social-icon-hover" aria-hidden="true">
                </a>
                <a href="#" class="contact-social-link" aria-label="Facebook">
                    <img src="images/facebook.svg" alt="" class="social-icon-img social-icon-default">
                    <img src="images/facebook2.svg" alt="" class="social-icon-img social-icon-hover" aria-hidden="true">
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'Footer.php'; ?>

</body>
</html>
