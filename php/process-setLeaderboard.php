<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$month = $_POST["month"];
$year = date('y');
$overall = $_POST["overall"];
$yabai = $_POST["yabai"];
$hayai = $_POST["hayai"];
$futsuu = $_POST["futsuu"];
$goro = $_POST["goro"];

