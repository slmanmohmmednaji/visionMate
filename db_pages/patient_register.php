<?php
session_start();

include 'db_connect.php';

$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if ($password !== $confirm) {
    echo "<script>
    alert('Passwords do not match.');
    window.location.href = '../patientlog-reg.php';
    </script>";
}

$stmt = $conn->prepare("INSERT INTO patients (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    $last_id = $conn->insert_id;
    $_SESSION['user_id'] = $last_id;
    echo "<script>
    alert('Registration successful!');
    window.location.href = '../services.php';
</script>";
    
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
