<?php
session_start();
if (!isset($_SESSION['user_id'])) {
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

// Получение заявок пользователя
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM requests WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();

// Обработка отзыва
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['feedback'])) {
    $app_id = $_POST['application_id'];
    $feedback = trim($_POST['feedback']);
    
    if (!empty($feedback)) {
        $stmt = $pdo->prepare("UPDATE requests SET feedback = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$feedback, $app_id, $user_id]);
        header("Location: applications.php?success=feedback");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки - Корочки.есть</title>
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
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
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
        }

        .mobile-nav {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.3s ease;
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

        .mobile-nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.8rem;
            display: block;
            border-radius: 8px;
            transition: all 0.3s;
        }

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

        /* Applications Section */
        .applications-section {
            flex: 1;
            padding: 80px 0 40px;
        }

        .section-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 2rem;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .applications-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }

        .applications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .applications-count {
            font-size: 1rem;
            color: #666;
        }

        /* Application Cards */
        .applications-grid {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .application-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 1.2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .application-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .application-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .application-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .application-status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-new {
            background: #ffeaa7;
            color: #e17055;
        }

        .status-in_progress {
            background: #81ecec;
            color: #00cec9;
        }

        .status-completed {
            background: #55efc4;
            color: #00b894;
        }

        .application-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-weight: 500;
            color: #333;
            font-size: 0.9rem;
        }

        .admin-message {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 0.8rem;
            margin: 0.8rem 0;
            font-size: 0.9rem;
        }

        .admin-message strong {
            color: #856404;
        }

        .feedback-section {
            margin-top: 0.8rem;
            padding-top: 0.8rem;
            border-top: 1px solid #e9ecef;
        }

        .feedback-form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .feedback-textarea {
            padding: 0.6rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            resize: vertical;
            min-height: 70px;
            font-family: inherit;
        }

        .feedback-textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .existing-feedback {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 8px;
            padding: 0.8rem;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        .existing-feedback strong {
            color: #0c5460;
        }

        .no-applications {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .no-applications-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Success Message */
        .success-message {
            background: #2ed573;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: rgba(51, 51, 51, 0.9);
            color: white;
            padding: 1.5rem 0;
            text-align: center;
            margin-top: auto;
        }

        /* Адаптивность для мобильных устройств */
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

            .applications-section {
                padding: 70px 0 30px;
            }

            .applications-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .application-header {
                flex-direction: column;
                gap: 0.5rem;
            }

            .application-details {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 1.7rem;
            }

            .applications-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .applications-container {
                padding: 1rem;
            }

            .application-card {
                padding: 1rem;
            }

            .logo {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="home.php" class="logo">Корочки<span>.есть</span></a>
                
                <div class="header-right">
                    <!-- Desktop Navigation -->
                    <nav class="desktop-nav">
                        <ul>
                            <li><a href="home.php">Главная</a></li>
                            <li><a href="applications.php">Мои заявки</a></li>
                            <li><a href="create_application.php">Новая заявка</a></li>
                        </ul>
                    </nav>

                    <!-- Desktop Auth Buttons -->
                    <div class="auth-buttons">
                        <span style="margin-right: 0.8rem; font-size: 0.9rem;"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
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
                <li><a href="home.php" class="nav-link">🏠 Главная</a></li>
                <li><a href="applications.php" class="nav-link">📋 Мои заявки</a></li>
                <li><a href="create_application.php" class="nav-link">➕ Новая заявка</a></li>
            </ul>

            <!-- Mobile Auth Buttons -->
            <div class="mobile-auth">
                <div style="text-align: center; margin-bottom: 1rem;">
                    <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>
                </div>
                <a href="logout.php" class="btn btn-outline">Выйти</a>
            </div>
        </div>

        <!-- Overlay -->
        <div class="nav-overlay"></div>
    </header>

    <!-- Applications Section -->
    <section class="applications-section">
        <div class="container">
            <h1 class="section-title">Мои заявки на обучение</h1>
            
            <div class="applications-container">
                <?php if (isset($_GET['success']) && $_GET['success'] == 'feedback'): ?>
                    <div class="success-message">
                        <p>✅ Отзыв успешно сохранен!</p>
                    </div>
                <?php endif; ?>

                <div class="applications-header">
                    <h2 style="color: #333;">История заявок</h2>
                    <div class="applications-count">
                        Всего заявок: <strong><?php echo count($applications); ?></strong>
                    </div>
                </div>

                <?php if (empty($applications)): ?>
                    <div class="no-applications">
                        <div class="no-applications-icon">📝</div>
                        <h3>У вас пока нет заявок</h3>
                        <p>Создайте первую заявку на обучение</p>
                        <a href="create_application.php" class="btn btn-primary" style="margin-top: 1rem;">Создать заявку</a>
                    </div>
                <?php else: ?>
                    <div class="applications-grid">
                        <?php foreach ($applications as $application): ?>
                            <div class="application-card">
                                <div class="application-header">
                                    <h3 class="application-title">Курс: <?php echo htmlspecialchars($application['course']); ?></h3>
                                    <span class="application-status status-<?php 
                                        echo $application['status'] == 'Новая' ? 'new' : 
                                             ($application['status'] == 'Идет обучение' ? 'in_progress' : 'completed'); 
                                    ?>">
                                        <?php echo htmlspecialchars($application['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="application-details">
                                    <div class="detail-item">
                                        <span class="detail-label">📅 Дата начала</span>
                                        <span class="detail-value"><?php echo date('d.m.Y', strtotime($application['date'])); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">💳 Способ оплаты</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($application['payment']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">🏠 Адрес</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($application['address']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">📞 Контакты</span>
                                        <span class="detail-value"><?php echo htmlspecialchars($application['contacts']); ?></span>
                                    </div>
                                </div>

                                <?php if (!empty($application['admin_message'])): ?>
                                    <div class="admin-message">
                                        <strong>💬 Сообщение от администратора:</strong><br>
                                        <?php echo htmlspecialchars($application['admin_message']); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="feedback-section">
                                    <?php if (empty($application['feedback'])): ?>
                                        <?php if ($application['status'] == 'Обучение завершено'): ?>
                                            <form method="post" class="feedback-form">
                                                <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
                                                <label for="feedback_<?php echo $application['id']; ?>"><strong>💭 Оставить отзыв о курсе:</strong></label>
                                                <textarea name="feedback" id="feedback_<?php echo $application['id']; ?>" 
                                                          class="feedback-textarea" 
                                                          placeholder="Поделитесь вашими впечатлениями о пройденном курсе..." 
                                                          required></textarea>
                                                <button type="submit" class="btn btn-primary btn-small">Отправить отзыв</button>
                                            </form>
                                        <?php else: ?>
                                            <p style="color: #666; font-style: italic; font-size: 0.9rem;">Отзыв можно оставить после завершения обучения</p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="existing-feedback">
                                            <strong>📝 Ваш отзыв:</strong><br>
                                            <?php echo htmlspecialchars($application['feedback']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 «Корочки.есть». Все права защищены.</p>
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
    </script>
</body>
</html>