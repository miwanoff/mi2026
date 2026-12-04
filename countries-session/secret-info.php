<?php
require_once "functions.php";
if (isset($_SESSION['authorized']) && check_role( $_SESSION['login']) == "admin") {
    
    include "db.php";
    include "header.php"; 
    echo "<h2>Секретна інформація для  {$_SESSION['login']}</h2>";
    include "footer.php";
} else {
    header("Location: index.php");
}