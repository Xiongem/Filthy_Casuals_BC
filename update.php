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
            $admin = $user['admin'];
            $timezone = $user["timezone"];

    //* Set the user's timezone
    if ($timezone) {
        $_SESSION["timezone"] = $timezone;
        date_default_timezone_set("$timezone");
    }

$sql2 = "SELECT * FROM `bingoNames` WHERE `active` = 1";
$result2 = $_SESSION["conn"]->query($sql2);
    $bingo2 = $result2->fetch_assoc();
    if ($bingo2) {
        $active = $bingo2["active"];
        $activeName = $bingo2["bingo_name"];
    } else {
        $active = 0;
    }

$sql3 = "SELECT * FROM `friendRecs` WHERE `rec_id` = $recID";
    $result3 = $_SESSION["conn"]->query($sql3);
    $rec = $result3->fetch_assoc();
    if (isset($rec["like_num"])) {
        $likeNum = $rec["like_num"];
    }
    if (isset($rec["love_num"])) {
        $loveNum = $rec["love_num"];
    }

$today = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/update.php">
    <title>Update Reading History</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/update.css">
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script type="text/javascript" src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="javascript/ajax_tags.js"> </script>
</head>
<body id="body">
    <div class="popup-wrapper hide" id="modHelpPopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="closeModHelp()"></ion-icon>
            </div>
            <div class="popup-content">
                <div class="title-wrapper">
                    <h1>Reading Modifier Guide:</h1>
                </div>
                <div class="help-grid">
                    <div class="grid-item modName">Normal:</div>
                    <div class="grid-item descript">Regular novels, fanfiction, poems</div>
                    <div class="grid-item modName">Manga/ Comics:</div>
                    <div class="grid-item descript">Things with more picture than words such as webtoons, comics, graphic novels</div>
                    <div class="grid-item modName">Challenge:</div>
                    <div class="grid-item descript">Counts towards the monthly <a href="https://filthycasualsbc.com/challenges.php">challenge</a></div>
                    <div class="grid-item modName">Buddy Read:</div>
                    <div class="grid-item descript">Read something together with another participant and discussed</div>
                    <div class="grid-item modName">Friend Recommendation:</div>
                    <div class="grid-item descript">Read something recommended in <a href="https://filthycasualsbc.com/friendRec.php">Friend Recs</a></div>
                    <div class="grid-item modName">Read-a-thon:</div>
                    <div class="grid-item descript">Something read while the monthly read-a-thon is ongoing</div>
                    <div class="grid-item modName">Educational:</div>
                    <div class="grid-item descript">Read something academic based like research papers, or written in a foreign language</div>
                </div>
            </div>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="update-wrapper">
        <div class="update-content">
            <div class="title-wrapper">
                <h1>Update Your Reading History</h1>
            </div>
            <form action="php/process-update.php" method="post" id="updateForm" onkeydown="if(event.keyCode === 13) {
                                                        return false;}">
                <div class="label-wrapper">
                    <label for="title" class="labels">Title:</label>
                    <span class="required">*</span>
                </div>
                <input type="text"
                    name="title"
                    id="title"
                    class="inputs"
                    required
                    onkeyup="search(this.value)">

                    <input type="hidden" id="recID">

                    <div class="hide rec-wrapper" id="recWrapper">
                        <h3>Liked or loved this?</h3>

                        <div class="liked-wrapper">
                            <ion-icon size="large" class="icon rec-icon <?php if($likeNum > 0) { ?> thumb <?php } ?>" id="like" name="thumbs-up" <?php if ($likeNum == 0) { ?> onclick="likeHeart('like')" <?php } ?>></ion-icon>

                            <ion-icon size="large" class="icon rec-icon <?php if ($loveNum > 0) { ?> heart <?php } ?>" id="heart" name="heart" <?php if ($loveNum == 0) { ?> onclick="likeHeart('heart')" <?php } ?>></ion-icon>
                        </div>
                    </div>

                <div class="label-wrapper">
                    <label for="author" class="labels">Author:</label>
                    <span class="required">*</span>
                </div>
                <input type="text"
                    name="author"
                    id="author"
                    class="inputs"
                    required>

                <!--//! ADD TAG EXPLANATION -->

                <div class="tag-wrapper">
                    <div class="search-tag-wrapper">
                        <div class="tag">
                            <label for="keyword0" class="labels">Tags: <span id="help"><ion-icon name="help-circle"></ion-icon>
                                <div class="help-popup" id="helpPop">
                                    <div class="help-content">
                                        <p>
                                            Type into the search field to see already created tags. Type in and press the 
                                            <ion-icon name="add-circle"></ion-icon> icon to create a new tag. Click the
                                            tag to delete it.
                                        </p>
                                    </div>
                                </div>
                            </span></label>
                            <input type="text" 
                                name="keyword0" 
                                id="tags_id0" 
                                class="tags" 
                                maxlength="30"
                                onkeyup="autocomplet0()"
                                onkeypress="clickPress(event)">
                        </div>
                            <ion-icon name="add-circle" size="large" id="enter-circle" aria-label="add" onclick="createTag()"></ion-icon>
                    </div>
                    <div id="search_results0" class="search-wrapper"></div>
                    <div id="error" class="error"></div>
                </div>

                <div class="notch-wrapper" id="notchWrapper"></div>

                <div class="box-wrapper">
                    <label for="diffDate" class="labels">Click if your finish date is not today:</label>
                    <input type="checkbox"
                        name="diffDate"
                        id="diffDate"
                        class="checkbox"
                        onclick="showDateFinished();">
                </div>

                <div class="hidden-wrapper">
                    <div id="dateFinishedWrapper" class="hide">
                        <label for="dateFinished" class="labels">Date Finished:</label>
                        <input type="date"
                            name="dateFinished"
                            id="dateFinished"
                            class="inputs dates"
                            value="<?=$today?>"
                            required>
                    </div>
                </div>

                <div class="box-wrapper">
                    <label for="startDate" class="labels">Set start date:</label>
                    <input type="checkbox"
                        name="startDate"
                        id="startDate"
                        class="checkbox"
                        onclick="showDateStarted();">
                </div>

                <div class="hidden-wrapper">
                    <div id="dateStartedWrapper" class="hide">
                        <label for="dateStarted" class="labels">Date Started:</label>
                        <input type="date"
                            name="dateStarted"
                            id="dateStarted"
                            class="inputs dates">
                    </div>
                </div>

                <div class="box-wrapper" id="fanficWrapper">
                    <label for="fanficCheckbox" class="labels">Fanfiction?</label>
                    <input type="checkbox"
                            name="fanficCheckbox"
                            id="fanficCheckbox"
                            class="checkbox" 
                            onclick="showFanfic();">
                </div>


                <div class="page-wrapper">
                    <div class="label-wrapper">
                        <label for="pages" class="labels" id="fanficResult">Number of Pages:</label>
                        <span class="required">*</span>
                    </div>
                    <div id="pageWrapper">
                        <div id="showFanficWarn"></div>
                        <input type="text"
                            name="pages"
                            id="pages"
                            class="inputs"
                            pattern="^\d+(,\d+)?$"
                            maxlength="10"
                            required>
                        <div id="fanficMathResult"></div>
                    </div>
                </div>

                <div class="box-wrapper" id="ongoingWrapper">
                    <label for="ongoing" class="labels">Incomplete work (webtoon/fanfic/etc):</label>
                    <input type="checkbox"
                        name="ongoing"
                        id="ongoing"
                        class="checkbox">
                </div>

                <div class="mod-wrapper">
                    <div id="mod1-wrapper" class="mod-content">
                        <label for="mod-1" class="labels">Modifier 1:</label>
                        <select name="mod-1" id="mod-1" class="inputs" onchange="check()">
                            <option value="1">Normal</option>
                            <option value="2">Manga/Comic</option>
                            <option value="3">Challenge</option>
                            <option value="4">Challenge: Manga/Comics</option>
                            <option value="5">Buddy Read</option>
                            <option value="6">Friend Recommendation</option>
                            <option value="8">Read-a-thon</option>
                            <option value="9">Educational</option>
                            <option value="10">Educational: Manga/Comics</option>
                        </select>
                    </div>

                    <div id="mod2-wrapper" class="mod-content">
                        <label for="mod-2" class="labels">Modifier 2:</label>
                        <select name="mod-2" id="mod-2" class="inputs" onchange="check()">
                            <option value="1">Normal</option>
                            <option value="2">Challenge</option>
                            <option value="3">Buddy Read</option>
                            <option value="4">Friend Recommendation</option>
                            <option value="6">Read-a-thon</option>
                            <option value="7">Educational</option>
                            <option value="8">Educational: Manga/Comics</option>
                        </select>
                    </div>
                    <ion-icon class="modHelp" name="help-circle" onclick="showModHelp()"></ion-icon>
                </div>

                <div id="modResults"></div>

                <div class="bingo-wrapper hide" id="bingo">
                    <div class="label-wrapper" id="bingoCheckbox">
                        <label class="labels">Counts towards bingo?</label>
                        <input type="checkbox"
                                name="bingoName"
                                id="bingo"
                                class="checkbox" value="<?=$activeName?>"> 
                    </div>
                </div>

                <label for="comment" class="labels">Comment:</label>
                <textarea name="comment" id="comment" class="inputs" placeholder="(Optional)" maxlength="200"></textarea>

                <div class="button-wrapper-rat">
                    <a href="updateRat.php">Read both during and outside of RAT</a>
                    <button type="submit" id="updateButton" class="buttons">Update</button>
                </div>

            </form>
        </div>

        <script>
            $('#tags_id0').on('input', function() {
                var c = this.selectionStart,
                    r = /[^a-z0-9_ ]/gi,
                    v = $(this).val();
                if(r.test(v)) {
                    $(this).val(v.replace(r, ''));
                    c--;
                }
                this.setSelectionRange(c, c);
            });

            $("#tags_id0").blur(function() {
                setTimeout(hideSearch, 300)
            });
            function hideSearch() {
                $('#search_results0').html("");
                $('#search_results0').hide();
            }


            function clickPress(event) {
                if (event.key == "Enter") {
                    var createTag = document.getElementById('tags_id0').value;
                    $.ajax({
                        url: 'php/ajax_tags_creation.php',
                        type: 'POST',
                        data: {tag:createTag},
                        success:function(data){
                            $('#notchWrapper').append(data);

                            $('#search_results0').html("");
                            $('#search_results0').hide();
                            var keyword0 = document.getElementById('tags_id0');
                            keyword0.value = '';
                        }
                    });
                }
            }

            function check() {
                var active = <?=$active?>;
                var mod1 = $("#mod-1").val();
                var mod2 = $("#mod-2").val();
                if ($('#fanficCheckbox').is(':checked')) {
                    var fanfic = 1;
                }else {
                    var fanfic = 0;
                }

                if (active == 1) {
                    if (mod1 == "3" || mod1 == "4" || mod2 == "2") {
                        $("#bingo").css("display", "flex");                                  
                    }else {
                        $("#bingo").hide();                    
                    }
                }

                var pages = $("#pages").val();
                $.ajax ({
                    url: "php/modMathEst.php",
                    method: "post",
                    data: {pages:pages,
                        mod1:mod1,
                        mod2:mod2,
                        fanfic:fanfic},
                    success:function(result) {
                        $("#modResults").html(result);
                    }
                })
            }

            function showDateFinished() {
                document.getElementById('dateFinishedWrapper').classList.toggle("hide");
            }
            function showDateStarted() {
                document.getElementById('dateStartedWrapper').classList.toggle("hide");
            }            

            function showFanfic() {
                if ($('#fanficCheckbox').is(':checked')) {
                    $("#showFanficWarn").html("Input WORD COUNT");
                    $("#fanficResult").text("Number of WORDS:");

                    function fanficMath() {
                        var pages = $("#pages").val();
                        pages = pages.replace(/,/g, "");
                        if (pages > 0) {
                            var newPages = Math.round(pages / 280);
                            if (newPages < 1) {
                                newPages = 1;
                                return newPages;
                            } else {
                                return newPages;
                            }
                        }
                    }

                    var typingTimer;                //timer identifier
                    var doneTypingInterval = 500;  //time in ms, 1 seconds for example
                    var $input = $('#pages');

                    //on keyup, start the countdown
                    $input.on('keyup', function () {
                        if ($('#fanficCheckbox').is(':checked')) {
                            clearTimeout(typingTimer);
                            typingTimer = setTimeout(doneTyping, doneTypingInterval);
                        }
                    });

                    //on keydown, clear the countdown 
                    $input.on('keydown', function () {
                        if ($('#fanficCheckbox').is(':checked')) {
                            clearTimeout(typingTimer);
                        }
                    });

                    //user is "finished typing," do something
                    function doneTyping () {
                        var total = fanficMath();
                        $('#fanficMathResult').text("Pages: " + total);
                    }
                } else {
                    $("#showFanficWarn").html("");
                    $("#fanficResult").text("Number of Pages:");
                    $('#fanficMathResult').text("")
                }
            }

            function showModHelp() {
                $("#modHelpPopup").css({"display": "flex"});
                var modHelpPopup = document.getElementById("modHelpPopup");
                modHelpPopup.scrollIntoView();
                setTimeout(hideBackground, 500);
            }
            function closeModHelp() {
                $("#modHelpPopup").hide();
                $("#body").css({"height": "unset", "overflow": "unset"});
            }

            function search(search) {
                var min_length = 0;

                if (search.length > min_length) {
                    $.ajax ({
                        url: "php/checkTitle.php",
                        method: "post",
                        data: {
                            search:search
                        },
                        success:function(result) { 
                            console.log(result);                       
                            if(result !== '0') {
                                $("#recID").val(result);
                                
                                $("#recWrapper").removeClass("hide");
                            } else {
                                $("#recWrapper").addClass("hide");
                            }                 
                        }
                    })
                }
            }

            function likeHeart(type) {
                var recID = $("#recID").val();

                $.ajax ({
                    url: "php/likeHeartRec.php",
                    method: "post",
                    data: {
                        type:type,
                        recID:recID
                    },
                    success:function(result) {                                                
                        if (result == '1') {
                            $("#like").addClass("thumb");
                        } else if (result == '2') {
                            $("#love").addClass("heart");
                        }
                    }
                })
            }
        </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>