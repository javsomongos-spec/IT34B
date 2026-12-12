
<?php
require_once(__DIR__ . '/config/config.php');

if(isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    requireCsrfToken();

    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    $error = 'Invalid login credentials. Please try again.';

    if ($login === '' || $password === '') {

        // Log incomplete login attempt
        logActivity($pdo, null, $login, 'login', 'failed');

    } else {

        $result = loginUser($pdo, $login, $password);

        if($result === true) {

            // Log successful login
            logActivity($pdo, $_SESSION['user_id'], $_SESSION['user_email'], 'login', 'success');

            header('Location: ' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
            exit;

        } elseif($result === 'active_session') {

            $error = 'This account is already logged in on another device';

        } else {

            $error = 'Invalid login credentials';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
</head>
<body>

<h1>User Login</h1>

<!-- Existing Login Form -->
<form method="POST">

    <label>Username or Email</label>

    <input type="hidden" name="csrf_token"
    value="<?= htmlspecialchars(generateCsrfToken()) ?>">

    <input type="text"
           name="login"
           required>

    <br><br>

    <label>Password</label>

    <input type="password"
           name="password"
           required>

    <br><br>

    <button type="submit">Sign In</button>

</form>

<!-- Display Login Error -->
<?php if($error !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<!-- Google Sign-In Button (OUTSIDE FORM) -->
<hr>

<a href="<?= BASE_URL ?>/auth/google-redirect.php"
   style="display:inline-block;
          padding:10px 16px;
          background:#4285F4;
          color:#fff;
          text-decoration:none;
          border-radius:4px;">
    Sign in with Google
</a>

<!-- Google OAuth Error -->
<?php if (($_GET['error'] ?? '') === 'oauth'): ?>
    <p style="color:red;">
        Google sign-in failed. Please try again.
    </p>
<?php endif; ?>

<!-- Session Timeout Message -->
<?php if(isset($_GET['timeout'])): ?>
    <p>Your session has expired due to inactivity. Please log in again.</p>
<?php endif; ?>

</body>
</html>
