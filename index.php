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
            <div class="right_side_buttons">
                <a href="newEntry.php" class="button">New Entry</a>
            </div>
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
            <div class="next_buttons right_side_buttons">
                <a href="" class="button">&gt</a>
                <a href="" class="button">&lt</a>
            </div>
        </footer>
    </body>
</html>