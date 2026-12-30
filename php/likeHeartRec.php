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
        $likeNum_old = $rec["like_num"];
        $loveNum_old = $rec["love_num"];

if ($type == 'like') {
    $likeNum_new = $likeNum_old++;

    $stmt = $_SESSION["conn"]->prepare("UPDATE `friendRecs` SET like_num =? WHERE rec_id = ?");
        $stmt -> bind_param("ii",
                                $likeNum_new,
                                $recID);

    if ($stmt -> execute() && $stmt -> affected_rows > 0) {
        echo 1;
    } else {
    //    die ($stmt -> error);
        echo "hello";
    }

    $stmt1 = $_SESSION['conn'] -> prepare("UPDATE `friendRecs` SET `like_num` = ? WHERE rec_id = ?");
    $stmt1 -> bind_param("ii", 
                            $likeNum_new,
                            $recID);

    if ($stmt1 -> execute() && $stmt1 -> affected_rows > 0) {
        
    } else {
        echo "failed to update like" . $stmt1 -> error;
    }
} elseif ($type == 'heart') {
    $loveNum_new = $loveNum_old++;

    $stmt = $_SESSION["conn"]->prepare("UPDATE `friendRecs` SET love_num =? WHERE rec_id = $recID");
        $stmt -> bind_param("i",
                                $loveNum_new);

    if ($stmt -> execute() && $stmt -> affected_rows > 0) {
        echo 1;
    } else {
        echo ($stmt -> error);
    }
}