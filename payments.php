
<!DOCTYPE HTML>

<html>
    <head>
        <title>Payments</title>
    </head>
    <body>
        <a href="index.html">Homepage</a>

        <h1>Player Payments</h1>

        <form method="post" action="payments.php">

            <p>Game ID:</p>
            <input type="text" name="gameID">

            <p>Player Name:</p>
            <input type="text" name="playerName">

            <p>Amount Paid:</p>
            <input type="text" name="amountPaid">

            <input type="submit" value="Register Player">

        </form>

        
        <?php
            if (isset($_POST["gameID"]) && isset($_POST["playerName"]) && isset($_POST["amountPaid"])) {
                $gameID = $_POST["gameID"];
                $playerName = $_POST["playerName"];
                $amountPaid = $_POST["amountPaid"];

                if ($gameID == "" || $playerName == "" || $amountPaid == "") {
                    print("<p>All fields must be filled.</p>");
                }
                elseif (!preg_match("/^[0-9]+$/", $gameID) || $gameID == 0) {
                    print("<p>Invalid Game ID.</p>");
                }
                elseif (!preg_match("/^[0-9]+$/", $amountPaid)) {
                    print("<p>Invalid payment amount.</p>");
                }
                elseif (!preg_match("/^[A-Za-z ]+$/", $playerName)) {
                    print("<p>Invalid player name.</p>");
                }
                else {
                    $gameFound = false;

                    $file = fopen("games.dat", "r") or die("Unable to read games.dat!");

                    while (!feof($file)) {
                        $game = fgets($file);

                        if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $match)) {

                            if ($match[1] == $gameID) {
                                $gameFound = true;
                                $gameFee = $match[3];
                            }
                        }
                    }

                    fclose($file);

                    if ($gameFound == false) {
                        print("<p>Game ID does not exist.</p>");
                    }
                    elseif ($amountPaid > $gameFee) {
                        print("<p>Amount paid cannot exceed the game fee.</p>");
                    }
                    else {
                        $playerFound = false;

                        $file = fopen("payments.dat", "r") or die("Unable to read payments.dat!");

                        while (!feof($file)) {
                            $payment = fgets($file);

                            if (preg_match("/^([0-9]+),([A-Za-z ]+),([0-9]+)$/", $payment, $match)) {

                                if ($match[1] == $gameID && $match[2] == $playerName) {
                                    $playerFound = true;
                                }
                            }
                        }

                        fclose($file);

                        if ($playerFound == true) {
                            print("<p>This player is already registered for this game.</p>");
                        }
                        else {
                            $record = $gameID . "," . $playerName . "," . $amountPaid . "\n";

                            $file = fopen("payments.dat", "a") or die("Unable to append to payments.dat!");

                            if (fwrite($file, $record) === false) {
                                print("<p>Unable to save player.</p>");
                            }
                            else {
                                print("<p>Player registered successfully.</p>");
                            }

                            fclose($file);
                        }
                    }
                }
            }
        ?>

        <h2>Update Player Payment</h2>

        <form method="post" action="payments.php">
            <p>Game ID:</p>
            <input type="text" name="updateGameID">

            <p>Player Name:</p>
            <input type="text" name="updatePlayerName">

            <p>New Total Amount Paid:</p>
            <input type="text" name="newAmountPaid">

            <input type="submit" value="Update Payment">
        </form>


        <?php
            if (isset($_POST["updateGameID"]) &&
                isset($_POST["updatePlayerName"]) &&
                isset($_POST["newAmountPaid"])) {

                $gameID = $_POST["updateGameID"];
                $playerName = $_POST["updatePlayerName"];
                $newAmountPaid = $_POST["newAmountPaid"];

                if ($gameID == "" || $playerName == "" || $newAmountPaid == "") {
                    print("<p>All fields must be filled.</p>");
                }
                elseif (!preg_match("/^[0-9]+$/", $gameID) || $gameID == 0) {
                    print("<p>Invalid Game ID.</p>");
                }
                elseif (!preg_match("/^[A-Za-z ]+$/", $playerName)) {
                    print("<p>Invalid player name.</p>");
                }
                elseif (!preg_match("/^[0-9]+$/", $newAmountPaid)) {
                    print("<p>Invalid payment amount.</p>");
                }
                else {
                    $gameFound = false;

                    $file = fopen("games.dat", "r") or die("Unable to read games.dat!");

                    while (!feof($file)) {
                        $game = fgets($file);

                        if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $match)) {
                            if ($match[1] == $gameID) {
                                $gameFound = true;
                                $gameFee = $match[3];
                            }
                        }
                    }

                    fclose($file);

                    if ($gameFound == false) {
                        print("<p>Game ID does not exist.</p>");
                    }
                    elseif ($newAmountPaid > $gameFee) {
                        print("<p>Payment cannot exceed the game fee.</p>");
                    }
                    else {
                        $playerFound = false;
                        $updatedData = "";

                        $file = fopen("payments.dat", "r") or die("Unable to read payments.dat!");

                        while (!feof($file)) {
                            $payment = fgets($file);

                            if (preg_match("/^([0-9]+),([A-Za-z ]+),([0-9]+)$/", $payment, $match)) {
                                if ($match[1] == $gameID && $match[2] == $playerName) {
                                    $playerFound = true;

                                    $payment = $gameID . "," . $playerName . "," . $newAmountPaid . "\n";
                                }
                            }

                            $updatedData = $updatedData . $payment;
                        }

                        fclose($file);

                        if ($playerFound == false) {
                            print("<p>Player is not registered for this game.</p>");
                        }
                        else {
                            $file = fopen("payments.dat", "w") or die("Unable to write payments.dat!");

                            if (fwrite($file, $updatedData) === false) {
                                print("<p>Unable to update payment.</p>");
                            }
                            else {
                                print("<p>Payment updated successfully.</p>");
                            }

                            fclose($file);
                        }
                    }
                }
            }
        ?>


        
        <h2>Registered Players</h2>

        <table border="1">
            <tr>
                <th>Game ID</th>
                <th>Player Name</th>
                <th>Game Fee</th>
                <th>Amount Paid</th>
                <th>Outstanding</th>
                <th>Status</th>
            </tr>

            <?php
                $file = fopen("payments.dat", "r")
                    or die("Unable to read payments.dat!");

                while (!feof($file)) {
                    $payment = fgets($file);

                    if (preg_match("/^([0-9]+),([A-Za-z ]+),([0-9]+)$/", $payment, $match)) {

                        $gameID = $match[1];
                        $playerName = $match[2];
                        $amountPaid = $match[3];

                        $gameFound = false;
                        $gameFee = 0;

                        $gamesFile = fopen("games.dat", "r")
                            or die("Unable to read games.dat!");

                        while (!feof($gamesFile)) {
                            $game = fgets($gamesFile);

                            if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $gameMatch)) {

                                if ($gameMatch[1] == $gameID) {
                                    $gameFound = true;
                                    $gameFee = $gameMatch[3];
                                }
                            }
                        }

                        fclose($gamesFile);

                        if ($gameFound == true) {

                            $outstanding = $gameFee - $amountPaid;

                            if ($amountPaid == 0) {
                                $status = "Unpaid";
                            }
                            elseif ($amountPaid >= $gameFee) {
                                $status = "Paid";
                            }
                            else {
                                $status = "Partial";
                            }

                            print("<tr>");
                            print("<td>$gameID</td>");
                            print("<td>$playerName</td>");
                            print("<td>$$gameFee</td>");
                            print("<td>$$amountPaid</td>");
                            print("<td>$$outstanding</td>");
                            print("<td>$status</td>");
                            print("</tr>");
                        }
                    }
                }

                fclose($file);
            ?>
        </table>



    </body>

</html>
