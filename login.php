<?php
session_start();
require_once "includes/validation.php";
use includes\Validator;

// ---------- REMEMBER USERNAME ----------
$savedUsername = $_COOKIE['remember_username'] ?? "";

// ---------- INITIALIZE ERRORS ----------
$usernameErr = $emailErr = $passwordErr = $generalErr = "";
$loginUsername = $loginEmail = "";
$username = $email = "";
$loginError = "";

// ---------- HANDLE ERRORS FROM URL ----------
if (isset($_GET['error'])) {
    $form = $_GET['form'] ?? '';
    $error = $_GET['error'];

    if ($form === 'signup') {
        switch ($error) {
            case "username": $usernameErr = "Username must be at least 3 characters."; break;
            case "email": $emailErr = "Please enter a valid email."; break;
            case "password": $passwordErr = "Password must be strong (letters, numbers & special chars, min 6 chars)."; break;
            case "auth": $generalErr = "Username or email already exists."; break;
        }
        $username = $_GET['username'] ?? '';
        $email = $_GET['email'] ?? '';
    } elseif ($form === 'login') {
        $loginUsername = $_GET['username'] ?? '';
        $loginEmail = $_GET['email'] ?? '';
        switch ($error) {
            case "username": $loginError = "Username incorrect."; break;
            case "email": $loginError = "Email incorrect."; break;
            case "wrong_password": $loginError = "Password incorrect."; break;
            case "auth": $loginError = "Invalid credentials."; break;
        }
    }
}

// ---------- SUCCESS MESSAGE ----------
$successMsg = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Signup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./assets/login.css">
</head>
<body>

<div class="container-card">
    <div class="card-inner <?= ($generalErr || $usernameErr || $emailErr || $passwordErr) ? 'active' : '' ?>" id="cardInner">

        <!-- LOGIN FORM -->
        <div class="card-front">
            <h3>Login</h3>
            <?php if ($successMsg) echo '<div class="alert alert-success text-center">'.$successMsg.'</div>'; ?>
            <?php if ($loginError) echo '<div class="alert alert-danger text-center">'.$loginError.'</div>'; ?>

            <form method="POST" action="auth.php" id="loginForm">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($loginUsername ?: $savedUsername) ?>" required>
                    <div class="text-danger" id="usernameError"></div>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($loginEmail) ?>" required>
                    <div class="text-danger" id="emailError"></div>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <div class="text-danger" id="passwordError"></div>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember_me" class="form-check-input">
                    <label class="form-check-label">Remember Me</label>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
            <span class="text-link" onclick="toggleCard()">Don't have an account? Sign Up</span>
        </div>

        <!-- SIGNUP FORM -->
        <div class="card-back">
            <h3>Signup</h3>
            <?php if($generalErr) echo '<div class="alert alert-danger text-center">'.$generalErr.'</div>'; ?>
            <form method="POST" action="auth.php">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>">
                    <div class="text-danger"><?= $usernameErr ?></div>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
                    <div class="text-danger"><?= $emailErr ?></div>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                    <div class="text-danger"><?= $passwordErr ?></div>
                </div>
                <button type="submit" name="signup" class="btn btn-primary w-100">Signup</button>
            </form>
            <span class="text-link" onclick="toggleCard()">Already have an account? Login</span>
        </div>

    </div>
</div>

<script>
function toggleCard() {
    document.getElementById('cardInner').classList.toggle('active');
}

</script>


</body>
</html>
