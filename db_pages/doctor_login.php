<?php
session_start();

include 'db_connect.php';

$identifier = $_POST['login_identifier']; // يمكن أن يكون إما الإيميل أو رقم الترخيص
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password FROM doctors WHERE status = 0 AND email = ? OR license_number = ?");
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $id;

        echo "<script>
            alert('Login successful!');
            window.location.href = '../doctor-Profile.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Invalid password.');
            window.location.href = '../doctorlog-reg.php';
        </script>";
        exit;
    }
} else {
    echo "<script>
        alert('Doctor not found.');
        window.location.href = '../doctorlog-reg.php';
    </script>";
    exit;
}

$stmt->close();
$conn->close();
?>

