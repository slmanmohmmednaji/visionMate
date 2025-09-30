<?php
session_start();

include 'db_connect.php';

$user_id =$_SESSION['user_id'];
$doctor_ID  = $_POST['doctor_ID'];
$name  = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$specialty = $_POST['specialty'] ?? '';
$doctor = $_POST['doctor'] ?? '';
$communication_type = $_POST['communication_type'] ?? '';



if ($name && $phone && $specialty && $doctor && $communication_type) {
    $stmt = $conn->prepare("INSERT INTO consultations (doctor_id ,user_id, name, phone, specialty, doctor, communication_type) VALUES (?, ?,?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $doctor_ID ,$user_id, $name, $phone, $specialty, $doctor, $communication_type);
    
    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "consultation_id" => $stmt->insert_id
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error while saving data."
        ]);
    }
    // if ($stmt->execute()) {
    //     echo "Your appointment has been successfully booked!
    //     You will be contacted as soon as possible at the number.";
    // } else {
    //     echo "Error while saving data.";
    // }
    $stmt->close();
} else {
    echo "Missing required data.";
}

$conn->close();
?>
