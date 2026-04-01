<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=tournament", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Couldn't connect:" . $e->getMessage());
}


?>