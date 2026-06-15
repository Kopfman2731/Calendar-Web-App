<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/styles.css">
        <title>Calendar App</title>
    </head>
    <body>

        <header>
            <a href="menu.php" class="button">Menu</a>
            <h1>Month</h1>
            <a href="newEntry.php" class="button">New Entry</a>
        </header>

        <main>
            <?php

            echo '<div class="calendarBox">';
                for ($i=0; $i < 42; $i++)
                {
                    echo '<div class="dateBox">'.
                        '00.'.
                    '</div>';
                }
            echo '</div>';

            ?>
        </main>
        <footer>
            <a href="" class="button">Switch View</a>
            <h2>Year</h2>
            <a href="" class="button">&lt</a>
            <a href="" class="button">&gt</a>
        </footer>
    </body>
</html>