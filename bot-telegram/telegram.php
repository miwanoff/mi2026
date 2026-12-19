<?php

include 'config.php';

if (isset($_POST['submit'])) {
    $apiToken = TOKEN; 
    $name     = $_POST['name']; 
    $phone    = $_POST['phone']; 
    $email    = $_POST['email']; 
    $message  = $_POST['message']; 
    $data     = [
        'chat_id' => CHANNEL_ID, 
        'text'    => "Ім'я $name\nТелефон $phone\nПошта $email\nЛист $message", 
        // 'name'    => $name, 
        // 'phone'   => $phone, 
        // 'email'   => $email, 
        // 'message' => $message, 
    ]; 
    // $text = urlencode($data['text']); 
    $text = http_build_query($data); 
    // echo $text; 
    $str = "https://api.telegram.org/bot" . TOKEN . "/sendMessage?" . $text; 
    // Відправлення даних
    $sendToTelegram = fopen($str, 'r'); 
// Якщо сповіщення відправлене - "OK", якщо ні - "Error"
    if ($sendToTelegram) {
        echo "OK";
    } else {
        echo "Error";
    }
}