<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/login.php">
    <title>Login</title>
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
    <div class="wrapper">
        <div class="wrapper-content">
            <div class="title-wrapper">
                <h1>Login</h1>
            </div>
            <!-- <form method="post" action="#"> -->
                <div class="input-wrapper spacing">
                    <label for="email" class="labels">Email:</label>
                    <input type="email"
                        name="email"
                        id="email"
                        class="inputs"
                        required>
                </div>

                <div class="input-wrapper spacing">
                    <label for="password" class="labels">Password:</label>
                    <input type="password"
                        name="password"
                        id="password"
                        class="inputs"
                        required>
                </div>
                <div class="button-wrapper">
                    <button type="submit" id="loginButton" class="inputs buttons" onclick="login()">Login</button>
                </div>
            <!-- </form> -->
            <div class="link-wrapper spacing">
                <a href="onetimePasscode.php">Account Creation</a>
                <a href="forgotPassword.php">Forgot Password?</a>
            </div>

            <div class="warning" id="error"></div>
        </div>
    </div>
    <script>
        function login() {
            var email = $("#email").val();
            var password = $("#password").val();

            $.ajax({
                url: "php/login.php",
                method: "post",
                data: {
                    email:email,
                    password:password
                },
                success:function(result) {
                    if (result == 1) {
                        window.location.href = "/index.php";                        
                    } else if (result == 2) {
                        $("#error").text("This account does not exist");
                        setTimeout(clearError, 3000);
                    } else if (result == 3) {
                        $("#error").text("This account has not been verified. Please check your email and try again");
                        setTimeout(clearError, 3000);
                    } else if (result == 4) {
                        $("#error").text("Email or password is incorrect. Please try again");
                        setTimeout(clearError, 3000);
                    } else {
                        $("#error").text(result);
                        setTimeout(clearError, 10000);
                    }
                }
            })
        }
        function clearError() {
            $("#error").text("");
        }
    </script>
</body>
</html>