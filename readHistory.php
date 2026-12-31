<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
forceLogin();

if (isset($_SESSION["user_id"])) {
    $userID = $_SESSION["user_id"];
} else {
    $userID = "none";
}
$admin = $_SESSION["admin"];

$ID = $_GET["user_id"];

$sql = "SELECT * FROM users WHERE user_id = $ID";
        $result = $_SESSION["conn"]->query($sql);
        $user = $result->fetch_assoc();
            $username = $user["username"];
            $pointsYear = $user["pointsYear"];

            if (isset($user['pfpData'])) {
                $imageName = htmlspecialchars($user['pfpName']);
                $imageType = $user['pfpType'];
                $imageData = base64_encode($user['pfpData']);
            }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A readHistory for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/readHistory.php">
    <title>Reading History</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/readHistory.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/readHistory.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/readHistory.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="javascript/ajax_tags.js"> </script>
</head>
<body id="body">
    <div class="popup-wrapper hide" id="deletePopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon name="close" onclick="closeDeletePopup()"></ion-icon>
            </div>
            <!--//* AJAX DISPLAYED CONTENT -->
            <div class="popup-content" id="deleteResults"></div>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="history-wrapper" id="historyWrapper">
        <!--//? ADD MONTHLY AND YEARLY PAGE COUNT TOTALS-->
        <div class="user-title-wrapper title-wrapper">
            <?php if (isset($user['pfpData'])) { ?>
                <img class="pfp" src="data:<?=$imageType?>;base64,<?=$imageData?>" alt="<?=$imageName?>">
            <?php } else { ?>
                <img class="pfp" src="images/user_pfp.png" alt="generic user profile picture">
            <?php } ?>
            <h1 class="username-title"><?= $username ?>'s Reading History</h1>
        </div>
        <!-- <div class="total-wrapper">
            <div class="total-content">
                <h2>Total Points:</h2>
                
            </div>
        </div> -->


            <div class="history-table">
                <div class="sub-heading-wrapper">
                    <h2>Incomplete Works</h2>
                </div>
                <div class="row">
                    <div class="head-edit">Edit</div>
                    <div class="table-head month">Month</div>
                    <div class="table-head title">Title</div>
                    <div class="table-head author">Author</div>
                    <div class="table-head pages">Pages</div>
                    <div class="table-head date">Date Finished</div>
                    <div class="table-head ongoing">Incomplete</div>
                    <div class="table-head mod">mod1</div>
                    <div class="table-head mod">mod2</div>
                    <div class="table-head points">Points</div>
                    <div class="table-head comment">Comment</div>
                </div>
                <?php
                
                    $total_pages_ongoing = $_SESSION["conn"]->query("SELECT * 
                                                                        FROM `readHistory` 
                                                                        WHERE `user_id` = $ID AND `ongoing` = 1")->num_rows;

                    $page_ongoing = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

                    $num_results_on_page_ongoing = 15;
                if ($total_pages_ongoing > 0) {
                    if ($stmt1 = $_SESSION["conn"]->prepare("SELECT * 
                                                            FROM `readHistory`
                                                            WHERE `user_id` = $ID AND `ongoing` = 1 
                                                            ORDER BY `month` 
                                                            DESC LIMIT ?,?")) {
                        // Calculate the page to get the results we need from our table.
                        $calc_page_ongoing = ($page_ongoing - 1) * $num_results_on_page_ongoing;
                        $stmt1->bind_param('ii', $calc_page_ongoing, $num_results_on_page_ongoing);
                        $stmt1->execute(); 
                        // Get the results...
                        $result_ongoing = $stmt1->get_result();
                        $stmt1->close();
                    }
                
                    while ($readHistory = $result_ongoing->fetch_assoc()) {
                        $readID = $readHistory["read_ID"];
                        $title = $readHistory['title'];
                        $author = $readHistory['author'];
                        $date = strtotime($readHistory['finishedDate']);
                        $finishedDate = date("Y-m-d H:i", $date);
                        $pages = $readHistory['pages'];

                        $ongoing = $readHistory['ongoing'];
                        if ($readHistory['tags'] !== NULL) {
                            $tags = explode(",", $readHistory['tags']);
                        } else {
                            $tags = "";
                        }
                        if ($ongoing == 1) {
                            $ongoingChecked = 'yes';
                        } else {
                            $ongoingChecked = 'no';
                        }
                        if (isset($readHistory['comment'])) {
                            $comment = $readHistory['comment'];
                        } elseif ($readHistory['comment'] == '') {
                            $comment = '--';
                        } else {
                            $comment = '';
                        }

                        $month = $readHistory['month'];
                        switch ($month) {
                            case 1:
                                $tableMonth = "Jan";
                                break;
                            case 2:
                                $tableMonth = "Feb";
                                break;
                            case 3:
                                $tableMonth = "March";
                                break;
                            case 4:
                                $tableMonth = "April";
                                break;
                            case 5:
                                $tableMonth = "May";
                                break;
                            case 6:
                                $tableMonth = "June";
                                break;
                            case 7:
                                $tableMonth = "July";
                                break;
                            case 8:
                                $tableMonth = "Aug";
                                break;
                            case 9:
                                $tableMonth = "Sept";
                                break;
                            case 10:
                                $tableMonth = "Oct";
                                break;
                            case 11:
                                $tableMonth = "Nov";
                                break;
                            case 12:
                                $tableMonth = "Dec";
                                break;
                            default:
                                $tableMonth = $month;
                                break;
                        }
                        $totalPoints = $readHistory['totalPoints'];  
                        $rat = $readHistory['rat'];
                ?>
                    <div class="row" id="<?= $readID ?>">
                        <?php if ($userID === $ID || $admin == 1) { 
                            if ($rat == 1) { ?>
                                <a class="edit" id="edit" href="readEditRat.php?read_ID=<?=$readID?>&user_ID=<?=$ID?>">
                                    <ion-icon name="settings" id="edit-icon"></ion-icon>
                                </a>
                            <?php } else { ?>
                                <a class="edit" id="edit" href="readEdit.php?read_ID=<?=$readID?>&user_ID=<?=$ID?>">
                                    <ion-icon name="settings" id="edit-icon"></ion-icon>
                                </a>
                            <?php }
                        } else { ?>
                            <div class="edit" id="edit">
                                <ion-icon name="lock-closed" id="close-icon"></ion-icon>
                            </div>
                        <?php }?>
                        <div class="table-item month"> <?= htmlspecialchars($tableMonth) ?> </div>
                        <div class="table-item title"> <?= htmlspecialchars($title) ?> </div>
                        <div class="table-item author"> <?= htmlspecialchars($author) ?> </div>
                        <div class="table-item pages"> <?= htmlspecialchars($pages) ?> </div>
                        <div class="table-item date"> <?= htmlspecialchars($finishedDate) ?></div>
                        <div class="table-item ongoing"> <?= $ongoingChecked ?> </div>
                        <?php if ($readHistory["rat"] == 1) {
                            $mod1 = explode(",", $readHistory['mod1']);
                            $mod2 = explode(",", $readHistory['mod2']);
                            ?>

                            <div class="table-item mod">
                            <?php
                            foreach ($mod1 as $key => $value1) {
                                switch ($value1) {
                                    case 1:
                                        $mod1 = "normal";
                                        break;
                                    case 2:
                                        $mod1 = "manga/comic";
                                        break;
                                    case 3:
                                        $mod1 = "challenge";
                                        break;
                                    case 4:
                                        $mod1 = "challenge: manga/comic";
                                        break;
                                    case 5:
                                        $mod1 = "buddy read";
                                        break;
                                    case 6:
                                        $mod1 = "friend rec";
                                        break;
                                    case 7:
                                        $mod1 = "seasonal";
                                        break;
                                    case 8:
                                        $mod1 = "read-a-thon";
                                        break;
                                    case 9:
                                        $mod1 = "educational";
                                        break;
                                    case 10:
                                        $mod1 = "educational: manga/comic";
                                        break;
                                }?>
                                    <p class="mod-item"><?=htmlspecialchars($mod1)?></p>
                            <?php }?>
                            </div>
                            <div class="table-item mod">
                            <?php 
                            foreach ($mod2 as $key => $value2) {
                                switch ($value2) {
                                    case 1:
                                        $mod2 = "normal";
                                        break;
                                    case 2:
                                        $mod2 = "challenge";
                                        break;
                                    case 3:
                                        $mod2 = "buddy read";
                                        break;
                                    case 4:
                                        $mod2 = "friend rec";
                                        break;
                                    case 5:
                                        $mod2 = "seasonal";
                                        break;
                                    case 6:
                                        $mod2 = "read-a-thon";
                                        break;
                                    case 7:
                                        $mod2 = "educational";
                                        break;
                                    case 8:
                                        $mod2 = "educational: manga/comic";
                                        break;
                                }?>
                                <p class="mod-item"><?=htmlspecialchars($mod2)?></p>
                            <?php } ?>
                            </div>
                        <?php } else {
                            $mod1 = $readHistory['mod1'];
                            switch ($mod1) {
                                case 1:
                                    $mod1 = "normal";
                                    break;
                                case 2:
                                    $mod1 = "manga/comic";
                                    break;
                                case 3:
                                    $mod1 = "challenge";
                                    break;
                                case 4:
                                    $mod1 = "challenge: manga/comic";
                                    break;
                                case 5:
                                    $mod1 = "buddy read";
                                    break;
                                case 6:
                                    $mod1 = "friend rec";
                                    break;
                                case 7:
                                    $mod1 = "seasonal";
                                    break;
                                case 8:
                                    $mod1 = "read-a-thon";
                                    break;
                                case 9:
                                    $mod1 = "educational";
                                    break;
                                case 10:
                                    $mod1 = "educational: manga/comic";
                                    break;
                            }
                            $mod2 = $readHistory['mod2'];
                            switch ($mod2) {
                                case 1:
                                    $mod2 = "normal";
                                    break;
                                case 2:
                                    $mod2 = "challenge";
                                    break;
                                case 3:
                                    $mod2 = "buddy read";
                                    break;
                                case 4:
                                    $mod2 = "friend rec";
                                    break;
                                case 5:
                                    $mod2 = "seasonal";
                                    break;
                                case 6:
                                    $mod2 = "read-a-thon";
                                    break;
                                case 7:
                                    $mod2 = "educational";
                                    break;
                                case 8:
                                    $mod2 = "educational: manga/comic";
                                    break;
                            }?>
                        <div class="table-item mod"> <?= $mod1 ?> </div>
                        <div class="table-item mod"> <?= $mod2 ?> </div>
                        <?php } ?>
                        <div class="table-item points"> <?= htmlspecialchars($totalPoints) ?> </div>
                        <div class="table-item comment"> <?= htmlspecialchars($comment) ?></div>
                    </div>
                    <div class="notch-wrapper" id="notchWrapper">
                        <?php if (isset($readHistory['tags'])) { ?>
                            <?php foreach ($tags as $key => $value) { 
                                $tagName = str_replace('_', ' ', $value);//removes underscore from visible part of tag?>
                                <div class="notch-arrow" id="<?= htmlspecialchars($value) ?>">
                                    <p class='tag-content' id='tagContent'><?= htmlspecialchars($tagName) ?></p>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php }} else { ?>
                        <div class="not-found">No Ongoing Reading History Found</div>
                    <?php } ?>
            </div>
            <?php if (ceil($total_pages_ongoing / $num_results_on_page_ongoing) > 1) { ?>
                <div class="pages-wrapper">
                <?php if ($page_ongoing > 1) { ?>
                    <a class="prev" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing-1 ?>">Prev</a>
                <?php } ?>
                
                <?php if ($page_ongoing > 3) { ?>
                    <a class="start" href="readHistory.php?user_id=<?=$ID?>&page=1">1</a>
                    <span class="dots">...</span>
                <?php } ?>

                <?php if ($page_ongoing-2 > 0) {?>
                    <a class="page" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing-2 ?>"><?php echo $page_ongoing-2 ?></a>
                <?php } ?>
                <?php if ($page_ongoing-1 > 0) {?>
                    <a class="page" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing-1 ?>"><?php echo $page_ongoing-1 ?></a>
                <?php } ?>

                <a class="currentpage" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing ?>"><?php echo $page_ongoing ?></a>

                <?php if ($page_ongoing+1 < ceil($total_pages_ongoing / $num_results_on_page_ongoing)+1) {?>
                    <a class="page" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing+1 ?>"><?php echo $page_ongoing+1 ?></a>
                <?php } ?>
                <?php if ($page_ongoing+2 < ceil($total_pages_ongoing / $num_results_on_page_ongoing)+1) {?>
                    <a class="page" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing+2 ?>"><?php echo $page_ongoing+2 ?></a>
                <?php } ?>

                <?php if ($page_ongoing < ceil($total_pages_ongoing / $num_results_on_page_ongoing)-2) {?>
                    <span class="dots">...</span>
                    <a class="end" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo ceil($total_pages_ongoing / $num_results_on_page_ongoing) ?>"><?php echo ceil($total_pages_ongoing / $num_results_on_page_ongoing) ?></a>
                <?php } ?>

                <?php if ($page_ongoing < ceil($total_pages_ongoing / $num_results_on_page_ongoing)) {?>
                    <a class="next" href="readHistory.php?user_id=<?=$ID?>&page=<?php echo $page_ongoing+1 ?>">Next</a>
                <?php } ?>
                </div>
            <?php } ?>

<!-- //** ####################### *//** ####################### *//** ####################### */
    //** ####################### *//** ####################### *//** ####################### */
    //** ####################### *//** ####################### *//** ####################### */ -->

            <div class="form-group">
                <div class="search-title">
                    <h2>Search:</h2>
                    <ion-icon size="large" class="caret" id="searchOpen" name="caret-up-outline" onclick="openSearch()"></ion-icon>
                    <ion-icon size="large" class="caret" id="searchClose" name="caret-down-outline" onclick="closeSearch()"></ion-icon>
                </div>
                <div class="search-history-wrapper" id="searchWrapper">
                    <div class="input-wrapper search-item">
                        <label class="labels">Title:</label>
                        <input type="text" class="inputs" id="titleSearch" onkeyup="search('title', this.value)">
                    </div>

                    <div class="input-wrapper search-item">
                        <label class="labels">Author:</label>
                        <input type="text" class="inputs" id="authorSearch" onkeyup="search('author', this.value)">
                    </div>

                    <div class="input-wrapper search-item">
                        <label class="labels">Tag:</label>
                        <input type="text" class="inputs" id="tagSearch" onkeyup="search('tag', this.value)">
                    </div>
                

                    <div class="input-wrapper search-item">
                        <label class="labels">Month:</label>
                        <select class="form-control inputs" onchange="selectHistoryData(this.options[this.selectedIndex].value)">
                            <option value="All">All</option>
                            <?php for ($i = 1; $i <= 12; $i++) { 
                                $sql = "SELECT SUM(totalPoints) as total FROM readHistory WHERE user_id = $ID AND `month`= $i";
                                    $result = $_SESSION["conn"]->query($sql);
                                    $total = $result->fetch_assoc()['total'];
                                        if ($total == NULL) {
                                            $total = 0;
                                        }
                                        
                                        switch ($i) {
                                            case 1:
                                                $tableMonth = "January";
                                                break;

                                            case 2:
                                                $tableMonth = "February";
                                                break;

                                            case 3:
                                                $tableMonth = "March";
                                                break;

                                            case 4:
                                                $tableMonth = "April";
                                                break;

                                            case 5:
                                                $tableMonth = "May";
                                                break;

                                            case 6:
                                                $tableMonth = "June";
                                                break;

                                            case 7:
                                                $tableMonth = "July";
                                                break;

                                            case 8:
                                                $tableMonth = "August";
                                                break;

                                            case 9:
                                                $tableMonth = "September";
                                                break;

                                            case 10:
                                                $tableMonth = "October";
                                                break;

                                            case 11:
                                                $tableMonth = "November";
                                                break;

                                            case 12:
                                                $tableMonth = "December";
                                                break;
                                        }?>
                            <option value="1"><?=$tableMonth?> (Total Points: <?=$total?>)</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

        
            <div class="history-table" id="fullHistory">
                <div id="result">
                    <!--//? AJAX DISPLAY HISTORY -->
                    <div class="loader-small" id="loader"></div>
                </div>
        
                <script type="text/javascript">
                    $(document).ready(function() {
                        $("#loader").hide();
                        showHistoryData();
                    });

                    // $("#tags_id0").blur(function() {
                    //     $('#search_results0').hide();
                    // });

                    function search(area, value) {
                        var userID = <?= $ID ?>;
                        var min_length = 0;
                        
                        if (value.length > min_length) {
                            $.ajax({
                                url: "php/searchHistory.php",
                                method: "post",
                                data: {userID:userID,
                                        area:area,
                                        value:value},
                                success:function(result) {
                                    $("#result").html(result);
                                }
                            })
                        } else {
                            showHistoryData();
                        }
                    }

                    function openSearch() {
                        $("#searchWrapper").css("display", "flex");
                        $("#searchOpen").css("display", "none");
                        $("#searchClose").css("display", "block");
                    }

                    function closeSearch() {
                        $("#searchWrapper").css("display", "none");
                        $("#searchOpen").css("display", "block");
                        $("#searchClose").css("display", "none");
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

                    function showHistoryData() {
                        var user_ID = <?= $ID ?>;
                        $.ajax({
                            url: 'php/showHistoryData.php',
                            method: 'post',
                            data: {user_id:user_ID},
                            success: function(result) {
                                $("#result").html(result);
                            }
                        });
                    }

                    function selectHistoryData(cat) {
                        var user_ID = <?= $ID ?>;
                        $.ajax({
                            url: 'php/selectHistoryData.php',
                            method: 'post',
                            data: {cat_name:cat,
                                    user_id:user_ID},
                            success: function(result) {
                                $("#result").html(result);
                            }
                        });
                    }

                    function showDeletePopup(readID, userID) {
                        $("#deletePopup").css("display", "flex");
                        var deletePopup = document.getElementById("deletePopup");
                        deletePopup.scrollIntoView();
                        setTimeout(hideBackground, 500);

                        $.ajax ({
                            url: "php/ajax_delete_bonus.php",
                            method: "post",
                            data: {readID:readID,
                                userID:userID},
                            success:function(result) {
                                $("#deleteResults").html(result)
                            }
                        })
                    }
                    function closeDeletePopup() {
                        $("#deletePopup").hide();
                        $("#body").css({"height": "unset", "overflow": "unset"});
                        location.reload(true);
                    }

                    function showFanfic() {
                        if ($('#fanfic').is(':checked')) {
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
                                if ($('#fanfic').is(':checked')) {
                                    clearTimeout(typingTimer);
                                    typingTimer = setTimeout(doneTyping, doneTypingInterval);
                                }
                            });

                            //on keydown, clear the countdown 
                            $input.on('keydown', function () {
                                if ($('#fanfic').is(':checked')) {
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
                </script>

    </div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>