
<!DOCTYPE HTML>

<html>
    <head>
        <title>Payment Summary - Soccer Payment Tracker</title>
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
                <h2>Game Payment Summary</h2>

                <p>
                    This page shows the payment information for
                    each registered soccer game. It includes the
                    number of players, total expected payments,
                    money collected and remaining outstanding balance.
                </p>

                <table>
                    <tr>
                        <th>Game ID</th>
                        <th>Game Date</th>
                        <th>Fee Per Player</th>
                        <th>Players</th>
                        <th>Expected ($)</th>
                        <th>Collected ($)</th>
                        <th>Outstanding ($)</th>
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
            </section>

            <section>
                <h2>Understanding the Summary</h2>

                <p>
                    <strong>Players:</strong>
                    Number of players registered for the game.
                </p>

                <p>
                    <strong>Expected:</strong>
                    Total amount that should be collected.
                    It is calculated by multiplying the number
                    of registered players by the fee per player.
                </p>

                <p>
                    <strong>Collected:</strong>
                    Total amount paid by all registered players.
                </p>

                <p>
                    <strong>Outstanding:</strong>
                    Amount still owed by players.
                    It is calculated by subtracting the
                    collected amount from the expected amount.
                </p>
            </section>

            <section>
                <h2>Manage Payments</h2>

                <p>
                    If a player makes another payment, update their
                    total amount paid on the Payments page.
                    The summary will automatically reflect
                    the updated records.
                </p>

                <a class="action-link" href="payments.php">
                    Manage Payments
                </a>

                <a class="action-link" href="games.php">
                    View Games
                </a>
            </section>

        </main>

        <footer>
            <p>Soccer Payment Tracker</p>
        </footer>

    </body>
</html>
