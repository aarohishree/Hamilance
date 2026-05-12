<?php
session_start();
$host = 'localhost';
$dbname = 'hamilance';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if freelancer is logged in
    if (!isset($_SESSION['freelancer_id'])) {
        header('Location: ../auth/freelancer_login.php');
        exit;
    }
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
