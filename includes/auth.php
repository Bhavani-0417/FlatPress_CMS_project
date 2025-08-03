<?php
session_start();

function is_logged_in() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

function check_credentials($username, $password) {
    $users = json_decode(file_get_contents(__DIR__ . '/../data/users.json'), true);
    if (!$users) {
        echo "❌ Could not load users.json<br>";
        return false;
    }

    if (!isset($users[$username])) {
        echo "❌ Username not found in users.json<br>";
        return false;
    }

    echo "✅ Username found. Checking password...<br>";

    if (password_verify($password, $users[$username])) {
        echo "✅ Password verified!<br>";
        return true;
    } else {
        echo "❌ Password did not match<br>";
    }

    return false;
}

?>
