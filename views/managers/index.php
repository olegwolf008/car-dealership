<?php $title = 'Менеджери'; require __DIR__ . '/../partials/header.php'; ?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Менеджери (<?= count($managers) ?>)</h2>
        <a href="?entity=managers&action=create" class="btn btn-primary">＋ Додати</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>ПІБ</th><th>Посада</th><th>Телефон</th><th>Дії</th></tr>
        </thead>
        <tbody>
        <?php foreach ($managers as $m): ?>
            <tr>
                <td style="color:var(--muted)">#<?= $m['employee_id'] ?></td>
                <td style="font-weight:600"><?= htmlspecialchars($m['full_name']) ?></td>
                <td><span class="badge badge-plan"><?= htmlspecialchars($m['position']) ?></span></td>
                <td><?= htmlspecialchars($m['phone']) ?></td>
                <td>
                    <div class="actions">
                        <a href="?entity=managers&action=edit&id=<?= $m['employee_id'] ?>" class="btn btn-ghost btn-sm">✏️ Ред.</a>
                        <form method="POST" action="?entity=managers&action=delete" onsubmit="return confirm('Видалити менеджера?')">
                            <input type="hidden" name="employee_id" value="<?= $m['employee_id'] ?>">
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
