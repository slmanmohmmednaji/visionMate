<?php
// session_start();
require 'db_connect.php';


$consultation_id = $_POST['consultation_id'];
$sender_type = $_POST['sender_type'];
$sender_id = $_POST['sender_id'];
$message = trim($_POST['message']);

if ($message != '') {
    $stmt = $conn->prepare("INSERT INTO messages (consultations_id, sender_type, sender_id, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $consultation_id, $sender_type, $sender_id, $message);
    $stmt->execute();
}
