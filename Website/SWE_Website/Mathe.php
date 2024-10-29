<?php
// Setze die Standardsprache auf Deutsch
$language = 'de';

// Überprüfe, ob die Sprache gewechselt wurde
if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

// Definiere Inhalte in beiden Sprachen
$titles = [
    'de' => 'Mathematik - Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'Mathematics - Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Übungsblätter und Materialien',
    'en' => 'Worksheets and Materials'
];

$navItems = [
    'de' => [
        'home' => 'Startseite',
        'german' => 'Deutsch',
        'english' => 'Englisch'
    ],
    'en' => [
        'home' => 'Home',
        'german' => 'German',
        'english' => 'English'
    ]
];

$exerciseLinks = [
    'de' => [
        'basic_operations' => 'Grundrechenarten',
        'powers_of_ten' => 'Zehnerpotenzen',
        'word_problems' => 'Textaufgaben',
        'mental_math' => 'Kopfrechnen',
        'written_multiplication' => 'Schriftliche Multiplikation',
        'written_division' => 'Schriftliche Division'


    ],
    'en' => [
        'basic_operations' => 'Basic Operations',
        'powers_of_ten' => 'Powers of Ten',
        'word_problems' => 'Word Problems',
        'mental_math' => 'Mental Math',
        'written_multiplication' => 'Written multiplication',
        'written_division' => 'Written division',

    ]
];
?>

<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <img src="Bilder/logo.png" alt="Schul-Logo" class="logo">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titles[$language]; ?></title>
    <link rel="stylesheet" href="Website.css">
    <style>
            /* Main content */
            main {
                flex: 1;
                padding: 20px;
                background-image: url('Bilder/Schulhof.jpg'); /* Hintergrundbild für den main-Bereich */
                background-size: cover;
                background-position: center;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .content-box {
                background-color: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Schattierung */
                max-width: 400px;
                width: 100%;
                text-align: center;
            }
    </style>
</head>
<body style="text-align: center">
<header>
    <h1><?php echo $headings[$language]; ?></h1>
    <nav>
        <ul>
            <li><a href="index.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['home']; ?></a></li>
            <li><a href="deutsch.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['german']; ?></a></li>
            <li><a href="englisch.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['english']; ?></a></li>
        </ul>
    </nav>
    <form action="" method="get" style="position: relative;">
        <input type="hidden" name="lang" value="<?php echo $language === 'de' ? 'en' : 'de'; ?>">
        <button type="submit" class="language-switch-button">
            <img src="<?php echo $language === 'de' ? 'Bilder/uk-flag.png' : 'Bilder/german-flag.png'; ?>" alt="<?php echo $language === 'de' ? 'British flag' : 'German flag'; ?>">
            <?php echo $language === 'de' ? 'ENG' : 'GER'; ?>
        </button>
    </form>
</header>
<main>
    <div class="content-box">
        <h2><?php echo $headings[$language]; ?></h2>
        <ul class="uebungsblaetter">
            <li><h3>Themen</h3></li>
            <li><a href="#"><?php echo $exerciseLinks[$language]['basic_operations']; ?></a></li>
            <li><a href="Zehnerpotenzen.php"><?php echo $exerciseLinks[$language]['powers_of_ten']; ?></a></li>
            <li><a href="Schriftliche_Multiplikation.php"><?php echo $exerciseLinks[$language]['written_multiplication']; ?></a></li>
            <li><a href="Division.php"><?php echo $exerciseLinks[$language]['written_division']; ?></a></li><br>
            <li><h3>Aufgaben</h3></li>
            <li><a href="#"><?php echo $exerciseLinks[$language]['word_problems']; ?></a></li>
            <li><a href="kopfrechnen.php?lang=<?php echo $language; ?>"><?php echo $exerciseLinks[$language]['mental_math']; ?></a></li>
        </ul>
    </div>
</main>

<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>
