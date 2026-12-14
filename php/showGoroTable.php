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
$stmt3 = $_SESSION["conn"]->query("SELECT * FROM users WHERE league = 'Gorogoro' ORDER BY pointsYear DESC");
$rowGoro = mysqli_num_rows($stmt3);
if($rowGoro > 0) {
    $rankGoro = 0;
    while ($rowGoro = mysqli_fetch_array($stmt3)) {
        $idGoro = $rowGoro["user_id"];
        $usernameGoro = $rowGoro["username"];
        $pointsGoro = $rowGoro["pointsYear"];
        // $imageName = htmlspecialchars($rowGoro["pfpName"]);
        // $imageType = $rowGoro["pfpType"];
        // $imageData = base64_encode($rowGoro["pfpData"]);
        if (isset($rowGoro['color']) && $rowGoro['color'] !== "" && $rowGoro['color'] !== NULL) {
            $color = $rowGoro['color'];
        } else {
            $color = "var(--background)";
        }
        if (isset($rowGoro['text_color']) && $rowGoro['text_color'] !== "" && $rowGoro['text_color'] !== NULL) {
            $textColor = $rowGoro['text_color'];

            if ($textColor == 1) {
                $textColor = "var(--text-dark)";
            } else {
                $textColor = "var(--text-light)";
            }
        } else {
            $textColor = "var(--text)";
        }
            $rankGoro++;
?>
    <div class="table-rows">
        <div class="tr"><?=$rankGoro?></div>
        <div class="tr userLink" onclick="goUser('<?=$idGoro?>')" style="background-color: <?=$color?>;color: <?=$textColor?>">
            <?php if ($rankGoro === 1) { ?>
                <?php if ($idGoro == 5) { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Panda.gif" alt="red panda sitting on a pile of gold">
                <?php } else { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Dragon.gif" alt="dragon sitting on a pile of gold">
                <?php }} ?>
            <?=$usernameGoro?>
        </div>
        <div class="tr"><?=$pointsGoro?></div>
    </div>
<?php }} else { ?>
    <div class="nothing">
        <div class="tr">No users found</div>
    </div>
<?php } ?>