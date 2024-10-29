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
    'de' => 'Bei der schriftlichen Multiplikation multipliziert man zwei Zahlen Schritt für Schritt. Zuerst multipliziert man jede Ziffer der unteren Zahl <b>Multiplikator</b> mit jeder Ziffer der oberen Zahl <b>Multiplikand</b>, von rechts nach links. Man schreibt die Ergebnisse untereinander, dabei rutscht jede neue Zeile um eine Stelle nach links. Anschließend addiert man die entstandenen Teilprodukte zusammen, um das Endergebnis zu bekommen.',
    'en' => 'In long multiplication, you multiply two numbers step by step. First, you multiply each digit of the bottom number the <b> multiplier</b> with each digit of the top number the <b> multiplicand</b>, starting from the right. You write the results below, shifting each new line one place to the left. Then, you add up the partial results to get the final answer.'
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
                <h3 style="color: #EA581E"><?php echo $veranschaulichung[$language]; ?></h3>
                <p><img src="\Uebungsblaetter\Mathe\Veranschaulichung\Multiplikation\Multiplikation.png" height="200" /></p>
            </li>
            <li>
                <h3 style="color: #EA581E"><?php echo $beispiel[$language]; ?></h3>
                <a href="https://www.youtube.com/watch?v=puAWfbEPpvg">
                    <img src="https://img.youtube.com/vi/puAWfbEPpvg/0.jpg" alt="Beispiel Video">
                </a>
            </li>
            <li>
                <h3 style="color: #EA581E"><?php echo $Uebungen[$language]; ?></h3>
                <a href="Uebungsblaetter\Mathe\Uebung\Multiplikation\TEST.pdf">
                    <img src="Uebungsblaetter\Mathe\Uebung\Multiplikation\TEST-1.png" alt="Übung" height="300">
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

