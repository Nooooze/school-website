<?php
// Setze die Standardsprache auf Deutsch
$language = 'de';

// Überprüfe, ob die Sprache gewechselt wurde
if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

// Definiere Inhalte in beiden Sprachen
$titles = [
    'de' => 'Wortschatz - Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'Vocabulary - Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Übungsblätter für Wortschatz',
    'en' => 'Worksheets for Vocabulary'
];

$navItems = [
    'de' => [
        'home' => 'Startseite',
        'german' => 'Deutsch',
        'math' => 'Mathematik',
        'english' => 'Englisch'
    ],
    'en' => [
        'home' => 'Home',
        'german' => 'German',
        'math' => 'Mathematics',
        'english' => 'English'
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
</head>
<body>
<header>
    <h1><?php echo $headings[$language]; ?></h1>
    <nav>
        <ul>
            <li><a href="index.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['home']; ?></a></li>
            <li><a href="deutsch.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['german']; ?></a></li>
            <li><a href="mathe.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['math']; ?></a></li>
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
    <h2><?php echo $headings[$language]; ?></h2>
    <ul class="uebungsblaetter">
        <li><a href="uebungen/vocabulary1.pdf" download>Wortschatz Übung 1 (PDF herunterladen)</a></li>
        <li><a href="uebungen/vocabulary2.pdf" download>Wortschatz Übung 2 (PDF herunterladen)</a></li>
        <li><a href="uebungen/vocabulary3.pdf" download>Wortschatz Übung 3 (PDF herunterladen)</a></li>
        <li><a href="uebungen/vocabulary4.pdf" download>Wortschatz Übung 4 (PDF herunterladen)</a></li>
        <li><a href="uebungen/vocabulary5.pdf" download>Wortschatz Übung 5 (PDF herunterladen)</a></li>
    </ul>
</main>
<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>
