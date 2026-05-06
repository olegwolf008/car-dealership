<?php
$isEdit = !empty($test_drive);
$title  = $isEdit ? 'Редагувати тест-драйв' : 'Новий тест-драйв';
require __DIR__ . '/../partials/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $isEdit ? 'Редагувати тест-драйв' : 'Новий тест-драйв' ?></h2>
        <a href="?entity=test_drives" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
    <div style="padding:24px">
        <form method="POST" action="?entity=test_drives&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="test_drive_id" value="<?= $test_drive['test_drive_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Дата</label>
                <input type="date" name="date" required
                       value="<?= htmlspecialchars($test_drive['date'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label>Час початку</label>
                <input type="time" name="start_time" required
                       value="<?= htmlspecialchars(substr($test_drive['start_time'] ?? '10:00:00', 0, 5)) ?>">
            </div>
            <div class="form-group">
                <label>Клієнт</label>
                <select name="customer_id" required>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['customer_id'] ?>"
                            <?= (($test_drive['customer_id'] ?? '') == $c['customer_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Менеджер</label>
                <select name="employee_id">
                    <option value="">— без менеджера —</option>
                    <?php foreach ($managers as $m): ?>
                        <option value="<?= $m['employee_id'] ?>"
                            <?= (($test_drive['employee_id'] ?? '') == $m['employee_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Автомобіль</label>
                <select name="vin_number" required>
                    <?php foreach ($cars as $car): ?>
                        <option value="<?= htmlspecialchars($car['vin_number']) ?>"
                            <?= (($test_drive['vin_number'] ?? '') === $car['vin_number']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($car['model'] . ' (' . $car['year'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Статус</label>
                <select name="status">
                    <?php foreach (['Заплановано','Завершено','Скасовано'] as $s): ?>
                        <option <?= (($test_drive['status'] ?? 'Заплановано') === $s) ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Зберегти' : '＋ Додати' ?>
                </button>
                <a href="?entity=test_drives" class="btn btn-ghost">Скасувати</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
