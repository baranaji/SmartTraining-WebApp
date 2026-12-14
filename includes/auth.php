<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $redirect = isset($root) ? $root . 'login.php' : 'login.php';
    header('Location: ' . $redirect);
    exit;
}
?>  