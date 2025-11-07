<?php
$host = 'localhost';
$db   = 'ilaya_health';
$user = 'root'; // palitan kung iba
$pass = '';     // lagay password kung meron

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}
?>
