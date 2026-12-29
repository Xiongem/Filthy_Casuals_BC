<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

if (isset($_SESSION["user_id"])) {
    $userID = $_SESSION["user_id"];
} else {
    $userID = "none";
}

$admin = $_SESSION["admin"];
$genreState = $_POST["genre"];

$year = date('y');

$sort = $_POST["sort"];

$genre = array("fiction", "nonfiction", "short_story", "fanfic", "poetry", "novella", "academic", "young_adult", "comic", "other");

$sql = "SELECT * FROM `friendRecs`";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();

if ($genreState == 1) {
    ?>
    <div class="table-row-genre table-head">
        <div class="table-header">
            <h2>Title</h2>
            <ion-icon size="large" class="icon" name="caret-down-outline" onclick="selectRecType('title')"></ion-icon>
            <ion-icon size="large" class="icon hide" name="caret-up-outline"></ion-icon>
        </div>
        <div class="table-header">
            <h2>Author</h2>
            <ion-icon size="large" class="icon hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" class="icon" name="caret-up-outline" onclick="selectRecType('author')"></ion-icon>
        </div>
        <div class="table-header">
            <h2>Recommender</h2>
            <ion-icon size="large" class="icon hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" class="icon" name="caret-up-outline" onclick="selectRecType('username')"></ion-icon>
        </div>
    </div>
    <?php
    if (isset($rec)) {
        foreach ($genre as $value) {

        if ($sort == "title") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `genre` = '$value' AND `year` = '$year' 
                                                        ORDER BY `title` DESC");
        } elseif ($sort == "author") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `genre` = '$value' AND `year` = '$year' 
                                                        ORDER BY `author` DESC");
        } elseif ($sort == "username") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `genre` = '$value' AND `year` = '$year' 
                                                        ORDER BY `username` DESC");
        }
        $row = mysqli_num_rows($searchQuery);
        if($row>0) {
            if ($value == "short_story") {
                $value = "short story";
            }
            ?>
            <div class="genre-row">
                <h2><?=$value?></h2>
            </div>
            <?php
            while($rec = mysqli_fetch_array($searchQuery)) {
                $recID = $rec["rec_id"];
                $user_ID = $rec["user_id"];
                $username = $rec["username"];
                $title = $rec["title"];
                $author = $rec["author"];
                $url = $rec["url"];
                $genre = $rec["genre"];
                $readNum = $rec["read_num"];
                $likeNum = $rec["like_num"];
                $loveNum = $rec["love_num"];
                $upvoteNum = $rec["upvote_num"];
                $upvote_check = false;
                if (isset($rec["upvoted"])) {
                    $upvoted = explode(",", $rec["upvoted"]);
                    if (isset($rec["upvoted"])) {
                        foreach ($upvoted as $name) {
                            if ($userID == $name) {
                                $upvote_check = true;
                            }
                        }
                    }
                }
                ?>
                <div class="table-row-genre">
                    <div class="table-column">
                        <?php if ($url !== "") { ?>
                            <a class="table-item" href="<?=$url?>">
                                <u><?=$title?></u>
                            </a>
                        <?php } else {?>
                            <div class="table-item">
                                <p><?=$title?></p>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="table-column">
                        <div class="table-item">
                            <p><?=$author?></p>
                        </div>
                    </div>
                    <div class="table-column">
                        <div class="table-item">
                            <p><?=$genre?></p>
                        </div>
                    </div>
                    <div class="table-column">
                        <div class="table-item">
                            <p><?=$username?></p>
                        </div>
                    </div>
                </div>
                <div class="ranking-row">
                    <div class="counters-wrapper">
                        <div class="counter">
                            <ion-icon size="medium" class="star rec-icon" name="star"></ion-icon>
                            <?=$readNum?>
                        </div>
                        <div class="counter">
                            <ion-icon size="medium" class="thumb rec-icon" name="thumbs-up"></ion-icon>
                            <?=$likeNum?>
                        </div>
                        <div class="counter">
                            <ion-icon size="medium" class="heart rec-icon" name="heart"></ion-icon>
                            <?=$loveNum?>
                        </div>
                    </div>
                    <div class="upvote-wrapper">
                        <div class="counter">
                            <ion-icon size="medium" 
                                        class="<?php if ($upvote_check === true) { ?> upvote <?php } ?> rec-icon icon"  
                                        name="arrow-up-circle">
                            </ion-icon>
                            <?=$upvoteNum?>
                        </div>
                    </div>
                </div>
                <?php
                }
            }
        }
    } else { ?>
        <div class="table-row-genre-none">
            No recommendations have been set.
        </div>
<?php
    }
} else {
    ?>
    <div class="table-row table-head">
        <div class="table-column table-header">
            <h2>Title</h2>
            <ion-icon size="large" class="icon" name="caret-down-outline" onclick="selectRecType('title')"></ion-icon>
            <ion-icon size="large" class="icon hide" name="caret-up-outline"></ion-icon>
        </div>
        <div class="table-column table-header">
            <h2>Author</h2>
            <ion-icon size="large" class="icon hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" class="icon" name="caret-up-outline" onclick="selectRecType('author')"></ion-icon>
        </div>
        <div class="table-column table-header">
            <h2>Genre</h2>
        </div>
        <div class="table-column table-header">
            <h2>Recommender</h2>
            <ion-icon size="large" class="icon hide" name="caret-down-outline"></ion-icon>
            <ion-icon size="large" class="icon" name="caret-up-outline" onclick="selectRecType('username')"></ion-icon>
        </div>
    </div>
<?php
    if (isset($rec)) {
        if ($sort == "title") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `year` = '$year' 
                                                        ORDER BY `title` DESC");
        } elseif ($sort == "author") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `year` = '$year' 
                                                        ORDER BY `author` DESC");
        } elseif ($sort == "username") {
            $searchQuery = $_SESSION["conn"]->query("SELECT * 
                                                        FROM friendRecs 
                                                        WHERE `year` = '$year' 
                                                        ORDER BY `username` DESC");
        }
        $row = mysqli_num_rows($searchQuery);
        if($row>0) {
            while($rec = mysqli_fetch_array($searchQuery)) {
                $recID = $rec["rec_id"];
                $user_ID = $rec["user_id"];
                $username = $rec["username"];
                $title = $rec["title"];
                $author = $rec["author"];
                $url = $rec["url"];
                $genre = $rec["genre"];
                $readNum = $rec["read_num"];
                $likeNum = $rec["like_num"];
                $loveNum = $rec["love_num"];
                $upvoteNum = $rec["upvote_num"];
                $upvote_check = false;
                if (isset($rec["upvoted"])) {
                    $upvoted = explode(",", $rec["upvoted"]);
                    if (isset($rec["upvoted"])) {
                        foreach ($upvoted as $name) {
                            if ($userID == $name) {
                                $upvote_check = true;
                            }
                        }
                    }
                }
                ?>
            <div class="table-row">
                <div class="table-column">
                    <?php if ($url !== "") { ?>
                        <a class="table-item" href="<?=$url?>">
                            <u><?=$title?></u>
                        </a>
                    <?php } else {?>
                        <div class="table-item">
                            <p><?=$title?></p>
                        </div>
                    <?php } ?>
                </div>
                <div class="table-column">
                    <div class="table-item">
                        <p><?=$author?></p>
                    </div>
                </div>
                <div class="table-column">
                    <div class="table-item">
                        <p><?=$genre?></p>
                    </div>
                </div>
                <div class="table-column">
                    <div class="table-item">
                        <p><?=$username?></p>
                    </div>
                </div>
            </div>
            <div class="ranking-row">
                <div class="counters-wrapper">
                    <div class="counter">
                        <ion-icon size="medium" class="star rec-icon" name="star"></ion-icon>
                        <?=$readNum?>
                    </div>
                    <div class="counter">
                        <ion-icon size="medium" class="thumb rec-icon" name="thumbs-up"></ion-icon>
                        <?=$likeNum?>
                    </div>
                    <div class="counter">
                        <ion-icon size="medium" class="heart rec-icon" name="heart"></ion-icon>
                        <?=$loveNum?>
                    </div>
                </div>
                <div class="upvote-wrapper">
                    <div class="counter">
                        <ion-icon size="medium" 
                                    class="<?php if ($upvote_check === true) { ?> upvote <?php } ?> rec-icon icon"  
                                    name="arrow-up-circle">
                        </ion-icon>
                        <?=$upvoteNum?>
                    </div>
                </div>
            </div>
            <?php
            }
        }
    } else {
        ?>
        <div class="table-row-none">
            No recommendations have been set.
        </div>
<?php
    }
}