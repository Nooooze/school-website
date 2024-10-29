<?php

$language = 'de';

if (isset($_GET['lang']) && $_GET['lang'] === 'en') {
    $language = 'en';
}

$titles = [
    'de' => 'Horst-Schlämmer-Gedächtnis-Gymnasium',
    'en' => 'Horst Schlämmer Memorial Gymnasium'
];

$headings = [
    'de' => 'Willkommen!',
    'en' => 'Welcome!'
];

$paragraphs = [
    'de' => 'Wählen Sie ein Fach, um auf die Übungsblätter und Materialien zuzugreifen.',
    'en' => 'Select a subject to access the worksheets and materials.'
];

$loginLabels = [
    'de' => [
        'username' => 'Benutzername:',
        'password' => 'Passwort:'
    ],
    'en' => [
        'username' => 'Username:',
        'password' => 'Password:'
    ]
];

$loginButton = [
    'de' => 'Einloggen',
    'en' => 'Login'
];

$navItems = [
    'de' => [
        'math' => 'Mathematik',
        'german' => 'Deutsch',
        'english' => 'Englisch'
    ],
    'en' => [
        'math' => 'Mathematics',
        'german' => 'German',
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
    <style>
        .language-switch-button {
            background-color: #1B264F;
            color: white;
            border: 2px solid #274690;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .language-switch-button img {
            margin-right: 8px;
            height: 16px;
        }

        .language-switch-button:hover {
            background-color: #576CA8;
            transform: scale(1.05);
        }
        main {
            flex: 1;
            padding: 20px;
            background-image: url('Bilder/Schulhof.jpg'); /* Hintergrundbild für den main-Bereich */
            background-size: cover; /* Bild so anpassen, dass es den gesamten Bereich abdeckt */
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Inhalt in einer weißen Box */
        .content-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Schattierung für den 3D-Effekt */
            max-width: 500px; /* Maximale Breite der Box */
            width: 100%;
            text-align: center;
        }

    </style>
</head>
<body>
<header>
    <h1><?php echo $titles[$language]; ?></h1>
    <nav>
        <ul>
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
    <div class="content-box">
        <h2><?php echo $headings[$language]; ?></h2>
        <p><?php echo $paragraphs[$language]; ?></p>

        <h3>Lehrer Login</h3>
        <form class="login-form" action="lehrer-login.html" method="POST">
            <label for="username"><?php echo $loginLabels[$language]['username']; ?></label>
            <input type="text" id="username" name="username" required>

            <label for="password"><?php echo $loginLabels[$language]['password']; ?></label>
            <input type="password" id="password" name="password" required>

            <button type="submit"><?php echo $loginButton[$language]; ?></button>
        </form>
    </div>
</main>
</main>
<footer>
    <p>&copy; 2024 Horst-Schlämmer-Gedächtnis-Gymnasium</p>
</footer>
</body>
</html>
