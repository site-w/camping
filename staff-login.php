<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/config/database.php';

$error_message = '';
$db_error = '';
$employee = null;

try {
    $pdo = getDatabaseConnection();
} catch (Throwable $exception) {
    $pdo = null;
    $db_error = 'Connexion a la base de donnees indisponible. Contactez un administrateur.';
}

if (isset($_GET['logout'])) {
    unset($_SESSION['employee_username'], $_SESSION['employee_display_name'], $_SESSION['employee_role'], $_SESSION['employee_login_at']);
    header('Location: staff-login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['admin_action'])) {
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($pdo instanceof PDO && $username !== '' && $password !== '') {
        $statement = $pdo->prepare('SELECT username, display_name, role, password_hash, is_active FROM employees WHERE username = :username AND LOWER(role) = :role LIMIT 1');
        $statement->execute([
            'username' => $username,
            'role' => 'admin',
        ]);
        $employee = $statement->fetch();

        if (is_array($employee) && (int) $employee['is_active'] === 1 && password_verify($password, (string) $employee['password_hash'])) {
            $_SESSION['employee_username'] = (string) $employee['username'];
            $_SESSION['employee_display_name'] = (string) $employee['display_name'];
            $_SESSION['employee_role'] = (string) $employee['role'];
            $_SESSION['employee_login_at'] = time();

            header('Location: staff-login.php');
            exit;
        }
    }

    $error_message = 'Identifiants invalides. Merci de reessayer.';
}

$is_logged_in = false;
$session_username = isset($_SESSION['employee_username']) ? (string) $_SESSION['employee_username'] : '';

if ($pdo instanceof PDO && $session_username !== '') {
    $statement = $pdo->prepare('SELECT username, display_name, role, is_active FROM employees WHERE username = :username AND LOWER(role) = :role LIMIT 1');
    $statement->execute([
        'username' => $session_username,
        'role' => 'admin',
    ]);
    $employee = $statement->fetch();

    if (is_array($employee) && (int) $employee['is_active'] === 1) {
        $is_logged_in = true;
        $_SESSION['employee_display_name'] = (string) $employee['display_name'];
        $_SESSION['employee_role'] = (string) $employee['role'];
    } else {
        unset($_SESSION['employee_username'], $_SESSION['employee_display_name'], $_SESSION['employee_role'], $_SESSION['employee_login_at']);
    }
}

$display_name = $is_logged_in ? (string) $_SESSION['employee_display_name'] : '';
$role = $is_logged_in ? (string) $_SESSION['employee_role'] : '';
$login_time = $is_logged_in && isset($_SESSION['employee_login_at'])
    ? date('d/m/Y H:i', (int) $_SESSION['employee_login_at'])
    : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acces personnel - Camping Manjastre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="staff-login.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body class="staff-login-page">

<?php include 'Header.php'; ?>

<main class="staff-page">
    <?php if ($is_logged_in): ?>
        <nav class="admin-subnav" aria-label="Navigation administration">
            <a href="admin-destination.php" class="admin-subnav-link">Destination</a>
            <a href="admin-boutique.php" class="admin-subnav-link">Boutique</a>
            <a href="admin-services.php" class="admin-subnav-link">Services</a>
            <a href="admin-photos.php" class="admin-subnav-link">Photos</a>
            <a href="admin-contact.php" class="admin-subnav-link">Contact</a>
            <a href="admin-avis.php" class="admin-subnav-link">Avis</a>
            <a href="staff-login.php" class="admin-subnav-link is-active">Connexion</a>
        </nav>
    <?php endif; ?>

    <section class="staff-card<?php echo $is_logged_in ? ' is-admin' : ''; ?>" aria-labelledby="staffTitle">
        <p class="staff-kicker">Espace prive</p>
        <h1 id="staffTitle">Acces personnel</h1>

        <?php if ($db_error !== ''): ?>
            <div class="staff-alert" role="alert"><?php echo htmlspecialchars($db_error); ?></div>
        <?php endif; ?>

        <?php if ($is_logged_in): ?>
            <p class="staff-welcome">Bienvenue, <?php echo htmlspecialchars($display_name); ?>.</p>
            <div class="staff-details">
                <p><strong>Role :</strong> <?php echo htmlspecialchars($role); ?></p>
                <p><strong>Connexion :</strong> <?php echo htmlspecialchars($login_time); ?></p>
            </div>

            <div class="staff-actions">
                <a href="index.php" class="btn-secondary">Retour au site</a>
                <a href="staff-login.php?logout=1" class="btn-primary">Se deconnecter</a>
            </div>
        <?php else: ?>
            <p class="staff-intro">Connexion reservee aux employes du camping.</p>

            <?php if ($error_message !== ''): ?>
                <div class="staff-alert" role="alert"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form method="post" class="staff-form" novalidate autocomplete="off" data-lpignore="true">
                <input type="text" name="fake_username" autocomplete="username" tabindex="-1" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0; pointer-events:none;">
                <input type="password" name="fake_password" autocomplete="new-password" tabindex="-1" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0; pointer-events:none;">
                <label for="username">Identifiant</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    autocomplete="off"
                    autocapitalize="none"
                    spellcheck="false"
                    required
                    placeholder="Identifiant"
                    data-clear-on-focus="true"
                    data-lpignore="true"
                    readonly
                    onfocus="this.removeAttribute('readonly');"
                >

                <label for="password">Mot de passe</label>
                <div class="password-field">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        required
                        placeholder="mdp"
                        data-clear-on-focus="true"
                        data-lpignore="true"
                        readonly
                        onfocus="this.removeAttribute('readonly');"
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        aria-label="Afficher le mot de passe"
                        aria-pressed="false"
                    >
                        <span class="password-toggle-icon" aria-hidden="true">&#128065;</span>
                    </button>
                </div>

                <button type="submit" class="btn-primary">Se connecter</button>
            </form>

            <p class="staff-help">Besoin d'acces ? Contactez la direction du camping.</p>
        <?php endif; ?>
    </section>
</main>

<?php include 'Footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var clearableInputs = document.querySelectorAll('.staff-form input[data-clear-on-focus="true"]');
    var passwordInput = document.getElementById('password');
    var passwordToggle = document.querySelector('.password-toggle');

    clearableInputs.forEach(function (input) {
        input.dataset.cleared = '0';

        input.addEventListener('focus', function () {
            if (input.dataset.cleared === '0') {
                input.value = '';
                input.dataset.cleared = '1';
            }
        });

        input.addEventListener('blur', function () {
            if (input.value === '') {
                input.dataset.cleared = '0';
            }
        });
    });

    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener('click', function () {
            var showPassword = passwordInput.type === 'password';

            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            passwordToggle.setAttribute('aria-label', showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            passwordToggle.classList.toggle('is-visible', showPassword);
            passwordInput.focus();
        });
    }
});
</script>

</body>
</html>
