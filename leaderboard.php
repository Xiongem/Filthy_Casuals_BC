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

$sql = "SELECT * FROM users WHERE user_id = $userID";
    $result = $_SESSION["conn"]->query($sql);
    $user = $result->fetch_assoc();
        $admin = $user["admin"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/index.php">
    <title>Home</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/leaderboard.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/leaderboard.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/leaderboard.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <div class="popup-wrapper hide" id="editPopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="closeLeaderboardEdit()"></ion-icon>
            </div>
            <!--//! AJAX DISPLAYED CONTENT -->
            <div class="popup-content" id="leaderboardEditResult">
                <div class="loader" id="loader"></div>
            </div>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="wrapper">
        <?php $stmt = $_SESSION["conn"]->query("SELECT * FROM `monthlyRankings`");
            $row = mysqli_num_rows($stmt);
            if($row > 0) {
                while($row = mysqli_fetch_assoc($stmt)) {
                    $rowID = $row["row_id"];
                    $month = $row["month"];
                        switch ($month) {
                            case 1:
                                $monthName = "January";
                                break;
                            
                            case 2:
                                $monthName = "February";
                                break;
                            
                            case 3:
                                $monthName = "March";
                                break;

                            case 4:
                                $monthName = "April";
                                break;

                            case 5:
                                $monthName = "May";
                                break;

                            case 6:
                                $monthName = "June";
                                break;

                            case 7:
                                $monthName = "July";
                                break;

                            case 8:
                                $monthName = "August";
                                break;

                            case 9:
                                $monthName = "September";
                                break;

                            case 10:
                                $monthName = "October";
                                break;

                            case 11:
                                $monthName = "November";
                                break;

                            case 12:
                                $monthName = "December";
                                break;
                            
                            default:
                                $month;
                                break;
                        }
                    $year = $row["year"];
                    $overallID = $row["overall_id"];
                    $overallName = $row["overall_name"];
                    $yabaiID = $row["yabai_id"];
                    $yabaiName = $row["yabai_name"];
                    $hayaiID = $row["hayai_id"];
                    $hayaiName = $row["hayai_name"];
                    $futsuuID = $row["futsuu_id"];
                    $futsuuName = $row["futsuu_name"];
                    $goroID = $row["goro_id"];
                    $goroName = $row["goro_name"];
                ?>
        <div class="ranking-wrapper" id="<?=$rowID?>">
            <div class="leaderboard-title-wrapper">
                <h2><?=$monthName?> 20<?=$year?> Leaders</h2>
            </div>
            <div class="row">
                <h3 class="label">Overall:</h3>
                <h3 class="name"><?=$overallName?></h3>
                <?php if ($admin == 1) { ?>
                    <ion-icon size="large" class="icon" name="cog" onclick="showLeaderboardEdit('overall', <?=$month?>, <?=$year?>)"></ion-icon>
                <?php } ?>
            </div>
            <div class="row">
                <h3 class="label">Yabai:</h3>
                <h3 class="name"><?=$yabaiName?></h3>
                <?php if ($admin == 1) { ?>
                    <ion-icon size="large" class="icon" name="cog" onclick="showLeaderboardEdit('yabai', <?=$month?>, <?=$year?>)"></ion-icon>
                <?php } ?>
            </div>
            <div class="row">
                <h3 class="label">Hayai:</h3>
                <h3 class="name"><?=$hayaiName?></h3>
                <?php if ($admin == 1) { ?>
                    <ion-icon size="large" class="icon" name="cog" onclick="showLeaderboardEdit('hayai', <?=$month?>, <?=$year?>)"></ion-icon>
                <?php } ?>
            </div>
            <div class="row">
                <h3 class="label">Futsuu:</h3>
                <h3 class="name"><?=$futsuuName?></h3>
                <?php if ($admin == 1) { ?>
                    <ion-icon size="large" class="icon" name="cog" onclick="showLeaderboardEdit('futsuu', <?=$month?>, <?=$year?>)"></ion-icon>
                <?php } ?>
            </div>
            <div class="row">
                <h3 class="label">Gorogoro:</h3>
                <h3 class="name"><?=$goroName?></h3>
                <?php if ($admin == 1) { ?>
                    <ion-icon size="large" class="icon" name="cog" onclick="showLeaderboardEdit('goro', <?=$month?>, <?=$year?>)"></ion-icon>
                <?php } ?>
            </div>
        </div>
        <?php }
        } else { ?>
        <div class="title-wrapper">
            <h1>No winners yet. Check back later!</h1>
        </div>
        <?php } ?>
    <script>
        function showLeaderboardEdit(league, month, year) {
            $("#editPopup").css({"display": "flex"});
            var editPopup = document.getElementById("editPopup");
            editPopup.scrollIntoView();
            setTimeout(hideBackground, 500);

            $.ajax ({
                url: "php/ajax_leaderboard_edit.php",
                method: "post",
                data: {
                    league:league,
                    month:month,
                    year:year
                },
                success:function(result) {
                    $("loader").hide();
                    $("#leaderboardEditResult").html(result);
                }
            })
        }
        function closeLeaderboardEdit() {
            $("#editPopup").hide();
            $("#body").css({"height": "unset", "overflow": "unset"});
            location.reload(true);
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>