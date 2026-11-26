
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$availableLanguages = ['kk', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $availableLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kk';

$translations = [

    'kk' => [
        'home' => 'Басты бет',
        'dashboard' => 'Жеке кабинет',
        'logout' => 'Жүйеден шығу',
        'register' => 'Тіркелу',
        'login' => 'Кіру',
        'careers' => 'Мамандықтар',
        'add_career' => 'Мамандық қосу',
        'comments' => 'Пікірлер',
        'submit' => 'Жіберу',
        'welcome' => 'Болашағыңды бүгіннен баста',
        'choose' => 'Өзіңе сай мамандықты оңай таңда!',
        'description' => 'Өз дағдыларыңды анықта және қабілеттеріңе сәйкес келетін мамандықтармен таныс.',
        'start' => 'Бастау',
        'opportunities' => 'МҮМКІНДІКТЕР',
        'how_it_works' => 'Платформа қалай жұмыс істейді?',
        'step1' => 'Тіркелу',
        'step1_text' => 'Платформаға тіркеліп, жеке кабинетіңе өт.',
        'step2' => 'Дағдыларды анықтау',
        'step2_text' => 'Өзің білетін дағдылар мен қабілеттерді қара.',
        'step3' => 'Мамандық таңдау',
        'step3_text' => 'Өзіңе сәйкес келетін бағыттармен таныс.',
        'language' => 'Тіл'
    ],

    'ru' => [
        'home' => 'Главная',
        'dashboard' => 'Личный кабинет',
        'logout' => 'Выйти',
        'register' => 'Регистрация',
        'login' => 'Войти',
        'careers' => 'Профессии',
        'add_career' => 'Добавить профессию',
        'comments' => 'Комментарии',
        'submit' => 'Отправить',
        'welcome' => 'Начни свое будущее сегодня',
        'choose' => 'Легко выбери подходящую профессию!',
        'description' => 'Определи свои навыки и познакомься с профессиями, соответствующими твоим способностям.',
        'start' => 'Начать',
        'opportunities' => 'ВОЗМОЖНОСТИ',
        'how_it_works' => 'Как работает платформа?',
        'step1' => 'Регистрация',
        'step1_text' => 'Зарегистрируйся на платформе и перейди в личный кабинет.',
        'step2' => 'Определение навыков',
        'step2_text' => 'Ознакомься со своими навыками и способностями.',
        'step3' => 'Выбор профессии',
        'step3_text' => 'Познакомься с подходящими тебе направлениями.',
        'language' => 'Язык'
    ],

    'en' => [
        'home' => 'Home',
        'dashboard' => 'Dashboard',
        'logout' => 'Log out',
        'register' => 'Register',
        'login' => 'Login',
        'careers' => 'Careers',
        'add_career' => 'Add a career',
        'comments' => 'Comments',
        'submit' => 'Submit',
        'welcome' => 'Start your future today',
        'choose' => 'Choose the right career for you!',
        'description' => 'Discover your skills and explore careers that match your abilities.',
        'start' => 'Get started',
        'opportunities' => 'FEATURES',
        'how_it_works' => 'How does the platform work?',
        'step1' => 'Registration',
        'step1_text' => 'Register on the platform and visit your dashboard.',
        'step2' => 'Identify your skills',
        'step2_text' => 'Explore your skills and abilities.',
        'step3' => 'Choose a career',
        'step3_text' => 'Explore career paths that suit you.',
        'language' => 'Language'
    ]

];

$t = $translations[$lang];

?>
