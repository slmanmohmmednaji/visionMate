<?php
session_start();

include 'db_connect.php';

$test_id = $_POST['test_id'];
$reminder_date = $_POST['reminder_date'];
$note = $_POST['note'];

$sql = "INSERT INTO reminders (test_id, reminder_date, note) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $test_id, $reminder_date, $note);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Reminder saved"]);
} else {
  echo json_encode(["status" => "error", "message" => "Error saving reminder"]);
}
?>
