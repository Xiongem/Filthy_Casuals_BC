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

$sort = $_POST["sort"];

$genre = array("fiction", "nonfiction", "short_story", "fanfic", "poetry", "novella", "academic", "young_adult", "comic", "other");

if ($genreState == 1) {


    if ($sort == "title") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs`
                                                WHERE `title` LIKE '%$searchValue%' 
                                                ORDER BY `genre` DESC");
    } elseif ($sort == "author") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `author` LIKE '%$searchValue%' 
                                                ORDER BY `genre` DESC");
    } elseif ($sort == "username") {
        $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                FROM `friendRecs` 
                                                WHERE `username` LIKE '%$searchValue%' 
                                                ORDER BY `genre` DESC");
    }
} else {

}