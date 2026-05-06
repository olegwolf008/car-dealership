<?php
$isEdit = !empty($car);
$title  = $isEdit ? 'Редагувати авто' : 'Новий автомобіль';
require __DIR__ . '/../partials/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $isEdit ? 'Редагувати авто' : 'Додати автомобіль' ?></h2>
        <a href="?entity=cars" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
    <div style="padding:24px">
        <form method="POST" action="?entity=cars&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="vin_number" value="<?= htmlspecialchars($car['vin_number']) ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>VIN-номер</label>
                <input type="text" name="vin_number" maxlength="17" required
                       value="<?= htmlspecialchars($car['vin_number'] ?? '') ?>"
                       <?= $isEdit ? 'readonly style="opacity:.5"' : '' ?>>
            </div>
            <div class="form-group">
                <label>Рік</label>
                <input type="number" name="year" min="2000" max="2030" required
                       value="<?= htmlspecialchars($car['year'] ?? date('Y')) ?>">
            </div>
            <div class="form-group">
                <label>Модель</label>
                <input type="text" name="model" required
                       value="<?= htmlspecialchars($car['model'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Ціна ($)</label>
                <input type="number" name="price" min="0" required
                       value="<?= htmlspecialchars($car['price'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Колір</label>
                <input type="text" name="color"
                       value="<?= htmlspecialchars($car['color'] ?? '') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Зберегти' : '＋ Додати' ?>
                </button>
                <a href="?entity=cars" class="btn btn-ghost">Скасувати</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
