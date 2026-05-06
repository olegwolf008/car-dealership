# 🚗 AutoDeal CRM

Веб-застосунок для управління автосалоном: автомобілі, клієнти, менеджери, замовлення та тест-драйви. Реалізований на чистому PHP 8 з PDO та prepared statements — без фреймворків і ORM.

Навчальний проєкт з повним CRUD для всіх сутностей бази даних `cars`.

---

## 📁 Структура проєкту

```
car-dealership/
├── public/
│   ├── index.php          # Єдина точка входу — Front Controller + Router
│   └── .htaccess          # Перенаправлення запитів на index.php
│
├── src/
│   ├── Database.php       # PDO Singleton — одне з'єднання на весь запит
│   └── DAO/
│       ├── CarDAO.php         # CRUD для таблиці car
│       ├── CustomerDAO.php    # CRUD для таблиці customers
│       ├── ManagerDAO.php     # CRUD для таблиці managers
│       ├── OrderDAO.php       # CRUD для таблиці orders
│       └── TestDriveDAO.php   # CRUD для таблиці test_drive
│
└── views/
    ├── partials/
    │   ├── header.php     # Sidebar, навігація, CSS
    │   └── footer.php     # Закриваючі теги
    ├── cars/
    │   ├── index.php      # Список автомобілів
    │   └── form.php       # Форма створення / редагування
    ├── customers/
    │   ├── index.php
    │   └── form.php
    ├── managers/
    │   ├── index.php
    │   └── form.php
    ├── orders/
    │   ├── index.php
    │   └── form.php
    └── test_drives/
        ├── index.php
        └── form.php
```

**Патерн:** MVC без фреймворку.  
**Маршрутизація:** `?entity=cars&action=index` — два GET-параметри, обробка через `match()`.

---

## ⚙️ Інструкція запуску

### Вимоги

- XAMPP / WAMP / Laragon (PHP ≥ 8.1, Apache, MySQL/MariaDB)
- Увімкнений модуль `mod_rewrite` в Apache
- PDO з драйвером `pdo_mysql`

### Крок 1 — Клонуй репозиторій

```bash
git clone https://github.com/YOUR_USERNAME/car-dealership.git
```

Помісти папку `car-dealership/` у директорію веб-сервера:

```
# XAMPP (Windows)
C:\xampp\htdocs\car-dealership\

# XAMPP (macOS)
/Applications/XAMPP/htdocs/car-dealership/
```

### Крок 2 — Створи базу даних

Відкрий **phpMyAdmin** (`http://localhost/phpmyadmin`) або MySQL-клієнт і виконай:

