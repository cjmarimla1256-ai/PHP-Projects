<?php 
# Basic String Variables 
$title = "TV";
$artist = "Billie Eilish";
$mood = "Melancholy";
$about = "Billie Eilish's song TV is about a doomed relationship and the feeling of losing friends as a result. The lyrics express a desire to escape reality by watching TV and reflect on societal issues, including the overturning of Roe v. Wade and celebrity court cases like the one between Johnny Depp and Amber Heard, while questioning what is truly important.";

# Numeric Variables
$verseCount = 2;
$chorusCount = 2;
$bridgeCount = 1;
$outroCount = 1;

#Numeric Values Casted to Strings
$verseCount = (string) $verseCount;
$chorusCount = (string) $chorusCount;
$bridgeCount = (string) $bridgeCount;
$outroCount = (string) $outroCount;

# Arrays
$nouns = ["talk","TV","pool","Survivor","sleep","sofa","friends","love","time","plans","internet's","movie stars","trial","Roe v. Wade","denial","problem","anyone"];
$verbs = ["watch","stay","drown","leave","suffer","betray","fall","tell","know","see","try","starve"];
$adjectives = ["missing","fine"];

# Song Lyrics
$verse1 = [
    "I don't wanna ".$nouns[0]." right now",
    "I just wanna ".$verbs[0]." ".$nouns[1],
    "I'll ".$verbs[1]." in the ".$nouns[2]." and ".$verbs[2],
    "So I don't have to ".$verbs[0]." you ".$verbs[3],
    "I put on ".$nouns[3]." just to ".$verbs[0]." somebody ".$verbs[4],
    "Maybe I should get some ".$nouns[4],
    "Sinking in the ".$nouns[5]." while they all ".$verbs[5]." each other",
    "What's the point of anything?"
];

$chorus1 = [
    "All of my " .$nouns[6]. " are " .$adjectives[0]. " again",
    "That's what happens when you ".$verbs[6]." in ".$nouns[7],
    "You don't have the ".$nouns[8].", you ".$verbs[3]." them all behind",
    "You ".$verbs[7]." yourself, \"It's " .$adjectives[1]. ", you're just in love\""
];

$verse2 = [
    "Don't ".$verbs[8]." where you are right now",
    "Did you ".$verbs[9]." me on ".$nouns[1]."?",
    "I'll ".$verbs[10]." not to ".$verbs[11]." myself",
    "Just because you're mad at me",
    "And I'll be in ".$nouns[14]." for at least a little while",
    "What about the ".$nouns[9]." we made?",
    "The ".$nouns[10]." gone watching ".$nouns[11]." on ".$nouns[12],
    "While they're overturning ".$nouns[13]
];

$chorus2 = [
    "Now all of my " .$nouns[6]. " are " .$adjectives[0]. " again",
    "Cause that's what happens when you ".$verbs[6]." in ".$nouns[7],
    "You don't have the ".$nouns[8].", you ".$verbs[3]." them all behind",
    "You ".$verbs[7]." yourself, \"It's " .$adjectives[1]. ", you're just in love\""
];

$bridge = ["And I don't get along with ".$nouns[16]];

$outro = [
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Maybe I'm the ".$nouns[15],
    "Baby, I, baby, I, baby, I'm the ".$nouns[15],
    "Baby, I, baby, I, baby, I'm the ".$nouns[15],
    "Baby, I, baby, I, baby, I'm the ".$nouns[15],
    "Baby, I, baby, I, baby, I'm the ".$nouns[15],
    "Baby, I, baby, I, baby, I'm the ".$nouns[15]
];
?>

#HTML document
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Activity: PHP Lyric Remix – Turning a Song into Code</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to left, #333333, #eeeeee , #333333);
      text-align: center;
    }

    h1 {
      color: black;
    }

    div {
      font-size: 16px;
      line-height: 1;
    }
    
  </style>
</head>
<body>
  <h1>Title: <?= $title ?> </h1>

  <h3>Artist: <?= $artist ?> </h3>
  <p>Mood: <?= $mood ?></p>

  <h5>[Verse 1]</h5>
    <div>
      <?php echo $verse1[0]; ?><br>
      <?php echo $verse1[1]; ?><br> 
      <?php echo $verse1[2]; ?><br>
      <?php echo $verse1[3]; ?><br>
      <?php echo $verse1[4]; ?><br>
      <?php echo $verse1[5]; ?><br>
      <?php echo $verse1[6]; ?><br>
      <?php echo $verse1[7]; ?><br>
    </div>

  <h5>[Chorus]</h5>
    <div>
      <?php echo $chorus1[0]; ?><br>
      <?php echo $chorus1[1]; ?><br>
      <?php echo $chorus1[2]; ?><br>
      <?php echo $chorus1[3]; ?><br>
    </div>

  <h5>[Verse 2]</h5>
    <div>
      <?php echo $verse2[0]; ?><br>
      <?php echo $verse2[1]; ?><br>
      <?php echo $verse2[2]; ?><br>
      <?php echo $verse2[3]; ?><br>
      <?php echo $verse2[4]; ?><br>
      <?php echo $verse2[5]; ?><br>
      <?php echo $verse2[6]; ?><br>
      <?php echo $verse2[7]; ?><br>
    </div>

  <h5>[Chorus]</h5>
    <div>
      <?php echo $chorus2[0]; ?><br>
      <?php echo $chorus2[1]; ?><br>
      <?php echo $chorus2[2]; ?><br>
      <?php echo $chorus2[3]; ?><br>
    </div>

<h5>[Bridge]</h5>
  <div>
    <?php echo $bridge[0]; ?>
  </div>

<h5>[Outro]</h5>
  <div>
    <?php echo $outro[0]; ?><br>
    <?php echo $outro[1]; ?><br>
    <?php echo $outro[2]; ?><br>
    <?php echo $outro[3]; ?><br>
    <?php echo $outro[4]; ?><br>
    <?php echo $outro[5]; ?><br>
    <?php echo $outro[6]; ?><br>
    <?php echo $outro[7]; ?><br>
    <?php echo $outro[8]; ?><br>
    <?php echo $outro[9]; ?><br>
    <?php echo $outro[10]; ?><br>
    <?php echo $outro[11]; ?><br>
    <?php echo $outro[12]; ?><br>
  </div>


  <p>--------------------------</p>
  <p>Verse Repeat: <?php echo $verseCount; ?></p>
  <p>Chorus Repeat: <?php echo $chorusCount; ?></p>
  <p>Bridge Repeat: <?php echo $bridgeCount; ?></p>
  <p>Outro Repeat: <?php echo $outroCount; ?></p>
</body>
</html>