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
<!--//? DISPLAY RANKINGS HERE -->
<?php 
$stmt5 = $_SESSION["conn"]->query("SELECT * FROM users WHERE league = 'Hayai' ORDER BY pointsYear DESC");
$rowHayai = mysqli_num_rows($stmt5);
if($rowHayai > 0) {
    $rankHayai = 0;
    while ($rowHayai = mysqli_fetch_array($stmt5)) {
        $idHayai = $rowHayai["user_id"];
        $usernameHayai = $rowHayai["username"];
        $pointsHayai = $rowHayai["pointsYear"];
        // $imageName = htmlspecialchars($rowHayai["pfpName"]);
        // $imageType = $rowHayai["pfpType"];
        // $imageData = base64_encode($rowHayai["pfpData"]);
        if (isset($rowHayai['color']) && $rowHayai['color'] !== "" && $rowHayai['color'] !== NULL) {
            $color = $rowHayai['color'];
        } else {
            $color = "var(--background)";
        }
        if (isset($rowHayai['text_color']) && $rowHayai['text_color'] !== "" && $rowHayai['text_color'] !== NULL) {
            $textColor = $rowHayai['text_color'];

            if ($textColor == 1) {
                $textColor = "var(--text-dark)";
            } else {
                $textColor = "var(--text-light)";
            }
        } else {
            $textColor = "var(--text)";
        }
            $rankHayai++;
?>
    <div class="table-rows">
        <div class="tr"><?=$rankHayai?></div>
        <div class="tr userLink" onclick="goUser('<?=$idHayai?>')" style="background-color: <?=$color?>;color: <?=$textColor?>">
            <?php if ($rankHayai === 1) { ?>
                <?php if ($idHayai == 5) { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Panda.gif" alt="red panda sitting on a pile of gold">
                <?php } else { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Dragon.gif" alt="dragon sitting on a pile of gold">
                <?php }} ?>
            <?=$usernameHayai?>
        </div>
        <div class="tr"><?=$pointsHayai?></div>
    </div>
<?php }} else { ?>
    <div class="nothing">
        <div class="tr">No users found</div>
    </div>
<?php } ?>