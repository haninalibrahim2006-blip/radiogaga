<?php
include("inc/functions.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Benjamin Porobic">
    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="topbar">
    <!-- Logo -->
    <a class="logo" href="index.php">Radio Gaga</a>

    <!-- Menu uit database -->
    <?php displayNavigation(); ?>
</header>

<main class="home">
    <h1>Home</h1>
    <h2>Welkom 🎧</h2>
    <p>Op deze website kan je albums kiezen en nummers afspelen.</p>

    <a class="btn" href="playlist.php">Ga naar Playlist</a>
</main>

</body>
</html>
