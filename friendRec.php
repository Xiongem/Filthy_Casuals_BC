<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
forceLogin();

$userID = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE user_id = $userID";
    $result = $_SESSION["conn"]->query($sql);
    $user = $result->fetch_assoc();
        $admin = $user["admin"];

$genre = array("fiction", "nonfiction", "short_story", "fanfic", "poetry", "novella", "academic", "young_adult", "comic", "other");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/friendRec.php">
    <title>Friend Recs</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/friendRecs.css">
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <header>
        <?= makeNav() ?>
    </header>
    <div class="wrapper">
        <div class="button-wrapper">
            <div class="buttons">Set Recs</div>
        </div>
        <div class="key-wrapper">
            <div class="key-content">
                <ion-icon class="star" name="star" size="large"></ion-icon>
                <p> = </p>
                <p># of times read</p>
            </div>
            <div class="key-content">
                <ion-icon class="thumb" name="thumbs-up" size="large"></ion-icon>
                <p> = </p>
                <p># of times liked</p>
            </div>
            <div class="key-content">
                <ion-icon class="heart" name="heart" size="large"></ion-icon>
                <p> = </p>
                <p># of times loved</p>
            </div>
            <div class="key-content">
                <ion-icon class="upvote" name="arrow-up-circle" size="large"></ion-icon>
                <p> = </p>
                <p># of times upvoted</p>
            </div>
        </div>
        <div class="search-wrapper">
            <div class="search-content">
                <h3>Search Titles:</h3>
                <input class="inputs searchRecs" id="searchTitles" onkeyup="search('title', this.value)">
            </div>
            <div class="search-content">
                <h3>Search Authors:</h3>
                <input class="inputs searchRecs" id="searchAuthors" onkeyup="search('author', this.value)">
            </div>
            <div class="search-content" id="genreToggle">
                <h3>Sort by Genre:</h3>
                <label class="switch">
                    <input type="checkbox" onchange="toggleSort()">
                    <span class="slider round"></span>
                </label>
            </div>
        </div>
    </div>
    
    <script>
        
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>