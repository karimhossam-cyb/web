<?php
// ============================================================
//  db.php — Database Connection
//  Karamantas Gym
// ============================================================

$host     = "localhost";
$dbname   = "karamantas_gym";
$username = "root";
$password = "";          // change if your MySQL has a password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
