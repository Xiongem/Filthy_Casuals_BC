<?php
$token = $_GET["token"];
$token_hash = hash("sha256", $token);

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$sql = "SELECT verification_hash, verification_expires_at FROM users WHERE verification_hash = ?";
    $stmt = $_SESSION["conn"] -> prepare($sql);
    $stmt->bind_param("s", 
                        $token_hash);
    $stmt -> execute() ;

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

// if (strtotime($user["verification_expires_at"]) <= time()) {
//     die("token has expired");
// }

if ($user["verification_hash"] === $token_hash) {
    $verified = 1;
    $userID = $_SESSION["user_id"];

    $sql = "UPDATE users SET verified = ?, verification_hash = NULL, verification_expires_at = NULL WHERE user_id = ?";
        $stmt = $_SESSION["conn"] -> prepare($sql);
        $stmt->bind_param("ii", 
                                $verified, 
                                $userID);
        

    $stmt2 = $_SESSION["conn"]->prepare("DELETE FROM `oneTimePasscodes` WHERE `user_id` = ?");
        $stmt2->bind_param("i",
                            $userID);
        
        $stmt2 -> execute();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/verify-email.php">
    <title>Verification Sent</title>
    <!-- <link rel="stylesheet" type="text/css" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/login.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/login.css"); ?>' />
    <!-- <link rel="stylesheet" type="text/css" href="css/login.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="javascript/scripts.js"></script>
    <script src="https://use.fontawesome.com/fe459689b4.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
   <?= makeNav() ?>
    <div class="login-wrapper">
        <div class="login-content">
            <h1 class="title">Account Creation</h1>
            <?php if ($stmt -> execute() && $stmt -> affected_rows > 0) {?>
                <p class="spacing">Thank you for creating an account with us! <br>
                    Your email has been verified. <br>
                    You can now log in to your account.
                </p>
            <?php } else {?>
                <p class="spacing">
                    There was an issue verifying your account. 
                    (Error -> <?= $stmt -> error?>)
                    <br>
                    Please try again or contact a site admin on discord.
                </p>
            <?php } ?>
        </div>
    </div>

    <div class="login-wrapper spacing">
        <a href="login.php">Back to Login</a>
    </div>
</body>
</html>