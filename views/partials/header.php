<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'AutoDeal') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0d0d0f;
            --surface:   #16161a;
            --surface2:  #1e1e24;
            --border:    #2a2a35;
            --accent:    #e8ff47;
            --accent2:   #ff6b35;
            --text:      #f0f0f0;
            --muted:     #6b6b80;
            --danger:    #ff4545;
            --success:   #4cff91;
            --radius:    10px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
        }

        .logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }
        .logo span {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.5px;
        }
        .logo span em {
            color: var(--accent);
            font-style: normal;
        }
        .logo small {
            display: block;
            font-size: 0.7rem;
            color: var(--muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        nav { padding: 16px 12px; flex: 1; }

        nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius);
            color: var(--muted);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all .18s;
            margin-bottom: 2px;
        }
        nav a .icon { font-size: 1.1rem; width: 22px; text-align: center; }
        nav a:hover { background: var(--surface2); color: var(--text); }
        nav a.active { background: var(--accent); color: #0d0d0f; font-weight: 700; }
        nav a.active .icon { filter: none; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            font-size: 0.72rem;
            color: var(--muted);
        }

        /* ── MAIN ── */
        .main {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            padding: 20px 36px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
        }
        .topbar h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
        }

        .content { padding: 32px 36px; }

        /* ── ALERT ── */
        .alert {
            padding: 12px 18px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .alert-success { background: rgba(76,255,145,.12); border: 1px solid rgba(76,255,145,.3); color: var(--success); }
        .alert-error   { background: rgba(255,69,69,.12);  border: 1px solid rgba(255,69,69,.3);  color: var(--danger); }

        /* ── TABLE ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
        }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            background: var(--surface2);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--surface2); }
        td { padding: 13px 16px; font-size: 0.88rem; }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.74rem;
            font-weight: 600;
        }
        .badge-paid    { background: rgba(76,255,145,.15); color: var(--success); }
        .badge-credit  { background: rgba(232,255,71,.15); color: var(--accent); }
        .badge-pending { background: rgba(255,107,53,.15); color: var(--accent2); }
        .badge-done    { background: rgba(76,255,145,.15); color: var(--success); }
        .badge-plan    { background: rgba(100,149,237,.15); color: #6495ed; }
        .badge-cancel  { background: rgba(255,69,69,.15); color: var(--danger); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .17s;
        }
        .btn-primary { background: var(--accent); color: #0d0d0f; }
        .btn-primary:hover { background: #d4eb2f; }
        .btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { border-color: var(--text); color: var(--text); }
        .btn-danger { background: rgba(255,69,69,.12); color: var(--danger); border: 1px solid rgba(255,69,69,.3); }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-sm { padding: 5px 11px; font-size: 0.78rem; }

        /* ── FORM ── */
        .form-card { max-width: 620px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--muted); margin-bottom: 6px; letter-spacing: .5px; text-transform: uppercase; }
        input, select, textarea {
            width: 100%;
            padding: 10px 14px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            transition: border-color .17s;
            outline: none;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); }
        select option { background: var(--surface2); }
        .form-actions { display: flex; gap: 10px; margin-top: 24px; }

        /* ── ACTIONS CELL ── */
        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <span>Auto<em>Deal</em></span>
        <small>Система управління</small>
    </div>
    <nav>
        <?php
        $current = $_GET['entity'] ?? 'cars';
        $links = [
            'cars'        => ['🚗', 'Автомобілі'],
            'customers'   => ['👤', 'Клієнти'],
            'managers'    => ['💼', 'Менеджери'],
            'orders'      => ['📋', 'Замовлення'],
            'test_drives' => ['🏁', 'Тест-драйви'],
        ];
        foreach ($links as $key => [$icon, $label]):
            $active = ($current === $key) ? ' active' : '';
        ?>
            <a href="?entity=<?= $key ?>" class="<?= $active ?>">
                <span class="icon"><?= $icon ?></span>
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">AutoDeal CRM &copy; <?= date('Y') ?></div>
</aside>

<div class="main">
<div class="topbar">
    <h1><?= htmlspecialchars($title ?? 'Dashboard') ?></h1>
</div>
<div class="content">
