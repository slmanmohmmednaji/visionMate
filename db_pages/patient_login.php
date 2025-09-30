<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // البحث عن المستخدم
    $stmt = $conn->prepare("SELECT id, username, password FROM patients WHERE status = 0 AND username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // التحقق من كلمة المرور
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            
            echo "<script>
            alert('Login successful!');
            window.location.href = '../services.php';
            </script>";
        } else {
            echo "<script>
            alert('Invalid password.');
            window.location.href = '../patientlog-reg.php';
            </script>";
        }
    } else {
        echo "<script>
        alert('Username not found.');
        window.location.href = '../patientlog-reg.php';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>


