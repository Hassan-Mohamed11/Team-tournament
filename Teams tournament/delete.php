<?php

include "connection.php";

    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM matches WHERE team1_id = ? OR team2_id = ?");
    $stmt->execute([$id, $id]);

    $stmt = $pdo->prepare("DELETE FROM teams WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: standings.php");
    exit;

?>