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

$searchArea = $_POST["area"];
$searchValue = $_POST["value"];

if ($genreState == 1) {

}