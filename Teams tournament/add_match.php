<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="add_match.css">
    <title>Add Upcoming Match</title>
</head>
<body>

<?php include "header.php"; include "connection.php" ?>


<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_match'])) {


    if ($_POST['team1'] === $_POST['team2']) {
        echo '<div class="alert alert-danger">Teams cannot be the same</div>';
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO matches (team1_id, team2_id, match_date)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $_POST['team1'],
        $_POST['team2'],
        $_POST['match_date']
    ]);

    header("Location: matches.php");
    exit;
}

$teams = $pdo->query("SELECT id, name FROM teams ORDER BY name")->fetchAll();
?>
<!--form-->
<div class="container my-4">
    <div class="card">
        <div class="add-match card-header text-white bg-primary">
            <h4>Add Upcoming Match</h4>
        </div>

        <div class="card-body">
            <form class="d-flex flex-column g-3 " method="post">
                <div class="mb-3">
                    <select class="form-select" id="team1" name="team1" required>
                        <option default disabled selected>Select Team 1</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <select class="form-select" id="team2" name="team2" required>
                        <option default disabled selected>Select Team 2</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <input min="<?= date('Y-m-d\TH:i') ?>" type="datetime-local" class="form-control" name="match_date" required>
                </div>

                <div class="add-btn">
                    <button class="btn btn-success w-100" name="add_match">Add</button>
                </div>

                <script>
                    const team1 = document.getElementById('team1');
                    const team2 = document.getElementById('team2');

                    team1.addEventListener('change', () => {
                        for(let option of team2.options) {
                            option.disabled = option.value === team1.value;
                        }
                    });

                    team2.addEventListener('change', () => {
                        for(let option of team1.options) {
                            option.disabled = option.value === team2.value;
                        }
                    });
                </script>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php include "footer.php" ?>
</body>
</html>