<?php

    session_start();

    if ( isset($_GET["clear"])) {
        if(isset($_SESSION["guess-target"])) { // If the cookie has a value.
            unset($_SESSION["guess-target"]);
            unset($_SESSION["user-name"]);
            unset($_SESSION["score"]);
            header("Location: higherLower_v0.3.php");
            exit();
        }
    }

    if ( ! isset($_SESSION["guess-target"])) { // If the cookie has a value.
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Welcome to the number guessing game!";
        echo"<br>";
        echo "Session is yet to open!";
        echo "<form method='get'><input type='text' id='name' name='name' placeholder='Enter name'></form>";
        echo"<br>";
        // echo "<a href='http://localhost/GitHub/College-DSD/John-work/cookies/higherLower_v0.3.php'>Click to start game</a>"; // Sets a new target.

        $seconds_in_one_day = 60 * 60 * 24; // The cookie timeout is 24 hours.
        $_SESSION["guess-target"] = rand(1, 99); // Chooses a random number from 1-99.
        // $_SESSION["user-name"] = "ARCHIE TIPPETT"; // Needs to be an input - not yet done.
        $_SESSION["score"] = 10;

    } else { // If there is already a cookie.

        $_SESSION["user-name"] = $_GET["name"];

        $message = "";

        if (isset($_POST["guess"])) {

            $guess = (int) $_POST["guess"];

            if (isset($guess, $_SESSION["guess-target"])) { // If there is a cookie.

                $guess_target = $_SESSION["guess-target"];

                if ($guess === $guess_target) { // If correct.
                    $message = "<p>NICE</p>";
                }

                else if ($guess >= $guess_target) { // If too high.
                    $message = "<p>TOO HIGH</p>";
                    $_SESSION["score"] -= 1;
                }

                else if ($guess <= $guess_target) { // If too low.
                    $message = "<p>TOO LOW</p>";
                    $_SESSION["score"] -= 1;
                }

                else { // If error (somehow).
                    echo "<p>ERROR ERROR SELF DESTRUCTING</p>";
                    die();
                }
            }
        }
        
        echo "<h1>Higher or Lower - The Cookie Demo</h1>";
        echo "Cookie is set!";
        echo "<br>";
        echo "Value is: REDACTED";
        //echo "Value is: " . $_COOKIE["guess-target"];
        echo "<br>";
        echo "Name is: " . $_SESSION["user-name"];
        echo "<br>";
        echo "<form id='guesser' action='higherLower_v0.3.php?name=" . urlencode($_SESSION["user-name"]) . "' method='post'>";
        echo "<input type='text' name='guess' />";
        echo "<p> <input type='submit' value='Submit Guess' /></p>";
        echo "</form>";
        echo $message;
        echo "Your current score is: " . $_SESSION["score"];
        echo "<br>";
        echo "<br>";
        echo "<a href='higherLower_v0.3.php?clear=1'>Restart game</a>";

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>Higher or Lower - Cookie Demo</title>

    <style>
    </style>

</head>
<body>

</body>
</html>



