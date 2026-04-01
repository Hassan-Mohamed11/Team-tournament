<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goal Mate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">
</head>
<body style="position: relative;">

<?php include "connection.php"; ?>

<!--header-->

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="fw-medium fs-2 text-decoration-none my-2" style="color: #35A166;" class="navbar-brand" href="index.php">GoalMate</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <img width="30" src="./images/menu.png" alt="">
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a style="color: #35A166;" class="nav-link active fw-medium fs-5" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a style="color: #35A166;" class="nav-link fw-medium fs-5" href="standings.php">Standings</a>
        </li>
        <li class="nav-item">
          <a style="color: #35A166;" class="nav-link fw-medium fs-5" href="matches.php">Matches</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!--carousel-->

<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500" data-bs-pause="hover">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./images/solanke.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./images/potm.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./images/title-race.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./images/chelsea.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- matches tables -->

<div class="container border-0 mt-5">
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

                $matches = $pdo->query("
                    SELECT m.*,
                        t1.name AS team1_name,
                        t1.image AS team1_image,
                        t2.name AS team2_name,
                        t2.image AS team2_image
                    FROM matches m
                    JOIN teams t1 ON m.team1_id = t1.id
                    JOIN teams t2 ON m.team2_id = t2.id
                    WHERE m.is_played = 1
                    ORDER BY m.match_date ASC
                ")->fetchAll();

                                
                ?>
                <?php
                
                if (empty($matches)): ?>
                    <tr>
                        <td class="text-center">No matches found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($matches as $match):
                            if ($match['match_date'] == date('Y-m-d')) {
                                $match['date'] == "Today";
                            }
                        ?>
                        <tr class="row-data">
                            <td>
                                <div class="d-flex justify-content-center">
                                    <div class="d-flex align-items-center justify-content-end w-50">
                                        <?= htmlspecialchars($match['team1_name']) ?>
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $match['team1_image'] ?>" alt="">
                                    </div>
                                    <div class="score fw-bold text-center mx-2 d-flex flex-column">
                                        <span><?= $match['team1_goals'] ?> - <?= $match['team2_goals'] ?></span>
                                        <h6 class="date m-0"><?= date('M d', strtotime($match['match_date'])) ?></h6>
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
                
                $upcoming_matches = $pdo->query("
                    SELECT m.*,
                        t1.name AS team1_name,
                        t1.image AS team1_image,
                        t2.name AS team2_name,
                        t2.image AS team2_image
                    FROM matches m
                    JOIN teams t1 ON m.team1_id = t1.id
                    JOIN teams t2 ON m.team2_id = t2.id
                    WHERE m.is_played = 0
                    ORDER BY m.match_date ASC
                ")->fetchAll();
                
                if(empty($upcoming_matches)): ?>
                    <tr>
                        <td class="text-center">No matches found</td>
                    </tr>
                <?php else: ?>
                    <?php         
                    foreach($upcoming_matches as $upcoming_match): 
                        $matchDate = date('Y-m-d', strtotime($upcoming_match['match_date'])) == date('Y-m-d')
                            ? "Today"
                            : date('M d', strtotime($upcoming_match['match_date']));    
                    ?>
                        <tr class="row-data">
                            <td class="">
                                <div class="d-flex justify-content-center">
                                    <div class="d-flex align-items-center justify-content-end w-25">
                                        <?= htmlspecialchars($upcoming_match['team1_name']) ?>
                                        <img width="30" class="team-image mx-2" src="uploads/<?= $upcoming_match['team1_image'] ?>" alt="">
                                    </div>
                                    <div class="score fw-medium text-center d-flex flex-column w-auto">
                                        <span class="time"><?= date('g:i A', strtotime($upcoming_match['match_date'])) ?></span>
                                        <h6 class="date m-0"><?= $matchDate ?></h6>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<footer style="background-color: #35A166;" class="py-3 mt-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
        <li class="nav-item"><a href="index.php" class="nav-link px-2 text-light">Home</a></li>
        <li class="nav-item"><a href="standings.php" class="nav-link px-2 text-light">Standings</a></li>
        <li class="nav-item"><a href="matches.php" class="nav-link px-2 text-light">Matches</a></li>
    </ul>
    <p class="text-center text-light">© 2026 GoalMate</p>
</footer>

</body>

</html>