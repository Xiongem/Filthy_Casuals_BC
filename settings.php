<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
forceLogin();

$userID = $_SESSION["user_id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/settings.php">
    <title>Settings</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/settings.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/settings.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/settings.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- <script src="https://kit.fontawesome.com/ea9288eda1.js" crossorigin="anonymous"></script> -->
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <div class="popup-wrapper hide" id="dangerPopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="closeDangerZone()"></ion-icon>
            </div>
            <div class="warning-label-wrapper">
                <h1 class="warning-label warning"><strong>Delete Your Account?</strong></h1>
            </div>
            <div class="warning-content">
                <p class="warning-text">This is <strong><em>permanent</em></strong> and cannot be reversed.
                <br><br>
                Are you <strong>certain</strong> you want to delete your account?</p>
            </div>
            <div class="button-wrapper-warning">
                <a class="delete" href="php/process-deleteAccount.php">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front text"> Delete My Account
                    </span>
                </a>
            </div>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="settings-wrapper">
        <div class="settings-container">
            <div class="tab">
                <div class="tab-link" onclick="selectSettings('account')">
                    <p>Account</p>
                </div>
                <div class="tab-link" onclick="selectSettings('dangerZone')">
                    <p>Danger Zone</p>
                </div>
            </div>

            <!--//? AJAX DISPLAY TABS-->
            <div id="result">
                <div class="loader" id="loader"></div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        window.onload = function () {
            getTheme();
            $("loader").hide();
            showSettings();
        }
        function setTheme(theme) {
            document.documentElement.className = theme;
            localStorage.setItem('theme', theme);
        }
        function getTheme() {
            const theme = localStorage.getItem('theme');
            theme && setTheme(theme);
        }
        //setup before functions
        var typingTimer;                //timer identifier
        var doneTypingInterval = 1000;  //time in ms, 5 seconds for example
        var $name = $('#username');
        var $email = $('#email');

        //on keyup, start the countdown
        $name.on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(doneNameTyping, doneTypingInterval);
        });
        //on keydown, clear the countdown 
        $name.on('keydown', function () {
            clearTimeout(typingTimer);
        });
        //user is "finished typing," do something
        function doneNameTyping () {
            checkName()
        }

        //on keyup, start the countdown
        $email.on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(doneEmailTyping, doneTypingInterval);
        });
        //on keydown, clear the countdown 
        $email.on('keydown', function () {
            clearTimeout(typingTimer);
        });
        //user is "finished typing," do something
        function doneEmailTyping () {
            checkEmail();
        }

        function checkName(){
            var username = $("#username").val();
            
            if(username){
                $.ajax({
                    type: 'post',
                    url: 'php/checkData.php',
                    data: {username: username},
                    success: function (data) {
                        $('#user-availability-status').html(data);
                    }
                });
            } else {
                $('#user-availability-status').html("");
                console.log("Something went wrong")
                return false;
            }
        }
        function checkEmail(){
            var email = $("#email").val();            
            
            if(email){
                $.ajax({
                    type: 'post',
                    url: 'php/checkData.php',
                    data: {email: email},
                    success: function (data) {
                        $('#email-availability-status').html(data);
                    }
                });
            } else {
                $('#email-availability-status').html("");
                console.log("Something went wrong")
                return false;
            }
        }
        // $(document).ready(function() {
        //     showSettings();
        // });

        function showSettings() {
            var user_ID = <?= $userID ?>;
            $.ajax({
                url: 'php/showSettings.php',
                method: 'post',
                data: {user_id:user_ID},
                success: function(result) {
                    $("#result").html(result);
                }
            });
        }

        function selectSettings(tab) {
            var user_ID = <?= $userID ?>;
            $.ajax({
                url: 'php/selectSettings.php',
                method: 'post',
                data: {tab_name:tab,
                        user_id:user_ID},
                success: function(result) {
                    $("#result").html(result);
                }
            });
        }

        function uploadPFP() {
            const fileUploadInput = document.querySelector('.file-uploader');

            // using index [0] to take the first file from the array
            const image = fileUploadInput.files[0];

            // check if the file selected is not an image file
            if (!image.type.includes('image')) {
                return alert('Only images are allowed!');
            }

            // check if size (in bytes) exceeds 10 MB
            if (image.size > 10_000_000) {
                return alert('Maximum upload size is 10MB!');
            }
                const fileReader = new FileReader();
            fileReader.readAsDataURL(image);

            fileReader.onload = (fileReaderEvent) => {
                const profilePicture = document.querySelector('.profile-picture');
                profilePicture.style.backgroundImage = `url(${fileReaderEvent.target.result})`;
            }

            $("#resetIcon").removeClass("hide");
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>