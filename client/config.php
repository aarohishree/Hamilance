<?php
session_start();
$host = 'localhost';
$dbname = 'hamilance';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if client is logged in
    if (!isset($_SESSION['client_id'])) {
        header('Location: ../auth/client_login.php');
        exit;
    }
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
