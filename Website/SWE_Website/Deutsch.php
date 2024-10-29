<?php
// Setze die Standardsprache auf Deutsch
$language = 'de';

// Überprüfe, ob die Sprache gewechselt wurde
if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

// Definiere Inhalte in beiden Sprachen
$titles = [
    'de' => 'Deutsch - Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'German - Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Übungsblätter und Materialien',
    'en' => 'Worksheets and Materials'
];

$navItems = [
    'de' => [
        'home' => 'Startseite',
        'math' => 'Mathematik',
        'english' => 'Englisch'
    ],
    'en' => [
        'home' => 'Home',
        'math' => 'Mathematics',
        'english' => 'English'
    ]
];

$exerciseLinks = [
    'de' => [
        'grammar' => 'Grammatik Übungen',
        'vocabulary' => 'Wortschatzübungen',
        'text_analysis' => 'Textanalyse Übungen'
    ],
    'en' => [
        'grammar' => 'Grammar Exercises',
        'vocabulary' => 'Vocabulary Exercises',
        'text_analysis' => 'Text Analysis Exercises'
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
        main {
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
            <li><a href="Mathe.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['math']; ?></a></li>
            <li><a href="Englisch.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['english']; ?></a></li>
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
            <li><a href="grammatik.php?lang=<?php echo $language; ?>"><?php echo $exerciseLinks[$language]['grammar']; ?></a></li>
            <li><a href="Wortschatz.php?lang=<?php echo $language; ?>"><?php echo $exerciseLinks[$language]['vocabulary']; ?></a></li>
            <li><a href="textanalyse.php?lang=<?php echo $language; ?>"><?php echo $exerciseLinks[$language]['text_analysis']; ?></a></li>
        </ul>
    </div>
</main>

<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>
