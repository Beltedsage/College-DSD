<?php

    session_start();

    if ( isset($_GET["clear"])) {
        if(isset($_SESSION["guess-target"])) { // If the cookie has a value.
            unset($_SESSION["guess-target"]);
            unset($_SESSION["user-name"]);
            header("Location: higherLower_v0.3.php");
            exit();
        }
    }

    if ( ! isset($_SESSION["guess-target"])) { // If the cookie has a value.
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Welcome to the number guessing game!";
        echo"<br>";
        echo "Cookie is not set!";
        echo"<br>";
        echo "<a href='http://localhost/GitHub/College-DSD/John-work/cookies/higherLower_v0.3.php'>Click to refresh</a>"; // Sets a new target.

        $seconds_in_one_day = 60 * 60 * 24; // The cookie timeout is 24 hours.
        $_SESSION["guess-target"] = rand(1, 99); // Chooses a random number from 1-99.
        $_SESSION["user-name"] = "ARCHIE TIPPETT"; // Needs to be an input - not yet done.

    } else { // If there is already a cookie.
        
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Cookie is set!";
        echo "<br>";
        echo "Value is: REDACTED";
        //echo "Value is: " . $_COOKIE["guess-target"];
        echo "<br>";
        echo "Name is: " . $_SESSION["user-name"];
        echo "<br>";
        echo "<form id='guesser' action='higherLower_v0.3.php' method='post'>";
        echo "<input type='text' name='guess' />";
        echo "<p> <input type='submit' value='Submit Guess' /></p>";
        echo "</form>";
        echo "<br>";
        echo "<a href='higherLower_v0.3.php?clear=1'>remove cookie</a>";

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
    if (isset($_POST["guess"], $_SESSION["guess-target"])) { // If there is a cookie.

        if ($_POST["guess"] === $_SESSION["guess-target"]) { // If correct.
            echo "<p>NICE</p>";
        }

        else if ($_POST["guess"] >= $_SESSION["guess-target"]) { // If too high.
            echo "<p>TOO HIGH</p>";
        }

        else if ($_POST["guess"] <= $_SESSION["guess-target"]) { // If too low.
            echo "<p>TOO LOW</p>";
        }

        else { // If error (somehow).
            echo "<p>ERROR ERROR SELF DESTRUCTING</p>";
            die();
        }
    }
?>

