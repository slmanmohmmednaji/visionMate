<?php
session_start();
require 'db_connect.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    
    // تنظيف المدخلات
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if (!$id || $id <= 0) {
        die("<script>
            alert('Invalid ID');
            window.location.href = '../services.php';
        </script>");
    }

    // التحقق من الصلاحيات (مثال)
    if (!isset($_SESSION['user_id'])) {
        die("<script>
            alert('غير مصرح بالوصول');
            window.location.href = '../services.php';
        </script>");
    }

    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    if (!$stmt) {
        die("<script>
            alert('Query setup error');
            window.location.href = '../services.php';
        </script>");
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>
            alert('Deleted successfully');
            window.location.href = '../services.php';
        </script>";
    } else {
        echo "<script>
            alert('appointment not found');
            window.location.href = '../services.php';
        </script>";
    }

    $stmt->close();
    $conn->close();
    
} else {
    header("Location: ../services.php");
    exit();
}
?>