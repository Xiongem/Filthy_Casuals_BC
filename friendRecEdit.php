<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
forceLogin();

$userID = $_GET['userID'];

$sql = "SELECT * FROM `friendRecs` WHERE `user_id` = '$userID'";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/friendRec.php">
    <title>Friend Recs</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/friendRecs.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/friendRecs.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/friendRecs.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <div class="popup-wrapper-friendRec" id="editPopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="goBack()"></ion-icon>
            </div>
        <?php if (isset($rec)) {
            $rec1Title = $rec["rec1_title"];
            $rec2Title = $rec["rec2_title"];
            $rec3Title = $rec["rec3_title"];
            $rec4Title = $rec["rec4_title"];
            $rec5Title = $rec["rec5_title"];

            $rec1Author = $rec["rec1_author"];
            $rec2Author = $rec["rec2_author"];
            $rec3Author = $rec["rec3_author"];
            $rec4Author = $rec["rec4_author"];
            $rec5Author = $rec["rec5_author"];

            $rec1Url = $rec["rec1_url"];
            $rec2Url = $rec["rec2_url"];
            $rec3Url = $rec["rec3_url"];
            $rec4Url = $rec["rec4_url"];
            $rec5Url = $rec["rec5_url"];
            ?>
            <form class="rec-form" id="recForm" method="post" action="php/process-friendRecEdit.php">
                <input type="hidden" name="userID" value="<?=$userID?>">
                <div class="rec-form-title">
                    <h2>Update Friend Recommendations</h2>
                </div>
                <div class="rec-form-inputs">
                    <div class="rec-row">
                        <h3 class="rank number">1.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec1Title">Title:</label>
                                <input type="text" class="inputs title" name="rec1Title" id="rec1Title" maxlength="200" value="<?=$rec1Title?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec1Author">Author:</label>
                                <input type="text" class="inputs author" name="rec1Author" id="rec1Author" maxlength="200" value="<?=$rec1Author?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec1Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec1Url" id="rec1Url" maxlength="200" value="<?=$rec1Url?>">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">2.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec2Title">Title:</label>
                                <input type="text" class="inputs title" name="rec2Title" id="rec2Title" maxlength="200" value="<?=$rec2Title?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec2Author">Author:</label>
                                <input type="text" class="inputs author" name="rec2Author" id="rec2Author" maxlength="200" value="<?=$rec2Author?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec2Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec2Url" id="rec2Url" maxlength="200" value="<?=$rec2Url?>">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">3.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec3Title">Title:</label>
                                <input type="text" class="inputs title" name="rec3Title" id="rec3Title" maxlength="200" value="<?=$rec3Title?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec3Author">Author:</label>
                                <input type="text" class="inputs author" name="rec3Author" id="rec3Author" maxlength="200" value="<?=$rec3Author?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec3Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec3Url" id="rec3Url" maxlength="200" value="<?=$rec3Url?>">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">4.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec4Title">Title:</label>
                                <input type="text" class="inputs title" name="rec4Title" id="rec4Title" maxlength="200" value="<?=$rec4Title?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec4Author">Author:</label>
                                <input type="text" class="inputs author" name="rec4Author" id="rec4Author" maxlength="200" value="<?=$rec4Author?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec4Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec4Url" id="rec4Url" maxlength="200" value="<?=$rec4Url?>">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">5.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec5Title">Title:</label>
                                <input type="text" class="inputs title" name="rec5Title" id="rec5Title" maxlength="200" value="<?=$rec5Title?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec5Author">Author:</label>
                                <input type="text" class="inputs author" name="rec5Author" id="rec5Author" maxlength="200" value="<?=$rec5Author?>">
                            </div>
                            <div class="rec-item">
                                <label for="rec5Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec5Url" id="rec5Url" maxlength="200" value="<?=$rec5Url?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rec-form-submit button-wrapper">
                    <button class="buttons" type="submit" value="Submit">Submit</button>
                </div>
            </form>
        <?php } else { ?>
            <form class="rec-form" id="recForm" method="post" action="php/process-friendRecAdd.php">
                <input type="hidden" name="userID" value="<?=$userID?>">
                <div class="rec-form-title">
                    <h2>Update Friend Recommendations</h2>
                </div>
                <div class="rec-form-inputs">
                    <div class="rec-row">
                        <h3 class="rank number">1.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec1Title">Title:</label>
                                <input type="text" class="inputs title" name="rec1Title" id="rec1Title" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec1Author">Author:</label>
                                <input type="text" class="inputs author" name="rec1Author" id="rec1Author" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec1Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec1Url" id="rec1Url" maxlength="200">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">2.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec2Title">Title:</label>
                                <input type="text" class="inputs title" name="rec2Title" id="rec2Title" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec2Author">Author:</label>
                                <input type="text" class="inputs author" name="rec2Author" id="rec2Author" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec2Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec2Url" id="rec2Url" maxlength="200">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">3.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec3Title">Title:</label>
                                <input type="text" class="inputs title" name="rec3Title" id="rec3Title" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec3Author">Author:</label>
                                <input type="text" class="inputs author" name="rec3Author" id="rec3Author" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec3Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec3Url" id="rec3Url" maxlength="200">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">4.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec4Title">Title:</label>
                                <input type="text" class="inputs title" name="rec4Title" id="rec4Title" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec4Author">Author:</label>
                                <input type="text" class="inputs author" name="rec4Author" id="rec4Author" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec4Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec4Url" id="rec4Url" maxlength="200">
                            </div>
                        </div>
                    </div>

                    <div class="rec-row">
                        <h3 class="rank number">5.</h3>
                        <div class="rec-content">
                            <div class="rec-item">
                                <label for="rec5Title">Title:</label>
                                <input type="text" class="inputs title" name="rec5Title" id="rec5Title" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec5Author">Author:</label>
                                <input type="text" class="inputs author" name="rec5Author" id="rec5Author" maxlength="200">
                            </div>
                            <div class="rec-item">
                                <label for="rec5Url">Blurb url:</label>
                                <input type="text" class="inputs url" name="rec5Url" id="rec5Url" maxlength="200">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rec-form-submit button-wrapper">
                    <button class="buttons" type="submit" value="Submit">Submit</button>
                </div>
            </form>
        <?php } ?>
        </div>
    </div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>