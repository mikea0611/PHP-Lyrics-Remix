<?php

//Variables
$title = "Never Gonna Give You Up";
$artist = "Rick Astley";
$year = 1987;
$mood = "Upbeat";

$verseCount = 3;
$chorus = 1;
$repeatChorus = 2;
$preChorus = 3;

//Arrays
$nouns = ['love', 'rules', 'commitment', 'guy', 'lie', 'heart', 'game', 'each other'];
$verbs = ['give', 'let', 'run', 'desert', 'make', 'cry', 'say', 'tell', 'hurt', 'know', 'feeling', 'feel', 'ask', 'see', 'play', 'get', 'wanna', 'thinkin', 'understand', 'ache', 'aching'];
$adjectives = ['strangers', 'full', 'blind'];

//Concatenation Operator
$totalSongParts = $verseCount + $chorus + $repeatChorus + $preChorus;

$sentence = $title . " by " . $artist . " in the year " . $year;

//Verse 1 including the words in the arrays
$verse1 = "We're no strangers to " . $nouns[0] . ", <br>" .
          "You know the " . $nouns[1] . " and so do I (Do I) <br>" .
          "A " . $adjectives[1] . " " . $nouns[2] . " what I'm thinking of <br>" .
          "You wouldn't get this from any other " . $nouns[3] . "<br>";

//Pre-Chorus 1 including the words in the arrays
$preChorus1 = "I just wanna " . $verbs[12] . " you how I'm " . $verbs[11] . " <br>" . 
               "Gotta make you " . $verbs[13] . " understand <br>";

//Chorus 1 including the words in the arrays
$chorus1 = "Never gonna " . $verbs[0] . " you up <br>" . 
           "Never gonna " . $verbs[1] . " you down <br>" . 
           "Never gonna " . $verbs[2] . " around and " . $verbs[3] . " you <br>" . 
           "Never gonna " . $verbs[4] . " you " . $verbs[5] . " <br>" . 
           "Never gonna " . $verbs[6] . " goodbye <br>" . 
           "Never gonna " . $verbs[7] . " a " . $nouns[4] . " and " . $verbs[8] . " you <br><br>";

//Verse 2 including the words in the arrays
$verse2 = "We've known each other for so long <br>" . 
          "Your " . $nouns[5] . " been aching, but you're too shy to " . $verbs[9] . " it (To " . $verbs[9] . ") <br>" . 
          "Inside, we both " . $verbs[14] . " what's been going on (Going on) <br>" . 
          "We know the " . $nouns[6] . ", and we're gonna " . $verbs[15] . " it <br>";

//Pre-Chorus 2 including the words in the arrays
$preChorus2 = "And if you " . $verbs[12] . " me how I'm " . $verbs[11] . " <br>" . 
               "Don't tell me you're too " . $adjectives[2] . " to see <br>";

//Repeat Chorus 1 including the words in the arrays
$repeatChorus1 = $chorus1 . " " . $chorus1; 

//Verse 3 including the words in the arrays
$verse3 = "We've known each other for so long <br>" . 
          "Your " . $nouns[5] . " been aching, but you're too shy to " . $verbs[9] . " it (To " . $verbs[9] . ") <br>" . 
          "Inside, we both " . $verbs[14] . " what's been going on (Going on) <br>" . 
          "We know the " . $nouns[6] . ", and we're gonna " . $verbs[15] . " it <br>";

//Pre-Chorus 3 including the words in the arrays
$preChorus3 = "I just wanna " . $verbs[12] . " you how I'm " . $verbs[11] . " <br>" . 
               "Gotta make you " . $verbs[13] . " understand <br>";

//Repeat Chorus 2 including the words in the arrays
$repeatChorus2 = $chorus1 . " " . $chorus1 . " " . $chorus1;

?>

<!-- HTML CODE -->
<!DOCTYPE html>
<html>
    <head>
        <title>PHP Lyric Remix – Turning a Song into Code</title>
    </head>
            <style>
            /* CSS STYLE */
            body {
                font-family: Arial, sans-serif;
                background-color:rgb(240, 230, 212);
                margin: 0;
                padding: 0;
                text-align: center;
            }

            h1 {
                text-align: center;
                color: green;
                font-size: 2.5em;
            }
            h2 {
                text-align: center;
                color: #555;
                font-size: 1.2em;
            }
            p {
                font-size: 1.1em;
                color: black;
                line-height: 1.6;
                text-align: center;
            }
            .verse_1, .verse_2, .verse_3, .prechorus_1, .prechorus_2, .prechorus_3, .chorus_1, .repeatChorus_1, .repeatChorus_2{
                font-size: 1.2em;
                font-weight: bold;
                margin-top: 20px;
                color: Brown;
                text-align: center;
            }
        </style>
    <body>
        <h1>Welcome and Good day!</h1>
        <h2>Below is a short demonstration of how PHP works with variables, operators, arrays, and type juggling. 
            This example shows how different data types can automatically convert and interact with each other in PHP.
        </h2>
        <p>The song is <?php echo $sentence; ?></p>

        <p class="verse_1">Verse 1</p>
        <?php echo $verse1; ?>

        <p class="prechorus_1">Pre-Chorus 1</p>
        <?php echo $preChorus1; ?>

        <p class="chorus_1">Chorus 1</p>
        <?php echo $chorus1; ?>

        <p class="verse_2">Verse 2</p>
        <?php echo $verse2; ?>

        <p class="prechorus_2">Pre-Chorus 2</p>
        <?php echo $preChorus2; ?>

        <p class="repeatChorus_1">Repeat Chorus 1</p>
        <?php echo $repeatChorus1; ?>

        <p class="verse_3">Verse 3</p>
        <?php echo $verse3; ?>

        <p class="prechorus_3">Pre-Chorus 3</p>
        <?php echo $preChorus3; ?>

        <p class="repeatChorus_2">Repeat Chorus 2</p>
        <?php echo $repeatChorus2; ?>
    </body>
</html>
