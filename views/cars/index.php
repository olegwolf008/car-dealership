<?php $title = 'Автомобілі'; require __DIR__ . '/../partials/header.php'; ?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Всі автомобілі (<?= count($cars) ?>)</h2>
        <a href="?entity=cars&action=create" class="btn btn-primary">＋ Додати</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>VIN</th><th>Рік</th><th>Модель</th><th>Ціна ($)</th><th>Колір</th><th>Дії</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cars as $c): ?>
            <tr>
                <td><code style="font-size:.8rem;color:var(--muted)"><?= htmlspecialchars($c['vin_number']) ?></code></td>
                <td><?= $c['year'] ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($c['model']) ?></td>
                <td><?= number_format($c['price'], 0, '.', ' ') ?></td>
                <td><?= htmlspecialchars($c['color']) ?></td>
                <td>
                    <div class="actions">
                        <a href="?entity=cars&action=edit&id=<?= urlencode($c['vin_number']) ?>" class="btn btn-ghost btn-sm">✏️ Ред.</a>
                        <form method="POST" action="?entity=cars&action=delete" onsubmit="return confirm('Видалити автомобіль?')">
                            <input type="hidden" name="vin_number" value="<?= htmlspecialchars($c['vin_number']) ?>">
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
