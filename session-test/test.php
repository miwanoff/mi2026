<?php
setcookie("name", "Василь"); 
setcookie("order[1]", "apple"); 
setcookie("order[2]", "milk"); 
setcookie("order[3]", "bread");
$_SESSION['test']='Hello world!';
if (isset($_COOKIE['name'])) {
    echo 'Привіт, ' . $_COOKIE["name"] . "!<\br>";
    echo "<a href='add.php'>Add</a>";
}
if (isset($_COOKIE['order'])) {
    foreach ($_COOKIE['order'] as $name => $value) {
        echo "$name : $value <br />";
    }
}
if (isset($_SESSION['test'])) {
  echo $_SESSION['test'];
}