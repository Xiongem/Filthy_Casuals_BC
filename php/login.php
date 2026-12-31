<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

$is_invalid = false;

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

//query
$sql = sprintf("SELECT * FROM users
                WHERE email = '%s'",
                $_SESSION["conn"]->real_escape_string($_POST["email"]));

$result = $_SESSION["conn"]->query($sql);

$user = $result->fetch_assoc();

if ($user) {
    if ($user["verified"] == 1) {
        if (password_verify($_POST["password"], $user["password_hash"]) ){

            // session_start();
            $_SESSION["admin"] = $user["admin"];
            $_SESSION['loggedin'] = true;
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["timezone"] = $user["timezone"];

            echo "1";
            exit;
        } else {
            echo "4";
        }
    } else {
        echo "3";
    }
} else {
    echo "2";
}

$is_invalid = true;
