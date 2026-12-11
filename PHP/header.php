<?php
// HEADER FILE
// Shared by every page. It contains the HTML head and the menu.
// Each page sets $pageTitle before including this file.
$pageTitle = isset($pageTitle) ? $pageTitle : "PokéWorld";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <!-- Bootstrap CSS: provides ready-made responsive layout and navigation styles. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Our own CSS: controls the PokéWorld colors and custom design. -->
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
<header class="top-header">
    <!-- Bootstrap navbar keeps the menu usable on phones and computers. -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container navigation">
            <a class="logo navbar-brand" href="index.php">POKÉWORLD</a>

            <!-- This button opens and closes the menu on smaller screens. -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainMenu" aria-controls="mainMenu"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Website links -->
            <div class="collapse navbar-collapse" id="mainMenu">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php#home">Home</a>
                    <a class="nav-link" href="index.php#pokemon">Pokémon</a>
                    <a class="nav-link" href="types.php">Types</a>
                    <a class="nav-link" href="index.php#regions">Regions</a>
                    <a class="nav-link" href="evolution.php">Evolution</a>
                    <a class="nav-link" href="quiz.php">Quiz</a>
                </div>
            </div>
        </div>
    </nav>
</header>
