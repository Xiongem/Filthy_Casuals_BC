<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$recID = $_POST["recID"];

$search = $_POST["search"];

$stmt = $_SESSION["conn"] -> prepare("SELECT `title` `rec_id` FROM friendRecs WHERE `title` = ?");
    $stmt -> bind_param("s",
                            $search);

$stmt->execute();
    $result = $stmt->get_result();

    if ($result -> num_rows > 0) {
        $rec = $result->fetch_assoc();
        $recID = $rec["rec_id"];

        echo $recID;
    } else {
        echo 0;
    }