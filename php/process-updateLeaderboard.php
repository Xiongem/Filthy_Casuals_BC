<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$league = $_POST["league"];
$winner = $_POST["winner"];
$month = $_POST["month"];
$year = $_POST["year"];

$sql = "SELECT username FROM users WHERE user_id = $winner";
            $result = $_SESSION["conn"] -> query($sql);
            $user = $result -> fetch_assoc();
                $username = $user["username"];

switch ($league) {
    case 'overall':
        $stmt = $_SESSION["conn"] -> prepare("UPDATE `monthlyRankings` SET overall_id = ?, overall_name = ? WHERE `month` = $month AND `year` = $year");
        break;

    case 'yabai':
        $stmt = $_SESSION["conn"] -> prepare("UPDATE `monthlyRankings` SET yabai_id = ?, yabai_name = ? WHERE `month` = $month AND `year` = $year");
        break;

    case 'hayai':
        $stmt = $_SESSION["conn"] -> prepare("UPDATE `monthlyRankings` SET hayai_id = ?, hayai_name = ? WHERE `month` = $month AND `year` = $year");
        break;

    case 'futsuu':
        $stmt = $_SESSION["conn"] -> prepare("UPDATE `monthlyRankings` SET futsuu_id = ?, futsuu_name = ? WHERE `month` = $month AND `year` = $year");
        break;

    case 'goro':
        $stmt = $_SESSION["conn"] -> prepare("UPDATE `monthlyRankings` SET goro_id = ?, goro_name = ? WHERE `month` = $month AND `year` = $year");
        break;
}

$stmt -> bind_param("is",
                        $winner,
                        $username);

if ($stmt -> execute() && $stmt -> affected_rows > 0) {
    echo "Winner successfully updated";
} else {
    echo "Error updating winner" . $stmt -> error;
}