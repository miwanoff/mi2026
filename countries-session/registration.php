<?php
require_once "functions.php";

$message = '';
if (!empty($_SESSION['authorized'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["go"])) {
    $login = trim((string)($_POST["login"] ?? ''));
    $password = (string)($_POST["pass"] ?? '');

    if ($login === '' || $password === '') {
        $message = "<p>Заповніть логін і пароль.</p>";
    } elseif (add_user($login, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $message = "<p>Такий користувач уже існує!</p>";
    }
}

$user_form = '<form action="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '" method="post" name="autoForm" class="login-form">
<input type="text" name="login" placeholder="Введіть логін">
<input type="password" name="pass" placeholder="Введіть пароль">
<input type="submit" value="Зареєструватися" name="go">
</form>';

include "header.php";
echo "<h2>Реєстрація</h2>";
echo $user_form;
echo $message;
include "footer.php";