<?php
// add_exhibitions.php - файл для добавления тестовых данных

// Параметры подключения к БД
$host = '127.0.0.1';
$dbname = 'courseproj';
$username = 'root'; // ваш пользователь БД
$password = ''; // ваш пароль БД

try {
    // Подключение к БД
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Массив с данными о выставках
    $exhibitions = [
        [
            'name' => 'Рюриковичи',
            'description' => 'Выставка, посвященная династии Рюриковичей',
            'image_path' => 'images/rurik.jpg'
        ],
        [
            'name' => 'Золото скифов',
            'description' => 'Уникальные артефакты из курганов',
            'image_path' => 'images/gold.jpg'
        ],
        [
            'name' => 'Иконы XVII века',
            'description' => 'Редкие образцы иконописи',
            'image_path' => 'images/icons.jpg'
        ],
        [
            'name' => 'Петр I',
            'description' => 'Эпоха преобразований',
            'image_path' => 'images/peter.jpg'
        ],
        [
            'name' => '1812 год',
            'description' => 'Отечественная война 1812 года',
            'image_path' => 'images/war1812.jpg'
        ],
        [
            'name' => 'Искусство фарфора',
            'description' => 'Императорский фарфоровый завод',
            'image_path' => 'images/porcelain.jpg'
        ],
        [
            'name' => 'Древняя Русь',
            'description' => 'Берестяные грамоты, клады',
            'image_path' => 'images/ancient-rus.jpg'
        ],
        [
            'name' => 'Оружие Победы',
            'description' => '1941-1945',
            'image_path' => 'images/weapons.jpg'
        ],
        [
            'name' => 'Купеческая Москва',
            'description' => 'XIX век',
            'image_path' => 'images/merchant-moscow.jpg'
        ],
        [
            'name' => 'Сокровища Орды',
            'description' => 'Золотая коллекция',
            'image_path' => 'images/horde-treasures.jpg'
        ],
        [
            'name' => 'Русский авангард',
            'description' => 'Живопись 1910-х',
            'image_path' => 'images/russian-avantgarde.jpg'
        ],
        [
            'name' => 'Фарфор СССР',
            'description' => 'Агитационный фарфор',
            'image_path' => 'images/ussr-porcelain.jpg'
        ],
        [
            'name' => 'Монеты и медали',
            'description' => 'Нумизматика',
            'image_path' => 'images/coins-medals.jpg'
        ],
        [
            'name' => 'Иконы Андрея Рублева',
            'description' => 'Школа XV века',
            'image_path' => 'images/rublev-icons.jpg'
        ]
    ];
    
    // Подготовка SQL запроса для вставки данных
    $sql = "INSERT INTO exhibitions (exhib_name, exhib_description, exhib_image_path) VALUES (:name, :description, :image_path)";
    $stmt = $pdo->prepare($sql);
    
    // Вставка каждой записи
    foreach ($exhibitions as $exhibition) {
        $stmt->execute([
            ':name' => $exhibition['name'],
            ':description' => $exhibition['description'],
            ':image_path' => $exhibition['image_path']
        ]);
    }
    
    echo "Данные успешно добавлены в таблицу exhibitions!";
    
} catch(PDOException $e) {
    echo "Ошибка при добавлении данных: " . $e->getMessage();
}
?>