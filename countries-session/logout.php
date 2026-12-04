<?php
include "functions.php";
unset($_SESSION['authorized']);
if (session_destroy()) {    
    header("location: index.php");
}