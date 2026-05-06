<?php $title = 'Тест-драйви'; require __DIR__ . '/../partials/header.php'; ?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<?php
function statusBadge(string $s): string {
    return match($s) {
        'Завершено'   => '<span class="badge badge-done">Завершено</span>',
        'Заплановано' => '<span class="badge badge-plan">Заплановано</span>',
        'Скасовано'   => '<span class="badge badge-cancel">Скасовано</span>',
        default       => htmlspecialchars($s),
    };
}
?>

<div class="card">
    <div class="card-header">
        <h2>Тест-драйви (<?= count($test_drives) ?>)</h2>
        <a href="?entity=test_drives&action=create" class="btn btn-primary">＋ Додати</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Дата</th><th>Час</th><th>Клієнт</th><th>Авто</th><th>Менеджер</th><th>Статус</th><th>Дії</th></tr>
        </thead>
        <tbody>
        <?php foreach ($test_drives as $td): ?>
            <tr>
                <td style="color:var(--muted)">#<?= $td['test_drive_id'] ?></td>
                <td><?= $td['date'] ?></td>
                <td><?= substr($td['start_time'], 0, 5) ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($td['customer_name']) ?></td>
                <td><?= htmlspecialchars($td['car_model']) ?></td>
                <td style="color:var(--muted)"><?= htmlspecialchars($td['manager_name'] ?? '—') ?></td>
                <td><?= statusBadge($td['status']) ?></td>
                <td>
                    <div class="actions">
                        <a href="?entity=test_drives&action=edit&id=<?= $td['test_drive_id'] ?>" class="btn btn-ghost btn-sm">✏️ Ред.</a>
                        <form method="POST" action="?entity=test_drives&action=delete" onsubmit="return confirm('Видалити тест-драйв?')">
                            <input type="hidden" name="test_drive_id" value="<?= $td['test_drive_id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
