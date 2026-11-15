<?php

if (isset($_COOKIE['name'])) {
    echo 'Привіт, ' . $_COOKIE["name"] . '!';
}