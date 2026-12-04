<?php

include "functions.php";

if (isset($_POST["go"])) {
    $login    = $_POST["login"]; 
    $password = $_POST["pass"]; 
    //echo "$login $password";
    if (check_autorize($login, $password)) {
        $_SESSION['authorized'] = 1; 
        $_SESSION['login']      = $login; 
        $autorized              = $_SESSION['authorized'];
        // echo "Вітаємо, $login"; 
        if (check_admin($login)) {
            // echo "<a href='secret-info.php?login=$login'>Просмотр отчета</a>";
        }
    } 
}
$user_form = '<form action="' . $_SERVER['PHP_SELF'] . '" method="post" name="autoForm">
    <input type="text" name="login" placeholder="Введіть логін">
    <input type="password" name="pass" placeholder="Введіть пароль">
    <input type="submit" value="Увійти" name="go">
</form>';

if (! isset($_SESSION['authorized'])) {
    include "header.php";
    echo $user_form;
    include "footer.php";
} else {
    // echo "<p>" . "Ви увійшли як " . $_SESSION['login'] . "</p>";
    header("location: index.php");
}