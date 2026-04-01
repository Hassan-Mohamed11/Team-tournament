<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Add Score</title>
    <link rel="stylesheet" href="add_score.css?v=<?php echo time(); ?>">
</head>
<body>

<?php
include "connection.php";
include "header.php";

$id = $_GET["id"];
$stmt = $pdo->prepare("
    SELECT m.*,
           t1.name AS team1_name, t1.image AS team1_image,
           t2.name AS team2_name, t2.image AS team2_image
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.id = ?
");
$stmt->execute([$id]);
$match = $stmt->fetch();

if (!$match) {
    die("Match not found");
}

function updateTeamStats($pdo, $teamId, $goalsFor, $goalsAgainst) {
    $points = 0; $win = 0; $draw = 0; $lose = 0;

    if ($goalsFor > $goalsAgainst) {
        $points = 3; $win = 1; 
        }
    elseif ($goalsFor == $goalsAgainst) {
        $points = 1; $draw = 1; 
        }
    else {
        $lose = 1; 
        }

    $diff = $goalsFor - $goalsAgainst;

    $stmt = $pdo->prepare("
        UPDATE teams SET
            points            = points + ?,
            goals_for         = goals_for + ?,
            goals_against     = goals_against + ?,
            goals_difference  = goals_difference + ?,
            wins              = wins + ?,
            draws             = draws + ?,
            loses             = loses + ?,
            played            = played + 1
        WHERE id = ?
    ");
    $stmt->execute([$points, $goalsFor, $goalsAgainst, $diff, $win, $draw, $lose, $teamId]);
}

function reverseTeamStats($pdo, $teamId, $goalsFor, $goalsAgainst) {
    $points = 0; $win = 0; $draw = 0; $lose = 0;

    if ($goalsFor > $goalsAgainst) { $points = -3; $win = -1; }
    elseif ($goalsFor == $goalsAgainst) { $points = -1; $draw = -1; }
    else { $lose = -1; }

    $diff = $goalsFor - $goalsAgainst;

    $stmt = $pdo->prepare("
        UPDATE teams SET
            points            = points + ?,
            goals_for         = goals_for - ?,
            goals_against     = goals_against + ?,
            goals_difference  = goals_difference + ?,
            wins              = wins + ?,
            draws             = draws + ?,
            loses             = loses + ?,
            played            = played - 1
        WHERE id = ?
    ");
    $stmt->execute([$points, $goalsFor, $goalsAgainst, $diff, $win, $draw, $lose, $teamId]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $team1_score = (int) $_POST["team1_score"];
    $team2_score = (int) $_POST["team2_score"];

    try {
        $pdo->beginTransaction();

        if ($match['team1_goals'] !== null && $match['team2_goals'] !== null) {
            reverseTeamStats($pdo, $match['team1_id'], $match['team1_goals'], $match['team2_goals']);
            reverseTeamStats($pdo, $match['team2_id'], $match['team2_goals'], $match['team1_goals']);
        }

    $stmt = $pdo->prepare("
        UPDATE matches
        SET team1_goals = ?,
            team2_goals = ?,
            is_played = 1
        WHERE id = ?
    ");
    $stmt->execute([$team1_score, $team2_score, $id]);

        updateTeamStats($pdo, $match['team1_id'], $team1_score, $team2_score);
        updateTeamStats($pdo, $match['team2_id'], $team2_score, $team1_score);

        $pdo->commit();
        header("Location: matches.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
    }
}
?>
<form method="post" class="con container p-0 mt-5 rounded-3">
    <div class="card border-0">
        <div class="card-header bg-success border-0">
            <h3 class="text-white m-0">Add match score</h3>
        </div>
    </div>
    <div class="d-flex justify-content-center p-3 position-relative">
        <div class="d-flex align-items-center justify-content-end w-50">
            <?= htmlspecialchars($match['team1_name']) ?>
            <img width="30" class="team-image mx-2" src="uploads/<?= $match['team1_image'] ?>" alt="">
        </div>
        <div class="score fw-bold d-flex text-center mx-2 align-items-center">
            <input min="0" class="form-control" name="team1_score" type="number" require>
            <span class="mx-2"> - </span>
            <input min="0" class="form-control" name="team2_score" type="number" require>
        </div>
        <div class="d-flex align-items-center justify-content-start w-50">
            <img width="30" class="team-image mx-2" src="uploads/<?= $match['team2_image'] ?>" alt="">
            <?= htmlspecialchars($match['team2_name']) ?>
        </div>
        <button class="add btn text-light bg-success position-absolute">Add</button>
    </div>
</form>
    
</body>
</html>