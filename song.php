<?php
//Sam lloyd E. Lumba
//CYB-201
    $title = "RISES THE MOON";

    $artist = "Liana Flores";

    $mood = "calm";

    $versecount = 2;
    $repeatchorus = 1;

    $nouns = ["days", "swim", "haunt", "look", "autumn", "summer", "down", "tell", "promise", "dream", "moon"];
    $verbs = ["taunt", "stays", "rises", "shimmering", "weary", "comes", "breathe", "sinking", "pull", "visited"];
    $adjectives = ["sunlit", "one", "same", "like", "close", "floating", "up", "away"];

    $verb_breathe = "breathe";
    $verb_rises = "rises";
    $nouns_moon = "moon";




    // chorus1 
    $chorus1 = [
        "Oh-oh, " . $adjectives[4] . " your " . $verbs[4] . " eyes I " . $nouns[8] . " you that soon the " . $nouns[4] . " " . $verbs[5] . " To darken fading " . $nouns[5] . " skies " . $verb_breathe . ", " . $verb_breathe . ", " . $verb_breathe
    ];

    // chorus2
    $chorus2 = [
        "You'll be " . $verbs[9] . " by sleep",
        "I " . $nouns[8] . " you that soon the " . $nouns[4] . " " . $verbs[5],
        "To steal " . $adjectives[7] . " each " . $nouns[9] . " you keep ",
        $verb_breathe . ", " . $verb_breathe . ", " . $verb_breathe
    ];


    // verse1
    $verse1 = [
        $nouns[0] . " seem sometimes as if they'll never end ",
        "Sun digs its heels to " . $verbs[0] . " you",
        "But after " . $adjectives[0] . " " . $nouns[0] . ", " . $adjectives[1] . " thing " . $verbs[1] . " the " . $adjectives[2],
        $verb_rises . " the " . $nouns_moon,
        $nouns[0] . " fade into a watercolour blur",
        "Memories " . $nouns[1] . " and " . $nouns[2] . " you",
        "But " . $nouns[3] . " into the lake, " . $verbs[3] . " " . $adjectives[3] . " smoke",
        $verb_rises . " the " . $nouns_moon
    ];

    // verse2
    $verse2 = [
        $nouns[0] . " " . $verbs[8] . " you " . $nouns[6] . " just " . $adjectives[3] . " a " . $verbs[7] . " ship",
        $adjectives[5] . " is getting harder",
        "But tread the water, child, and know that meanwhile",
        $verb_rises . " the " . $nouns_moon,
        $nouns[0] . " " . $verbs[8] . " you " . $adjectives[6] . " just " . $adjectives[3] . " a daffodil ",
        "Uprooted from its garden, ",
        "They'll " . $nouns[7] . " you what you owe, but know even so",
        $verb_rises . " the " . $nouns_moon
    ];
?>




<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rises the Moon Song</title>
    <style>


        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            background-image: linear-gradient(to right, wheat, white);
            font-family: Arial, sans-serif;
        }

        .section {
            width: 60%;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            margin: 5px 0;
        }

        h1 {
            font-size: 2.5em;
            font-family: 'Georgia', serif;
            color: red;
        }
        h4 {
            color: brown;
        }
    </style>

</head>


<body>
    <h1><?= $title ?></h1>

    <h4>Verse 1</h4>
    <div class="section">
        <?php
            foreach ($verse1 as $line) {
                echo "<p>" . $line . "</p>";
            }
        ?>
    </div>

    <h4>Chorus</h4>
    <div class="section">
        <?php
            foreach ($chorus1 as $line) {
                echo "<p>" . $line . "</p>";
            }
        ?>
    </div>

    <h4>Verse 2</h4>
    <div class="section">
        <?php
            foreach ($verse2 as $line) {
                echo "<p>" . $line . "</p>";
            }
        ?>
    </div>

    <h4>Chorus</h4>
    <div class="section">
        <?php
            foreach ($chorus2 as $line) {
                echo "<p>" . $line . "</p>";
            }
        ?>
    </div>
</body>
</html>

