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
    'de' => 'Zehnerpotenzen sind eine einfache Möglichkeit, sehr große oder sehr kleine Zahlen darzustellen. Eine Zehnerpotenz besteht aus einer Zahl 10, die <b>Basis</b> und mit einem <b>Exponenten</b> (kleine Zahl oben rechts). Der <b>Exponenten</b> zeigt an, wie oft die 10 mit sich selbst multipliziert wird. Zum Beispiel bedeutet 10<sup>3</sup>, dass 10 drei Mal mit sich selbst multipliziert wird: 10 * 10 * 10 = 1000. Wenn der <b>Exponenten</b> negativ ist, z. B. 10<sup>-2</sup>, wird die Zahl kleiner. Das bedeutet 1 : 10 : 10 =  0.01. Zehnerpotenzen helfen, Zahlen wie 1000 oder 0,001 einfach zu schreiben.',
    'en' => 'Powers of ten are a simple way to represent very large or very small numbers. A power of ten consists of a Number 10, the <b>base</b> and with an <b>exponent</b> (a small number written at the top right). The exponent shows how many times the 10 is multiplied by itself. For example, 10<sup>3</sup>, means 10 is multiplied by itself three times: 10 * 10 * 10 = 1000. If the <b>exponent</b> is negative, like 10<sup>-2</sup>, the number becomes smaller. It means 1 : 10 : 10 =  0.01. Powers of ten help to write numbers like 1000 or 0.001 more easily. '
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
                <h3 style="color:#EA581E;" ><?php echo $veranschaulichung[$language]; ?></h3>
                <p><img src="\Uebungsblaetter\Mathe\Veranschaulichung\Zehnerpotenz\Potenz.jpg" height="200" /></p>
            </li>
            <li>
                <h3 style="color:#EA581E;"><?php echo $beispiel[$language]; ?></h3>
                <a href="https://www.youtube.com/watch?v=puAWfbEPpvg">
                    <img src="https://img.youtube.com/vi/puAWfbEPpvg/0.jpg" alt="Beispiel Video">
                </a>
            </li>
            <li>
                <h3 style="color:#EA581E;"><?php echo $Uebungen[$language]; ?></h3>
                <a href="Uebungsblaetter\Mathe\Uebung\Zehnerpotenz\TEST.pdf">
                    <img src="Uebungsblaetter\Mathe\Uebung\TEST-1.png" alt="Übung" height="300">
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

