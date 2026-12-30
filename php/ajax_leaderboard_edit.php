<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$league = $_POST['league'];
$month = $_POST['month'];
$year = $_POST['year'];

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
?>

<div class="title-wrapper">
    <h3>Change Winner of <?=$league?> League for <?=$monthName?>, 20<?=$year?></h3>
</div>

<select id="leaderDrop" class="inputs">
<?php switch ($league) {
    case 'overall':
        $sql = "SELECT overall_id FROM `monthlyRankings` WHERE `month` = $month AND `year` = $year";
            $result = $_SESSION["conn"] -> query($sql);
            $winner = $result -> fetch_assoc();
                $ID = $winner["overall_id"];

        
            $stmt = $_SESSION["conn"]->query("SELECT `user_id`, `username` FROM `users` WHERE verified = 1 ORDER BY `pointsYear` DESC"); 
                    $row = mysqli_num_rows($stmt);
                if ($row > 0) {
                    while ($row = mysqli_fetch_array($stmt)) {
                        $newID = $row["user_id"];
                        $newUsername = $row["username"];
            ?>

                <option value="<?=$newID?>" <?php if ($ID == $newID) {?> selected="selected" <?php } ?>><?=$newUsername?></option>

            <?php }} else {?>

                <option value="0">No users found</option>

            <?php } ?>
        
        <?php break;

    case 'yabai':
        $sql = "SELECT yabai_id FROM `monthlyRankings` WHERE `month` = $month AND `year` = $year";
            $result = $_SESSION["conn"] -> query($sql);
            $winner = $result -> fetch_assoc();
                $ID = $winner["yabai_id"];

            $stmt = $_SESSION["conn"]->query("SELECT `user_id`, `username` FROM `users` WHERE league = 'Yabai' AND verified = 1 ORDER BY `pointsYear` DESC"); 
                    $row = mysqli_num_rows($stmt);
                if ($row > 0) {
                    while ($row = mysqli_fetch_array($stmt)) {
                        $newID = $row["user_id"];
                        $newUsername = $row["username"];
            ?>

                <option value="<?=$newID?>" <?php if ($ID == $newID) {?> selected="selected" <?php } ?>><?=$newUsername?></option>

            <?php }} else {?>

                <option value="0">No users found</option>

            <?php } ?>
        
        <?php break;

    case 'hayai':
        $sql = "SELECT hayai_id FROM `monthlyRankings` WHERE `month` = $month AND `year` = $year";
            $result = $_SESSION["conn"] -> query($sql);
            $winner = $result -> fetch_assoc();
                $ID = $winner["hayai_id"];

            $stmt = $_SESSION["conn"]->query("SELECT `user_id`, `username` FROM `users` WHERE league = 'Hayai' AND verified = 1 ORDER BY `pointsYear` DESC"); 
                    $row = mysqli_num_rows($stmt);
                if ($row > 0) {
                    while ($row = mysqli_fetch_array($stmt)) {
                        $newID = $row["user_id"];
                        $newUsername = $row["username"];
            ?>

                <option value="<?=$newID?>" <?php if ($ID == $newID) {?> selected="selected" <?php } ?>><?=$newUsername?></option>

            <?php }} else {?>

                <option value="0">No users found</option>

            <?php } ?>
        
        <?php break;

    case 'futsuu':
        $sql = "SELECT futsuu_id FROM `monthlyRankings` WHERE `month` = $month AND `year` = $year";
            $result = $_SESSION["conn"] -> query($sql);
            $winner = $result -> fetch_assoc();
                $ID = $winner["futsuu_id"];

            $stmt = $_SESSION["conn"]->query("SELECT `user_id`, `username` FROM `users` WHERE league = 'Futsuu' AND verified = 1 ORDER BY `pointsYear` DESC"); 
                    $row = mysqli_num_rows($stmt);
                if ($row > 0) {
                    while ($row = mysqli_fetch_array($stmt)) {
                        $newID = $row["user_id"];
                        $newUsername = $row["username"];
            ?>

                <option value="<?=$newID?>" <?php if ($ID == $newID) {?> selected="selected" <?php } ?>><?=$newUsername?></option>

            <?php }} else {?>

                <option value="0">No users found</option>

            <?php } ?>
        
        <?php break;

    case 'goro':
        $sql = "SELECT goro_id FROM `monthlyRankings` WHERE `month` = $month AND `year` = $year";
            $result = $_SESSION["conn"] -> query($sql);
            $winner = $result -> fetch_assoc();
                $ID = $winner["goro_id"];

            $stmt = $_SESSION["conn"]->query("SELECT `user_id`, `username` FROM `users` WHERE league = 'Gorogoro' AND verified = 1 ORDER BY `pointsYear` DESC"); 
                    $row = mysqli_num_rows($stmt);
                if ($row > 0) {
                    while ($row = mysqli_fetch_array($stmt)) {
                        $newID = $row["user_id"];
                        $newUsername = $row["username"];
            ?>

                <option value="<?=$newID?>" <?php if ($ID == $newID) {?> selected="selected" <?php } ?>><?=$newUsername?></option>

            <?php }} else {?>

                <option value="0">No users found</option>

            <?php } ?>
        
        <?php break;
}?>
</select>
<div id="leaderboardResult"></div>
<div class="button-wrapper">
    <div class="buttons" onclick="updateLeaderboard()">Submit</div>
</div>
<script>
    function updateLeaderboard() {
        var league = "<?=$league?>";
        var newWinner = $("#leaderDrop").val();
        var month = <?=$month?>;
        var year = <?=$year?>;

        $.ajax ({
            url: "php/process-updateLeaderboard.php",
            method: "post",
            data: {
                league:league,
                winner:newWinner,
                month:month,
                year:year
            },
            success: function(response) {
                console.log(response);

                $("#leaderboardResult").text(responce);

                setInterval(clearResult, 4000);
            },
            error: function(xhr, status, error) {
                console.error('Error updating winner:', error);
            }
        })
    }
    function clearResult() {
        $("#leaderboardResult").text("");
    }
</script>