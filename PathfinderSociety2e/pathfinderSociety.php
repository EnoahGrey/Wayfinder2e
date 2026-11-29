<?php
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
        <style>
            .listContainer {
                text-align: center;
            }
            .centeredList {
                display: inline-block;
                text-align: left;
                width: 60%;
            }
            .centeredList li {
                margin-bottom: 10px;
            }
        </style>
        <h1>About Pathfinder 2e</h1><br>
        <p class="centeredList">
            Pathfinder 2e (Pathfinder Second Edition) is a fantasy tabletop roleplaying game published by Paizo that launched in 2019. 
            Originally rooted in Dungeons & Dragons 3rd/3.5 edition, it is a distinct overhaul that emphasizes tactical combat, deep 
            character customization, and structured rules for Game Masters.
        </p><br><br>
        <h2>Core Mechanics</h2><br>
        <p class="listContainer">
            <ul class="centeredList">
                <li>Dice & Degrees of Success: Players roll a 20-sided die (d20), add modifiers, and compare the total to a Difficulty Class (DC). Beating or missing a DC by 10 or more shifts results between critical success, success, failure, and critical failure.</li>
                <li>Three-Action Economy: During combat encounters, each character gets three actions per turn (plus reactions) to move, strike, cast spells, or use abilities, with a multiple-attack penalty applied to repeated attacks.</li>
                <li>Proficiency Ranks: Character abilities scale across ranks—untrained, trained, expert, master, and legendary—often adding character level plus a rank bonus.</li>
                <li>Modes of Play: Gameplay shifts between encounters (tactical combat), exploration (traveling and investigating), and downtime (crafting, earning income, and long-term projects).</li>
            </ul>            
        </p><br><br>
        <h2>Character Creation & Progression</h2><br>
        <p class="listContainer">
            <ul class="centeredList">
                <li>Customization: Players build characters using ancestry, heritage, background, class, skills, and feats across levels 1–20.</li>
                <li>Remaster Project: Paizo's remastered rulebooks (such as Player Core and GM Core) update rules presentation and errata while remaining compatible with existing Pathfinder 2e material.</li>
                <li>Resources: Official rules are available for free online via Paizo for getting started and community/reference hubs like Archives of Nethys.</li>
            </ul>
        </p>
    </main>
    <footer><?php include '../includes/footer.php'; ?></footer>
</body>
</html>