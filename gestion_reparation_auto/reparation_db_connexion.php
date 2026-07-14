<?php
$dsn = "mysql:host=localhost;dbname=gestion_reparation_auto;port=3307";
$user = "root";
$pass = "";
try {
    $db = new PDO($dsn, $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error: ".$e->getMessage());
}
?>