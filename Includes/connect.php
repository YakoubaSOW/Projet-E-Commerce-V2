<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$dsn = "mysql:host=127.0.0.1;dbname=leboncoin";
$login = "root";
$mdp = "";
$hostname = gethostname();
if ($hostname === "LAPTOP-D7KVKLKP"){
  $login = "root";
  $mdp = "";
  $dsn = "mysql:host=127.0.0.1;dbname=leboncoin;port=3307";
}
try {
    $pdo = new PDO($dsn, $login, $mdp, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"));
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>