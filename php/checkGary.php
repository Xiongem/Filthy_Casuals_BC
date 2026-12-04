<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST["userID"];

    $sql2 = "SELECT * FROM `leaderboard` WHERE `user_id` = $userID";
    $result2 = $_SESSION["conn"]->query($sql2);
        $leaderboard = $result2->fetch_assoc();

        if (isset($leaderboard["oldRank"])) {
            $oldRank = $leaderboard["oldRank"];
        }
        if (isset($leaderboard["newRank"])) {
            $newRank = $leaderboard["newRank"];
        }

    if (isset($leaderboard["newRank"]) && isset($leaderboard["newRank"])) {
        if ($oldRank < $newRank && $oldRank >= 0) {
            echo 1; // Gary appeared
        }
    }

$stmt2 = $_SESSION["conn"] -> prepare("UPDATE `leaderboard` SET `oldRank` = ? WHERE `user_id` = ?");
    $stmt2->bind_param("ii", 
                        $newRank,
                        $userID);

    $stmt2->execute();

    exit();