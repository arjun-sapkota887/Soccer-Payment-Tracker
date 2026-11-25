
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
                else {
                    print("<p>Game Date: $gameDate</p>");
                    print("<p>Fee per player: $gameFee</p>");

                    $record = $gameDate . "," . $gameFee . "\n";

                    $file = fopen("games.dat", "a") or die("Unable to open file!");
                    fwrite($file, $record);
                    fclose($file);
                }
            }
        ?>

    </body>

</html>
