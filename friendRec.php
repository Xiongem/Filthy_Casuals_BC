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
        $genreState = $user["genre"];

$sql = "SELECT * FROM `friendRecs`";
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
    <div class="popup-wrapper hide" id="editPopup">
        <div class="popup-container-recs">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="closeSetRecs()"></ion-icon>
            </div>
            <!--//! AJAX DISPLAYED CONTENT -->
            <div class="popup-content" id="editResults">
                <div class="loader" id="loader"></div>
            </div>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="wrapper">
        <?php
        if (isset($rec)) { ?>
        <div class="button-wrapper">
            <div class="buttons" onclick="openSetRecs()">Update Recs</div>
        </div>
        <?php } else { ?>
        <div class="button-wrapper">
            <div class="buttons" onclick="openSetRecs()">Set Recs</div>
        </div>
        <?php } ?>

        <!-- <div class="key-wrapper">
            <div class="key-content">
                <ion-icon class="star" name="star" size="large"></ion-icon>
                <p> = </p>
                <p>times read</p>
            </div>
            <div class="key-content">
                <ion-icon class="thumb" name="thumbs-up" size="large"></ion-icon>
                <p> = </p>
                <p>times liked</p>
            </div>
            <div class="key-content">
                <ion-icon class="heart" name="heart" size="large"></ion-icon>
                <p> = </p>
                <p>times loved</p>
            </div>
            <div class="key-content">
                <ion-icon class="upvote" name="arrow-up-circle" size="large"></ion-icon>
                <p> = </p>
                <p>times upvoted</p>
            </div>
        </div> -->

        <div class="search-wrapper">
            <div class="search-content">
                <h3>Search Titles:</h3>
                <input class="inputs searchRecs" id="searchTitles" onkeyup="search('title', this.value)">
            </div>
            <div class="search-content">
                <h3>Search Authors:</h3>
                <input class="inputs searchRecs" id="searchAuthors" onkeyup="search('author', this.value)">
            </div>
            <div class="search-content" id="genreToggle">
                <h3>Sort by Genre:</h3>
                <label class="switch">
                    <input type="checkbox" id="genre" onchange="toggleGenre()" <?php if ($genreState == 1) { ?> checked="checked" <?php } ?>>
                    <span class="slider round"></span>
                </label>
            </div>
        </div>

        <div class="table-wrapper" id="recTable">
            <!--//! AJAX DISPLAY CONTENT BELOW  -->
            <div class="loader-small" id="loader"></div>
        </div>
    </div>
    
    <script>
        $(document).ready(function() {
            $("#loader").hide();
            showRecs();
        });

        function toggleGenre() {
            var userID = <?=$userID?>;

            if ($('#genre').is(':checked')) {
                var toggle = "checked";

                $.ajax ({
                    url: "php/toggleGenre.php",
                    method: "post",
                    data: {
                        userID:userID,
                        toggle:toggle
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            } else {
                var toggle = "unchecked";

                $.ajax ({
                    url: "php/toggleGenre.php",
                    method: "post",
                    data: {
                        userID:userID,
                        toggle:toggle
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            }
        }

        function openSetRecs() {
            $("#editPopup").css({"display": "flex"});
            var editPopup = document.getElementById("editPopup");
            editPopup.scrollIntoView();
            setTimeout(hideBackground, 500);

            var userID = <?=$userID?>;
            $.ajax ({
                url: "php/ajax_edit_friendRecs.php",
                method: "post",
                data: {
                    userID:userID
                },
                success: function(result) {
                    $("loader").hide();
                    $("#editResults").html(result);
                }
            })
        }
        function closeSetRecs() {
            $("#editPopup").hide();
            $("#body").css({"height": "unset", "overflow": "unset"});
            // location.reload(true);
            // refreshData();
        }

        function checkRec(recID, search) {            
            var min_length = 0;

            if (search.length > min_length) {
                $.ajax ({
                    url: "php/checkRecTitle.php",
                    method: "post",
                    data: {
                        recID: recID,
                        search:search
                    },
                    success:function(result) {                        
                        if(result == 1) {
                            // $('input[type=submit]', this).attr('disabled', 'disabled');
                            // $('form').bind('submit',function(e){e.preventDefault();});

                            $("#form").attr('disabled', true);
                            $("#submitButton").attr('disabled',true);
                            

                            $("#recCheckResult_" + recID).text('This recommendation has already been submitted. Please choose another.');
                            
                            setTimeout(function clearCheckRec() {
                                $("#recCheckResult_" + recID).html("");
                            }, 4000);
                        } else {
                            // $('input[type=submit]', this).removeAttr('disabled', 'disabled');
                            // $('form').unbind('submit');

                            $("#form").attr('disabled', false);
                            $("#submitButton").attr('disabled',false);
                        }
                        
                    }
                })
            }
        }


        //! ---------------------------
        //! AJAX DISPLAY DATA FUNCTIONS
        //! ---------------------------
        if ($('#genre').is(':checked')) {
            // IF USER HAS GENRE SORT TOGGLED ON
            function showRecs() {
                var userID = <?=$userID?>;
                var genre = 1;  

                $.ajax ({
                    url: "php/showRecs.php",
                    method: "post",
                    data: {
                        userID:userID,
                        genre:genre
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            }

            function search(area, value) {
                var userID = <?=$userID?>;
                var min_length = 0;
                var genre = 1;
                
                if (value.length > min_length) {
                    $.ajax({
                        url: "php/searchRecs.php",
                        method: "post",
                        data: {
                            userID:userID,
                            area:area,
                            value:value,
                            genre:genre
                        },
                        success:function(result) {
                            $("#recTable").html(result);
                        }
                    })
                } else {
                    showRecs();
                }
            }

            function selectRecType(sort) {
                var userID = <?=$userID?>;
                var genre = 1;

                $.ajax ({
                    url: "php/selectRecType.php",
                    method: "post",
                    data: {
                        userID:userID,
                        sort:sort,
                        genre:genre
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            }
        } else {
            // IF USER HAS GENRE SORT TOGGLED OFF
            function showRecs() {
                var userID = <?=$userID?>;
                var genre = 0;

                $.ajax ({
                    url: "php/showRecs.php",
                    method: "post",
                    data: {
                        userID:userID,
                        genre:genre
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            }

            function search(area, value) {
                var userID = <?=$userID?>;
                var min_length = 0;
                var genre = 0;
                
                if (value.length > min_length) {
                    $.ajax({
                        url: "php/searchRecs.php",
                        method: "post",
                        data: {
                            userID:userID,
                            area:area,
                            value:value,
                            genre:genre
                        },
                        success:function(result) {
                            $("#recTable").html(result);
                        }
                    })
                } else {
                    showRecs();
                }
            }

            function selectRecType(sort) {
                var userID = <?=$userID?>;
                var genre = 0;

                $.ajax ({
                    url: "php/selectRecType.php",
                    method: "post",
                    data: {
                        userID:userID,
                        sort:sort,
                        genre:genre
                    },
                    success:function(result) {
                        $("#recTable").html(result);
                    }
                })
            }
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>