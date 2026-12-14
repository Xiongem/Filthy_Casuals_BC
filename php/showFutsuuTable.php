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
$stmt4 = $_SESSION["conn"]->query("SELECT * FROM users WHERE league = 'Futsuu' ORDER BY pointsYear DESC");
$rowFutsuu = mysqli_num_rows($stmt4);
if($rowFutsuu > 0) {
    $rankFutsuu = 0;
    while ($rowFutsuu = mysqli_fetch_array($stmt4)) {
        $idFutsuu = $rowFutsuu["user_id"];
        $usernameFutsuu = $rowFutsuu["username"];
        $pointsFutsuu = $rowFutsuu["pointsYear"];
        // $imageName = htmlspecialchars($rowFutsuu["pfpName"]);
        // $imageType = $rowFutsuu["pfpType"];
        // $imageData = base64_encode($rowFutsuu["pfpData"]);
        if (isset($rowFutsuu['color']) && $rowFutsuu['color'] !== "" && $rowFutsuu['color'] !== NULL) {
            $color = $rowFutsuu['color'];
        } else {
            $color = "var(--background)";
        }
        if (isset($rowFutsuu['text_color']) && $rowFutsuu['text_color'] !== "" && $rowFutsuu['text_color'] !== NULL) {
            $textColor = $rowFutsuu['text_color'];

            if ($textColor == 1) {
                $textColor = "var(--text-dark)";
            } else {
                $textColor = "var(--text-light)";
            }
        } else {
            $textColor = "var(--text)";
        }
            $rankFutsuu++;
?>
    <div class="table-rows">
        <div class="tr"><?=$rankFutsuu?></div>
        <div class="tr userLink" onclick="goUser('<?=$idFutsuu?>')" style="background-color: <?=$color?>;color: <?=$textColor?>">
            <?php if ($rankFutsuu === 1) { ?>
                <?php if ($idFutsuu == 5) { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Panda.gif" alt="red panda sitting on a pile of gold">
                <?php } else { ?>
                    <img class="dragon" src="/images/Book_Hoarding_Dragon.gif" alt="dragon sitting on a pile of gold">
                <?php }} ?>
            <?=$usernameFutsuu?>
        </div>
        <div class="tr"><?=$pointsFutsuu?></div>
    </div>
<?php }} else { ?>
    <div class="nothing">
        <div class="tr">No users found</div>
    </div>
<?php } ?>