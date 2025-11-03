<?php
$host = 'MySQL-5.7';
$dbname = 'yp';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $stmt = $pdo->query("SELECT * FROM slides ORDER BY slide_order");
    $slides = $stmt->fetchAll();
    
    echo "<h2>Слайды в базе данных:</h2>";
    foreach ($slides as $slide) {
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
        echo "<h3>{$slide['title']}</h3>";
        echo "<p>{$slide['description']}</p>";
        echo "<p><strong>Путь к картинке:</strong> {$slide['image_path']}</p>";
        echo "</div>";
    }
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>