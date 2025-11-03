<?php
$host = 'MySQL-5.7';
$dbname = 'yp';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // SQL запрос для обновления слайдов
    $sql = "
    DELETE FROM slides;
    
    INSERT INTO slides (title, description, image_path, button_text, button_link, slide_order) VALUES
    (
        '⚡ Ускоренное обучение', 
        'При регистрации до конца месяца получите скидку 20% на любой курс повышения квалификации', 
        'images/slide1.jpg', 
        'Получить скидку', 
        'register.php', 
        1
    ),
    (
        '📚 2 курса по цене 1', 
        'Обучайтесь по двум направлениям одновременно со специальным предложением', 
        'images/slide2.jpg', 
        'Выбрать курсы', 
        'courses.php', 
        2
    ),
    (
        '🎓 Бесплатные онлайн-курсы', 
        'Получите доступ к нашей обширной библиотеке бесплатных онлайн-курсов.\n\nВсе материалы доступны в вашем личном кабинете. \n\nПростая регистрация через email — и вы можете начать учиться прямо сейчас.', 
        'images/slide3.jpg', 
        'Узнать подробности', 
        'courses.php?type=accelerated', 
        3
    ),
    (
        '🎯 Новый курс доступен!', 
        'Мы запустили новый курс по программированию. Начните карьеру в IT уже сегодня с нашими опытными преподавателями!', 
        'images/slide4.jpg', 
        'Записаться сейчас', 
        'create_application.php', 
        4
    );
    ";
    
    // Выполняем запрос
    $pdo->exec($sql);
    echo "Слайды успешно обновлены! Добавлен новый слайд.";
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>