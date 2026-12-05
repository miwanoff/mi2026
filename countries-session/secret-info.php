<?php
require_once "functions.php";

$login = $_SESSION['login'] ?? '';
if (!empty($_SESSION['authorized']) && check_admin($login)) {
    include "header.php";
    $safeLogin = htmlspecialchars((string)$login, ENT_QUOTES, 'UTF-8');
    echo "<h2>Секретна інформація для {$safeLogin}</h2>";
    include "footer.php";
} else {
    header("Location: index.php");
    exit;
}