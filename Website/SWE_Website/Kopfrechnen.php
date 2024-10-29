<?php
// Setze die Standardsprache auf Deutsch
$language = 'de';

// Überprüfe, ob die Sprache gewechselt wurde
if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

// Definiere Inhalte in beiden Sprachen
$titles = [
    'de' => 'Kopfrechnen - Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'Mental Math - Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Üben Sie Ihr Kopfrechnen!',
    'en' => 'Practice Your Mental Math!'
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
    <script>
        let currentQuestion = {};
        let score = 0;

        function generateQuestion() {
            const num1 = Math.floor(Math.random() * 10);
            const num2 = Math.floor(Math.random() * 10);
            const operations = ['+', '-', '*', '/'];
            const operation = operations[Math.floor(Math.random() * operations.length)];

            currentQuestion = { num1, num2, operation };
            document.getElementById('question').innerText = `${num1} ${operation} ${num2} = ?`;
            document.getElementById('answer').value = '';
            document.getElementById('feedback').innerText = '';
        }

        function checkAnswer() {
            const userAnswer = parseFloat(document.getElementById('answer').value);
            let correctAnswer;

            switch (currentQuestion.operation) {
                case '+':
                    correctAnswer = currentQuestion.num1 + currentQuestion.num2;
                    break;
                case '-':
                    correctAnswer = currentQuestion.num1 - currentQuestion.num2;
                    break;
                case '*':
                    correctAnswer = currentQuestion.num1 * currentQuestion.num2;
                    break;
                case '/':
                    correctAnswer = currentQuestion.num1 / currentQuestion.num2;
                    break;
            }

            if (userAnswer === correctAnswer) {
                document.getElementById('feedback').innerText = 'Antwort richtig!';
                document.getElementById('feedback').style.backgroundColor = 'green';
            } else {
                document.getElementById('feedback').innerText = 'Antwort falsch!';
                document.getElementById('feedback').style.backgroundColor = 'red';
            }
        }

        function skipQuestion() {
            generateQuestion();
        }

        window.onload = generateQuestion;
    </script>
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
    <div>
        <p id="question"></p>
        <input type="number" id="answer" class="input-field" placeholder="<?php echo $language === 'de' ? 'Ihre Antwort' : 'Your Answer'; ?>">
        <button class="btn" onclick="checkAnswer()"><?php echo $language === 'de' ? 'Überprüfen' : 'Check'; ?></button>
        <button class="btn" onclick="skipQuestion()"><?php echo $language === 'de' ? 'Frage überspringen' : 'Skip Question'; ?></button>
    </div>
    <div id="feedback" style="padding: 10px; margin-top: 10px; border-radius: 5px;"></div>
</main>
<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>
