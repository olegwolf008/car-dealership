<?php
$isEdit = !empty($customer);
$title  = $isEdit ? 'Редагувати клієнта' : 'Новий клієнт';
require __DIR__ . '/../partials/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $isEdit ? 'Редагувати клієнта' : 'Додати клієнта' ?></h2>
        <a href="?entity=customers" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
    <div style="padding:24px">
        <form method="POST" action="?entity=customers&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="customer_id" value="<?= $customer['customer_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Ім'я</label>
                <input type="text" name="first_name" required
                       value="<?= htmlspecialchars($customer['first_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Прізвище</label>
                <input type="text" name="last_name" required
                       value="<?= htmlspecialchars($customer['last_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone"
                       value="<?= htmlspecialchars($customer['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($customer['email'] ?? '') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Зберегти' : '＋ Додати' ?>
                </button>
                <a href="?entity=customers" class="btn btn-ghost">Скасувати</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
