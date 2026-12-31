<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
forceLogin();

$userID = $_SESSION["user_id"];

$sql3 = "SELECT * FROM `bingoNames` WHERE `active` = 1";
    $result3 = $_SESSION["conn"]->query($sql3);
    $bingo = $result3->fetch_assoc();
    if (isset($bingo)) {
        $bingoActive = $bingo["active"];
        $bingoName = $bingo["bingo_name"];   
    } else {
        $bingoActive = 0;
    }

$year = date('y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Filthy Casual Book Challenge"> 
    <meta property="og:description" content="A competition for filthy casuals."> 
    <meta property="og:image" content="https://filthycasualsbc.com/images/FCBClogo.svg"> 
    <meta property="og:url" content="https://filthycasualsbc.com/bingo.php">
    <title>Bingo</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel='stylesheet' type='text/css' href='css/style.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/style.css"); ?>' />
    <link rel='stylesheet' type='text/css' href='css/home.css?<?php echo filemtime($_SERVER["DOCUMENT_ROOT"] . "/css/home.css"); ?>' />
    <!-- <link rel="stylesheet" href="css/home.css"> -->
    <link rel="website icon" type="svg" href="images/FCBClogo.svg">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <div class="popup-wrapper hide" id="infoPopup">
        <div class="popup-container">
            <div class="close-wrapper">
                <ion-icon class="icon" size="large" name="close" onclick="closeInfoPopup()"></ion-icon>
            </div>
            <h3>Bingo Challenges</h3>
            <p>
                <br>
                This website currently does not generator bingo boards. 
                You can use the link below to generator one or make one yourself.
                <br><br>
                When you complete a square on your bingo board, make sure to give that entry its challenge points,
                AND click the checkbox that appears asking if that entry counts towards bingo. 
                Only things marked this way will show up when you go to choose squares for your bingo.
                <br><br>
                When you get a BINGO!, come back to this page, select the correct size bingo board, 
                and choose the entries that make up the squares in the bingo. 
                You will be awarded 10% bonus points for each entry in the bingo.
                <br><br>
            </p>
            <a href="https://myfreebingocards.com/bingo-card-generator">Bingo Board Generator</a>
        </div>
    </div>
    <header>
        <?= makeNav() ?>
    </header>
    <div class="wrapper">
        <div class="bingo-title spacing">
            <h1>Assign Bingo Squares</h1>
            <ion-icon class="icon" name="information-circle-outline" onclick="showInfoPopup()"></ion-icon>
        </div>
        <div class="bingo-label-wrapper">
            <label id="bingo-label">Bingo Dimensions:</label>
            <select name="bingoSize" id="bingoSize" class="inputs"  onchange="createInputs()">
                <option value="0">none</option>
                <option value="4">4x4</option>
                <option value="5">5x5</option>
                <option value="6">6x6</option>
                <option value="7">7x7</option>
                <option value="8">8x8</option>
                <option value="9">9x9</option>
                <option value="10">10x10</option>
            </select>
        </div>
        <div class="divider"></div>
        <div id="warn"></div>
        <div class="popup-content" id="bingoResults"></div>
        <div id="sneakPeak" class="popup-content"></div>
        <div class="button-wrapper">
            <div id="bingoSubmit" onclick="sendBingoMath()">Submit</div>
        </div>
        <div class="popup-content" id="mathResults"></div>
    </div>
    <script>
        function showInfoPopup() {
            $("#infoPopup").css({"display": "flex"});
            var infoPopup = document.getElementById("infoPopup");
            infoPopup.scrollIntoView();
        }
        function closeInfoPopup() {
            $("#infoPopup").hide();
            $("#body").css({"height": "unset", "overflow": "unset"});
        }


        function createInputs() {
            $("#bingoResults").html("");
            var bingoSize = $("#bingoSize").val();

            var bingoSelect = [ 
                {   val : '0', text: 'Choose an option'},

            <?php $stmt7 = $_SESSION["conn"]->query("SELECT * FROM `readHistory` WHERE `user_id` = $userID AND `bingo_name` = '$bingoName' && `year` = $year"); 
                    $bingorow = mysqli_num_rows($stmt7);
                if ($bingorow > 0) {
                    while ($bingorow = mysqli_fetch_array($stmt7)) {
                        $bingoID = $bingorow["read_ID"];
                        $bingoTitle = $bingorow["title"];
                        $bingoAuthor = $bingorow["author"];
                        $bingoPoints = $bingorow["totalPoints"];?>

            {   val : '<?=$bingoID?>', text: '<?=$bingoTitle?> by <?=$bingoAuthor?> (<?=$bingoPoints?> points)'},
            <?php }
            } else { ?>
                {   val : '0', text: 'No available options found'}
            <?php } ?>
            ];
            
            for (let i = 0; i < bingoSize; i++) {
                var lab = $('<label>').appendTo('#bingoResults');
                lab.attr("class", "square-label");
                lab.text("Square" + (i+1));

                var sel = $('<select>').appendTo('#bingoResults');
                sel.attr('class', 'inputs');
                sel.attr('name', "square" + (i+1));
                sel.attr('id', "square" + (i+1))

                for (var a in bingoSelect) {
                    sel.append($("<option>").attr('value',bingoSelect[a].val).text(bingoSelect[a].text));
                    sel.attr('onclick', 'bingoMath()')
                };
            }      
        }


        function bingoMath() {
            var bingoSize = $("#bingoSize").val();
            switch (bingoSize) {
                case '4':
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();

                    if (square1 == square2 || square1 == square3 || square1 == square4 ||
                        square2 == square3 || square2 == square4 ||
                        square3 == square4
                    ) {
                        $("#warn").html("Squares cannot match");
                        $("#bingoSubmit").css("display", "none");
                    }else {
                        $("#warn").html("");
                        $("#bingoSubmit").css("display", "flex");
                    }

                    if (square1 > 0 && square2 > 0 && square3 > 0 && square4 > 0) {
                        $("#bingoSubmit").css("display", "flex");
                    }
                        
                    break;
            
                default:
                    break;
            }   
            
            switch (bingoSize) {
                case "4":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    
                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "5":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();

                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "6":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();

                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "7":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();

                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "8":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "9":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    square9 = $("#square9").val();

                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8,
                            square9:square9
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;

                case "10":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    square9 = $("#square9").val();
                    square10 = $("#square10").val();

                    $.ajax({
                        url: "php/bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8,
                            square9:square9,
                            square10:square10
                        },success:function(result) {
                            $("#sneakPeak").html(result);
                        }
                    }) 
                    break;
            
                default:
                    break;
            }
        }

        function sendBingoMath() {
            var bingoSize = $("#bingoSize").val();
            
            switch (bingoSize) {
                case "4":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "5":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "6":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "7":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "8":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "9":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    square9 = $("#square9").val();

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8,
                            square9:square9
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;

                case "10":
                    square1 = $("#square1").val();
                    square2 = $("#square2").val();
                    square3 = $("#square3").val();
                    square4 = $("#square4").val();
                    square5 = $("#square5").val();
                    square6 = $("#square6").val();
                    square7 = $("#square7").val();
                    square8 = $("#square8").val();
                    square9 = $("#square9").val();
                    square10 = $("#square10").val();

                    $.ajax({
                        url: "php/process-bingoMath.php",
                        method: "post",
                        data: {
                            bingoSize:bingoSize,
                            square1:square1,
                            square2:square2,
                            square3:square3,
                            square4:square4,
                            square5:square5,
                            square6:square6,
                            square7:square7,
                            square8:square8,
                            square9:square9,
                            square10:square10
                        },success:function(result) {
                            $("#mathResults").html(result);
                        }
                    }) 
                    break;
            
                default:
                    break;
            }
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>