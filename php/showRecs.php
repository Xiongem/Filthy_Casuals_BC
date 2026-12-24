<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

if (isset($_SESSION["user_id"])) {
    $userID = $_SESSION["user_id"];
} else {
    $userID = "none";
}

$admin = $_SESSION["admin"];
$genreState = $_POST["genre"];

if ($genreState == 1) {
    foreach ($genre as $value) {
        $fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE genre = $value ORDER BY `title` DESC");
            $row = mysqli_num_rows($fetch_query);
            if($row>0) {
                while($rec = mysqli_fetch_array($fetch_query)) {
                    $title = $rec["title"];
                    $author = $rec["author"];
                }
            }
    }
} else {

}