```sql
CREATE DATABASE cars CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

Після цього імпортуй файл `cars.sql` (є у репозиторії):

```bash
mysql -u root -p cars < cars.sql
```

Або через phpMyAdmin: обери базу `cars` → вкладка **Імпорт** → вибери `cars.sql`.

### Крок 3 — Налаштуй підключення

Відкрий `src/Database.php` і встанови свої параметри:

```php
$host   = '127.0.0.1'; // або 'localhost'
$port   = '3306';
$dbname = 'cars';
$user   = 'root';
$pass   = '';           // у XAMPP зазвичай порожній
```

### Крок 4 — Запусти

Переконайся що Apache і MySQL запущені в XAMPP Control Panel, потім відкрий:

```
http://localhost/car-dealership/public/
```

---

## 🧪 Як тестувати CRUD

Для кожного розділу перевір чотири операції:

### Автомобілі (`?entity=cars`)

| Дія | Як перевірити |
|-----|---------------|
| **Read** | Відкрити розділ — має з'явитись список із 11 авто |
| **Create** | Натиснути «＋ Додати» → заповнити форму → Submit → авто з'явилось у списку |
| **Update** | Натиснути «✏️ Ред.» → змінити ціну або колір → «Зберегти» → зміни відображаються |
| **Delete** | Натиснути 🗑 → підтвердити → запис зник |

### Клієнти (`?entity=customers`)

Аналогічно. Додай клієнта з ім'ям, прізвищем, телефоном та email. Перевір що відредагований email зберігається коректно.

### Менеджери (`?entity=managers`)

При створенні обери посаду зі списку. Перевір що посада відображається як кольоровий бейдж у таблиці.

### Замовлення (`?entity=orders`)

Форма містить три залежних `<select>` — клієнт, менеджер, автомобіль. Перевір:
- Список клієнтів підтягується з таблиці `customers`
- Список авто підтягується з таблиці `car`
- Після створення у таблиці відображаються імена, а не ID

### Тест-драйви (`?entity=test_drives`)

Створи тест-драйв зі статусом «Заплановано», потім відредагуй статус на «Завершено» — перевір що бейдж змінився.

---

## 📋 Сутності та дії CRUD

### 1. `car` — Автомобілі

| Поле | Тип | Опис |
|------|-----|------|
| `vin_number` | VARCHAR(17) | Первинний ключ |
| `year` | INT | Рік випуску |
| `model` | VARCHAR(100) | Назва моделі |
| `price` | DECIMAL(10,0) | Ціна в доларах |
| `color` | VARCHAR(45) | Колір |

**CRUD:** `CarDAO::findAll()` · `findByVin()` · `create()` · `update()` · `delete()`

---

### 2. `customers` — Клієнти

| Поле | Тип | Опис |
|------|-----|------|
| `customer_id` | INT AUTO_INCREMENT | Первинний ключ |
| `first_name` | VARCHAR(50) | Ім'я |
| `last_name` | VARCHAR(50) | Прізвище |
| `phone` | VARCHAR(20) | Телефон |
| `email` | VARCHAR(100) | Email |

**CRUD:** `CustomerDAO::findAll()` · `findById()` · `create()` · `update()` · `delete()`

---

### 3. `managers` — Менеджери

| Поле | Тип | Опис |
|------|-----|------|
| `employee_id` | INT AUTO_INCREMENT | Первинний ключ |
| `full_name` | VARCHAR(100) | Повне ім'я |
| `position` | VARCHAR(50) | Посада |
| `phone` | VARCHAR(20) | Телефон |

**CRUD:** `ManagerDAO::findAll()` · `findById()` · `create()` · `update()` · `delete()`

---

### 4. `orders` — Замовлення

| Поле | Тип | Опис |
|------|-----|------|
| `order_no` | INT | Первинний ключ |
| `order_date` | DATE | Дата замовлення |
| `total_amount` | DECIMAL(10,0) | Сума в доларах |
| `payment_status` | VARCHAR(45) | Оплачено / Кредит / Очікується |
| `customer_id` | INT (FK) | → `customers` |
| `employee_id` | INT (FK) | → `managers` |
| `vin_number` | VARCHAR(17) (FK) | → `car` |

**CRUD:** `OrderDAO::findAll()` · `findById()` · `create()` · `update()` · `delete()`  
`findAll()` використовує JOIN для відображення імен замість ID.

---

### 5. `test_drive` — Тест-драйви

| Поле | Тип | Опис |
|------|-----|------|
| `test_drive_id` | INT | Первинний ключ |
| `date` | DATE | Дата |
| `start_time` | TIME | Час початку |
| `status` | VARCHAR(45) | Заплановано / Завершено / Скасовано |
| `customer_id` | INT (FK) | → `customers` |
| `employee_id` | INT (FK) | → `managers` |
| `vin_number` | VARCHAR(17) (FK) | → `car` |

**CRUD:** `TestDriveDAO::findAll()` · `findById()` · `create()` · `update()` · `delete()`

---

## 🔒 Технічні рішення

| Рішення | Деталі |
|---------|--------|
| **PDO Prepared Statements** | Всі запити через `?`-плейсхолдери, SQL-ін'єкції виключені |
| **PRG-патерн** | POST → redirect() → GET, F5 не дублює записи |
| **Flash-повідомлення** | Через `$_SESSION`, видаляються після першого показу |
| **XSS-захист** | Весь вивід через `htmlspecialchars()` |
| **PDO Singleton** | Одне з'єднання з БД на весь HTTP-запит |
| **Діагностика** | При помилці БД — читабельна сторінка замість redirect-петлі |

---

## 🏷️ Версії

| Тег | Опис |
|-----|------|
| `v1.0.0` | Початковий реліз: повний CRUD для 5 сутностей |

---

## 🛠️ Стек

- **PHP 8.1+** — мова
- **PDO + MySQLi** — доступ до БД
- **MariaDB 10.4** — СУБД
- **Apache + mod_rewrite** — веб-сервер
- **HTML/CSS (vanilla)** — інтерфейс без фреймворків
- **Google Fonts** — Syne, DM Sans
