<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Team</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<?php

include "header.php";
include "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST["name"];
    $image = $_FILES["image"]["name"];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target);

    $stmt = $pdo->prepare("INSERT INTO teams (name ,image) VALUES (?, ?)");
    $stmt->execute([$name, $image]);

    echo '<div class="alert alert-success">Team added successfully!</div>';
    header("Location: standings.php");
    exit;
    
}
?>


<form method="post" enctype="multipart/form-data" class="w-100 d-flex flex-column align-items-center column g-3 mb-4 m-auto">
    <div class="col-md-3 my-2">
        <input type="text" class="form-control" name="name" placeholder="Team name" required>
    </div>
    <div class="col-md-3 my-2">
        <input type="file" class="form-control" name="image" required>
    </div>
    <div class="col-md-3 my-2">
        <button type="submit" name="add_team" class="btn btn-success">Add Team</button>
    </div>
</form>
    
</body>
</html>