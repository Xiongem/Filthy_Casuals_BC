<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_SESSION["user_id"];

$timezone = $_SESSION["timezone"];
date_default_timezone_set("$timezone");

$year = date('y');

if ($_POST["title_1"] !== "") {
    $stmt1 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `title` = ?, 
                                                                `author` = ?, 
                                                                `url` = ?,
                                                                `genre` = ?
                                                            WHERE `user_id` = ?");
    $stmt1 -> bind_param("ssssi", 
                        $_POST["title_1"],
                        $_POST["author_1"],
                        $_POST["url_1"],
                        $_POST["genre_1"], 
                        $userID);

    if ($stmt1 -> execute() && $stmt1 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 1st recommendation" . $stmt1 -> error;
    }
}

if ($_POST["title_2"] !== "") {
    $stmt2 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `title` = ?, 
                                                                `author` = ?, 
                                                                `url` = ?,
                                                                `genre` = ?
                                                            WHERE `user_id` = ?");
    $stmt2 -> bind_param("ssssi", 
                        $_POST["title_2"],
                        $_POST["author_2"],
                        $_POST["url_2"],
                        $_POST["genre_2"], 
                        $userID);

    if ($stmt2 -> execute() && $stmt2 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 2nd recommendation" . $stmt2 -> error;
    }
}

if ($_POST["title_3"] !== "") {
    $stmt3 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `title` = ?, 
                                                                `author` = ?, 
                                                                `url` = ?,
                                                                `genre` = ?
                                                            WHERE `user_id` = ?");
    $stmt3 -> bind_param("ssssi", 
                        $_POST["title_3"],
                        $_POST["author_3"],
                        $_POST["url_3"],
                        $_POST["genre_3"], 
                        $userID);

    if ($stmt3 -> execute() && $stmt3 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 3rd recommendation" . $stmt3 -> error;
    }
}

if ($_POST["title_4"] !== "") {
    $stmt4 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `title` = ?, 
                                                                `author` = ?, 
                                                                `url` = ?,
                                                                `genre` = ?
                                                            WHERE `user_id` = ?");
    $stmt4 -> bind_param("ssssi", 
                        $_POST["title_4"],
                        $_POST["author_4"],
                        $_POST["url_4"],
                        $_POST["genre_4"], 
                        $userID);

    if ($stmt4 -> execute() && $stmt4 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 4th recommendation" . $stmt4 -> error;
    }
}

if ($_POST["title_5"] !== "") {
    $stmt5 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `title` = ?, 
                                                                `author` = ?, 
                                                                `url` = ?,
                                                                `genre` = ?
                                                            WHERE `user_id` = ?");
    $stmt5 -> bind_param("ssssi", 
                        $_POST["title_5"],
                        $_POST["author_5"],
                        $_POST["url_5"],
                        $_POST["genre_5"], 
                        $userID);

    if ($stmt5 -> execute() && $stmt5 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 5th recommendation" . $stmt5 -> error;
    }
}

header("Location: /friendRec.php");
    exit;