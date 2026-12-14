<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$league = $_POST["league"];
?>
<div class="thead-wrapper">
    <div class="thead">Rank</div>
    <div class="thead">User</div>
    <div class="thead">Points</div>
</div>
<!--//? DISPLAY RANKINGS HERE -->
<?php if ($stmt2 = $_SESSION["conn"]->prepare("SELECT * FROM users WHERE league = ? ORDER BY pointsYear DESC")) {
    $stmt2->bind_param('s', $league);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $stmt2->close();

    $rankLeague = 0;
    while ($rowLeague = $result2->fetch_assoc()) {
        $idLeague = $rowLeague['user_id'];
        $usernameLeague = $rowLeague["username"];
        $pointsLeague = $rowLeague["pointsYear"];
        // $imageName = htmlspecialchars($rowLeague["pfpName"]);
        // $imageType = $rowLeague["pfpType"];
        // $imageData = base64_encode($rowLeague["pfpData"]);
        if (isset($rowLeague['color']) && $rowLeague['color'] !== "" && $rowLeague['color'] !== NULL) {
            $color = $rowLeague['color'];
        } else {
            $color = "var(--background)";
        }
        if (isset($rowLeague['text_color']) && $rowLeague['text_color'] !== "" && $rowLeague['text_color'] !== NULL) {
            $textColor = $rowLeague['text_color'];

            if ($textColor == 1) {
                $textColor = "var(--text-dark)";
            } else {
                $textColor = "var(--text-light)";
            }
        } else {
            $textColor = "var(--text)";
        }
            $rankLeague++;
?>
    <div class="table-rows">
        <div class="tr"><?=$rankLeague?></div>
        <div class="tr userLink" onclick="goUser('<?=$idLeague?>')" style="background-color: <?=$color?>;color: <?=$textColor?>">
            <?php if ($rankLeague === 1) { ?>
                <?php if ($idLeague == 5) { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Panda.gif" alt="red panda sitting on a pile of gold">
                <?php } else { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Dragon.gif" alt="dragon sitting on a pile of gold">
                <?php }} ?>
            <?=$usernameLeague?>
        </div>
        <div class="tr"><?=$pointsLeague?></div>
    </div>
<?php }} ?>