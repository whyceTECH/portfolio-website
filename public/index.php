<?php
require_once '../src/templates/header.php';
require_once '../src/data/projects.php';
require_once '../src/templates/footer.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Portfolio</title>
</head>
<body>

    <header>
        <?php include '../src/templates/header.php'; ?>
    </header>

    <main>
        <h1>My Portfolio</h1>
        <div class="project-container">
            <?php foreach ($projects as $project): ?>
                <?php include '../src/templates/project-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <?php include '../src/templates/footer.php'; ?>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>