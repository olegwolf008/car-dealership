<?php
declare(strict_types=1);

// ── Autoload ──────────────────────────────────────────────────────────────────
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/DAO/CarDAO.php';
require_once __DIR__ . '/../src/DAO/CustomerDAO.php';
require_once __DIR__ . '/../src/DAO/ManagerDAO.php';
require_once __DIR__ . '/../src/DAO/OrderDAO.php';
require_once __DIR__ . '/../src/DAO/TestDriveDAO.php';

// ── Session flash ─────────────────────────────────────────────────────────────
session_start();

function flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): array {
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $url): never {
    header("Location: $url");
    exit;
}

function h(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function showDbError(Throwable $e): never {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="uk"><head><meta charset="UTF-8">
    <title>Помилка підключення</title>
    <style>
        body{font-family:monospace;background:#0d0d0f;color:#f0f0f0;display:flex;
             align-items:center;justify-content:center;min-height:100vh;margin:0}
        .box{background:#16161a;border:1px solid #2a2a35;border-radius:10px;
             padding:40px;max-width:680px;width:90%}
        h1{color:#ff4545;font-size:1.2rem;margin-bottom:16px}
        p{color:#6b6b80;font-size:.85rem;line-height:1.6;margin-bottom:12px}
        code{background:#1e1e24;padding:12px 16px;border-radius:8px;display:block;
             color:#e8ff47;font-size:.82rem;white-space:pre-wrap;word-break:break-all}
        .hint{margin-top:20px;padding:14px;background:rgba(232,255,71,.07);
              border:1px solid rgba(232,255,71,.2);border-radius:8px;font-size:.82rem}
        .hint b{color:#e8ff47}
    </style></head><body><div class="box">
    <h1>&#9888;&#65039; Помилка підключення до бази даних</h1>
    <p>Повідомлення:</p>
    <code>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</code>
    <div class="hint">
        <b>Що перевірити:</b><br><br>
        1. MySQL/MariaDB запущений у XAMPP Control Panel<br>
        2. У src/Database.php правильні $host, $dbname, $user, $pass<br>
        3. База даних <b>cars</b> існує і імпортований SQL-дамп<br>
        4. Порт MySQL: за замовчуванням 3306
    </div>
    </div></body></html>';
    exit;
}

// ── Routing ───────────────────────────────────────────────────────────────────
$entity = $_GET['entity'] ?? 'cars';
$action = $_GET['action'] ?? 'index';
$id     = $_GET['id']     ?? null;

$flash = getFlash();

try {
    match ($entity) {
        'cars'        => handleCars($action, $id, $flash),
        'customers'   => handleCustomers($action, $id, $flash),
        'managers'    => handleManagers($action, $id, $flash),
        'orders'      => handleOrders($action, $id, $flash),
        'test_drives' => handleTestDrives($action, $id, $flash),
        default       => redirect('?entity=cars'),
    };
} catch (PDOException $e) {
    // Показуємо помилку прямо на сторінці — без редиректу, щоб уникнути петлі
    showDbError($e);
} catch (Throwable $e) {
    showDbError($e);
}

// ══════════════════════════════════════════════════════════════════════════════
// CARS
// ══════════════════════════════════════════════════════════════════════════════
function handleCars(string $action, ?string $id, array $flash): void {
    $dao = new CarDAO();

    match ($action) {

        'index' => (function() use ($dao, $flash) {
            $cars = $dao->findAll();
            require __DIR__ . '/../views/cars/index.php';
        })(),

        'create' => (function() use ($flash) {
            $car = [];
            require __DIR__ . '/../views/cars/form.php';
        })(),

        'store' => (function() use ($dao) {
            $dao->create($_POST);
            flash('success', 'Автомобіль додано!');
            redirect('?entity=cars');
        })(),

        'edit' => (function() use ($dao, $id, $flash) {
            $car = $dao->findByVin($id);
            if (!$car) { flash('error', 'Не знайдено'); redirect('?entity=cars'); }
            require __DIR__ . '/../views/cars/form.php';
        })(),

        'update' => (function() use ($dao) {
            $dao->update($_POST['vin_number'], $_POST);
            flash('success', 'Збережено!');
            redirect('?entity=cars');
        })(),

        'delete' => (function() use ($dao) {
            $dao->delete($_POST['vin_number']);
            flash('success', 'Видалено!');
            redirect('?entity=cars');
        })(),

        default => redirect('?entity=cars'),
    };
}

// ══════════════════════════════════════════════════════════════════════════════
// CUSTOMERS
// ══════════════════════════════════════════════════════════════════════════════
function handleCustomers(string $action, ?string $id, array $flash): void {
    $dao = new CustomerDAO();

    match ($action) {

        'index' => (function() use ($dao, $flash) {
            $customers = $dao->findAll();
            require __DIR__ . '/../views/customers/index.php';
        })(),

        'create' => (function() use ($flash) {
            $customer = [];
            require __DIR__ . '/../views/customers/form.php';
        })(),

        'store' => (function() use ($dao) {
            $dao->create($_POST);
            flash('success', 'Клієнта додано!');
            redirect('?entity=customers');
        })(),

        'edit' => (function() use ($dao, $id, $flash) {
            $customer = $dao->findById((int)$id);
            if (!$customer) { flash('error', 'Не знайдено'); redirect('?entity=customers'); }
            require __DIR__ . '/../views/customers/form.php';
        })(),

        'update' => (function() use ($dao) {
            $dao->update((int)$_POST['customer_id'], $_POST);
            flash('success', 'Збережено!');
            redirect('?entity=customers');
        })(),

        'delete' => (function() use ($dao) {
            $dao->delete((int)$_POST['customer_id']);
            flash('success', 'Видалено!');
            redirect('?entity=customers');
        })(),

        default => redirect('?entity=customers'),
    };
}

// ══════════════════════════════════════════════════════════════════════════════
// MANAGERS
// ══════════════════════════════════════════════════════════════════════════════
function handleManagers(string $action, ?string $id, array $flash): void {
    $dao = new ManagerDAO();

    match ($action) {

        'index' => (function() use ($dao, $flash) {
            $managers = $dao->findAll();
            require __DIR__ . '/../views/managers/index.php';
        })(),

        'create' => (function() use ($flash) {
            $manager = [];
            require __DIR__ . '/../views/managers/form.php';
        })(),

        'store' => (function() use ($dao) {
            $dao->create($_POST);
            flash('success', 'Менеджера додано!');
            redirect('?entity=managers');
        })(),

        'edit' => (function() use ($dao, $id, $flash) {
            $manager = $dao->findById((int)$id);
            if (!$manager) { flash('error', 'Не знайдено'); redirect('?entity=managers'); }
            require __DIR__ . '/../views/managers/form.php';
        })(),

        'update' => (function() use ($dao) {
            $dao->update((int)$_POST['employee_id'], $_POST);
            flash('success', 'Збережено!');
            redirect('?entity=managers');
        })(),

        'delete' => (function() use ($dao) {
            $dao->delete((int)$_POST['employee_id']);
            flash('success', 'Видалено!');
            redirect('?entity=managers');
        })(),

        default => redirect('?entity=managers'),
    };
}

// ══════════════════════════════════════════════════════════════════════════════
// ORDERS
// ══════════════════════════════════════════════════════════════════════════════
function handleOrders(string $action, ?string $id, array $flash): void {
    $dao         = new OrderDAO();
    $customerDao = new CustomerDAO();
    $managerDao  = new ManagerDAO();
    $carDao      = new CarDAO();

    match ($action) {

        'index' => (function() use ($dao, $flash) {
            $orders = $dao->findAll();
            require __DIR__ . '/../views/orders/index.php';
        })(),

        'create' => (function() use ($customerDao, $managerDao, $carDao, $flash) {
            $order    = [];
            $customers = $customerDao->findAll();
            $managers  = $managerDao->findAll();
            $cars      = $carDao->findAll();
            require __DIR__ . '/../views/orders/form.php';
        })(),

        'store' => (function() use ($dao) {
            $dao->create($_POST);
            flash('success', 'Замовлення додано!');
            redirect('?entity=orders');
        })(),

        'edit' => (function() use ($dao, $customerDao, $managerDao, $carDao, $id, $flash) {
            $order = $dao->findById((int)$id);
            if (!$order) { flash('error', 'Не знайдено'); redirect('?entity=orders'); }
            $customers = $customerDao->findAll();
            $managers  = $managerDao->findAll();
            $cars      = $carDao->findAll();
            require __DIR__ . '/../views/orders/form.php';
        })(),

        'update' => (function() use ($dao) {
            $dao->update((int)$_POST['order_no'], $_POST);
            flash('success', 'Збережено!');
            redirect('?entity=orders');
        })(),

        'delete' => (function() use ($dao) {
            $dao->delete((int)$_POST['order_no']);
            flash('success', 'Видалено!');
            redirect('?entity=orders');
        })(),

        default => redirect('?entity=orders'),
    };
}

// ══════════════════════════════════════════════════════════════════════════════
// TEST DRIVES
// ══════════════════════════════════════════════════════════════════════════════
function handleTestDrives(string $action, ?string $id, array $flash): void {
    $dao         = new TestDriveDAO();
    $customerDao = new CustomerDAO();
    $managerDao  = new ManagerDAO();
    $carDao      = new CarDAO();

    match ($action) {

        'index' => (function() use ($dao, $flash) {
            $test_drives = $dao->findAll();
            require __DIR__ . '/../views/test_drives/index.php';
        })(),

        'create' => (function() use ($customerDao, $managerDao, $carDao, $flash) {
            $test_drive = [];
            $customers  = $customerDao->findAll();
            $managers   = $managerDao->findAll();
            $cars       = $carDao->findAll();
            require __DIR__ . '/../views/test_drives/form.php';
        })(),

        'store' => (function() use ($dao) {
            $dao->create($_POST);
            flash('success', 'Тест-драйв заплановано!');
            redirect('?entity=test_drives');
        })(),

        'edit' => (function() use ($dao, $customerDao, $managerDao, $carDao, $id, $flash) {
            $test_drive = $dao->findById((int)$id);
            if (!$test_drive) { flash('error', 'Не знайдено'); redirect('?entity=test_drives'); }
            $customers = $customerDao->findAll();
            $managers  = $managerDao->findAll();
            $cars      = $carDao->findAll();
            require __DIR__ . '/../views/test_drives/form.php';
        })(),

        'update' => (function() use ($dao) {
            $dao->update((int)$_POST['test_drive_id'], $_POST);
            flash('success', 'Збережено!');
            redirect('?entity=test_drives');
        })(),

        'delete' => (function() use ($dao) {
            $dao->delete((int)$_POST['test_drive_id']);
            flash('success', 'Видалено!');
            redirect('?entity=test_drives');
        })(),

        default => redirect('?entity=test_drives'),
    };
}
