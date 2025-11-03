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

$errors = [];
$success = '';

// Обработка формы заявки
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = htmlspecialchars(trim($_POST['address']));
    $contacts = htmlspecialchars(trim($_POST['contacts']));
    $date = $_POST['date'];
    $course = $_POST['course'];
    $payment = $_POST['payment'];
    $user_id = $_SESSION['user_id'];
    
    // Валидация
    if (empty($address)) $errors[] = "Адрес обязателен для заполнения";
    if (empty($contacts)) $errors[] = "Контактные данные обязательны";
    if (empty($date)) $errors[] = "Дата начала обучения обязательна";
    if (empty($course)) $errors[] = "Выберите курс";
    if (empty($payment)) $errors[] = "Выберите способ оплаты";
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO requests (user_id, address, contacts, date, course, payment, status) VALUES (?, ?, ?, ?, ?, ?, 'Новая')");
            $stmt->execute([$user_id, $address, $contacts, $date, $course, $payment]);
            $success = "Заявка успешно отправлена на рассмотрение!";
            // Очищаем поля после успешной отправки
            $_POST = array();
        } catch (PDOException $e) {
            $errors[] = "Ошибка при создании заявки: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание заявки - Корочки.есть</title>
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

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        /* Application Section */
        .application-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 0 40px;
        }

        .application-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
            backdrop-filter: blur(10px);
        }

        .application-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #333;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .application-form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
            font-size: 0.9rem;
        }

        .form-input, .form-select, .form-textarea {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-textarea {
            resize: vertical;
            min-height: 70px;
        }

        .error-message {
            background: #ff4757;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .success-message {
            background: #2ed573;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .form-hint {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.25rem;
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

            .application-section {
                padding: 70px 0 30px;
                align-items: flex-start;
            }

            .application-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .application-title {
                font-size: 1.7rem;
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

    <!-- Application Section -->
    <section class="application-section">
        <div class="container">
            <div class="application-container">
                <h1 class="application-title">Новая заявка на курс</h1>

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="success-message">
                        <p><?php echo htmlspecialchars($success); ?></p>
                    </div>
                <?php endif; ?>

                <form method="post" class="application-form">
                    <div class="form-group">
                        <label class="form-label">Адрес *</label>
                        <input type="text" name="address" class="form-input" 
                               value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>" 
                               required placeholder="Ваш адрес для связи">
                        <div class="form-hint">Укажите ваш адрес для отправки документов</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Контактные данные *</label>
                        <textarea name="contacts" class="form-textarea" required placeholder="Телефон, email, другие способы связи"><?php echo isset($_POST['contacts']) ? htmlspecialchars($_POST['contacts']) : ''; ?></textarea>
                        <div class="form-hint">Укажите предпочтительный способ связи</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Желаемая дата начала обучения *</label>
                        <input type="date" name="date" class="form-input" 
                               value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : ''; ?>" 
                               required min="<?php echo date('Y-m-d'); ?>">
                        <div class="form-hint">Выберите дату не ранее сегодняшнего дня</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Выберите курс *</label>
                        <select name="course" class="form-select" required>
                            <option value="">-- Выберите курс --</option>
                            <option value="переводчик" <?php echo (isset($_POST['course']) && $_POST['course'] == 'переводчик') ? 'selected' : ''; ?>>Переводчик</option>
                            <option value="машинист" <?php echo (isset($_POST['course']) && $_POST['course'] == 'машинист') ? 'selected' : ''; ?>>Машинист</option>
                            <option value="педагог" <?php echo (isset($_POST['course']) && $_POST['course'] == 'педагог') ? 'selected' : ''; ?>>Педагог</option>
                            <option value="химик" <?php echo (isset($_POST['course']) && $_POST['course'] == 'химик') ? 'selected' : ''; ?>>Химик</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Способ оплаты *</label>
                        <select name="payment" class="form-select" required>
                            <option value="">-- Выберите способ оплаты --</option>
                            <option value="наличные" <?php echo (isset($_POST['payment']) && $_POST['payment'] == 'наличные') ? 'selected' : ''; ?>>Наличные</option>
                            <option value="карта" <?php echo (isset($_POST['payment']) && $_POST['payment'] == 'карта') ? 'selected' : ''; ?>>Банковская карта</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="applications.php" class="btn btn-outline">← Вернуться к моим заявкам</a>
                </div>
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

        // Устанавливаем минимальную дату как сегодня
        const dateInput = document.querySelector('input[name="date"]');
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;

        // Валидация формы
        document.querySelector('form').addEventListener('submit', function(e) {
            const address = document.querySelector('input[name="address"]').value.trim();
            const contacts = document.querySelector('textarea[name="contacts"]').value.trim();
            const date = document.querySelector('input[name="date"]').value;
            const course = document.querySelector('select[name="course"]').value;
            const payment = document.querySelector('select[name="payment"]').value;
            
            if (!address) {
                e.preventDefault();
                alert('Пожалуйста, укажите ваш адрес');
                return;
            }
            
            if (!contacts) {
                e.preventDefault();
                alert('Пожалуйста, укажите контактные данные');
                return;
            }
            
            if (!date) {
                e.preventDefault();
                alert('Пожалуйста, выберите дату начала обучения');
                return;
            }
            
            if (!course) {
                e.preventDefault();
                alert('Пожалуйста, выберите курс');
                return;
            }
            
            if (!payment) {
                e.preventDefault();
                alert('Пожалуйста, выберите способ оплаты');
                return;
            }
        });
    </script>
</body>
</html>