<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$type = $_POST["type"];

$recID = $_POST["recID"];      

$sql = "SELECT * FROM `friendRecs` WHERE `rec_id` = $recID";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();
        $likeNum = $rec["like_num"];
        $loveNum = $rec["love_num"];

if ($type == 'like') {
    $likeNum++;

    $stmt = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `like_num` = ? WHERE rec_id = ?");
    $stmt -> bind_param("ii", 
                            $likeNum,
                            $recID);

    if ($stmt -> execute() && $stmt -> affected_rows > 0) {
        echo 1;
    } else {
        echo "failed to update like" . $stmt -> error;
    }
} elseif ($type == 'heart') {
    $loveNum++;

    $stmt = $_SESSION["conn"]->prepare("UPDATE `friendRecs` SET `love_num` =? WHERE rec_id = ?");
        $stmt -> bind_param("ii",
                                $loveNum,
                                $recID);

    if ($stmt -> execute() && $stmt -> affected_rows > 0) {
        echo 2;
    } else {
        echo "failed to update love" . $stmt -> error;
    }
}