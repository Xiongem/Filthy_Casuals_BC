<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST["userID"];
$admin = $_SESSION["admin"];
$toggle = $_POST["toggle"];

$sql = "SELECT * FROM `friendRecs`";
    $result = $_SESSION["conn"]->query($sql);
    $rec = $result->fetch_assoc();

$genre = array("fiction", "nonfiction", "short_story", "fanfic", "poetry", "novella", "academic", "young_adult", "comic", "other");

if ($toggle == "checked") {
    $stmt = $_SESSION["conn"]->prepare("UPDATE `users` SET `genre` = 1 WHERE `user_id` = ?");
        $stmt -> bind_param("i",
                                $userID);

    $genreState = 1;
} elseif ($toggle == "unchecked") {
    $stmt = $_SESSION["conn"]->prepare("UPDATE `users` SET `genre` = 0 WHERE `user_id` = ?");
        $stmt -> bind_param("i",
                                $userID);

    $genreState = 0;
}

if ($stmt -> execute() && $stmt -> affected_rows >0) {
    if ($genreState == 1) {
        ?>
        <div class="table-row-genre table-head">
            <div class="table-header">
                <h2>Title</h2>
                <ion-icon size="large" name="caret-down-outline"></ion-icon>
                <ion-icon size="large" class="hide" name="caret-up-outline"></ion-icon>
            </div>
            <div class="table-header">
                <h2>Author</h2>
                <ion-icon size="large" class="hide" name="caret-down-outline"></ion-icon>
                <ion-icon size="large" name="caret-up-outline"></ion-icon>
            </div>
            <div class="table-header">
                <h2>Recommender</h2>
                <ion-icon size="large" class="hide" name="caret-down-outline"></ion-icon>
                <ion-icon size="large" name="caret-up-outline"></ion-icon>
            </div>
        </div>
    <?php
        if (isset($rec)) {
            foreach ($genre as $value) {
                $fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE genre = $value AND `year` = $year ORDER BY `title` DESC");
                    $row = mysqli_num_rows($fetch_query);
                    if($row>0) {
                        while($rec = mysqli_fetch_array($fetch_query)) {
                            $recID = $row["rec_id"];
                            $user_ID = $row["user_id"];
                            $username = $row["username"];
                            $title = $row["title"];
                            $author = $row["author"];
                            $url = $row["url"];
                            $genre = $row["genre"];
                            $readNum = $row["read_num"];
                            $likeNum = $row["like_num"];
                            $loveNum = $row["love_num"];
                            $upvoteNum = $row["upvote_num"];
                            $upvote_check = false;
                            $upvoted = explode(",", $row["upvoted"]);
                                if (isset($row["upvoted"])) {
                                    foreach ($upvoted as $name) {
                                        if ($userID == $name) {
                                            $upvote_check = true;
                                        }
                                    }
                                }
                            ?>

                    <div class="genre-row">
                        <?=$genre?>
                    </div>
                    <div class="table-row-genre">
                        <div class="table-column">
                            <?php if (isset($url)) { ?>
                            <a href="<?=$url?>">
                                <?=$title?>
                            </a>
                            <?php } else {
                                $title;
                            } ?>
                        </div>
                        <div class="table-column">
                            <?=$author?>
                        </div>
                        <div class="table-column">
                            <?=$username?>
                        </div>
                    </div>
                    <div class="ranking-row">
                        <div class="counters-wrapper">
                            <div class="counter">
                                <ion-icon class="star" name="star"></ion-icon>
                                <?=$readNum?>
                            </div>
                            <div class="counter">
                                <ion-icon class="thumb" name="thumbs-up"></ion-icon>
                                <?=$likeNum?>
                            </div>
                            <div class="counter">
                                <ion-icon class="heart" name="thumbs-up"></ion-icon>
                                <?=$loveNum?>
                            </div>
                        </div>
                        <div class="upvote-wrapper">
                            <div class="counter">
                                <ion-icon <?php if ($upvote_check === true) { ?> class="upvote" <?php } ?> name="arrow-up-circle"></ion-icon>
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
                    <ion-icon size="large" class="icon" name="caret-down-outline"></ion-icon>
                    <ion-icon size="large" class="hide icon" name="caret-up-outline"></ion-icon>
                </div>
                <div class="table-column table-header">
                    <h2>Author</h2>
                    <ion-icon size="large" class="hide icon" name="caret-down-outline"></ion-icon>
                    <ion-icon size="large" class="icon" name="caret-up-outline"></ion-icon>
                </div>
                <div class="table-column table-header">
                    <h2>Genre</h2>
                </div>
                <div class="table-column table-header">
                    <h2>Recommender</h2>
                    <ion-icon size="large" class="hide icon" name="caret-down-outline"></ion-icon>
                    <ion-icon size="large" class="icon" name="caret-up-outline"></ion-icon>
                </div>
            </div>
    <?php
        if (isset($rec)) {
            $fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE `year` = $year ORDER BY `title` DESC");
                $row = mysqli_num_rows($fetch_query);
                if($row>0) {
                    while($rec = mysqli_fetch_array($fetch_query)) {
                        $recID = $row["rec_id"];
                        $user_ID = $row["user_id"];
                        $username = $row["username"];
                        $title = $row["title"];
                        $author = $row["author"];
                        $url = $row["url"];
                        $genre = $row["genre"];
                        $readNum = $row["read_num"];
                        $likeNum = $row["like_num"];
                        $loveNum = $row["love_num"];
                        $upvoteNum = $row["upvote_num"];
                        $upvote_check = false;
                        $upvoted = explode(",", $row["upvoted"]);
                            if (isset($row["upvoted"])) {
                                foreach ($upvoted as $name) {
                                    if ($userID == $name) {
                                        $upvote_check = true;
                                    }
                                }
                            }
                    ?>
                <div class="table-row">
                    <div class="table-column">
                        <?php if (isset($url)) { ?>
                        <a href="<?=$url?>">
                            <?=$title?>
                        </a>
                        <?php } else {
                            $title;
                        } ?>
                    </div>
                    <div class="table-column">
                        <?=$author?>
                    </div>
                    <div class="table-column">
                        <?=$genre?>
                    </div>
                    <div class="table-column">
                        <?=$username?>
                    </div>
                </div>
                <div class="ranking-row">
                    <div class="counters-wrapper">
                        <div class="counter">
                            <ion-icon class="star" name="star"></ion-icon>
                            <?=$readNum?>
                        </div>
                        <div class="counter">
                            <ion-icon class="thumb" name="thumbs-up"></ion-icon>
                            <?=$likeNum?>
                        </div>
                        <div class="counter">
                            <ion-icon class="heart" name="thumbs-up"></ion-icon>
                            <?=$loveNum?>
                        </div>
                    </div>
                    <div class="upvote-wrapper">
                        <div class="counter">
                            <ion-icon <?php if ($upvote_check === true) { ?> class="upvote" <?php } ?> name="arrow-up-circle"></ion-icon>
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
} else {
    echo "failed to toggle genre" . $stmt -> error;
}