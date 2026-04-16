<?php
require_once 'config/database.php';

$sliderExhibitions = getSliderExhibitions($pdo);
$popularExhibitions = getPopularExhibitions($pdo);
$currentLang = getCurrentLang();
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo $currentLang === 'en' ? 'Home - Historical Museum' : 'Главная - Исторический музей'; ?></title>
    <link rel="stylesheet" href="styles/main.css">
    <script type="text/javascript" src="js/jquery.js"></script>
    <style>
        /* ===== БАЗОВЫЕ СБРОСЫ ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background-color: #f9f7f4;
            color: #2c2c2c;
            line-height: 1.5;
            font-size: 16px;
        }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* ===== ДЕМОНСТРАТИВНЫЕ АДАПТИВНЫЕ СТИЛИ ===== */
        
        /* 1. ВЕРХНЯЯ ПАНЕЛЬ - адаптивное расположение */
        .top-bar {
            background-color: #8b1e1e;
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }
        
        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        /* 2. ХЕДЕР - адаптивный */
        .header-main {
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            padding: 20px 0;
        }
        
        .header-main .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-img {
            width: 50px;
            height: 50px;
            background: #b87333;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .logo-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .logo span {
            font-size: 22px;
            font-weight: 700;
            color: #5e2e1c;
        }
        
        .search-area {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .search-form {
            display: flex;
            border: 1px solid #ccc;
            border-radius: 30px;
            overflow: hidden;
        }
        
        .search-form input {
            padding: 10px 16px;
            border: none;
            width: 220px;
            outline: none;
        }
        
        .search-form button {
            background: #8b1e1e;
            border: none;
            color: white;
            padding: 10px 18px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .tickets-link {
            color: white;
            text-decoration: none;
            background: #8b1e1e;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        /* 3. НАВИГАЦИОННОЕ МЕНЮ - адаптивное */
        .nav-menu {
            background: #3e2b1b;
            color: white;
        }
        
        .nav-list {
            display: flex;
            list-style: none;
            flex-wrap: wrap;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            display: block;
            padding: 16px 24px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            border-right: 1px solid #5e4a38;
        }
        
        .nav-link:hover {
            background: #5e3a2a;
        }
        
        .submenu {
            position: absolute;
            top: 100%;
            left: 0;
            background: #4f3725;
            list-style: none;
            width: 240px;
            display: none;
            z-index: 100;
        }
        
        .nav-item:hover .submenu {
            display: block;
        }
        
        .submenu li a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-bottom: 1px solid #6b523b;
        }
        
        /* 4. ХЛЕБНЫЕ КРОШКИ */
        .breadcrumbs {
            padding: 14px 0;
            background: #ede8e0;
            font-size: 14px;
        }
        
        /* 5. СЛАЙДЕР - адаптивная сетка */
        .slider {
            background: #d9c8b2;
            padding: 40px 0;
        }
        
        .slider-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px 0;
        }
        
        .slide {
            background: #f0ebe4;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            padding: 16px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .slide:hover {
            transform: translateY(-5px);
        }
        
        .slide-img {
            width: 100%;
            height: 180px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .slide-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .btn-ticket {
            display: inline-block;
            background: #8b1e1e;
            color: white;
            padding: 10px 24px;
            border-radius: 30px;
            text-decoration: none;
            margin-top: 12px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        
        /* 6. ДВЕ КОЛОНКИ - адаптивные */
        .two-columns {
            display: flex;
            gap: 30px;
            margin: 50px 0;
            flex-wrap: wrap;
        }
        
        .visitors-block, .news-block {
            flex: 1;
            min-width: 280px;
        }
        
        .visitors-block {
            background: #f0ebe4;
            padding: 28px;
            border-radius: 20px;
        }
        
        .news-block {
            background: white;
            padding: 28px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        
        /* 7. СЕТКА ВЫСТАВОК - адаптивная */
        .exhibitions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin: 40px 0;
        }
        
        .exhibition-card {
            background: #f0ebe4;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .exhibition-card:hover {
            transform: translateY(-5px);
        }
        
        .exhibition-img {
            height: 180px;
            overflow: hidden;
        }
        
        .exhibition-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .exhibition-info {
            padding: 20px;
        }
        
        /* 8. ФУТЕР - адаптивный */
        .footer {
            background: #2c2c2c;
            color: #ddd;
            padding: 50px 0 30px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
        }
        
        .footer-col {
            flex: 1;
            min-width: 200px;
        }
        
        .subscribe-form {
            display: flex;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .subscribe-form input {
            padding: 12px;
            border: none;
            width: 220px;
        }
        
        .subscribe-form button {
            background: #b87333;
            border: none;
            color: white;
            padding: 12px 20px;
            cursor: pointer;
        }
        
        .social-icons {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
        }
        
        .social-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10%;
        }
        
        .partners {
            margin-top: 40px;
            border-top: 1px solid #5a5a5a;
            padding-top: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
        }
        
        .partner-logo {
            width: 120px;
            height: 60px;
        }
        
        .partner-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .map-link {
            color: #e0b081;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        
        /* 9. МОДАЛЬНОЕ ОКНО */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            overflow: auto;
        }
        
        .modal-content {
            background-color: #fef6e8;
            margin: 5% auto;
            padding: 30px;
            border: 2px solid #8b4513;
            border-radius: 10px;
            width: 60%;
            max-width: 800px;
            position: relative;
            animation: slideDown 0.3s ease-out;
        }
        
        .close-modal {
            position: absolute;
            right: 25px;
            top: 15px;
            color: #8b4513;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .modal-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .modal-title {
            color: #3e2b1b;
            font-size: 28px;
            margin-bottom: 15px;
        }
        
        .modal-description {
            color: #4a3b2f;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .modal-btn-buy {
            background: #8b4513;
            color: white;
        }
        
        .modal-btn-close {
            background: #d4a574;
            color: #3e2b1b;
        }
        
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* ===== МЕДИА-ЗАПРОСЫ - ДЕМОНСТРАЦИЯ АДАПТИВНОСТИ ===== */
        
        /* ПЛАНШЕТЫ (768px - 1024px) */
        @media (max-width: 1024px) {
            .slider-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .exhibitions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .modal-content {
                width: 80%;
                margin: 10% auto;
            }
            
            body {
                font-size: 15px;
            }
            
            .logo span {
                font-size: 20px;
            }
        }
        
        /* МОБИЛЬНЫЕ УСТРОЙСТВА (до 768px) */
        @media (max-width: 768px) {
            /* Верхняя панель */
            .top-bar .container {
                flex-direction: column;
                text-align: center;
            }
            
            /* Хедер */
            .header-main .container {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                justify-content: center;
            }
            
            .search-area {
                justify-content: center;
                width: 100%;
            }
            
            .search-form {
                width: 100%;
                max-width: 300px;
            }
            
            .search-form input {
                flex: 1;
                width: auto;
            }
            
            /* Навигация */
            .nav-list {
                flex-direction: column;
            }
            
            .nav-item {
                width: 100%;
            }
            
            .nav-link {
                text-align: center;
                border-right: none;
                border-bottom: 1px solid #5e4a38;
            }
            
            .submenu {
                position: static;
                width: 100%;
                display: none;
            }
            
            .nav-item:hover .submenu {
                display: block;
            }
            
            /* Слайдер */
            .slider-grid {
                grid-template-columns: 1fr;
            }
            
            .slide {
                max-width: 400px;
                margin: 0 auto;
            }
            
            /* Сетка выставок */
            .exhibitions-grid {
                grid-template-columns: 1fr;
            }
            
            .exhibition-card {
                max-width: 400px;
                margin: 0 auto;
                width: 100%;
            }
            
            /* Модальное окно */
            .modal-content {
                width: 95%;
                margin: 15% auto;
                padding: 20px;
            }
            
            .modal-title {
                font-size: 24px;
            }
            
            .modal-description {
                font-size: 14px;
            }
            
            .modal-btn {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            /* Заголовки */
            h1 {
                font-size: 28px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            h3 {
                font-size: 20px;
            }
            
            /* Футер */
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .subscribe-form {
                justify-content: center;
            }
            
            .social-icons {
                justify-content: center;
            }
            
            .btn-ticket {
                padding: 8px 20px;
                font-size: 14px;
            }
        }
        
        /* ОЧЕНЬ МАЛЕНЬКИЕ ЭКРАНЫ (до 480px) */
        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            body {
                font-size: 14px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            h2 {
                font-size: 20px;
            }
            
            h3 {
                font-size: 18px;
            }
            
            .logo span {
                font-size: 16px;
            }
            
            .logo-img {
                width: 40px;
                height: 40px;
            }
            
            .search-form input {
                padding: 8px 12px;
                font-size: 14px;
            }
            
            .search-form button {
                padding: 8px 12px;
                font-size: 12px;
            }
            
            .tickets-link {
                padding: 5px 12px;
                font-size: 12px;
            }
            
            .btn-ticket {
                padding: 6px 16px;
                font-size: 12px;
            }
            
            .visitors-block, .news-block {
                padding: 20px;
            }
            
            .exhibition-info {
                padding: 15px;
            }
            
            .exhibition-info h4 {
                font-size: 16px;
            }
            
            .exhibition-info p {
                font-size: 13px;
            }
            
            .modal-buttons {
                flex-direction: column;
            }
            
            .modal-btn {
                text-align: center;
            }
            
            .partners {
                gap: 20px;
            }
            
            .partner-logo {
                width: 100px;
                height: 50px;
            }
        }
        
        /* ДЕМОНСТРАЦИОННАЯ ПОДСКАЗКА ДЛЯ ПРОВЕРКИ АДАПТИВНОСТИ */
        .adaptive-indicator {
            position: fixed;
            bottom: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            z-index: 9999;
            pointer-events: none;
        }
    
    </style>
</head>
<body>
    <!-- Демонстрационный индикатор текущего разрешения -->
    <div class="adaptive-indicator"></div>

    <div class="top-bar">
        <div class="container">
            <div><?php echo $currentLang === 'en' ? 'Historical Museum · Yaroslavl, Dobrohotova, 10' : 'Исторический музей · Ярославль, Доброхотова, 10'; ?></div>
            <a href="#" class="accessibility-link"><?php echo $currentLang === 'en' ? 'Accessibility version' : 'Версия для слабовидящих'; ?></a>
            <a href="<?php echo getLanguageSwitchUrl($currentLang === 'ru' ? 'en' : 'ru'); ?>" class="language-link"><?php echo $currentLang === 'ru' ? 'English' : 'Русский'; ?></a>
        </div>
    </div>

    <header class="header-main">
        <div class="container">
            <a href="index.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" style="text-decoration: none">
                <div class="logo">
                    <div class="logo-img">
                        <img src="images/logo.png" alt="Logo">
                    </div>
                    <span><?php echo $currentLang === 'en' ? 'Museum of Great History' : 'Музей великой истории'; ?></span>
                </div>
            </a>
            <div class="search-area">
                <div class="search-form">
                    <input type="text" placeholder="<?php echo $currentLang === 'en' ? 'Search website' : 'Поиск по сайту'; ?>">
                    <button><?php echo $currentLang === 'en' ? 'Search' : 'Найти'; ?></button>
                </div>
                <a href="checkout.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="tickets-link"><?php echo $currentLang === 'en' ? 'Book tickets' : 'Забронировать билеты'; ?></a>
            </div>
        </div>
    </header>

    <nav class="nav-menu">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'About Museum' : 'О музее'; ?></a>
                    <ul class="submenu">
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'History' : 'История'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Building' : 'Здание'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Mission' : 'Миссия'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Management' : 'Дирекция'; ?></a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="poster.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="nav-link"><?php echo $currentLang === 'en' ? 'Exhibitions' : 'Экспозиции'; ?></a>
                    <ul class="submenu">
                        <li><a href="poster.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>"><?php echo $currentLang === 'en' ? 'All Exhibitions' : 'Все выставки'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Permanent' : 'Постоянные'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Temporary' : 'Временные'; ?></a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Collections' : 'Коллекции'; ?></a>
                    <ul class="submenu">
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Catalog' : 'Каталог'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Filter by Era' : 'Фильтр по эпохе'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Materials' : 'Материалы'; ?></a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Visitors' : 'Посетителям'; ?></a>
                    <ul class="submenu">
                        <li><a href="checkout.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>"><?php echo $currentLang === 'en' ? 'Tickets' : 'Билеты'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Hours' : 'Часы работы'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Rules' : 'Правила'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Map' : 'Карта проезда'; ?></a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Science & Education' : 'Наука и образование'; ?></a>
                    <ul class="submenu">
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Lectures' : 'Лекции'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Competitions' : 'Конкурсы'; ?></a></li>
                        <li><a href="#"><?php echo $currentLang === 'en' ? 'Publications' : 'Публикации'; ?></a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div id="exhibitionModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modalContent"><div class="modal-loading"><?php echo $currentLang === 'en' ? 'Loading...' : 'Загрузка...'; ?></div></div>
        </div>
    </div>

    <section class="slider">
        <div class="container">
            <h2 style="margin-bottom: 24px; color: #3e2b1b;"><?php echo $currentLang === 'en' ? 'Featured Exhibitions & Events' : 'Главные выставки и события'; ?></h2>
            <div class="slider-grid">
                <?php if (!empty($sliderExhibitions)): ?>
                    <?php foreach ($sliderExhibitions as $exhibition): ?>
                    <div class="slide" onclick="showExhibitionDetails(<?php echo $exhibition['exhib_id']; ?>)">
                        <div class="slide-img">
                            <img src="<?php echo htmlspecialchars($exhibition['exhib_image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($exhibition['exhib_name']); ?>">
                        </div>
                        <h3><?php echo htmlspecialchars($exhibition['exhib_name']); ?></h3>
                        <p><?php echo htmlspecialchars($exhibition['exhib_description']); ?></p>
                        <button class="btn-ticket" onclick="event.stopPropagation(); window.location.href='checkout.php?exhib_id=<?php echo $exhibition['exhib_id']; ?><?php echo $currentLang === 'en' ? '&lang=en' : ''; ?>'">
                            <?php echo $currentLang === 'en' ? 'Book tickets' : 'Забронировать билет'; ?>
                        </button>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo $currentLang === 'en' ? 'No exhibitions available' : 'Нет доступных выставок'; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="container two-columns">
        <div class="visitors-block">
            <h2><?php echo $currentLang === 'en' ? 'Visitor Information' : 'Посетителям'; ?></h2>
            <p><strong><?php echo $currentLang === 'en' ? 'Opening Hours:' : 'Часы работы:'; ?></strong> <?php echo $currentLang === 'en' ? 'Daily 10:00 AM – 7:00 PM, Thu 11:00 AM – 9:00 PM' : 'ежедневно 10:00–19:00, чт 11:00–21:00'; ?></p>
            <p><strong><?php echo $currentLang === 'en' ? 'Ticket Office' : 'Касса'; ?></strong> <?php echo $currentLang === 'en' ? 'closes 1 hour before closing.' : 'закрывается за 1 час.'; ?></p>
            <p><strong><?php echo $currentLang === 'en' ? 'Ticket Prices:' : 'Стоимость билетов:'; ?></strong> <?php echo $currentLang === 'en' ? 'from 300 RUB, discounted categories available.' : 'от 300 ₽, льготные категории.'; ?></p>
            <p><strong><?php echo $currentLang === 'en' ? 'Rules:' : 'Правила посещения:'; ?></strong> <?php echo $currentLang === 'en' ? 'Free luggage storage, no flash photography.' : 'бесплатный багаж, запрет на фото со вспышкой.'; ?></p>
            <div class="info-row">
                <a href="#" class="btn-ticket" style="background: #5e2e1c;"><?php echo $currentLang === 'en' ? 'Book Guided Tour' : 'Заказать экскурсию'; ?></a>
                <a href="#" style="color: #8b1e1e; margin-left: 20px; align-self: center;"><?php echo $currentLang === 'en' ? 'Map & Directions' : 'Карта проезда'; ?></a>
            </div>
        </div>
        <div class="news-block">
            <h2 style="color: #5e2e1c;"><?php echo $currentLang === 'en' ? 'News' : 'Новости'; ?></h2>
            <ul class="news-list">
                <li><strong><?php echo $currentLang === 'en' ? 'March 15' : '15 марта'; ?></strong> — <?php echo $currentLang === 'en' ? 'Exhibition "The Romanovs" Opening' : 'Открытие выставки «Романовы»'; ?></li>
                <li><strong><?php echo $currentLang === 'en' ? 'March 10' : '10 марта'; ?></strong> — <?php echo $currentLang === 'en' ? 'Lecture "Archaeology of Moscow Region"' : 'Лекция «Археология Подмосковья»'; ?></li>
                <li><strong><?php echo $currentLang === 'en' ? 'March 5' : '5 марта'; ?></strong> — <?php echo $currentLang === 'en' ? 'Young Historians Competition' : 'Конкурс юных историков'; ?></li>
                <li><strong><?php echo $currentLang === 'en' ? 'February 28' : '28 февраля'; ?></strong> — <?php echo $currentLang === 'en' ? 'New Acquisitions to Collections' : 'Новое поступление в фонды'; ?></li>
            </ul>
            <a href="#" class="all-news-link"><?php echo $currentLang === 'en' ? 'All News →' : 'Все новости →'; ?></a>
        </div>
    </div>

    <div class="container">
        <h2 style="margin: 30px 0 20px; color: #3e2b1b;"><?php echo $currentLang === 'en' ? 'Popular Exhibitions' : 'Популярные выставки'; ?></h2>
        <div class="exhibitions-grid">
            <?php if (!empty($popularExhibitions)): ?>
                <?php foreach ($popularExhibitions as $exhibition): ?>
                <div class="exhibition-card" onclick="showExhibitionDetails(<?php echo $exhibition['exhib_id']; ?>)">
                    <div class="exhibition-img">
                        <img src="<?php echo htmlspecialchars($exhibition['exhib_image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($exhibition['exhib_name']); ?>">
                    </div>
                    <div class="exhibition-info">
                        <h4><?php echo htmlspecialchars($exhibition['exhib_name']); ?></h4>
                        <p><?php echo htmlspecialchars($exhibition['exhib_description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><?php echo $currentLang === 'en' ? 'No exhibitions available' : 'Нет доступных выставок'; ?></p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h4 style="color: #e0b081;"><?php echo $currentLang === 'en' ? 'Historical Museum' : 'Исторический музей'; ?></h4>
                    <p>© 2026, <?php echo $currentLang === 'en' ? 'all rights reserved' : 'все права защищены'; ?></p>
                    <a href="#" class="map-link"><?php echo $currentLang === 'en' ? 'Sitemap' : 'Карта сайта'; ?></a>
                </div>
                <div class="footer-col">
                    <h4><?php echo $currentLang === 'en' ? 'Newsletter' : 'Подписка на новости'; ?></h4>
                    <div class="subscribe-form">
                        <input type="email" placeholder="<?php echo $currentLang === 'en' ? 'Your email' : 'Ваш e-mail'; ?>">
                        <button><?php echo $currentLang === 'en' ? 'Subscribe' : 'Подписаться'; ?></button>
                    </div>
                </div>
                <div class="footer-col">
                    <h4><?php echo $currentLang === 'en' ? 'Follow Us' : 'Мы в соцсетях'; ?></h4>
                    <div class="social-icons">
                        <div class="social-icon"><a href="#"><img src="images/VK-logo.png" alt="VK"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Max_logo_2025.png" alt="MAX"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Odnoklassniki.png" alt="OK"></a></div>
                    </div>
                </div>
            </div>
            <div class="partners">
                <div class="partner-logo"><a href="#"><img src="images/rio.png" alt="RIO"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/edu.png" alt="Edu"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/ivi-ran.png" alt="IVI"></a></div>
            </div>
        </div>
    </footer>

    <script>
    var modal = document.getElementById("exhibitionModal");
    var modalContent = document.getElementById("modalContent");
    var span = document.getElementsByClassName("close-modal")[0];
    var currentLang = "<?php echo $currentLang; ?>";
    
    span.onclick = function() { modal.style.display = "none"; }
    window.onclick = function(event) { if (event.target == modal) modal.style.display = "none"; }
    
    function closeModal() { modal.style.display = "none"; }
    
    function showExhibitionDetails(exhibitionId) {
        modal.style.display = "block";
        modalContent.innerHTML = '<div class="modal-loading">' + (currentLang === 'en' ? 'Loading...' : 'Загрузка...') + '</div>';
        
        $.ajax({
            url: 'handlers/get_exhibition_details.php',
            type: 'GET',
            data: { id: exhibitionId, lang: currentLang },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    var html = '<img src="' + data.image_path + '" alt="' + data.name + '" class="modal-image">';
                    html += '<h2 class="modal-title">' + data.name + '</h2>';
                    html += '<div class="modal-description">' + data.description_long + '</div>';
                    html += '<div class="modal-buttons">';
                    if (currentLang === 'en') {
                        html += '<a href="checkout.php?exhib_id=' + data.id + '&lang=en" class="modal-btn modal-btn-buy">Book Tickets</a>';
                    } else {
                        html += '<a href="checkout.php?exhib_id=' + data.id + '" class="modal-btn modal-btn-buy">Купить билет</a>';
                    }
                    html += '<button class="modal-btn modal-btn-close" onclick="closeModal()">' + (currentLang === 'en' ? 'Close' : 'Закрыть') + '</button>';
                    html += '</div>';
                    modalContent.innerHTML = html;
                } else {
                    modalContent.innerHTML = '<div class="modal-loading">' + (currentLang === 'en' ? 'Error loading data' : 'Ошибка загрузки данных') + '</div>';
                }
            },
            error: function() {
                modalContent.innerHTML = '<div class="modal-loading">' + (currentLang === 'en' ? 'Error loading data' : 'Ошибка при загрузке данных') + '</div>';
            }
        });
    }
    
    $(document).on('click', '.btn-ticket', function(event) { event.stopPropagation(); });
    </script>
</body>
</html>