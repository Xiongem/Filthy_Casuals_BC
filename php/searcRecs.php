<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

if (isset($_SESSION["user_id"])) {
    $userID = $_SESSION["user_id"];
} else {
    $userID = "none";
}

$admin = $_SESSION["admin"];
$genreState = $_POST["genre"];

$sql = "SELECT * FROM `friendRecs`";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();

$searchArea = $_POST["area"];
$searchValue = $_POST["value"];

if ($genreState == 1) {
    
} else {
    if ($searchArea == "title") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `title` LIKE '%$searchValue%' 
                                                ORDER BY `title` DESC");
    } elseif ($searchArea == "author") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `author` LIKE '%$searchValue%' 
                                                ORDER BY `title` DESC");
    }
}

if ($genreState == 1) {
    if ($searchArea == "title") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `title` LIKE '%$searchValue%' 
                                                ORDER BY `genre` DESC");
    } elseif ($searchArea == "author") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `author` LIKE '%$searchValue%' 
                                                ORDER BY `genre` DESC");
    }
    ?>
    <div class="table-row-genre table-head">
        <div class="table-header">
            <h2>Title</h2>
            <ion-icon size="large" name="caret-down-outline" onclick="selectRecTpye('title')"></ion-icon>
            <ion-icon size="large" class="hide" name="caret-up-outline"></ion-icon>
        </div>
        <div class="table-header">
            <h2>Author</h2>
            <ion-icon size="large" class="hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" name="caret-up-outline" onclick="selectRecTpye('author')"></ion-icon>
        </div>
        <div class="table-header">
            <h2>Recommender</h2>
            <ion-icon size="large" class="hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" name="caret-up-outline" onclick="selectRecTpye('username')"></ion-icon>
        </div>
    </div>
<?php
    if (isset($rec)) {
        foreach ($genre as $value) {

