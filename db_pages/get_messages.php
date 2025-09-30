<?php
// session_start();
require 'db_connect.php';

$consultation_id = $_GET['consultation_id'];

$stmt = $conn->prepare("SELECT * FROM messages WHERE consultations_id = ? ORDER BY created_at ASC");
$stmt->bind_param("i", $consultation_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $align = $row['sender_type'] === 'doctor' ? 'right' : 'left';
    echo "<div class='message $align'><strong>{$row['sender_type']}:</strong> " . htmlspecialchars($row['message']) . "</div>";
}
