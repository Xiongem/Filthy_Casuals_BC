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

$sql = "SELECT * FROM `friendRecs`";
    $result = $_SESSION["conn"]->query($sql);
    $friendRec = $result->fetch_assoc();
?>

<div class="rec-form-title">
    <h2>Set Friend Recommendations</h2>
</div>

<?php
$fetch_query = $_SESSION["conn"]->query("SELECT * FROM friendRecs WHERE `year` = $year AND `user_id` = $userID");
        $row = mysqli_num_rows($fetch_query);
        if($row>0) {
            ?>

            <form class="rec-form" action="php/process-updateFriendRecs.php" method="post">

    <?php
            for ($i=1; $i < 6; $i++) { 
                $rec = mysqli_fetch_array($fetch_query);
                if (isset($rec["rec_id"])) {
                    $recID = $rec["rec_id"];
                } else {
                    $recID = "";
                }
                if (isset($rec["title"])) {
                    $title = $rec["title"];
                } else {
                    $title = "";
                }
                if (isset($rec["author"])) {
                    $author = $rec["author"];
                } else {
                    $author = "";
                }
                if (isset($rec["url"])) {
                    $url = $rec["url"];
                } else {
                    $url = "";
                }
                if (isset($rec["genre"])) {
                    $genre = $rec["genre"];
                } else {
                    $genre = "";
                }

            // $i = 0;
            // while($rec = mysqli_fetch_array($fetch_query)) {
            //     $recID = $rec["rec_id"];
            //     $title = $rec["title"];
            //     $author = $rec["author"];
            //     $url = $rec["url"];
            //     $genre = $rec["genre"];
            //     $i++;
                ?>
            <div class="rec-wrapper">
                <h3>Recommendation <?=$i?>:</h3>
                <input type="hidden" name="id_<?=$i?>" value="<?=$recID?>">
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" name="title_<?=$i?>" maxlength="200" value="<?=$title?>" onkeyup="checkRec(<?=$i?>, this.value)">
                </div>
                <div id="recCheckResult_<?=$i?>"></div>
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
<?php
            }
        } else {
            ?>
            <form class="rec-form" action="php/process-setFriendRecs.php" method="post">
            <div class="rec-wrapper">
                <h3>Recommendation 1:</h3>
                <div class="rec-item">
                    <label>Title:</label>
                    <input type="text" class="inputs" name="title_1" maxlength="200" onkeyup="checkRec(1, this.value)">
                </div>
                <div id="recCheckResult_1"></div>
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
                    <input type="text" class="inputs" name="title_2" maxlength="200" onkeyup="checkRec(2, this.value)">
                </div>
                <div id="recCheckResult_2"></div>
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
                    <input type="text" class="inputs" name="title_3" maxlength="200" onkeyup="checkRec(3, this.value)">
                </div>
                <div id="recCheckResult_3"></div>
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
                    <input type="text" class="inputs" name="title_4" maxlength="200" onkeyup="checkRec(4, this.value)">
                </div>
                <div id="recCheckResult_4"></div>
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
                    <input type="text" class="inputs" name="title_5" maxlength="200" onkeyup="checkRec(5, this.value)">
                </div>
                <div id="recCheckResult_5"></div>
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
<?php
        }
if (isset($friendRec)) { ?>
<div class="button-wrapper">
    <button class="buttons" type="submit" value="Submit">Update</button>
</div>
<?php } else {?>
<div class="button-wrapper">
    <button class="buttons" type="submit" value="Submit">Set Recs</button>
</div>
<?php } ?>
</form>
<script>
    function checkRec(recID, search) {            
            var min_length = 0;

            if (search.length > min_length) {
                console.log("hello");
                
                $.ajax ({
                    url: "php/checkRecTitle.php",
                    method: "post",
                    data: {
                        recID: recID,
                        search:search
                    },
                    succeed:function(result) {
                        console.log(result);
                        
                        // if(result == 1) {
                        //     console.log("exists");

                        //     $('input[type=submit]', this).attr('disabled', 'disabled');
                        //     $('form').bind('submit',function(e){e.preventDefault();});
                            

                        //     $("#recCheckResult_" + recID).text('This recommendation has already been submitted. Please choose another recommendation.');
                        //     setTimeout(clearCheckRec, 3000);
                        // } else if (result == 0) {
                        //     console.log("does not exist");
                            
                        // } else {
                        //     $('input[type=submit]', this).removeAttr('disabled', 'disabled');
                        //     $('form').unbind('submit');
                        // }
                        
                    }
                })
            }
        }
        function clearCheckRec() {
            $("#recCheckResult_" + recID).html("");
        }
</script>