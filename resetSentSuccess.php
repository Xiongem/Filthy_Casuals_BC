<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/resetSentSuccess.php">
    <title>Reset Password</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/login.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/login.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/login.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div class="reset-wrapper">
        <div class="reset-content">
            <h1 class="spacing">Hazzah!</h1>
            <h2>Your request went through successfully! Check your inbox for further instructions</h2>
            <a href="login.php" class="spacing">
                <div class="buttons">Return to Login</div>
            </a>
        </div>
    </div>
</body>
</html>