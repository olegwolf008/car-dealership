<?php
$isEdit = !empty($manager);
$title  = $isEdit ? 'Редагувати менеджера' : 'Новий менеджер';
require __DIR__ . '/../partials/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $isEdit ? 'Редагувати менеджера' : 'Додати менеджера' ?></h2>
        <a href="?entity=managers" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
    <div style="padding:24px">
        <form method="POST" action="?entity=managers&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="employee_id" value="<?= $manager['employee_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>ПІБ</label>
                <input type="text" name="full_name" required
                       value="<?= htmlspecialchars($manager['full_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Посада</label>
                <select name="position">
                    <?php
                    $positions = ['Старший менеджер','Менеджер з продажу','Консультант','Молодший консультант','Експерт з кредитування','Менеджер VIP-клієнтів','Адміністратор залу'];
                    foreach ($positions as $p):
                        $sel = (($manager['position'] ?? '') === $p) ? ' selected' : '';
                    ?>
                        <option<?= $sel ?>><?= htmlspecialchars($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone"
                       value="<?= htmlspecialchars($manager['phone'] ?? '') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Зберегти' : '＋ Додати' ?>
                </button>
                <a href="?entity=managers" class="btn btn-ghost">Скасувати</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
