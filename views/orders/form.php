<?php
$isEdit = !empty($order);
$title  = $isEdit ? 'Редагувати замовлення' : 'Нове замовлення';
require __DIR__ . '/../partials/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2><?= $isEdit ? 'Редагувати замовлення' : 'Нове замовлення' ?></h2>
        <a href="?entity=orders" class="btn btn-ghost btn-sm">← Назад</a>
    </div>
    <div style="padding:24px">
        <form method="POST" action="?entity=orders&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="order_no" value="<?= $order['order_no'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Дата замовлення</label>
                <input type="date" name="order_date" required
                       value="<?= htmlspecialchars($order['order_date'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label>Клієнт</label>
                <select name="customer_id" required>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['customer_id'] ?>"
                            <?= (($order['customer_id'] ?? '') == $c['customer_id']) ? 'selected' : '' ?>>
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
                            <?= (($order['employee_id'] ?? '') == $m['employee_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Автомобіль (VIN)</label>
                <select name="vin_number" required>
                    <?php foreach ($cars as $car): ?>
                        <option value="<?= htmlspecialchars($car['vin_number']) ?>"
                            <?= (($order['vin_number'] ?? '') === $car['vin_number']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($car['model'] . ' (' . $car['year'] . ') — ' . $car['vin_number']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Сума ($)</label>
                <input type="number" name="total_amount" min="0" required
                       value="<?= htmlspecialchars($order['total_amount'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Статус оплати</label>
                <select name="payment_status">
                    <?php foreach (['Оплачено','Кредит','Очікується'] as $s): ?>
                        <option <?= (($order['payment_status'] ?? '') === $s) ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Зберегти' : '＋ Додати' ?>
                </button>
                <a href="?entity=orders" class="btn btn-ghost">Скасувати</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
