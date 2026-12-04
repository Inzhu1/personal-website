<?php
require __DIR__ . '/auth.php';
$lang = lang();
if (logged_in()) { header("Location: profile.php?lang=$lang"); exit; }
$T = [
 'en' => ['Sign in', 'Private profile for invited visitors, for example my teacher.', 'Username', 'Password', 'Sign in', 'Wrong username or password.', 'Too many attempts. Try again in 15 minutes.', 'Fill in both fields.', 'Sign-in is not set up yet.', 'The form expired. Please try again.', 'Back to the site'],
 'ru' => ['Вход', 'Закрытый профиль для приглашённых, например для преподавателя.', 'Логин', 'Пароль', 'Войти', 'Неверный логин или пароль.', 'Слишком много попыток. Повторите через 15 минут.', 'Заполните оба поля.', 'Вход ещё не настроен.', 'Форма устарела. Попробуйте ещё раз.', 'Вернуться на сайт'],
 'kk' => ['Кіру', 'Шақырылған адамдарға, мысалы оқытушыға арналған жабық профиль.', 'Логин', 'Құпиясөз', 'Кіру', 'Логин немесе құпиясөз қате.', 'Әрекет тым көп. 15 минуттан кейін қайталаңыз.', 'Екі өрісті де толтырыңыз.', 'Кіру әлі бапталмаған.', 'Форманың мерзімі өтті. Қайта көріңіз.', 'Сайтқа оралу'],
][$lang];
$error = '';
$config = is_file(__DIR__ . '/private/config.php') ? require __DIR__ . '/private/config.php' : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = is_string($_POST['user'] ?? null) ? trim($_POST['user']) : '';
    $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!$config) $error = $T[8];
    elseif (!csrf_ok()) $error = $T[9];
    elseif ($user === '' || $pass === '') $error = $T[7];
    elseif (!attempt()) { http_response_code(429); $error = $T[6]; }
    else {
        $passOk = password_verify($pass, $config['password_hash']);
        if (hash_equals($config['username'], $user) && $passOk) {
            attempt(true);
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            $_SESSION['seen'] = time();
            header("Location: profile.php?lang=$lang"); exit;
        }
        $error = $T[5];
    }
}
page_top($lang, $T[0], 'login.php');
?>
<form class="card narrow" method="post" action="login.php?lang=<?= $lang ?>">
<h1><?= e($T[0]) ?></h1><p><?= e($T[1]) ?></p>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<label for="user"><?= e($T[2]) ?></label><input id="user" name="user" autocomplete="username" maxlength="60" required>
<label for="password"><?= e($T[3]) ?></label><input id="password" name="password" type="password" autocomplete="current-password" maxlength="100" required>
<button class="btn" type="submit"><?= e($T[4]) ?></button>
<p><a href="index.php?lang=<?= $lang ?>"><?= e($T[10]) ?></a></p>
</form></main></body></html>
