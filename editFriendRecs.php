<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE user_id = $userID";
    $result = $_SESSION["conn"]->query($sql);
    $user = $result->fetch_assoc();
        $admin = $user["admin"];
        $genreState = $user["genre"];

$timezone = $_SESSION["timezone"];
date_default_timezone_set("$timezone");

$year = date('y');

if (isset($_POST["title_1"]) || isset($_POST["author_1"]) || isset($_POST["url_1"])) {
    echo "hello";
    $stmt1 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt1 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_1"],
                            $_POST["author_1"],
                            $_POST["url_1"],
                            $_POST["genre_1"]);

    if ($stmt -> execute() && $stmt -> affected_rows > 0) {
        echo "success";
    } else {
        echo "failed to update 1st recommendation" . $stmt -> error;
    }
}

if (isset($_POST["title_2"]) || isset($_POST["author_2"]) || isset($_POST["url_2"])) {
    $stmt2 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt2 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_2"],
                            $_POST["author_2"],
                            $_POST["url_2"],
                            $_POST["genre_2"]);

    if ($stmt2 -> execute() && $stmt2 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 2nd recommendation" . $stmt2 -> error;
    }
}

if (isset($_POST["title_3"]) || isset($_POST["author_3"]) || isset($_POST["url_3"])) {
    $stmt3 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt3 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_3"],
                            $_POST["author_3"],
                            $_POST["url_3"],
                            $_POST["genre_3"]);

    if ($stmt3 -> execute() && $stmt3 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 3rd recommendation" . $stmt3 -> error;
    }
}

if (isset($_POST["title_4"]) || isset($_POST["author_4"]) || isset($_POST["url_4"])) {
    $stmt4 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt4 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_4"],
                            $_POST["author_4"],
                            $_POST["url_4"],
                            $_POST["genre_4"]);

    if ($stmt4 -> execute() && $stmt4 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 4th recommendation" . $stmt4 -> error;
    }
}

