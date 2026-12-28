<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST['userID'];

$sql = "SELECT * FROM `friendRecs` WHERE `user_id` = '$userID'";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();
        if (isset($rec)) {

        }

$fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE `year` = $year AND `user_id` = $userID");
        $row = mysqli_num_rows($fetch_query);
        if($row>0) {
            while($rec = mysqli_fetch_array($fetch_query)) {



            }
        } else {
            
        }