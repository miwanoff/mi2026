<?php

require_once "functions.php";

if (isset($_POST["go"])) {
    $login = $_POST["login"] ?? '';
    $password = $_POST["pass"] ?? '';

    if (check_autorize($login, $password)) {
        $_SESSION['authorized'] = 1;
        $_SESSION['login'] = $login;
        header("Location: index.php");
        exit;
    }
}

$user_form = '<form action="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '" method="post" name="autoForm">
    <input type="text" name="login" placeholder="Введіть логін">
    <input type="password" name="pass" placeholder="Введіть пароль">
    <input type="submit" value="Увійти" name="go">
</form>';

if (empty($_SESSION['authorized'])) {
    include "header.php";
    echo $user_form;
    include "footer.php";
} else {
    header("Location: index.php");
    exit;
}