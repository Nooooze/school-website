<?php
// Setze die Standardsprache auf Deutsch
$language = 'de';

// Überprüfe, ob die Sprache gewechselt wurde
if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

// Definiere Inhalte in beiden Sprachen
$titles = [
    'de' => 'Englisch - Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'English - Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Erklärung und Übungsmaterialien',
    'en' => 'Explaination and Materials'
];

$navItems = [
    'de' => [
        'home' => 'Startseite',
        'math' => 'Mathematik',
        'german' => 'Deutsch'
    ],
    'en' => [
        'home' => 'Home',
        'math' => 'Mathematics',
        'german' => 'German'
    ]
];

$explaination =[
    'de' => 'Bei der schriftlichen Division teilt man eine große Zahl den <b>Dividend</b> durch eine kleinere Zahl den <b>Divisor</b> in mehreren Schritten. Man schaut sich die erste(n) Ziffer(n) des <b>Dividenden</b> an und prüft, wie oft der <b>Divisor</b> hineinpasst. Das Ergebnis schreibt man oben hin, und den Rest zieht man nach unten. Danach wiederholt man diesen Vorgang mit den nächsten Ziffern des <b>Dividenden</b>, bis alle Ziffern aufgebraucht sind. Am Ende erhält man das Ergebnis und den Rest. Falls gewünscht, kann man den Rest in eine <b>Dezimalzahl</b> umwandeln.',
    'en' => 'In long division, you divide a large number the <b>dividend</b> by a smaller number the <b>divisor</b> step by step. You look at the first digit(s) of the <b>dividend</b> and check how many times the <b>divisor</b> fits into it. You write the result on top, and bring down the remainder. Then, you repeat this process with the next digits of the <b>dividend</b> until all digits are used up. In the end, you get the result and the remainder. If needed, you can turn the remainder into a <b>decimal</b>.'
    ]
;

$veranschaulichung=[
      'de' => 'Veranschaulichung',
    'en' => 'Illustration'
]
;

$beispiel=[
    'de' => 'Beispiel',
    'en' => 'Example'
]
;

$Uebungen=[
    'de' => 'Übungen',
    'en' => 'Materials'
]
;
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
            <li><a href="mathe.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['math']; ?></a></li>
            <li><a href="deutsch.php?lang=<?php echo $language; ?>"><?php echo $navItems[$language]['german']; ?></a></li>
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
    <?php echo $explaination[$language]; ?>
    <main class="Anordnung">
        <ul class="bilder">
            <li>
                <h3 style="color:#EA581E;"><?php echo $veranschaulichung[$language]; ?></h3>
                <p><img src="\Uebungsblaetter\Mathe\Veranschaulichung\Division\Division.jpg" height="200" /></p>
            </li>
            <li>
                <h3 style="color:#EA581E;"><?php echo $beispiel[$language]; ?></h3>
                <a href="https://www.youtube.com/watch?v=puAWfbEPpvg">
                    <img src="https://img.youtube.com/vi/puAWfbEPpvg/0.jpg" alt="Beispiel Video">
                </a>
            </li>
            <li>
                <h3 style="color:#EA581E;"><?php echo $Uebungen[$language]; ?></h3>
                <a href="Uebungsblaetter\Mathe\Uebung\Division\TEST.pdf">
                    <img src="Uebungsblaetter\Mathe\Uebung\Division\TEST-1.png" alt="Übung" height="300">
                </a>
            </li>
        </ul>
    </main>
</main>
<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>

