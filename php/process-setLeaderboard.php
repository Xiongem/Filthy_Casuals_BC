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

if ($overall !== 0) {
    $sql = "SELECT `username` FROM `users` WHERE user_id = $overall";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $overallName = $user["username"];
} else {
    $overallName = "none";
}

if ($yabai !== 0) {
    $sql = "SELECT `username` FROM `users` WHERE user_id = $yabai";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $yabaiName = $user["username"];
} else {
    $yabaiName = "none";
}

if ($hayai !== 0) {
    $sql = "SELECT `username` FROM `users` WHERE user_id = $hayai";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $hayaiName = $user["username"];
} else {
    $hayaiName = "none";
}

if ($futsuu !== 0) {
    $sql = "SELECT `username` FROM `users` WHERE user_id = $futsuu";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $futsuuName = $user["username"];
} else {
    $futsuuName = "none";
}

if ($goro !== 0) {
    $sql = "SELECT `username` FROM `users` WHERE user_id = $goro";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $goroName = $user["username"];
} else {
    $goroName = "none";
}

echo $goro . " " . $goroName;

// $stmt = $_SESSION["conn"] -> prepare("INSERT INTO `monthlyRankings` ( `month`,
//                                                                         `year`,
//                                                                         overall_id,
//                                                                         overall_name,
//                                                                         yabai_id,
//                                                                         yabai_name,
//                                                                         hayai_id,
//                                                                         hayai_name,
//                                                                         futsuu_id,
//                                                                         futsuu_name,
//                                                                         goro_id,
//                                                                         goro_name)
//                                                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

//     $stmt -> bind_param("iiisisisisis",
//                         $month,
//                         $year,
//                         $overall,
//                         $overallName,
//                         $yabai,
//                         $yabaiName,
//                         $hayai,
//                         $hayaiName,
//                         $futsuu,
//                         $futsuuName,
//                         $goro,
//                         $goroName);

// if ($stmt -> execute() && $stmt -> affected_rows > 0) {
//     switch ($month) {
//         case 1:
//             $month = "January";
//             break;
        
//         case 2:
//             $month = "February";
//             break;
        
//         case 3:
//             $month = "March";
//             break;

//         case 4:
//             $month = "April";
//             break;

//         case 5:
//             $month = "May";
//             break;

//         case 6:
//             $month = "June";
//             break;

//         case 7:
//             $month = "July";
//             break;

//         case 8:
//             $month = "August";
//             break;

//         case 9:
//             $month = "September";
//             break;

//         case 10:
//             $month = "October";
//             break;

//         case 11:
//             $month = "November";
//             break;

//         case 12:
//             $month = "December";
//             break;
//     }
//     echo "winners successfully set for " . $month;
// } else {
//     echo "Something went wrong" . $stmt -> error;
// }