<?php
    if ( isset($_GET["clear"])) {
        if(isset($_COOKIE["guess-target"])) { // If the cookie has a value.
            setcookie("guess-target", "", time() - 100);
            setcookie("user-name",    "", time() - 100);
            header("location: http://localhost/GitHub/College-DSD/John-work/cookies/higherLower_v0.2.php"); // Redirects back, now wth a cookie.
            die();
        }
    }

    if ( ! isset($_COOKIE["guess-target"])) { // If the cookie doesn't a value.
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Welcome to the number guessing game!";
        echo"<br>";
        echo "Cookie is not set!";
        echo"<br>";
        echo "<a href='http://localhost/GitHub/College-DSD/John-work/cookies/higherLower_v0.2.php'>Click to refresh</a>"; // Sets a new target.

        $seconds_in_one_day = 60 * 60 * 24; // The cookie timeout is 24 hours.
        setcookie("guess-target", rand(1, 99),     time() + $seconds_in_one_day); // Chooses a random number from 1-99.
        setcookie("user-name",    "Archie", time() + $seconds_in_one_day); // Needs to be an input - not yet done.

    } else { // If there is already a cookie.
        
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Cookie is set!";
        echo "<br>";
        echo "Value is: REDACTED";
        //echo "Value is: " . $_COOKIE["guess-target"];
        echo "<br>";
        echo "Name is: " . $_COOKIE["user-name"];
        echo "<br>";
        echo "<form id='guesser' action='higherLower_v0.2.php' method='post'>";
        echo "<input type='text' name='guess' />";
        echo "<p> <input type='submit' value='Submit Guess' /></p>";
        echo "</form>";
        echo "<br>";
        echo "<a href='higherLower_v0.2.php?clear=1'>remove cookie</a>";

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js"></script>
    <title>Higher or Lower - Cookie Demo</title>

    <style>
    </style>

</head>
<body>

</body>
</html>

<?php

    $guess = (int) $_POST["guess"];


    if (isset($guess, $_COOKIE["guess-target"])) { // If there is a cookie.

        $guess_target = $_COOKIE["guess-target"];

        if ($guess === $guess_target) { // If correct.
            echo "<p>NICE</p>";
        }

        else if ($guess >= $guess_target) { // If too high.
            echo "<p>TOO HIGH</p>";
        }

        else if ($guess <= $guess_target) { // If too low.
            echo "<p>TOO LOW</p>";
        }

        else { // If error (somehow).
            echo "<p>ERROR ERROR SELF DESTRUCTING</p>";
        }
    }
?>

