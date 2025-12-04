<?php
session_start();
require_once "includes/db.php";
require_once "includes/validation.php";
use includes\Validator;

// ---------- THEME COOKIE ----------
if (!isset($_COOKIE['theme'])) {
    setcookie("theme", "light", time() + (86400 * 30), "/"); // 30 days
}

// ---------- REMEMBER USERNAME ----------
$savedUsername = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : "";

// ---------- HANDLE POST REQUESTS ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ---------- SIGNUP ----------
    if (isset($_POST['signup'])) {
        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $valid    = true;

        // Validation
        if (!Validator::isValidUsername($username)) { $error = "username"; $valid=false; }
        elseif (!Validator::isValidEmail($email)) { $error = "email"; $valid=false; }
        elseif (!Validator::isStrongPassword($password)) { $error = "password"; $valid=false; }

        if (!$valid) {
            header("Location: login.php?error=$error&form=signup&username=".urlencode($username)."&email=".urlencode($email));
            exit();
        }

        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            header("Location: login.php?error=auth&form=signup&username=".urlencode($username)."&email=".urlencode($email));
            exit();
        }

        // Insert user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
       if ($stmt->execute()) {

    // Auto login after signup
    $_SESSION['user_id']   = $stmt->insert_id;
    $_SESSION['username']  = $username;
    $_SESSION['email']     = $email;
    $_SESSION['logged_in'] = true;

    header("Location: dashboard.php");  // Go to dashboard on first signup
    exit();
}

         else {
            header("Location: login.php?error=auth&form=signup&username=".urlencode($username)."&email=".urlencode($email));
            exit();
        }
        $stmt->close();
    }

    // ---------- LOGIN ----------
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $remember = isset($_POST['remember_me']);

        // Fetch user by username or email
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $db_username, $db_email, $db_password);
            $stmt->fetch();

            // Determine which field is incorrect
            if ($username !== $db_username && $email !== $db_email) {
                header("Location: login.php?error=auth&form=login");
                exit();
            } elseif ($username !== $db_username) {
                header("Location: login.php?error=username&form=login");
                exit();
            } elseif ($email !== $db_email) {
                header("Location: login.php?error=email&form=login");
                exit();
            } elseif (!password_verify($password, $db_password)) {
                header("Location: login.php?error=wrong_password&form=login");
                exit();
            } else {
                // Successful login
                $_SESSION['user_id']   = $user_id;
                $_SESSION['username']  = $db_username;
                $_SESSION['email']     = $db_email;
                $_SESSION['logged_in'] = true;

                if ($remember) {
                    setcookie("remember_username", $db_username, time()+ 3600, "/"); // 30 days
                } else {
                    setcookie("remember_username", "", time()-3600, "/");
                }

                header("Location: dashboard.php");
                exit();
            }
        } else {
            header("Location: login.php?error=auth&form=login");
            exit();
        }

        $stmt->close();
    }

} else {
    header("Location: login.php");
    exit();
}
?>
