
<!DOCTYPE HTML>

<html>
    <head>
        <title>Games</title>
    </head>
    <body>
        <h1>Display registered games</h1>
        <a href="index.html">Homepage</a>

        <?php
            $file = fopen("games.dat", "r") or die("Unable to read games.dat!");

            while (!feof($file)) {
                $game = fgets($file);

                if (preg_match("/^([0-9]+),([0-9]{4}-[0-9]{2}-[0-9]{2}),([0-9]+)$/", $game, $match)) {
                    print("<p>Game ID: " . $match[1] . "<br>");
                    print("Game Date: " . $match[2] . "<br>");
                    print("Fee per player: $" . $match[3] . "</p>");
                }
            }

            fclose($file);
        ?>

    </body>

</html>
