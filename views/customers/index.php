<?php $title = 'Клієнти'; require __DIR__ . '/../partials/header.php'; ?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Клієнти (<?= count($customers) ?>)</h2>
        <a href="?entity=customers&action=create" class="btn btn-primary">＋ Додати</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Ім'я</th><th>Прізвище</th><th>Телефон</th><th>Email</th><th>Дії</th></tr>
        </thead>
        <tbody>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td style="color:var(--muted)">#<?= $c['customer_id'] ?></td>
                <td><?= htmlspecialchars($c['first_name']) ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($c['last_name']) ?></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
                <td style="color:var(--muted)"><?= htmlspecialchars($c['email']) ?></td>
                <td>
                    <div class="actions">
                        <a href="?entity=customers&action=edit&id=<?= $c['customer_id'] ?>" class="btn btn-ghost btn-sm">✏️ Ред.</a>
                        <form method="POST" action="?entity=customers&action=delete" onsubmit="return confirm('Видалити клієнта?')">
                            <input type="hidden" name="customer_id" value="<?= $c['customer_id'] ?>">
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
