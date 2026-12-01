<?php
session_start(); //prevents people from typing in page addresses and accessing without logging in

    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivium</title>
    <link><?php include '../includes/styleLink.php'; ?></link>
</head>
<body>
    <header><?php include '../includes/header.php'; ?></header>
    <nav class="navbar"><?php include '../includes/nav.php'; ?></nav>
    <main>
        <p> Admin things here </p>
    </main>
    <footer><?php include '../includes/footer.php'; ?></footer>
</body>
</html>