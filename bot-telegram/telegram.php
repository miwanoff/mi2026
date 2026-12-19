<?php

include 'config.php';

if (isset($_POST['submit'])) {
    $apiToken = TOKEN; 
    $data     = [
        'chat_id' => CHANNEL_ID, 
        'text'    => $_POST['message'], 
    ]; 
    $text = urlencode($data['text']); 
    $str  = "https://api.telegram.org/bot" . TOKEN . "/sendMessage?chat_id=" . CHANNEL_ID . "&text=" . $text; 
    // Відправлення даних
    $sendToTelegram = fopen($str, 'r'); 
// Якщо сповіщення відправлене - "OK", якщо ні - "Error"
    if ($sendToTelegram) {
        echo "OK";
    } else {
        echo "Error";
    }
}