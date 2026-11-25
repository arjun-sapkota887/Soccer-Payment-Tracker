
<!DOCTYPE HTML>

<html>
    <head>
        <title>Games</title>
    </head>
    <body>
        <h1>Display registered games</h1>
        <a href="index.html">Homepage</a>

        <?php
            $file = fopen("games.dat", "r") or die("Unable to open file!");

            while (!feof($file)) {
                $game = fgets($file);
                print($game . "<br>");
            }

            fclose($file);
        ?>

    </body>

</html>
