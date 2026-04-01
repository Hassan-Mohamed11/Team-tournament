<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="standings.css?v=<?php echo time(); ?>">
</head>
<body>


<?php include "header.php"; include "connection.php"; ?>
    
<div class="container rounded-3 border p-0 mt-5 position-relative">
    <table class="table">
        <thead>
            <tr>
                <th class="edge1">Team</th>
                <th>PL</th>
                <th>W</th>
                <th>D</th>
                <th>L</th>
                <th class="hide">GF</th>
                <th class="hide">GA</th>
                <th class="hide">GD</th>
                <th>Pts</th>
                <th class="edge2">Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $teams = $pdo->query("SELECT * FROM teams ORDER BY points DESC")->fetchAll();

            foreach ($teams as $team):
            ?>
                <tr class="team">
                    <td>
                        <img width="32" class="mx-2" src="uploads/<?= htmlspecialchars($team["image"])?>" alt="">
                        <?= htmlspecialchars($team['name']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($team['played']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($team['wins']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($team['draws']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($team['loses']) ?>
                    </td>
                    <td class="hide">
                        <?= htmlspecialchars($team['goals_for']) ?>
                    </td>
                    <td class="hide">
                        <?= htmlspecialchars($team['goals_against']) ?>
                    </td>
                    <td class="hide">
                        <?= htmlspecialchars($team['goals_difference']) ?>
                    </td>
                    <td class="fw-bold">
                        <?= htmlspecialchars($team['points']) ?>
                    </td>
                    <td>
                        <a href="delete.php?id=<?= $team['id'] ?>" class="btn btn-sm btn-danger">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="w-100 d-flex justify-content-center align-items-center">
        <div class="d-flex mx-2 align-items-center">
            <div class="blue mx-1"></div>
            <span>UEFA Champions League</span>
        </div>
        <div class="d-flex mx-2 align-items-center">
            <div class="orange mx-1"></div>
            <span>UEFA Europa League</span>
        </div>
        <div class="d-flex mx-2 align-items-center">
            <div class="red mx-1"></div>
            <span>Relegation</span>
        </div>
    </div>
    <a class="add bg-primary" href="add.php">+</a>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>