<?php
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $note = intval($_POST['note'] ?? 0);
    $review = trim($_POST['review'] ?? '');
    $source = $_POST['source'] ?? '';
    $source_autre = trim($_POST['source_autre'] ?? '');
    $errors = [];

    if ($pseudo === '') $errors[] = 'Le pseudonyme est requis.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse mail invalide.';
    if ($note < 1 || $note > 5) $errors[] = 'Merci de donner une note.';

    if ($review === '') $errors[] = 'Merci de saisir un avis.';
    if ($source === '') $errors[] = 'Merci d\'indiquer comment vous nous avez connu.';
    if ($source === 'Autre' && $source_autre === '') $errors[] = 'Merci de préciser la source.';

    if (empty($errors)) {
        $avisData = [
            'pseudo' => htmlspecialchars($pseudo),
            'email' => htmlspecialchars($email),
            'note' => $note,
            'review' => htmlspecialchars($review),
            'source' => $source === 'Autre' ? htmlspecialchars($source_autre) : htmlspecialchars($source),
            'date' => date('Y-m-d H:i:s')
        ];
        $file = __DIR__ . '/config/avis.json';
        $avisList = [];
        if (file_exists($file)) {
            $avisList = json_decode(file_get_contents($file), true) ?: [];
        }
        $avisList[] = $avisData;
        file_put_contents($file, json_encode($avisList, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $message = '<div class="avis-success">Merci pour votre avis !</div>';
    } else {
        $message = '<div class="avis-error">' . implode('<br>', $errors) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avis - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="avis.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="avis-page-body">

<?php include 'Header.php'; ?>

<main class="avis-page-main">
    <section class="avis-title-band" aria-labelledby="avis-page-title">
        <h1 id="avis-page-title">Partage ton avis !</h1>
    </section>

    <section class="avis-form-section">
        <div class="avis-form-card">
            <h2>Formulaire Avis</h2>

            <?php if (!empty($message)) echo $message; ?>
            <form action="" method="post" class="avis-form" novalidate>
                <input type="text" name="pseudo" placeholder="Pseudonyme" aria-label="Pseudonyme" value="<?php echo htmlspecialchars($_POST['pseudo'] ?? ''); ?>">

                <input type="email" name="email" placeholder="Adresse mail" aria-label="Adresse mail" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

                <div class="avis-rating-wrap">
                    <p>Satisfaction :</p>
                    <div class="avis-stars" aria-label="Note de satisfaction">
                        <button type="button" class="avis-star" data-value="1" aria-label="1 tente">
                            <img src="images/tenten.png" alt="Tente non sélectionnée" class="tente-img" width="32" height="28">
                        </button>
                        <button type="button" class="avis-star" data-value="2" aria-label="2 tentes">
                            <img src="images/tenten.png" alt="Tente non sélectionnée" class="tente-img" width="32" height="28">
                        </button>
                        <button type="button" class="avis-star" data-value="3" aria-label="3 tentes">
                            <img src="images/tenten.png" alt="Tente non sélectionnée" class="tente-img" width="32" height="28">
                        </button>
                        <button type="button" class="avis-star" data-value="4" aria-label="4 tentes">
                            <img src="images/tenten.png" alt="Tente non sélectionnée" class="tente-img" width="32" height="28">
                        </button>
                        <button type="button" class="avis-star" data-value="5" aria-label="5 tentes">
                            <img src="images/tenten.png" alt="Tente non sélectionnée" class="tente-img" width="32" height="28">
                        </button>
                        <input type="hidden" name="note" id="avis-note" value="<?php echo isset($_POST['note']) ? intval($_POST['note']) : 0; ?>">
                    </div>
                </div>

                <textarea name="review" rows="5" placeholder="Avis..." aria-label="Avis"><?php echo htmlspecialchars($_POST['review'] ?? ''); ?></textarea>

                <div class="avis-source-wrap">
                    <p>Comment vous nous avez connu ?</p>
                    <div class="avis-source-list">
                        <?php
                        $sources = [
                            'Google' => 'Google',
                            'Reseaux Sociaux' => 'Réseaux Sociaux',
                            'Bouche a oreille' => 'Bouche à oreille',
                            'Client Habitue' => 'Client Habitué',
                            'Autre' => 'Autre'
                        ];
                        $selectedSource = $_POST['source'] ?? '';
                        foreach ($sources as $val => $label) {
                            $selected = ($selectedSource === $val) ? 'selected' : '';
                            echo '<button type="button" class="avis-source-chip ' . $selected . '" data-value="' . htmlspecialchars($val) . '">' . htmlspecialchars($label) . '</button>';
                        }
                        ?>
                        <input type="hidden" name="source" id="avis-source" value="<?php echo htmlspecialchars($selectedSource); ?>">
                    </div>
                    <input type="text" name="source_autre" id="avis-source-autre" placeholder="Précisez..." style="display:<?php echo ($selectedSource==='Autre') ? 'block' : 'none'; ?>;margin-top:0.7rem;" value="<?php echo htmlspecialchars($_POST['source_autre'] ?? ''); ?>">
                </div>

                <button type="submit" class="avis-submit-btn">Envoyer</button>
            </form>
        </div>
    </section>
</main>

<?php include 'Footer.php'; ?>

<script>
// Notation tentes avec images
const tenteNonSel = 'images/tenten.png';
const tenteSel = 'images/tente.png';
document.querySelectorAll('.avis-star').forEach(function(btn, idx, all) {
    btn.addEventListener('click', function() {
        var value = parseInt(btn.getAttribute('data-value'));
        document.getElementById('avis-note').value = value;
        all.forEach(function(b, i) {
            const img = b.querySelector('img');
            if (i < value) {
                img.src = tenteSel;
                img.alt = 'Tente sélectionnée';
            } else {
                img.src = tenteNonSel;
                img.alt = 'Tente non sélectionnée';
            }
        });
    });
});
// Source boutons cliquables
document.querySelectorAll('.avis-source-chip').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.avis-source-chip').forEach(function(b) { b.classList.remove('selected'); });
        btn.classList.add('selected');
        var val = btn.getAttribute('data-value');
        document.getElementById('avis-source').value = val;
        var autre = document.getElementById('avis-source-autre');
        if (val === 'Autre') {
            autre.style.display = 'block';
            autre.required = true;
        } else {
            autre.style.display = 'none';
            autre.required = false;
            autre.value = '';
        }
    });
});
</script>

</body>
</html>
