<?php
include "functions.php";
include "header.php";

$user_form = '<form action="' . $_SERVER['PHP_SELF'] . '" method="post" name="autoForm" class="login-form">
<input type="text" name="login" placeholder="Введіть логін">
<input type="password" name="pass" placeholder="Введіть пароль">
<input type="submit" value="Зареєструватися" name="go">
</form>';


echo "<h2>Реєстрація</h2>";
if (!isset($_SESSION['authorized'])) {
    echo $user_form;
} else {
    echo "<p>" . "Ви вже увійшли як " . $_SESSION['login'] . "</p>";
}

if (isset($_POST["go"])) {
    $login = $_POST["login"];
    $password = $_POST["pass"];

    if (add_user($login, $password)) {
        echo "<p>Вітаємо, $login! Ви зареєстровані.</p>";
    } else {
        echo "<p>Такий користувач уже існує!</p>";
    }
}
