<?php
session_start();
require 'db_connect.php';


$id = $_GET['id'];
$process = $_GET['process'];
$role = $_GET['role'];

if (!$id || $id <= 0 || !in_array($process, ['stop', 'delete']) || !in_array($role, ['patient', 'doctor', 'admin'])) {
    die("<script>alert('Invalid parameters'); window.location.href='../dashbord.php';</script>");
}

try {
    if ($role === 'admin') {
        // Admins cannot be modified
        echo "<script>alert('Admin accounts cannot be modified'); window.location.href='../dashbord.php';</script>";
        exit();
    }

    $table = ($role === 'patient') ? 'patients' : 'doctors';
    $message = '';
    
    if ($process === 'stop') {
        // Suspend account (set status to 1)
        $stmt = $conn->prepare("UPDATE $table SET status = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $message = ucfirst($role) . ' account stop successfully';
        } else {
            $message = ucfirst($role) . ' not found or already stop';
        }
    } 
    elseif ($process === 'delete') {
        // Delete account
        $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $message = ucfirst($role) . ' deleted successfully';
        } else {
            $message = ucfirst($role) . ' not found';
        }
    }

    $stmt->close();
    echo "<script>alert('$message'); window.location.href='../dashbord.php';</script>";

} catch (Exception $e) {
    error_log("Account modification error: " . $e->getMessage());
    die("<script>alert('Error processing request'); window.location.href='../dashbord.php';</script>");
}

$conn->close();
?>


