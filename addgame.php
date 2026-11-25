<?php
    session_start();
    if (!isset($_POST["gameDate"])) {
        $_SESSION["gameProcessed"] = false;
    }
?>
<!DOCTYPE HTML>

<html>
    <head>
        <title>Add games</title>
    </head>
    <body>
        <h1>Add a Soccer Game</h1>
        <a href="index.html">Homepage</a>

        <form method="post" action="addgame.php">
            <p>Game date (YYYY-MM-DD):</p>
            <input type="text" name="gameDate">
            <p> Fee per player </p>
            <input type="text" name="gameFee">
            <input type="submit" value="Add Game">
        </form>
        <p><a href="addgame.php">Add Another Game</a></p>
        

        <?php
            if (isset($_POST["gameDate"]) && isset($_POST["gameFee"])) {

                $gameDate = $_POST["gameDate"];
                $gameFee = $_POST["gameFee"];

                if ($gameDate == "" || $gameFee == "") {
                    print("<p>The fields can't be empty</p>");
                }
                elseif (!preg_match("/^[0-9]+$/", $gameFee) || $gameFee == 0) {
                    print("<p>Invalid fee.</p>");
                }
                elseif (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $gameDate)) {
                    print("<p>Incorrect date format</p>");
                }
                else {
                    if ($_SESSION["gameProcessed"] == false) {

                        print("<p>Game Date: $gameDate</p>");
                        print("<p>Fee per player: $gameFee</p>");

                        $highestID = 0;

                        $file = fopen("games.dat", "r") or die("Unable to read games.dat!");

                        while (!feof($file)) {
                            $game = fgets($file);

                            if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $match)) {

                                if ($match[1] > $highestID) {
                                    $highestID = $match[1];
                                }
                            }
                        }

                        fclose($file);

                        $newID = $highestID + 1;

                        $record = $newID . "," . $gameDate . "," . $gameFee . "\n";

                        $file = fopen("games.dat", "a") or die("Unable to append to games.dat!");
                        fwrite($file, $record);
                        fclose($file);
                        $_SESSION["gameProcessed"] = true;

                    }
                    else {
                        print("<p>This game submission was already processed.</p>");
                    }
                    
                }
            }
        ?>

    </body>

</html>
