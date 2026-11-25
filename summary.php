
<!DOCTYPE HTML>

<html>
    <head>
        <title>Payment Summary</title>
    </head>

    <body>
        <h1>Soccer Payment Summary</h1>
        <a href="index.html">Homepage</a>

        <h2>Game Summary</h2>

        <table border="1">
            <tr>
                <th>Game ID</th>
                <th>Date</th>
                <th>Fee</th>
                <th>Players</th>
                <th>Expected</th>
                <th>Collected</th>
                <th>Outstanding</th>
            </tr>

            <?php
                $gamesFile = fopen("games.dat", "r")
                    or die("Unable to read games.dat!");

                while (!feof($gamesFile)) {
                    $game = fgets($gamesFile);

                    if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $gameMatch)) {

                        $gameID = $gameMatch[1];
                        $gameDate = $gameMatch[2];
                        $gameFee = $gameMatch[3];

                        $playerCount = 0;
                        $totalCollected = 0;

                        $paymentsFile = fopen("payments.dat", "r")
                            or die("Unable to read payments.dat!");

                        while (!feof($paymentsFile)) {
                            $payment = fgets($paymentsFile);

                            if (preg_match("/^([0-9]+),([A-Za-z ]+),([0-9]+)$/", $payment, $paymentMatch)) {

                                if ($paymentMatch[1] == $gameID) {
                                    $playerCount = $playerCount + 1;
                                    $totalCollected = $totalCollected + $paymentMatch[3];
                                }
                            }
                        }

                        fclose($paymentsFile);

                        $totalExpected = $playerCount * $gameFee;
                        $outstanding = $totalExpected - $totalCollected;

                        print("<tr>");
                        print("<td>$gameID</td>");
                        print("<td>$gameDate</td>");
                        print("<td>$$gameFee</td>");
                        print("<td>$playerCount</td>");
                        print("<td>$$totalExpected</td>");
                        print("<td>$$totalCollected</td>");
                        print("<td>$$outstanding</td>");
                        print("</tr>");
                    }
                }

                fclose($gamesFile);
            ?>
        </table>
    </body>
</html>
