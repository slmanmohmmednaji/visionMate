<?php
session_start();

include 'db_connect.php';


$name = $_POST['user_name'];
$phone = $_POST['user_phone'];
$test_type = $_POST['test_type'];
$vision = $_POST['vision_result'];
$symptom = $_POST['symptom_result'];
$summary = $_POST['summary'];

$sql = "INSERT INTO eye_tests (user_name, user_phone, test_type, vision_result, symptom_result, summary)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $name, $phone, $test_type, $vision, $symptom, $summary);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Test saved successfully", "test_id" => $stmt->insert_id]);
} else {
  echo json_encode(["status" => "error", "message" => "Error saving test"]);
}
?>
