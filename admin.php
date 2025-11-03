<?php
session_start();

// ПРОВЕРКА АДМИНИСТРАТОРА - если не авторизован, перенаправляем на вход
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Подключение к БД
$host = 'MySQL-5.7';
$dbname = 'yp';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// Обработка изменения статуса заявки
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $app_id = $_POST['application_id'];
    $new_status = $_POST['status'];
    $admin_message = htmlspecialchars(trim($_POST['admin_message'] ?? ''));
    
    try {
        $stmt = $pdo->prepare("UPDATE requests SET status = ?, admin_message = ? WHERE id = ?");
        $stmt->execute([$new_status, $admin_message, $app_id]);
        $success = "Статус заявки успешно обновлен!";
    } catch (PDOException $e) {
        $error = "Ошибка при обновлении статуса: " . $e->getMessage();
    }
}

// Получение всех заявок с информацией о пользователях
$stmt = $pdo->query("
    SELECT r.*, u.fullname, u.email, u.phone 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.date DESC
");
$applications = $stmt->fetchAll();

// Фильтрация по статусу
$filter_status = $_GET['status'] ?? 'all';
if ($filter_status != 'all') {
    $stmt = $pdo->prepare("
        SELECT r.*, u.fullname, u.email, u.phone 
        FROM requests r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.status = ?
        ORDER BY r.date DESC
    ");
    $stmt->execute([$filter_status]);
    $applications = $stmt->fetchAll();
}

// Поиск
$search = $_GET['search'] ?? '';
if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT r.*, u.fullname, u.email, u.phone 
        FROM requests r 
        JOIN users u ON r.user_id = u.id 
        WHERE u.fullname LIKE ? OR u.email LIKE ? OR r.course LIKE ?
        ORDER BY r.date DESC
    ");
    $search_term = "%$search%";
    $stmt->execute([$search_term, $search_term, $search_term]);
    $applications = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - Корочки.есть</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            position: relative;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #764ba2;
            text-decoration: none;
            z-index: 1001;
        }

        .logo span {
            color: #667eea;
        }

        /* Боковое меню для десктопа */
        .sidebar {
            width: 250px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin: 100px 1rem 2rem 0;
            height: fit-content;
            position: sticky;
            top: 100px;
            animation: slideInLeft 0.6s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #667eea;
        }

        .sidebar-nav {
            list-style: none;
        }

        .sidebar-nav li {
            margin-bottom: 0.5rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1rem;
            text-decoration: none;
            color: #333;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            transform: translateX(5px);
        }

        .sidebar-nav i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Desktop Navigation */
        .desktop-nav {
            display: flex;
        }

        .desktop-nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .desktop-nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .desktop-nav a:hover {
            color: #667eea;
        }

        /* Mobile Navigation */
        .mobile-nav-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0.5rem;
            z-index: 1003;
            color: #333;
            transition: transform 0.3s ease;
        }

        .mobile-nav-toggle:hover {
            transform: rotate(90deg);
        }

        /* Улучшенная анимация мобильного меню */
        .mobile-nav {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1002;
            padding: 60px 1.5rem 1.5rem;
        }

        .mobile-nav.active {
            right: 0;
        }

        .mobile-nav ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        /* Анимация появления пунктов меню с задержкой */
        .mobile-nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.8rem;
            display: block;
            border-radius: 8px;
            transition: all 0.3s;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.3s ease;
        }

        .mobile-nav.active a {
            opacity: 1;
            transform: translateX(0);
        }

        /* Задержки для последовательного появления */
        .mobile-nav.active a:nth-child(1) { transition-delay: 0.1s; }
        .mobile-nav.active a:nth-child(2) { transition-delay: 0.2s; }
        .mobile-nav.active a:nth-child(3) { transition-delay: 0.3s; }
        .mobile-nav.active a:nth-child(4) { transition-delay: 0.4s; }

        .mobile-nav a:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .nav-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1001;
        }

        .nav-overlay.active {
            display: block;
        }

        .auth-buttons {
            display: flex;
            gap: 0.8rem;
            align-items: center;
        }

        .mobile-auth {
            display: none;
            flex-direction: column;
            gap: 0.8rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }

        .btn {
            padding: 0.4rem 1.2rem;
            border: none;
            border-radius: 20px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn-outline {
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-small {
            padding: 0.3rem 1rem;
            font-size: 0.9rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-top: 80px;
        }

        /* Admin Panel */
        .admin-panel {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .panel-header {
            background: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .panel-title {
            font-size: 1.7rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.2rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Filters */
        .filters {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            font-weight: 500;
            color: #333;
            font-size: 0.9rem;
        }

        .filter-select, .filter-input {
            padding: 0.6rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            min-width: 180px;
            transition: border-color 0.3s ease;
        }

        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: #667eea;
        }

        /* Applications Table */
        .applications-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 0.9rem;
        }

        .applications-table th,
        .applications-table td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .applications-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            position: sticky;
            top: 0;
        }

        /* Анимация загрузки для таблиц */
        .applications-table tr {
            animation: slideInRight 0.5s ease-out forwards;
            opacity: 0;
        }

        .applications-table tr:nth-child(even) {
            animation-delay: 0.1s;
        }

        .applications-table tr:nth-child(odd) {
            animation-delay: 0.2s;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .applications-table tr:hover {
            background: #f8f9fa;
            transform: translateX(5px);
            transition: all 0.3s ease;
        }

        .status-badge {
            padding: 0.3rem 0.6rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .status-new { background: #ffeaa7; color: #e17055; }
        .status-in_progress { background: #81ecec; color: #00cec9; }
        .status-completed { background: #55efc4; color: #00b894; }

        .status-badge:hover {
            transform: scale(1.05);
        }

        .action-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .action-select {
            padding: 0.4rem;
            border: 2px solid #e9ecef;
            border-radius: 5px;
            font-size: 0.8rem;
            transition: border-color 0.3s ease;
        }

        .action-select:focus {
            border-color: #667eea;
            outline: none;
        }

        .message-input {
            padding: 0.4rem;
            border: 2px solid #e9ecef;
            border-radius: 5px;
            font-size: 0.8rem;
            min-width: 150px;
            transition: border-color 0.3s ease;
        }

        .message-input:focus {
            border-color: #667eea;
            outline: none;
        }

        /* Messages */
        .success-message {
            background: #2ed573;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
            animation: fadeInDown 0.5s ease-out;
        }

        .error-message {
            background: #ff4757;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
            animation: fadeInDown 0.5s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Quick Actions */
        .quick-actions {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 2rem;
            animation: slideInUp 0.6s ease-out 0.2s both;
        }

        .quick-actions-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* Адаптивность для мобильных устройств */
        @media (max-width: 1024px) {
            .sidebar {
                display: none;
            }
            
            .container {
                flex-direction: column;
            }
            
            .main-content {
                margin-top: 70px;
            }
        }

        @media (max-width: 768px) {
            .desktop-nav {
                display: none;
            }

            .mobile-nav-toggle {
                display: block;
            }

            .auth-buttons {
                display: none;
            }

            .mobile-auth {
                display: flex;
            }

            .admin-panel {
                margin: 70px 0 1rem;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-select, .filter-input {
                min-width: auto;
            }

            .applications-table {
                font-size: 0.8rem;
            }

            .applications-table th,
            .applications-table td {
                padding: 0.5rem;
            }

            .action-form {
                flex-direction: column;
                align-items: stretch;
            }

            .logo {
                font-size: 1.3rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="home.php" class="logo">Корочки<span>.есть</span> | Админ</a>
                
                <div class="header-right">
                    <!-- Desktop Navigation -->
                    <nav class="desktop-nav">
                        <ul>
                            <li><a href="home.php">На сайт</a></li>
                            <li><a href="admin.php" class="active">Панель управления</a></li>
                            <li><a href="update_slides.php">Управление слайдами</a></li>
                        </ul>
                    </nav>

                    <!-- Desktop Auth Buttons -->
                    <div class="auth-buttons">
                        <span style="margin-right: 0.8rem; font-size: 0.9rem;">👋 Администратор</span>
                        <a href="home.php" class="btn btn-outline">На сайт</a>
                        <a href="logout.php" class="btn btn-outline">Выйти</a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-nav-toggle" aria-label="Открыть меню">
                        ☰
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="mobile-nav">
            <ul>
                <li><a href="home.php" class="nav-link">🌐 На сайт</a></li>
                <li><a href="admin.php" class="nav-link">⚙️ Панель управления</a></li>
                <li><a href="update_slides.php" class="nav-link">🖼️ Управление слайдами</a></li>
                <li><a href="check_slides.php" class="nav-link">👁️ Просмотр слайдов</a></li>
            </ul>

            <!-- Mobile Auth Buttons -->
            <div class="mobile-auth">
                <div style="text-align: center; margin-bottom: 1rem;">
                    <strong>👋 Администратор</strong>
                </div>
                <a href="home.php" class="btn btn-outline">На сайт</a>
                <a href="logout.php" class="btn btn-outline">Выйти</a>
            </div>
        </div>

        <!-- Overlay -->
        <div class="nav-overlay"></div>
    </header>

    <div class="container">
        <!-- Боковое меню -->
        <aside class="sidebar">
            <h2 class="sidebar-title">Панель управления</h2>
            <nav>
                <ul class="sidebar-nav">
                    <li><a href="admin.php" class="active">📊 Обзор заявок</a></li>
                    <li><a href="update_slides.php">🖼️ Управление слайдами</a></li>
                    <li><a href="check_slides.php">👁️ Просмотр слайдов</a></li>
                    <li><a href="home.php">🌐 Перейти на сайт</a></li>
                    <li><a href="logout.php">🚪 Выйти из системы</a></li>
                </ul>
            </nav>

            <!-- Быстрые действия -->
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e9ecef;">
                <h3 style="font-size: 1rem; margin-bottom: 1rem; color: #666;">Быстрые действия</h3>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="admin.php?status=Новая" class="btn btn-outline btn-small" style="text-align: center;">Новые заявки</a>
                    <a href="admin.php?status=Идет обучение" class="btn btn-outline btn-small" style="text-align: center;">В процессе</a>
                    <a href="update_slides.php" class="btn btn-primary btn-small" style="text-align: center;">Обновить слайды</a>
                </div>
            </div>
        </aside>

        <!-- Основной контент -->
        <main class="main-content">
            <!-- Быстрые действия -->
            <div class="quick-actions">
                <h3 class="quick-actions-title">⚡ Быстрые действия</h3>
                <div class="action-buttons">
                    <a href="admin.php?status=Новая" class="btn btn-outline">📋 Новые заявки (<?php echo $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Новая'")->fetchColumn(); ?>)</a>
                    <a href="admin.php?status=Идет обучение" class="btn btn-outline">🎓 В процессе (<?php echo $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Идет обучение'")->fetchColumn(); ?>)</a>
                    <a href="update_slides.php" class="btn btn-primary">🖼️ Обновить слайды</a>
                    <a href="check_slides.php" class="btn btn-outline">👁️ Просмотреть слайды</a>
                </div>
            </div>

            <!-- Admin Panel -->
            <div class="admin-panel">
                <div class="panel-header">
                    <h1 class="panel-title">📊 Панель управления заявками</h1>
                    
                    <?php if (isset($success)): ?>
                        <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <!-- Statistics -->
                    <?php
                    $total_apps = $pdo->query("SELECT COUNT(*) FROM requests")->fetchColumn();
                    $new_apps = $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Новая'")->fetchColumn();
                    $in_progress_apps = $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Идет обучение'")->fetchColumn();
                    $completed_apps = $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 'Обучение завершено'")->fetchColumn();
                    ?>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $total_apps; ?></div>
                            <div class="stat-label">Всего заявок</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $new_apps; ?></div>
                            <div class="stat-label">Новые заявки</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $in_progress_apps; ?></div>
                            <div class="stat-label">Идет обучение</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $completed_apps; ?></div>
                            <div class="stat-label">Завершено</div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="filters">
                        <div class="filter-group">
                            <label class="filter-label">Фильтр по статусу:</label>
                            <select class="filter-select" onchange="window.location.href='?status='+this.value">
                                <option value="all" <?php echo $filter_status == 'all' ? 'selected' : ''; ?>>Все заявки</option>
                                <option value="Новая" <?php echo $filter_status == 'Новая' ? 'selected' : ''; ?>>Новые</option>
                                <option value="Идет обучение" <?php echo $filter_status == 'Идет обучение' ? 'selected' : ''; ?>>Идет обучение</option>
                                <option value="Обучение завершено" <?php echo $filter_status == 'Обучение завершено' ? 'selected' : ''; ?>>Завершено</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Поиск:</label>
                            <form method="get" style="display: flex; gap: 0.5rem;">
                                <input type="text" name="search" class="filter-input" placeholder="ФИО, email или курс..." value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary btn-small">Найти</button>
                                <?php if (!empty($search)): ?>
                                    <a href="admin.php" class="btn btn-outline btn-small">Сброс</a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Applications Table -->
                <div style="overflow-x: auto;">
                    <table class="applications-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Пользователь</th>
                                <th>Курс</th>
                                <th>Дата начала</th>
                                <th>Способ оплаты</th>
                                <th>Адрес</th>
                                <th>Контакты</th>
                                <th>Статус</th>
                                <th>Отзыв</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 2rem; color: #666;">
                                        📝 Заявки не найдены
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr id="app-<?php echo $app['id']; ?>">
                                        <td><strong>#<?php echo $app['id']; ?></strong></td>
                                        <td>
                                            <div><strong><?php echo htmlspecialchars($app['fullname']); ?></strong></div>
                                            <div style="font-size: 0.8rem; color: #666;"><?php echo htmlspecialchars($app['email']); ?></div>
                                            <div style="font-size: 0.8rem; color: #666;"><?php echo htmlspecialchars($app['phone']); ?></div>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($app['course']); ?></strong></td>
                                        <td><?php echo date('d.m.Y', strtotime($app['date'])); ?></td>
                                        <td><?php echo htmlspecialchars($app['payment']); ?></td>
                                        <td><?php echo htmlspecialchars($app['address']); ?></td>
                                        <td><?php echo htmlspecialchars($app['contacts']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php 
                                                echo $app['status'] == 'Новая' ? 'new' : 
                                                     ($app['status'] == 'Идет обучение' ? 'in_progress' : 'completed'); 
                                            ?>">
                                                <?php echo htmlspecialchars($app['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($app['feedback'])): ?>
                                                <span title="<?php echo htmlspecialchars($app['feedback']); ?>" style="cursor: help;">✅</span>
                                            <?php else: ?>
                                                <span style="color: #ccc;">❌</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form method="post" class="action-form" onsubmit="return handleStatusUpdate(this, <?php echo $app['id']; ?>)">
                                                <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                <select name="status" class="action-select" required>
                                                    <option value="Новая" <?php echo $app['status'] == 'Новая' ? 'selected' : ''; ?>>Новая</option>
                                                    <option value="Идет обучение" <?php echo $app['status'] == 'Идет обучение' ? 'selected' : ''; ?>>Идет обучение</option>
                                                    <option value="Обучение завершено" <?php echo $app['status'] == 'Обучение завершено' ? 'selected' : ''; ?>>Завершено</option>
                                                </select>
                                                <input type="text" name="admin_message" class="message-input" 
                                                       placeholder="Сообщение пользователю" 
                                                       value="<?php echo htmlspecialchars($app['admin_message'] ?? ''); ?>">
                                                <button type="submit" name="update_status" class="btn btn-primary btn-small">💾</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 «Корочки.есть». Панель администратора</p>
        </div>
    </footer>

    <script>
        // Mobile Navigation
        const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
        const mobileNav = document.querySelector('.mobile-nav');
        const navOverlay = document.querySelector('.nav-overlay');
        const navLinks = document.querySelectorAll('.nav-link');

        function toggleMobileNav() {
            mobileNav.classList.toggle('active');
            navOverlay.classList.toggle('active');
            document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
            
            const isActive = mobileNav.classList.contains('active');
            mobileNavToggle.innerHTML = isActive ? '✕' : '☰';
            mobileNavToggle.setAttribute('aria-label', isActive ? 'Закрыть меню' : 'Открыть меню');
        }

        mobileNavToggle.addEventListener('click', toggleMobileNav);
        navOverlay.addEventListener('click', toggleMobileNav);

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = '';
                mobileNavToggle.innerHTML = '☰';
                mobileNavToggle.setAttribute('aria-label', 'Открыть меню');
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
                toggleMobileNav();
            }
        });

        // Обработка обновления статуса с анимацией
        function handleStatusUpdate(form, appId) {
            const status = form.querySelector('select[name="status"]').value;
            const currentStatus = form.querySelector('select[name="status"]').options[form.querySelector('select[name="status"]').selectedIndex].text;
            
            if (!confirm(`Изменить статус заявки на "${currentStatus}"?`)) {
                return false;
            }

            // Анимация обновления строки
            const row = document.getElementById(`app-${appId}`);
            row.classList.add('status-updated');
            
            // Анимация кнопки
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.style.transform = 'scale(0.9)';
            setTimeout(() => {
                submitBtn.style.transform = 'scale(1)';
            }, 150);

            return true;
        }

        // Анимация при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            // Анимация появления статистики
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 200 * index);
            });

            // Анимация появления таблицы
            const tableRows = document.querySelectorAll('.applications-table tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });

            // Анимация бокового меню
            const sidebarLinks = document.querySelectorAll('.sidebar-nav a');
            sidebarLinks.forEach((link, index) => {
                link.style.opacity = '0';
                link.style.transform = 'translateX(-10px)';
                link.style.transition = 'all 0.4s ease-out';
                
                setTimeout(() => {
                    link.style.opacity = '1';
                    link.style.transform = 'translateX(0)';
                }, 300 + (index * 100));
            });
        });

        // Автообновление статусов (опционально)
        setTimeout(() => {
            // window.location.reload(); // Раскомментировать для автообновления
        }, 30000); // Обновление каждые 30 секунд

        // Анимация при изменении фильтров
        document.querySelectorAll('.filter-select, .filter-input').forEach(element => {
            element.addEventListener('change', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Плавный скролл к верху при фильтрации
        if (window.location.search) {
            setTimeout(() => {
                window.scrollTo({
                    top: document.querySelector('.admin-panel').offsetTop - 20,
                    behavior: 'smooth'
                });
            }, 100);
        }
    </script>
</body>
</html>