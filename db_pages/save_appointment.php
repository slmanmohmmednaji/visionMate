<?php
session_start();

include 'db_connect.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $date = $_POST['date'];
  $time = $_POST['time'];
  $type = $_POST['type'];
  $notes = $_POST['notes'];
  $user_id = $_SESSION['user_id']; 

  $stmt = $conn->prepare("INSERT INTO appointments (user_id, appointment_date, appointment_time, appointment_type, notes) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issss",$user_id, $date, $time, $type, $note);

  if ($stmt->execute()) {
    echo "Your Appointment has been successfully saved!";
} else {
    echo "Error while saving data.";
}
$stmt->close();
$conn->close();

}
?>