if (isset($_POST["title_5"])  || isset($_POST["author_5"]) || isset($_POST["url_5"])) {
    $stmt5 = $_SESSION['conn'] -> prepare("INSERT INTO `friendRecs` (`user_id`,
                                                                    `username`,
                                                                    `year`,
                                                                    `title`, 
                                                                    `author`, 
                                                                    `url`,
                                                                    `genre`)
                                            VALUES (?, ?, ?, ?, ?, ?, ?)");
                                            
        $stmt5 -> bind_param("issssss", 
                            $userID,
                            $username,
                            $year,
                            $_POST["title_5"],
                            $_POST["author_5"],
                            $_POST["url_5"],
                            $_POST["genre_5"]);

    if ($stmt5 -> execute() && $stmt5 -> affected_rows > 0) {
        
    } else {
        echo "failed to update 5th recommendation" . $stmt5 -> error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/editFriendRecs.php">
    <title>Friend Recs Edit</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/friendRecs.css">
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <header>
        <?= makeNav() ?>
    </header>
    <div class="wrapper">
        <div class="rec-form-title">
            <h2>Update Friend Recommendations</h2>
        </div>

        <?php
        $fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE `year` = $year AND `user_id` = $userID");
                $row = mysqli_num_rows($fetch_query);
                if($row>0) {
                    ?>

                <form class="rec-form" action="php/process-updateFriendRecs.php" method="post">

                <?php
                    $i == 0;
                    while($rec = mysqli_fetch_array($fetch_query)) {
                        $recID = $row["rec_id"];
                        $title = $row["title"];
                        $author = $row["author"];
                        $url = $row["url"];
                        $genre = $row["genre"];
                        $i++;
                        ?>
                    <div class="rec-wrapper">
                        <h3>Recommendation <?=$i?>:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_<?=$i?>" maxlength="200" value="<?=$title?>">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_<?=$i?>" maxlength="200" value="<?=$author?>">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_<?=$i?>">
                                <option <?php if ($genre == "fiction") { ?> selected="selected" <?php } ?> value="fiction">fiction</option>
                                <option <?php if ($genre == "nonfiction") { ?> selected="selected" <?php } ?> value="nonfiction">nonfiction</option>
                                <option <?php if ($genre == "short_story") { ?> selected="selected" <?php } ?> value="short_story">short story</option>
                                <option <?php if ($genre == "fanfic") { ?> selected="selected" <?php } ?> value="fanfic">fanfic</option>
                                <option <?php if ($genre == "poetry") { ?> selected="selected" <?php } ?> value="poetry">poetry</option>
                                <option <?php if ($genre == "novella") { ?> selected="selected" <?php } ?> value="novella">novella</option>
                                <option <?php if ($genre == "academic") { ?> selected="selected" <?php } ?> value="academic">academic</option>
                                <option <?php if ($genre == "young_adult") { ?> selected="selected" <?php } ?> value="young_adult">young adult</option>
                                <option <?php if ($genre == "comic") { ?> selected="selected" <?php } ?> value="comic">comic</option>
                                <option <?php if ($genre == "other") { ?> selected="selected" <?php } ?> value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_<?=$i?>" maxlength="300" value="<?=$url?>">
                        </div>
                    </div>
                    <div class="button-wrapper">
                        <div class="buttons" type="submit" value="Submit">Set Recs</div>
                    </div>
                </form>
        <?php
                    }
                } else {
                    ?>
                <form class="rec-form" action="#" method="post">
                    <div class="rec-wrapper">
                        <h3>Recommendation 1:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_1" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_1" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_1">
                                <option value="fiction">fiction</option>
                                <option value="nonfiction">nonfiction</option>
                                <option value="short_story">short story</option>
                                <option value="fanfic">fanfic</option>
                                <option value="poetry">poetry</option>
                                <option value="novella">novella</option>
                                <option value="academic">academic</option>
                                <option value="young_adult">young adult</option>
                                <option value="comic">comic</option>
                                <option value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_1" maxlength="300">
                        </div>
                    </div>
                    <div class="rec-wrapper">
                        <h3>Recommendation 2:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_2" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_2" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_2">
                                <option value="fiction">fiction</option>
                                <option value="nonfiction">nonfiction</option>
                                <option value="short_story">short story</option>
                                <option value="fanfic">fanfic</option>
                                <option value="poetry">poetry</option>
                                <option value="novella">novella</option>
                                <option value="academic">academic</option>
                                <option value="young_adult">young adult</option>
                                <option value="comic">comic</option>
                                <option value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_2" maxlength="300">
                        </div>
                    </div>
                    <div class="rec-wrapper">
                        <h3>Recommendation 3:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_3" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_3" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_3">
                                <option value="fiction">fiction</option>
                                <option value="nonfiction">nonfiction</option>
                                <option value="short_story">short story</option>
                                <option value="fanfic">fanfic</option>
                                <option value="poetry">poetry</option>
                                <option value="novella">novella</option>
                                <option value="academic">academic</option>
                                <option value="young_adult">young adult</option>
                                <option value="comic">comic</option>
                                <option value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_3" maxlength="300">
                        </div>
                    </div>
                    <div class="rec-wrapper">
                        <h3>Recommendation 4:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_4" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_4" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_4">
                                <option value="fiction">fiction</option>
                                <option value="nonfiction">nonfiction</option>
                                <option value="short_story">short story</option>
                                <option value="fanfic">fanfic</option>
                                <option value="poetry">poetry</option>
                                <option value="novella">novella</option>
                                <option value="academic">academic</option>
                                <option value="young_adult">young adult</option>
                                <option value="comic">comic</option>
                                <option value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_4" maxlength="300">
                        </div>
                    </div>
                    <div class="rec-wrapper">
                        <h3>Recommendation 5:</h3>
                        <div class="rec-item">
                            <label>Title:</label>
                            <input type="text" class="inputs" name="title_5" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Author:</label>
                            <input type="text" class="inputs" name="author_5" maxlength="200">
                        </div>
                        <div class="rec-item">
                            <label>Genre:</label>
                            <select class="inputs" name="genre_5">
                                <option value="fiction">fiction</option>
                                <option value="nonfiction">nonfiction</option>
                                <option value="short_story">short story</option>
                                <option value="fanfic">fanfic</option>
                                <option value="poetry">poetry</option>
                                <option value="novella">novella</option>
                                <option value="academic">academic</option>
                                <option value="young_adult">young adult</option>
                                <option value="comic">comic</option>
                                <option value="other">other</option>
                            </select>
                        </div>
                        <div class="url-wrapper">
                            <label>"URL to website or review (optional)"</label>
                            <input type="text" class="inputs" name="url_5" maxlength="300">
                        </div>
                    </div>
                    <div class="button-wrapper">
                        <div class="buttons" type="submit" value="Submit">Set Recs</div>
                    </div>
                </form>
        <?php
                }
        ?>
    </div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>