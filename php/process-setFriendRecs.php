<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST['userID'];

$sql = "SELECT username FROM `users` WHERE `user_id` = $userID";
    $result = $_SESSION["conn"]->query($sql);
    $user = $result->fetch_assoc();
        $username = $user["username"];

$timezone = $_SESSION["timezone"];
date_default_timezone_set("$timezone");

$year = date('y');

if (isset($_POST["title_1"]) || isset($_POST["author_1"]) || isset($_POST["url_1"])) {
    $stmt1 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt1 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_1"],
                            $_POST["author_1"],
                            $_POST["url_1"],
                            $_POST["genre_1"]);

    $stmt -> execute();
}

if (isset($_POST["title_2"]) || isset($_POST["author_2"]) || isset($_POST["url_2"])) {
    $stmt2 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt2 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_2"],
                            $_POST["author_2"],
                            $_POST["url_2"],
                            $_POST["genre_2"]);

    $stmt2 -> execute();
}

if (isset($_POST["title_3"]) || isset($_POST["author_3"]) || isset($_POST["url_3"])) {
    $stmt3 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt3 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_3"],
                            $_POST["author_3"],
                            $_POST["url_3"],
                            $_POST["genre_3"]);

    $stmt3 -> execute();
}

if (isset($_POST["title_4"]) || isset($_POST["author_4"]) || isset($_POST["url_4"])) {
    $stmt4 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt4 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_4"],
                            $_POST["author_4"],
                            $_POST["url_4"],
                            $_POST["genre_4"]);

    $stmt4 -> execute();
}

if (isset($_POST["title_5"])  || isset($_POST["author_5"]) || isset($_POST["url_5"])) {
    $stmt5 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt5 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_5"],
                            $_POST["author_5"],
                            $_POST["url_5"],
                            $_POST["genre_5"]);

    $stmt5 -> execute();
}


    header("Location: /friendRec.php");
    exit;

