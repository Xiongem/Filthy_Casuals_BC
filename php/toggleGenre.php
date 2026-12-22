<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST["userID"];
$toggle = $_POST["toggle"];

echo $toggle;

// if ($toggle == "checked") {
//     $stmt = $_SESSION["conn"]->prepare("UPDATE `users` SET `genre` = 0 WHERE `user_id` = ?");
//         $stmt -> bind_param("i",
//                                 $userID);
// } elseif ($toggle == "unchecked") {
//     $stmt = $_SESSION["conn"]->prepare("UPDATE `users` SET `genre` = 1 WHERE `user_id` = ?");
//         $stmt -> bind_param("i",
//                                 $userID);
// }

// if ($stmt -> execute() && $stmt -> affected_rows >0) {
//     echo "successfully toggled genre";
// } else {
//     echo "failed to toggle genre" . $stmt -> error;
// }