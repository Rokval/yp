<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корочки.есть - Портал дополнительного образования</title>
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
            transition: all 0.3s ease;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            position: relative;
        }

        /* Анимация для логотипа и заголовков */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #764ba2;
            text-decoration: none;
            z-index: 1001;
            animation: fadeInDown 1s ease-out forwards;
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
            gap: 2rem;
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
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            z-index: 1003;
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
            padding: 80px 2rem 2rem;
        }

        .mobile-nav.active {
            right: 0;
        }

        .mobile-nav ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .mobile-nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 1rem;
            display: block;
            border-radius: 10px;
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
        .mobile-nav.active a:nth-child(5) { transition-delay: 0.5s; }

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
            gap: 1rem;
            align-items: center;
        }

        .mobile-auth {
            display: none;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-outline {
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
        }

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
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Hero Section */
        .hero {
            padding: 120px 0 80px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInDown 1s ease-out 0.3s forwards;
            opacity: 0;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: fadeInDown 1s ease-out 0.6s forwards;
            opacity: 0;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInDown 1s ease-out 0.9s forwards;
            opacity: 0;
        }

        /* Slider Section */
        .slider-section {
            background: white;
            padding: 80px 0;
        }

        .slider-container {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .slide {
            min-width: 100%;
            position: relative;
        }

        .slide-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .slide h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .slide p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 2rem;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .slider-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .prev {
            left: 20px;
        }

        .next {
            right: 20px;
        }

        .slider-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ccc;
            cursor: pointer;
            transition: background 0.3s;
        }

        .dot.active {
            background: #667eea;
        }

        /* Features */
        .features {
            background: white;
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
            animation: fadeInDown 1s ease-out forwards;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Анимация появления карточек */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feature-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s;
            border: 1px solid #e9ecef;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        /* Задержки для сетки элементов */
        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        /* Courses Section */
        .courses {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .course-card:nth-child(1) { animation-delay: 0.1s; }
        .course-card:nth-child(2) { animation-delay: 0.2s; }
        .course-card:nth-child(3) { animation-delay: 0.3s; }
        .course-card:nth-child(4) { animation-delay: 0.4s; }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .course-image {
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .course-content {
            padding: 1.5rem;
        }

        .course-category {
            color: #667eea;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .course-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            margin-bottom: 1rem;
        }

        /* Footer */
        footer {
            background: #333;
            color: white;
            padding: 3rem 0;
            text-align: center;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: #667eea;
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

            .hero {
                padding: 100px 0 60px;
            }

            .hero h1 {
                font-size: 2.5rem;
                padding: 0 1rem;
            }

            .hero p {
                font-size: 1.1rem;
                padding: 0 1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-buttons .btn {
                width: 80%;
            }

            .slide-content {
                padding: 1rem 0.5rem;
            }

            .slide h3 {
                font-size: 1.5rem;
            }

            .slide p {
                font-size: 1rem;
            }

            .slide-image {
                height: 300px;
            }

            .slider-btn {
                font-size: 1.5rem;
                padding: 0.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .courses-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
                padding: 0 1rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        /* Для очень маленьких экранов */
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .slide-image {
                height: 250px;
            }

            .slide h3 {
                font-size: 1.3rem;
            }

            .feature-card {
                padding: 1.5rem;
            }

            .course-card {
                margin: 0 0.5rem;
            }
        }

        /* Планшеты */
        @media (max-width: 1024px) and (min-width: 769px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .courses-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 3rem;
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
                
                <!-- Desktop Navigation -->
                <nav class="desktop-nav">
                    <ul>
                        <li><a href="#courses">Курсы</a></li>
                        <li><a href="#features">Преимущества</a></li>
                        <li><a href="#contacts">Контакты</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="applications.php">Мои заявки</a></li>
                            <li><a href="create_application.php">Новая заявка</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <!-- Desktop Auth Buttons -->
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span style="margin-right: 1rem;"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
                        <a href="logout.php" class="btn btn-outline">Выйти</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline">Вход</a>
                        <a href="register.php" class="btn btn-primary">Регистрация</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-nav-toggle" aria-label="Открыть меню">
                    ☰
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="mobile-nav">
            <ul>
                <li><a href="#courses" class="nav-link">📚 Курсы</a></li>
                <li><a href="#features" class="nav-link">⭐ Преимущества</a></li>
                <li><a href="#contacts" class="nav-link">📞 Контакты</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="applications.php" class="nav-link">📋 Мои заявки</a></li>
                    <li><a href="create_application.php" class="nav-link">➕ Новая заявка</a></li>
                <?php endif; ?>
            </ul>

            <!-- Mobile Auth Buttons -->
            <div class="mobile-auth">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div style="text-align: center; margin-bottom: 1rem;">
                        <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>
                    </div>
                    <a href="logout.php" class="btn btn-outline">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Вход</a>
                    <a href="register.php" class="btn btn-primary">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Overlay -->
        <div class="nav-overlay"></div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Корочки есть!</h1>
            <p>Дополнительное профессиональное образование - Выбери свой срок!</p>
            <div class="hero-buttons">
                <a href="#courses" class="btn btn-primary">Выбрать курс</a>
                <a href="#slider" class="btn btn-outline" style="background: rgba(255,255,255,0.2); color: white; border-color: white;">Узнать больше</a>
            </div>
        </div>
    </section>

    <!-- Slider Section -->
    <section class="slider-section" id="slider">
        <div class="container">
            <h2 class="section-title">Специальные предложения</h2>
            <div class="slider-container">
                <div class="slider">
                    <?php
                    // Подключение к базе данных для получения слайдов с картинками
                    $host = 'MySQL-5.7';
                    $dbname = 'yp';
                    $username = 'root';
                    $password = '';

                    try {
                        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        // Получаем слайды из базы данных
                        $stmt = $pdo->query("SELECT * FROM slides WHERE is_active = TRUE ORDER BY slide_order ASC");
                        $slides = $stmt->fetchAll();
                        
                        if ($slides) {
                            foreach ($slides as $slide) {
                                echo "
                                <div class='slide'>
                                    <img src='{$slide['image_path']}' alt='{$slide['title']}' class='slide-image'>
                                    <div class='slide-content'>
                                        <h3>{$slide['title']}</h3>
                                        <p>{$slide['description']}</p>
                                        <a href='{$slide['button_link']}' class='btn btn-primary'>{$slide['button_text']}</a>
                                    </div>
                                </div>";
                            }
                        } else {
                            // Запасные слайды если в базе нет данных
                            echo "
                            <div class='slide'>
                                <div class='slide-image' style='background: linear-gradient(45deg, #667eea, #764ba2);'></div>
                                <div class='slide-content'>
                                    <h3>Специальное предложение</h3>
                                    <p>Уникальные условия обучения для новых студентов</p>
                                    <a href='register.php' class='btn btn-primary'>Узнать больше</a>
                                </div>
                            </div>";
                        }
                    } catch (PDOException $e) {
                        echo "
                        <div class='slide'>
                            <div class='slide-image' style='background: linear-gradient(45deg, #667eea, #764ba2);'></div>
                            <div class='slide-content'>
                                <h3>Добро пожаловать!</h3>
                                <p>Начните свой путь к новым знаниям сегодня</p>
                                <a href='register.php' class='btn btn-primary'>Начать обучение</a>
                            </div>
                        </div>";
                    }
                    ?>
                </div>
                <button class="slider-btn prev">❮</button>
                <button class="slider-btn next">❯</button>
                <div class="slider-dots" id="sliderDots">
                    <!-- Точки будут добавлены через JavaScript -->
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Почему выбирают нас?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h3>Разнообразие курсов</h3>
                    <p>Более 100 программ повышения квалификации и переподготовки</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Гибкие сроки</h3>
                    <p>Выбирайте удобный темп обучения от 1 до 12 месяцев</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3>Официальные документы</h3>
                    <p>Дипломы и удостоверения установленного образца</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="courses" id="courses">
        <div class="container">
            <h2 class="section-title">Популярные курсы</h2>
            <div class="courses-grid">
                <?php
                // Подключение к базе данных и получение курсов
                try {
                    $stmt = $pdo->query("SELECT * FROM courses WHERE is_available = TRUE ORDER BY created_at DESC LIMIT 6");
                    $courses = $stmt->fetchAll();
                    
                    if ($courses) {
                        foreach ($courses as $course) {
                            echo "
                            <div class='course-card'>
                                <div class='course-image'>
                                    {$course['category']}
                                </div>
                                <div class='course-content'>
                                    <div class='course-category'>{$course['category']}</div>
                                    <h3 class='course-title'>{$course['title']}</h3>
                                    <p>{$course['description']}</p>
                                    <div class='course-meta'>
                                        <span>📅 {$course['duration_hours']} часов</span>
                                        <span>💰 {$course['price']} руб.</span>
                                    </div>
                                    <div style='display: flex; gap: 0.5rem; margin-top: 1rem;'>
                                        <a href='course_detail.php?id={$course['id']}' class='btn btn-primary' style='padding: 0.5rem 1rem; font-size: 0.9rem;'>Записаться</a>
                                        <a href='course_detail.php?id={$course['id']}' class='btn btn-outline' style='padding: 0.5rem 1rem; font-size: 0.9rem;'>Узнать больше</a>
                                    </div>
                                </div>
                            </div>";
                        }
                    } else {
                        // Запасные курсы если в базе нет данных
                        echo "
                        <div class='course-card'>
                            <div class='course-image'>Переводчик</div>
                            <div class='course-content'>
                                <div class='course-category'>Языки</div>
                                <h3 class='course-title'>Профессиональный переводчик</h3>
                                <p>Освойте профессию переводчика с нуля</p>
                                <div class='course-meta'>
                                    <span>📅 120 часов</span>
                                    <span>💰 15 000 руб.</span>
                                </div>
                                <div style='display: flex; gap: 0.5rem; margin-top: 1rem;'>
                                    <a href='register.php' class='btn btn-primary' style='padding: 0.5rem 1rem; font-size: 0.9rem;'>Записаться</a>
                                    <a href='#' class='btn btn-outline' style='padding: 0.5rem 1rem; font-size: 0.9rem;'>Узнать больше</a>
                                </div>
                            </div>
                        </div>";
                    }
                } catch (PDOException $e) {
                    echo "<p style='text-align: center; grid-column: 1/-1; color: #666;'>Курсы временно недоступны</p>";
                }
                ?>
            </div>
            <div style="text-align: center; margin-top: 3rem;">
                <a href="courses.php" class="btn btn-primary">Все курсы</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contacts">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Контактная информация</h3>
                    <p>📞 +7 (999) 123-45-67</p>
                    <p>✉️ info@koro4ki-est.ru</p>
                    <p>📍 Москва, ул. Образовательная, 15</p>
                </div>
                <div class="footer-section">
                    <h3>Быстрые ссылки</h3>
                    <p><a href="#courses" style="color: white; text-decoration: none;">Все курсы</a></p>
                    <p><a href="#features" style="color: white; text-decoration: none;">Преимущества</a></p>
                    <p><a href="#slider" style="color: white; text-decoration: none;">Акции</a></p>
                </div>
                <div class="footer-section">
                    <h3>Документы</h3>
                    <p>Лицензия на образовательную деятельность</p>
                    <p>Политика конфиденциальности</p>
                    <p>Договор-оферта</p>
                </div>
            </div>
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
            
            // Меняем иконку гамбургера на крестик
            const isActive = mobileNav.classList.contains('active');
            mobileNavToggle.innerHTML = isActive ? '✕' : '☰';
            mobileNavToggle.setAttribute('aria-label', isActive ? 'Закрыть меню' : 'Открыть меню');
        }

        mobileNavToggle.addEventListener('click', toggleMobileNav);
        navOverlay.addEventListener('click', toggleMobileNav);

        // Закрываем меню при клике на ссылку
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = '';
                mobileNavToggle.innerHTML = '☰';
                mobileNavToggle.setAttribute('aria-label', 'Открыть меню');
            });
        });

        // Закрываем меню при нажатии Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
                toggleMobileNav();
            }
        });

        // Слайдер
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        // Создаем точки для слайдера
        const sliderDots = document.getElementById('sliderDots');
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('span');
            dot.className = 'dot' + (i === 0 ? ' active' : '');
            dot.addEventListener('click', () => showSlide(i));
            sliderDots.appendChild(dot);
        }
        const dots = document.querySelectorAll('.dot');

        function showSlide(n) {
            currentSlide = (n + totalSlides) % totalSlides;
            document.querySelector('.slider').style.transform = `translateX(-${currentSlide * 100}%)`;
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        let slideInterval = setInterval(nextSlide, 5000);

        const sliderContainer = document.querySelector('.slider-container');
        sliderContainer.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });

        sliderContainer.addEventListener('mouseleave', () => {
            slideInterval = setInterval(nextSlide, 5000);
        });

        document.querySelector('.next').addEventListener('click', nextSlide);
        document.querySelector('.prev').addEventListener('click', prevSlide);

        // Swipe для мобильных устройств
        let touchStartX = 0;
        let touchEndX = 0;

        sliderContainer.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });

        sliderContainer.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            }
        }

        // Плавная прокрутка для якорных ссылок
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Динамическое изменение шапки при скролле
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });

        // Анимация при скролле
        function animateOnScroll() {
            const elements = document.querySelectorAll('.feature-card, .course-card');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.style.opacity = "1";
                    element.style.transform = "translateY(0)";
                }
            });
        }

        // Запуск анимации при загрузке и скролле
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);

        // Улучшенная анимация для кнопок отправки форм
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        submitBtn.style.transform = 'scale(1)';
                    }, 150);
                }
            });
        });
    </script>
</body>
</html>