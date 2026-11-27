<?php
require_once __DIR__ . '/functions.php';

$pageTitle = 'Анкета опитування';
$submitted = false;
$submitTime = '';
$savedFileName = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $q1 = isset($_POST['q1']) && is_string($_POST['q1']) ? $_POST['q1'] : 'Не вказано';
    $q2 = isset($_POST['q2']) && is_string($_POST['q2']) ? $_POST['q2'] : 'Не вказано';
    $selectedDatabases = isset($_POST['q3']) && is_array($_POST['q3'])
        ? array_filter($_POST['q3'], 'is_string')
        : [];
    $q3 = $selectedDatabases ? implode(', ', $selectedDatabases) : 'Нічого не обрано';
    $q4 = isset($_POST['q4']) && is_string($_POST['q4']) ? trim($_POST['q4']) : '';

    if ($name === '' || $email === '') {
        $error = 'Будь ласка, заповніть ім’я та email.';
    } else {
        $result = saveSurveyResponse($name, $email, $q1, $q2, $q3, $q4);
        $submitTime = $result['time'];
        $savedFileName = $result['filename'];
        $submitted = true;
    }
}

include __DIR__ . '/templatesheader.php';
?>

<h2>Анкета: Технології веб-розробки</h2>

<?php if ($error): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($submitted): ?>
    <div class="alert-success">
        <strong>Дякуємо за участь в опитуванні!</strong><br>
        Дата та час заповнення форми: <strong><?= htmlspecialchars($submitTime) ?></strong><br>
        Файл збережено: <code>survey/<?= htmlspecialchars($savedFileName) ?></code>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="name">Ваше ім'я *</label>
        <input type="text" id="name" name="name" required placeholder="Іван Петренко">
    </div>

    <div class="form-group">
        <label for="email">Ваш Email *</label>
        <input type="email" id="email" name="email" required placeholder="ivan@example.com">
    </div>

    <div class="form-group">
        <label for="q1">1. Який напрямок вам ближчий?</label>
        <select id="q1" name="q1">
            <option value="Frontend">Frontend</option>
            <option value="Backend">Backend</option>
            <option value="Fullstack">Fullstack</option>
        </select>
    </div>

    <div class="form-group">
        <label>2. Улюблена технологія для бекенду:</label>
        <label class="inline-label"><input type="radio" name="q2" value="PHP" checked> PHP</label>
        <label class="inline-label"><input type="radio" name="q2" value="Node.js"> Node.js</label>
        <label class="inline-label"><input type="radio" name="q2" value="Python"> Python</label>
    </div>

    <div class="form-group">
        <label>3. З якими БД ви працювали?</label>
        <label class="inline-label"><input type="checkbox" name="q3[]" value="MySQL"> MySQL</label>
        <label class="inline-label"><input type="checkbox" name="q3[]" value="PostgreSQL"> PostgreSQL</label>
        <label class="inline-label"><input type="checkbox" name="q3[]" value="MongoDB"> MongoDB</label>
        <label class="inline-label"><input type="checkbox" name="q3[]" value="SQLite"> SQLite</label>
    </div>

    <div class="form-group">
        <label for="q4">4. Короткий коментар або побажання:</label>
        <textarea id="q4" name="q4" rows="3" placeholder="Напишіть кілька слів..."></textarea>
    </div>

    <button type="submit" class="btn">Надіслати відповідь</button>
</form>

<?php include __DIR__ . '/templatesfooter.php'; ?>