<?php
session_start();

// Подключение к базе данных yp
$host = 'MySQL-5.7';
$dbname = 'yp';
$username = 'root';
$password = '';

// Инициализация переменных
$error = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Обработка формы авторизации
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    // Проверка заполненности полей
    if (empty($login) || empty($password)) {
        $error = "Все поля обязательны для заполнения";
    } else {
        // ПРОВЕРКА АДМИНИСТРАТОРА
        if ($login === 'admin' && $password === 'education') {
            // Успешная авторизация администратора
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_login'] = $login;
            header("Location: admin.php");
            exit();
        }
        
        // Поиск обычного пользователя в базе данных
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user) {
            // Проверка пароля обычного пользователя
            if ($password === $user['password']) {
                // Успешная авторизация пользователя
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['login'] = $user['login'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                
                // Перенаправление на страницу заявок
                header("Location: applications.php");
                exit();
            } else {
                $error = "Неверный логин или пароль";
            }
        } else {
            $error = "Пользователь не найден";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Корочки.есть</title>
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
            background: 
                linear-gradient(135deg, #667eea 0%, #764ba2 100%),
                url('images/fon.png') center/contain no-repeat;
            background-blend-mode: overlay;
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

        /* Login Section */
        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 0 40px;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
        }

        .login-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #333;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .login-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .login-form {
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

        .form-input {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .error-message {
            background: #ff4757;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }

        .success-message {
            background: #2ed573;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.9rem;
        }

        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .password-info {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.5rem;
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

            .login-section {
                padding: 70px 0 30px;
                align-items: flex-start;
            }

            .login-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .login-title {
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
                            <li><a href="#courses">Курсы</a></li>
                            <li><a href="#features">Преимущества</a></li>
                            <li><a href="#contacts">Контакты</a></li>
                        </ul>
                    </nav>

                    <!-- Desktop Auth Buttons -->
                    <div class="auth-buttons">
                        <a href="login.php" class="btn btn-primary">Вход</a>
                        <a href="register.php" class="btn btn-outline">Регистрация</a>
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
                <li><a href="#courses" class="nav-link">📚 Курсы</a></li>
                <li><a href="#features" class="nav-link">⭐ Преимущества</a></li>
                <li><a href="#contacts" class="nav-link">📞 Контакты</a></li>
            </ul>

            <!-- Mobile Auth Buttons -->
            <div class="mobile-auth">
                <a href="login.php" class="btn btn-primary">Вход</a>
                <a href="register.php" class="btn btn-outline">Регистрация</a>
            </div>
        </div>

        <!-- Overlay -->
        <div class="nav-overlay"></div>
    </header>

    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="login-container">
                <h1 class="login-title">ВХОД</h1>
                <p class="login-subtitle">Войдите в свой аккаунт</p>

                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <p><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                    <div class="success-message">
                        <p>Регистрация успешна! Теперь вы можете войти в систему.</p>
                    </div>
                <?php endif; ?>

                <form method="post" class="login-form">
                    <div class="form-group">
                        <label class="form-label">Логин или Email *</label>
                        <input type="text" name="login" class="form-input" 
                               value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" 
                               required placeholder="Введите ваш логин или email">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Пароль *</label>
                        <input type="password" name="password" class="form-input" 
                               required placeholder="Введите ваш пароль">
                        <div class="password-info">
                          
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Войти</button>
                </form>

                <div class="register-link">
                    Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a>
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

        // Валидация формы перед отправкой
        document.querySelector('form').addEventListener('submit', function(e) {
            const login = document.querySelector('input[name="login"]').value;
            const password = document.querySelector('input[name="password"]').value;
            
            if (!login.trim()) {
                e.preventDefault();
                alert('Введите логин или email');
                return;
            }
            
            if (!password.trim()) {
                e.preventDefault();
                alert('Введите пароль');
                return;
            }
        });

        // Очистка ошибки при начале ввода
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('input', function() {
                const errorMessage = document.querySelector('.error-message');
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>