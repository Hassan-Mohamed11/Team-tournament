<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./matches.css?v=<?php echo time(); ?>">
</head>
<body>

<?php 
    include "header.php";
    include "connection.php";

    $date = isset($_POST["current-date"]) ? $_POST["current-date"] : date('Y-m-d');

?>


<div class="container border-0 mt-5">
    <form method="post" class="date-filter d-flex my-5 text-light rounded-3 align-items-center p-0">
        <div class="right-part p-2 d-flex align-items-center justify-content-start w-100">
            <input style="width: 144px;" value="<?= date('Y-m-d') ?> " onchange="this.form.submit()" name="current-date" class="mx-3 form-control border-0" type="date">
            <h3 class="m-0 fw-medium"><?= date('M d',(strtotime($date))) ?></h3>
        </div>
    </form>
    <div class="card shadow-sm rounded-4 overflow-hidden w-100 border-0">
        <div class="card-header text-white fw-bold fs-6 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <img width="28" src="./images/league.png" alt=""> Premier League
                </div>
                <h6 class="recent m-0">Recentley Played</h6>
            </div>
        </div>
        <table class="table table-striped text-center align-middle">
            <tbody>
                <?php

                $matches = $pdo->prepare("
                    SELECT m.*,
                        t1.name AS team1_name,
                        t1.image AS team1_image,
                        t2.name AS team2_name,
                        t2.image AS team2_image
                    FROM matches m
                    JOIN teams t1 ON m.team1_id = t1.id
                    JOIN teams t2 ON m.team2_id = t2.id
                    WHERE DATE(m.match_date) = :date AND m.is_played = 1
                    ORDER BY m.match_date ASC
                ");

                $matches->execute([':date' => $date]);
                $matches = $matches->fetchAll();
                                
                ?>
                <?php
                
                if (empty($matches)): ?>
                    <tr>
                        <td class="text-center">No matches on this day!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($matches as $match):
                        ?>
                        <tr class="row-data">
                            <td>
                                <div class="d-flex justify-content-center">
                                    <div class="d-flex align-items-center justify-content-end w-50">
                                        <?= htmlspecialchars($match['team1_name']) ?>
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $match['team1_image'] ?>" alt="">
                                    </div>
                                    <div class="score fw-bold text-center d-flex align-items-center justify-content-center">
                                        <span><?= $match['team1_goals'] ?> - <?= $match['team2_goals'] ?></span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-start w-50">
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $match['team2_image'] ?>" alt="">
                                        <?= htmlspecialchars($match['team2_name']) ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="container d-flex flex-column border-0 mt-5">
    <div class="card shadow-sm rounded-4 overflow-hidden w-100 border-0">
        <div class="card-header text-white fw-bold fs-6 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <img width="28" src="./images/league.png" alt=""> Premier League
                </div>
                <h6 class="recent m-0">Upcoming</h6>
            </div>
        </div>
        <table class="table table-striped text-center align-middle">
            <tbody>
                <?php
                
                $upcoming_matches = $pdo->prepare("
                    SELECT m.*,
                        t1.name AS team1_name,
                        t1.image AS team1_image,
                        t2.name AS team2_name,
                        t2.image AS team2_image
                    FROM matches m
                    JOIN teams t1 ON m.team1_id = t1.id
                    JOIN teams t2 ON m.team2_id = t2.id
                    WHERE DATE(m.match_date) = :date AND m.is_played = 0
                    ORDER BY m.match_date ASC
                ");

                $upcoming_matches->execute([':date' => $date]);
                $upcoming_matches = $upcoming_matches->fetchAll();
                
                if(empty($upcoming_matches)): ?>
                    <tr>
                        <td class="text-center">No matches on this day!</td>
                    </tr>
                <?php else: ?>
                    <?php             
                    foreach($upcoming_matches as $upcoming_match): 

                    ?>
                        <tr class="row-data">
                            <td class="position-relative">
                                <div class="position-absolute">
                                    <a class="btn btn-success" href="add_score.php?id=<?= $upcoming_match["id"] ?>">+</a>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <div class="d-flex align-items-center justify-content-end w-25">
                                        <?= htmlspecialchars($upcoming_match['team1_name']) ?>
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $upcoming_match['team1_image'] ?>" alt="">
                                    </div>
                                    <div class="date fw-medium text-center d-flex align-items-center w-auto">
                                        <span class="time"><?= date('g:i A', strtotime($upcoming_match['match_date'])) ?></span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-start w-25">
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $upcoming_match['team2_image'] ?>" alt="">
                                        <?= htmlspecialchars($upcoming_match['team2_name']) ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a class="add-match btn btn-success my-2" href="add_match.php">Add Match</a>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php include "footer.php" ?>
</body>
</html>