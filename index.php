<?php require_once('function.php') ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Overwatch Skins</title>
    <link rel="stylesheet" href="css/style.css" type="text/css"/>
    <link rel="icon" type="image/x-icon" href="image/logo.webp">
</head>
<body id="main-page">
    <h1>Overwatch Skins</h1>
    <div id="navigation">
        <?php include('template/nav_link.php'); ?>
    </div>
    <div class="static-recap">
        <a class="static" href="image/Overwatch_Skins.webp" target="_blank">Overwatch Skins Static Recap</a>
        <a class="static" href="image/Legacy_Skins.webp" target="_blank">Legacy Skins Static Recap</a>
        <a class="static" href="image/Base_Skins.webp" target="_blank">Basic Skins Static Recap</a>
        <a class="static" href="image/All_Skins.webp" target="_blank">All Skins Static Recap</a>
        <a class="static" href="image/Season_Skins.webp">Season Skins Static Recap</a>
    </div>
    <?php include('template/hero_selection.php') ?>
    <p>Visualization of skins distribution in Overwatch with settings and filters to customize the visual.</p>
    <p>Exclusive Korean and Chinese skins can be viewed here : <a href="https://taloncf.xiaoyouwanshiwu.com/skins">Talon Archives</a></p>
    <p>Report issues or suggest features on <a href="https://github.com/ValentinZeller/overwatch_skins/issues">GitHub</a></p>
    <p>Last update: 23/12/2026 - 2026 Season 6</p>
    <footer>
        <p>Created by <a href="https://github.com/ValentinZeller">Foxy_Jr</a></p>
    </footer>
</body>
</html>