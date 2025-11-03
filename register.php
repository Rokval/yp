<?php
session_start();
// Подключение к вашей базе данных yp
$host = 'MySQL-5.7';
$dbname = 'yp';
$username = 'root';
$password = '';

// Инициализация переменных
$errors = [];
$success = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Получение и валидация данных
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Валидация данных
    if (empty($login)) {
        $errors[] = "Логин обязателен для заполнения";
    } elseif (strlen($login) < 3) {
        $errors[] = "Логин должен содержать минимум 3 символа";
    }

    if (empty($password)) {
        $errors[] = "Пароль обязателен для заполнения";
    } elseif (strlen($password) < 4) {
        $errors[] = "Пароль должен содержать минимум 4 символа";
    }

    if (empty($fullname)) {
        $errors[] = "ФИО обязательно для заполнения";
    }

    if (empty($phone)) {
        $errors[] = "Телефон обязателен для заполнения";
    } elseif (!preg_match('/^\+7\d{10}$/', $phone) && !preg_match('/^8\d{10}$/', $phone)) {
        $errors[] = "Телефон должен быть в формате +7XXXXXXXXXX или 8XXXXXXXXXX";
    }

    if (empty($email)) {
        $errors[] = "Email обязателен для заполнения";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    }

    // Проверка уникальности логина и email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким логином или email уже существует";
        }
    }

    // Если ошибок нет - регистрируем пользователя
    if (empty($errors)) {
        // Хешируем пароль (в вашей БД пароли хранятся в открытом виде, но лучше хешировать)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Или можно оставить как есть, если нужно сохранять в открытом виде: $hashed_password = $password;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (login, password, fullname, phone, email, feedback) VALUES (?, ?, ?, ?, ?, '')");
            
            if ($stmt->execute([$login, $hashed_password, $fullname, $phone, $email])) {
                $success = "Регистрация успешна! Теперь вы можете войти в систему.";
                // Очищаем поля формы после успешной регистрации
                $_POST = array();
            }
        } catch (PDOException $e) {
            $errors[] = "Ошибка при регистрации: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Корочки.есть</title>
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
            transition: transform 0.3s ease;
        }

        .mobile-nav-toggle:hover {
            transform: rotate(90deg);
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

        /* Задержки для последовательного появления пунктов меню */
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

        /* Анимация кнопки при нажатии */
        .btn-primary {
            background: #667eea;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary:active {
            transform: scale(0.95);
            background: #5a67d8;
        }

        /* Эффект пульсации при наведении */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
            }
        }

        .btn-primary:hover {
            animation: pulse 1.5s infinite;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        /* Registration Section */
        .registration-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 0 40px;
        }

        .registration-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            backdrop-filter: blur(10px);
        }

        .registration-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #333;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .registration-form {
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

        /* Анимации для полей ввода */
        .form-input {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            animation: focusGlow 0.3s ease-out;
        }

        @keyframes focusGlow {
            from {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.5);
            }
            to {
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            }
        }

        /* Анимация для невалидных полей */
        .form-input:invalid {
            border-color: #ff4757;
        }

        .form-input.invalid {
            border-color: #ff4757;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .error-message {
            background: #ff4757;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            animation: fadeInDown 0.5s ease-out;
        }

        .success-message {
            background: #2ed573;
            color: white;
            padding: 0.6rem;
            border-radius: 8px;
            margin-bottom: 1rem;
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

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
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

            .registration-section {
                padding: 70px 0 30px;
                align-items: flex-start;
            }

            .registration-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .registration-title {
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
                        <a href="login.php" class="btn btn-outline">Вход</a>
                        <a href="register.php" class="btn btn-primary">Регистрация</a>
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
                <a href="login.php" class="btn btn-outline">Вход</a>
                <a href="register.php" class="btn btn-primary">Регистрация</a>
            </div>
        </div>

        <!-- Overlay -->
        <div class="nav-overlay"></div>
    </header>

    <!-- Registration Section -->
    <section class="registration-section">
        <div class="container">
            <div class="registration-container">
                <h1 class="registration-title">Регистрация</h1>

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

                <form method="post" class="registration-form" id="registrationForm">
                    <div class="form-group">
                        <label class="form-label">Логин *</label>
                        <input type="text" name="login" class="form-input" 
                               value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" 
                               required minlength="3" placeholder="Минимум 3 символа">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Пароль *</label>
                        <input type="password" name="password" class="form-input" 
                               required minlength="4" placeholder="Минимум 4 символа">
                    </div>

                    <div class="form-group">
                        <label class="form-label">ФИО *</label>
                        <input type="text" name="fullname" class="form-input" 
                               value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Телефон *</label>
                        <input type="tel" name="phone" class="form-input" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                               placeholder="+7XXXXXXXXXX или 8XXXXXXXXXX" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-input" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitBtn">Зарегистрироваться</button>
                </form>

                <div class="login-link">
                    Уже есть аккаунт? <a href="login.php">Войдите</a>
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

        // Маска для телефона
        const phoneInput = document.querySelector('input[name="phone"]');
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.startsWith('7')) {
                value = '+7' + value.substring(1);
            } else if (value.startsWith('8')) {
                value = '8' + value.substring(1);
            }
            
            if (value.startsWith('+7') && value.length > 12) {
                value = value.substring(0, 12);
            } else if (value.startsWith('8') && value.length > 11) {
                value = value.substring(0, 11);
            }
            
            e.target.value = value;
        });

        // Валидация формы в реальном времени
        const form = document.getElementById('registrationForm');
        const inputs = form.querySelectorAll('.form-input');
        const submitBtn = document.getElementById('submitBtn');

        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });

            input.addEventListener('input', function() {
                // Убираем класс ошибки при начале ввода
                this.classList.remove('invalid');
            });
        });

        function validateField(field) {
            const value = field.value.trim();
            
            switch(field.name) {
                case 'login':
                    if (value.length < 3) {
                        showFieldError(field, 'Логин должен содержать минимум 3 символа');
                    }
                    break;
                case 'password':
                    if (value.length < 4) {
                        showFieldError(field, 'Пароль должен содержать минимум 4 символа');
                    }
                    break;
                case 'phone':
                    if (!/^(\+7\d{10}|8\d{10})$/.test(value)) {
                        showFieldError(field, 'Телефон должен быть в формате +7XXXXXXXXXX или 8XXXXXXXXXX');
                    }
                    break;
                case 'email':
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        showFieldError(field, 'Введите корректный email адрес');
                    }
                    break;
            }
        }

        function showFieldError(field, message) {
            field.classList.add('invalid');
            
            // Показываем всплывающую подсказку
            field.title = message;
        }

        // Анимация кнопки при наведении и клике
        submitBtn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });

        submitBtn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });

        submitBtn.addEventListener('mousedown', function() {
            this.style.transform = 'scale(0.95)';
        });

        submitBtn.addEventListener('mouseup', function() {
            this.style.transform = 'scale(1)';
        });

        // Валидация формы перед отправкой
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const phone = document.querySelector('input[name="phone"]').value;
            const email = document.querySelector('input[name="email"]').value;
            const login = document.querySelector('input[name="login"]').value;
            const password = document.querySelector('input[name="password"]').value;
            
            // Проверка телефона
            if (phone && !/^(\+7\d{10}|8\d{10})$/.test(phone)) {
                e.preventDefault();
                showFieldError(document.querySelector('input[name="phone"]'), 'Телефон должен быть в формате +7XXXXXXXXXX или 8XXXXXXXXXX');
                isValid = false;
            }
            
            // Проверка email
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                showFieldError(document.querySelector('input[name="email"]'), 'Введите корректный email адрес');
                isValid = false;
            }
            
            // Проверка логина
            if (login.length < 3) {
                e.preventDefault();
                showFieldError(document.querySelector('input[name="login"]'), 'Логин должен содержать минимум 3 символа');
                isValid = false;
            }
            
            // Проверка пароля
            if (password.length < 4) {
                e.preventDefault();
                showFieldError(document.querySelector('input[name="password"]'), 'Пароль должен содержать минимум 4 символа');
                isValid = false;
            }

            if (!isValid) {
                // Анимация тряски для всей формы
                form.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => {
                    form.style.animation = '';
                }, 500);
            }
        });

        // Плавное появление формы
        document.addEventListener('DOMContentLoaded', function() {
            const formContainer = document.querySelector('.registration-container');
            formContainer.style.opacity = '0';
            formContainer.style.transform = 'translateY(20px)';
            formContainer.style.transition = 'all 0.6s ease-out';

            setTimeout(() => {
                formContainer.style.opacity = '1';
                formContainer.style.transform = 'translateY(0)';
            }, 300);
        });
    </script>
</body>
</html>