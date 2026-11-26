
<!DOCTYPE HTML>

<html>
    <head>
        <title>View Games - Soccer Payment Tracker</title>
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
                <h2>Registered Soccer Games</h2>

                <p>
                    This page displays all the soccer games that have
                    been registered, including their dates and fees.
                    Each game has a unique Game ID.
                </p>

                <table>
                    <tr>
                        <th>Game ID</th>
                        <th>Game Date</th>
                        <th>Fee Per Player</th>
                    </tr>

                    <?php
                        $file = fopen("games.dat", "r")
                            or die("Unable to read games.dat!");

                        while (!feof($file)) {
                            $game = fgets($file);

                            if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $match)) {

                                print("<tr>");
                                print("<td>" . $match[1] . "</td>");
                                print("<td>" . $match[2] . "</td>");
                                print("<td>$" . $match[3] . "</td>");
                                print("</tr>");
                            }
                        }

                        fclose($file);
                    ?>

                </table>
            </section>

            <section>
                <h2>Manage Games</h2>

                <p>
                    If you want to register another soccer game,
                    use the Add Game page. After adding a game,
                    you can register players and record their payments.
                </p>

                <a class="action-link" href="addgame.php">Add Another Game</a>
                <a class="action-link" href="payments.php">Manage Payments</a>
            </section>

        </main>

        <footer>
            <p>Soccer Payment Tracker</p>
        </footer>

    </body>
</html>
