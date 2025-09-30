<?php
session_start();

include 'db_connect.php';

$full_name = $_POST['full_name'];
$license_number = $_POST['license_number'];
$specialty = $_POST['specialty'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];
$agreed = isset($_POST['terms']) ? true : false;

if (!$agreed) {
    echo "<script>
    alert('You must agree to the terms.');
    window.location.href = '../doctorlog-reg.php';
    </script>";
}

if ($password !== $confirm) {
    echo "<script>
    alert('Passwords do not match.');
    window.location.href = '../doctorlog-reg.php';
    </script>";
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// التأكد من عدم التكرار
$check_stmt = $conn->prepare("SELECT id FROM doctors WHERE email = ? OR license_number = ?");
$check_stmt->bind_param("ss", $email, $license_number);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo "<script>
    alert('Email or license number already exists.');
    window.location.href = '../doctorlog-reg.php';
    </script>";
}

$check_stmt->close();

// الحفظ
$stmt = $conn->prepare("INSERT INTO doctors (full_name, license_number, specialty, email, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $full_name, $license_number, $specialty, $email, $hashed_password);

if ($stmt->execute()) {
    $new_doctor_id = $stmt->insert_id;
    $_SESSION['user_id'] = $new_doctor_id;

    echo "<script>
    alert('Doctor registered successfully!');
    window.location.href = '../doctor-Profile.php';
    </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
