<?php
    // Name: Pangilinan, Jorlyn M.      Section: WD-202
    
    //Song info:
    $artist = 'Sydney Rose';
    $title = 'We Hug Now';
    $mood = 'nostalgic';
    $genre = 'Alternative/Indie/Folk';

    //Arrays for nouns and verbs:
    $nouns = ['stars', 'lights', 'sky', 'moon', 'mom', 'dream', 'you'];
    $nounFeeling = 'feeling';
    $nounMe = 'me';
    $nounYou = 'You';
    $nounWorld = 'world';

    $verbs = ['laugh', 'convince', 'ask', 'sleep'];
    $verbHug = 'hug';
    $verbStuck = 'stuck';

    //song sections:
    $bridge = ["I have a feeling you got everything you wanted",
                "And you're not wasting time stuck here like me",
                "You're just thinkin' it's a small thing that happened",
                "The world ended when it happened to me",
                "When it happened to me"];

    $chorus = ["Sometimes I go to ",
            "And I'm still seventeen",
            "You still live down my street",
            "You're not mad at "];

    //type juggling example of string numbers:
    $repeatchorus = '2'; //string
    $versecount = 3; //number
    $bridgecount = 1; //number
    $outro = '1'; //string

    //type juggling example of chorus count:
    $chorusCount = (int)$repeatchorus; //change string to number

    //total count using type juggling:
    $totalCount = (int)$repeatchorus + $versecount + $bridgecount + (int)$outro;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    <title>We Hug Now - Sydney Rose</title>
    <style>
        body {background-color: rgb(250, 218, 221);
              font-family: 'Playfair Display', serif;
              color: #a9035bff;}
        p, h1 {text-align: center}
    </style>
</head>
<body>
    <h1><?= $title; ?></h1>
    <p>Artist: <?= $artist; ?>
    <br>Genres: <?= $genre; ?>
    <br>Mood: <?= $mood; ?></p>

    <p><strong>[Verse 1]</strong></p>
    <p>
        You don't see <?= $nouns[0]; ?> here, they're just city <?= $nouns[1]; ?><br>
        I think back to where <?= $nouns[6]; ?> live and how <?= $nouns[6]; ?> can see the entire <?= $nouns[2]; ?><br>
        It's occasional, sometimes I'll see the <?= $nouns[3]; ?><br>
        And I'll think of <?= $nouns[6]; ?>
    </p>

    <p><strong>[Verse 2]</strong></p>
    <p>
        My <?= $nouns[4]; ?> will <?= $verbs[1]; ?> <?= $nounMe; ?>, and I'll get the courage to ask<br>
        We will get coffee in Canton and you'll nervously <?= $verbs[0]; ?><br>
        When we <?= $verbHug; ?>, 'cause we don't <?= $verbHug; ?>, we never used to do that<br>
        We don't do that
    </p>

    <p><strong>[Chorus]</strong></p>
    <p>
        <?= $chorus[0]; ?> <?= $verbs[3]; ?><br>
        <?= $chorus[1]; ?><br>
        <?= $nounYou; ?> still live down my street<br>
        <?= $chorus[3]; ?> <?= $nounMe; ?>
    </p>

    <p><strong>[Verse 3]</strong></p>
    <p>
        And in that <?= $nouns[5]; ?> I will say everything I wanted<br>
        That every day after May, I haven't found what I needed<br>
        No one has come close to <?= $nouns[6]; ?><br>
        And I don't think anyone will
    </p>

    <p><strong>[Chorus]</strong></p>
    <p>
        <?= $chorus[0]; ?> <?= $verbs[3]; ?><br>
        <?= $chorus[1]; ?><br>
        <?= $nounYou; ?> still live down my street<br>
        <?= $chorus[3]; ?> <?= $nounMe; ?>
    </p>

    <p><strong>[Bridge]</strong></p>
    <p>
        <?= $bridge[0]; ?><br>
        <?= $bridge[1]; ?><br>
        <?= $bridge[2]; ?><br>
        <?= $bridge[3]; ?><br>
        <?= $bridge[4]; ?>,<br>
        <?= $bridge[4]; ?>
    </p>

    <p><strong>[Outro]</strong></p>
    <p>
        <?= $bridge[0]; ?><br>
        <?= $bridge[1]; ?><br>
        <?= $bridge[2]; ?><br>
        <?= $bridge[3]; ?>
    </p>

    <br>
    <p><strong>Chorus count:</strong> <?= $chorusCount ?></p>
    <p><strong>Total count of paragraphs:</strong> <?= $totalCount ?></p>
</body>
</html>