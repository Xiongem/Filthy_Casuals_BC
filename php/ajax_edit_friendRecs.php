<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$userID = $_POST['userID'];

$timezone = $_SESSION["timezone"];
date_default_timezone_set("$timezone");

$year = date('y');
?>

<div class="rec-form-title">
    <h2>Update Friend Recommendations</h2>
</div>

<?php
$fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE `year` = $year AND `user_id` = $userID");
        $row = mysqli_num_rows($fetch_query);
        if($row>0) {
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
                    <input type="text" class="inputs" id="title_<?=$i?>" name="title_<?=$i?>" maxlength="200" value="<?=$title?>">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_<?=$i?>" name="author_<?=$i?>" maxlength="200" value="<?=$author?>">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_<?=$i?>" name="genre_<?=$i?>">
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
                    <input type="text" class="inputs" id="url_<?=$i?>" name="url_<?=$i?>" maxlength="300" value="<?=$url?>">
                </div>
            </div>
            <div class="button-wrapper">
                <div class="buttons" onclick="updateFriendRecs()">update Recs</div>
            </div>
<?php
            }
        } else {
            ?>
            <div class="rec-wrapper">
                <h3>Recommendation 1:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" id="title_1" name="title_1" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_1" name="author_1" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_1" name="genre_1">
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
                    <input type="text" class="inputs" id="url_1" name="url_1" maxlength="300">
                </div>
            </div>
            <div class="rec-wrapper">
                <h3>Recommendation 2:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" id="title_2" name="title_2" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_2" name="author_2" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_2" name="genre_2">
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
                    <input type="text" class="inputs" id="url_2" name="url_2" maxlength="300">
                </div>
            </div>
            <div class="rec-wrapper">
                <h3>Recommendation 3:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" id="title_3" name="title_3" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_3" name="author_3" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_3" name="genre_3">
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
                    <input type="text" class="inputs" id="url_3" name="url_3" maxlength="300">
                </div>
            </div>
            <div class="rec-wrapper">
                <h3>Recommendation 4:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" id="title_4" name="title_4" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_4" name="author_4" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_4" name="genre_4">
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
                    <input type="text" class="inputs" id="url_4" name="url_4" maxlength="300">
                </div>
            </div>
            <div class="rec-wrapper">
                <h3>Recommendation 5:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" id="title_5" name="title_5" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Author:</label>
                    <input type="text" class="inputs" id="author_5" name="author_5" maxlength="200">
                </div>
                <div class="rec-item">
                    <label>Genre:</label>
                    <select class="inputs" id="genre_5" name="genre_5">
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
                    <input type="text" class="inputs" id="url_5" name="url_5" maxlength="300">
                </div>
            </div>
            <div class="button-wrapper">
                <button class="buttons" onclick="setFriendRecs()">Set Recs</button>
            </div>
<?php
        }
?>

<script>
    function updateFriendRecs() {
        var title_1 = $("#title_1");
        var title_2 = $("#title_2");
        var title_3 = $("#title_3");
        var title_4 = $("#title_4");
        var title_5 = $("#title_5");
            var author_1 = $("#author_1");
            var author_2 = $("#author_2");
            var author_3 = $("#author_3");
            var author_4 = $("#author_4");
            var author_5 = $("#author_5");
                var genre_1 = ("#genre_1");
                var genre_2 = ("#genre_2");
                var genre_3 = ("#genre_3");
                var genre_4 = ("#genre_4");
                var genre_5 = ("#genre_5");
                    var url_1 = $("#url_1");
                    var url_2 = $("#url_2");
                    var url_3 = $("#url_3");
                    var url_4 = $("#url_4");
                    var url_5 = $("#url_5");
        var userID = <?=$userID?>;

        $.ajax ({
            url: "php/process-updateFriendRecs.php",
            method: "post",
            data: {
                userID:userID,
                    title_1:title_1,
                    title_2:title_2,
                    title_3:title_3,
                    title_4:title_4,
                    title_5:title_5,
                        author_1:author_1,
                        author_2:author_2,
                        author_3:author_3,
                        author_4:author_4,
                        author_5 :author_5,
                            genre_1:genre_1,
                            genre_2:genre_2,
                            genre_3:genre_3,
                            genre_4:genre_4,
                            genre_5:genre_5,
                                url_1:url_1,
                                url_2:url_2,
                                url_3:url_3,
                                url_4:url_4,
                                url_5:url_5
            },
            success:function(result) {
                showRecs();
            }
        })
    }
    function setFriendRecs() {
        var title_1 = $("#title_1");
        var title_2 = $("#title_2");
        var title_3 = $("#title_3");
        var title_4 = $("#title_4");
        var title_5 = $("#title_5");
            var author_1 = $("#author_1");
            var author_2 = $("#author_2");
            var author_3 = $("#author_3");
            var author_4 = $("#author_4");
            var author_5 = $("#author_5");
                var genre_1 = ("#genre_1");
                var genre_2 = ("#genre_2");
                var genre_3 = ("#genre_3");
                var genre_4 = ("#genre_4");
                var genre_5 = ("#genre_5");
                    var url_1 = $("#url_1");
                    var url_2 = $("#url_2");
                    var url_3 = $("#url_3");
                    var url_4 = $("#url_4");
                    var url_5 = $("#url_5");
        var userID = <?=$userID?>;

        $.ajax ({
            url: "php/process-setFriendRecs.php"
            method: "post",
            data: {
                userID:userID,
                    title_1:title_1,
                    title_2:title_2,
                    title_3:title_3,
                    title_4:title_4,
                    title_5:title_5,
                        author_1:author_1,
                        author_2:author_2,
                        author_3:author_3,
                        author_4:author_4,
                        author_5 :author_5,
                            genre_1:genre_1,
                            genre_2:genre_2,
                            genre_3:genre_3,
                            genre_4:genre_4,
                            genre_5:genre_5,
                                url_1:url_1,
                                url_2:url_2,
                                url_3:url_3,
                                url_4:url_4,
                                url_5:url_5
            },
            success:function(result) {
                showRecs();
            }
        })
    }
</script>