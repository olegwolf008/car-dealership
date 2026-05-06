<?php $title = 'Замовлення'; require __DIR__ . '/../partials/header.php'; ?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<?php
function paymentBadge(string $status): string {
    return match($status) {
        'Оплачено'   => '<span class="badge badge-paid">Оплачено</span>',
        'Кредит'     => '<span class="badge badge-credit">Кредит</span>',
        'Очікується' => '<span class="badge badge-pending">Очікується</span>',
        default      => htmlspecialchars($status),
    };
}
?>

<div class="card">
    <div class="card-header">
        <h2>Замовлення (<?= count($orders) ?>)</h2>
        <a href="?entity=orders&action=create" class="btn btn-primary">＋ Додати</a>
    </div>
    <table>
        <thead>
            <tr><th>№</th><th>Дата</th><th>Клієнт</th><th>Авто</th><th>Менеджер</th><th>Сума ($)</th><th>Статус</th><th>Дії</th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td style="color:var(--muted)">#<?= $o['order_no'] ?></td>
                <td><?= $o['order_date'] ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($o['customer_name']) ?></td>
                <td><?= htmlspecialchars($o['car_model']) ?></td>
                <td style="color:var(--muted)"><?= htmlspecialchars($o['manager_name'] ?? '—') ?></td>
                <td><?= number_format($o['total_amount'], 0, '.', ' ') ?></td>
                <td><?= paymentBadge($o['payment_status']) ?></td>
                <td>
                    <div class="actions">
                        <a href="?entity=orders&action=edit&id=<?= $o['order_no'] ?>" class="btn btn-ghost btn-sm">✏️ Ред.</a>
                        <form method="POST" action="?entity=orders&action=delete" onsubmit="return confirm('Видалити замовлення?')">
                            <input type="hidden" name="order_no" value="<?= $o['order_no'] ?>">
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
