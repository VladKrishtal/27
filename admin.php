<?php
require_once __DIR__ . '/functions.php';

// Експорт у CSV має відбутися до виводу будь-якого HTML
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    exportSurveyToCsv();
}

$deletedMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_file'])) {
    if (deleteSurveyResponse((string)$_POST['delete_file'])) {
        $deletedMessage = 'Відповідь успішно видалено.';
    }
}

$pageTitle = 'Усі відповіді на анкету';
$responses = getAllSurveyResponses();

include __DIR__ . '/templatesheader.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <h2>Усі відповіді користувачів</h2>
    <a href="admin.php?action=export" class="btn btn-success">Експортувати в CSV</a>
</div>

<?php if ($deletedMessage): ?>
    <div class="alert-success"><?= htmlspecialchars($deletedMessage) ?></div>
<?php endif; ?>

<?php if (empty($responses)): ?>
    <p>Поки що немає збережених відповідей у папці <code>survey/</code>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Дата і час</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>1. Напрямок</th>
                <th>2. Бекенд</th>
                <th>3. БД</th>
                <th>4. Коментар</th>
                <th>Файл</th>
                <th>Дія</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($responses as $row): ?>
                <?php $ans = $row['answers'] ?? []; ?>
                <tr>
                    <td><?= htmlspecialchars($row['submitted_at'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ans['q1'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ans['q2'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ans['q3'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ans['q4'] ?? '') ?></td>
                    <td><code><?= htmlspecialchars($row['filename'] ?? '') ?></code></td>
                    <td>
                        <form method="POST" action="" onsubmit="return confirm('Видалити цей запис?');">
                            <input type="hidden" name="delete_file" value="<?= htmlspecialchars($row['filename'] ?? '') ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px;">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/templatesfooter.php'; ?>