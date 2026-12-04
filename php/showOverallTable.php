<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
?>
<div class="thead-wrapper">
    <div class="thead">Rank</div>
    <div class="thead">User</div>
    <div class="thead">Points</div>
</div>
<?php if ($stmt1 = $_SESSION["conn"]->prepare("SELECT * FROM users ORDER BY pointsYear DESC")) {
    $stmt1->execute(); 
    // Get the results...
    $result1 = $stmt1->get_result();
    $stmt1->close();
    
    $rankOverall = 0;
    while ($rowOverall = $result1->fetch_assoc()) {
        $idOverall = $rowOverall["user_id"];
        $usernameOverall = $rowOverall["username"];
        $pointsOverall = $rowOverall["pointsYear"];
        // $imageName = htmlspecialchars($rowOverall['pfpName']);
        // $imageType = $rowOverall['pfpType'];
        // $imageData = base64_encode($rowOverall['pfpData']);
        if (isset($rowOverall['color'])) {
            $color = $rowOverall['color'];
        } else {
            $color = "#2b361c";
        }
            $rankOverall++; 
            
            
    $sql = "SELECT * FROM `leaderboard` WHERE `user_id` = $idOverall";
    $result = $_SESSION["conn"]->query($sql);
        $leaderboard = $result->fetch_assoc();

        if (isset($leaderboard["rank"])) {
            $rank = $leaderboard["rank"];
        }
        if (isset($leaderboard["username"])) {
            $username = $leaderboard["username"];
        }

    if (isset($leaderboard["rank"]) && isset($leaderboard["username"])) {
        if ($rank < $rankOverall) {
            $_SESSION["upRank"] = 1;
            $_SESSION["upRankName"] = $username;
        }
    }

$stmt2 = $_SESSION["conn"] -> prepare("INSERT INTO `leaderboard` (`user_id`, `rank`, `username`) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE `rank` = ?;");
    $stmt2->bind_param("iisi", 
                        $idOverall, 
                        $rankOverall, 
                        $usernameOverall, 
                        $rankOverall);

    $stmt2->execute();
    ?>

    <div class="table-rows">
        <div class="tr"><?=$rankOverall?></div>
        <div class="tr userLink" onclick="goUser('<?=$idOverall?>')" style="color: <?=$color?>">
            <?php if ($rankOverall === 1) { ?>
                <?php if ($idOverall == 5) { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Panda.gif" alt="red panda sitting on a pile of gold">
                <?php } else { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Dragon.gif" alt="dragon sitting on a pile of gold">
                <?php }} ?>
            <?=$usernameOverall?>
        </div>
        <div class="tr"><?=$pointsOverall?></div>
    </div>
<?php }} 


?>