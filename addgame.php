
<?php
    session_start();
    if (!isset($_POST["gameDate"])) {
        $_SESSION["gameProcessed"] = false;
    }
?>
<!DOCTYPE HTML>

<html>
    <head>
        <title>Add Game - Soccer Payment Tracker</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
    </head>

    <body>

        <header>
            <h1>Soccer Payment Tracker</h1>
            <p>Manage soccer games and player payments in one place</p>
        </header>

        <nav>
            <a href="index.html">Home</a>
            <a href="addgame.php">Add Game</a>
            <a href="games.php">View Games</a>
            <a href="payments.php">Payments</a>
            <a href="summary.php">Summary</a>
        </nav>

        <main>

            <section>
                <h2>Add a Soccer Game</h2>

                <p>
                    Enter the date of the soccer game and the
                    fee each player needs to pay.
                </p>

                <form method="post" action="addgame.php">

                    <p>Game Date (YYYY-MM-DD):</p>
                    <input type="text" name="gameDate">

                    <p>Fee Per Player ($):</p>
                    <input type="text" name="gameFee">

                    <p>
                        <input type="submit" value="Add Game">
                    </p>

                </form>

                <p>
                    <a class="action-link" href="addgame.php">
                        Add Another Game
                    </a>
                </p>
            </section>

            <?php
                if (isset($_POST["gameDate"]) && isset($_POST["gameFee"])) {

                    $gameDate = $_POST["gameDate"];
                    $gameFee = $_POST["gameFee"];

                    print("<section>");
                    print("<h2>Submission Result</h2>");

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

                            print("<p>Game added successfully.</p>");
                            print("<p>Game ID: $newID</p>");

                        }
                        else {
                            print("<p>This game submission was already processed.</p>");
                        }
                    }

                    print("</section>");
                }
            ?>

            <section>
                <h2>Next Steps</h2>

                <p>
                    After adding a game, you can view the registered
                    games or register players and their payments.
                </p>

                <a class="action-link" href="games.php">View Games</a>
                <a class="action-link" href="payments.php">Manage Payments</a>
            </section>

        </main>

        <footer>
            <p>Soccer Payment Tracker</p>
        </footer>

    </body>
</html>
