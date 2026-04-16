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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $currentLang === 'en' ? 'Home - Historical Museum' : 'Главная - Исторический музей'; ?></title>
    <meta name="description" content="Исторический музей в Ярославле: режим работы, стоимость билетов, афиша выставок. Бронирование билетов онлайн. Официальный сайт.">
    <meta name="keywords" content="исторический музей Ярославль, музей истории, билеты в музей, выставки Ярославль">
    <link rel="stylesheet" href="styles/main.css">
    <script type="text/javascript" src="js/jquery.js"></script>
    <style>
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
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
                    <div class="logo-img" style="background: #b87333; width: 50px; height: 50px; border-radius: 50%;">
                        <img src="images/logo.png">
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
                        <button class="btn-ticket" onclick="event.stopPropagation(); 
                        window.location.href='checkout.php?exhib_id=<?php echo $exhibition['exhib_id']; ?>
                        <?php echo $currentLang === 'en' ? '&lang=en' : ''; ?>'">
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
            <p><strong><?php echo $currentLang === 'en' ? 'Ticket Prices:' : 'Стоимость билетов:'; ?></strong> <?php echo $currentLang === 'en' ? 'from 300 RUB, discounted categories available. Ask about Pushkin Card when purchasing specific tickets.' : 'от 300 ₽, льготные категории. О работе Пушкинской карты узнавайте при покупке конкретного билета.'; ?></p>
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
                <div>
                    <h4 style="color: #e0b081;"><?php echo $currentLang === 'en' ? 'Historical Museum' : 'Исторический музей'; ?></h4>
                    <p>© 2026, <?php echo $currentLang === 'en' ? 'all rights reserved' : 'все права защищены'; ?></p>
                    <a href="#" class="map-link"><?php echo $currentLang === 'en' ? 'Sitemap' : 'Карта сайта'; ?></a>
                </div>
                <div>
                    <h4><?php echo $currentLang === 'en' ? 'Newsletter' : 'Подписка на новости'; ?></h4>
                    <div class="subscribe-form">
                        <input type="email" placeholder="<?php echo $currentLang === 'en' ? 'Your email' : 'Ваш e-mail'; ?>">
                        <button><?php echo $currentLang === 'en' ? 'Subscribe' : 'Подписаться'; ?></button>
                    </div>
                </div>
                <div>
                    <h4><?php echo $currentLang === 'en' ? 'Follow Us' : 'Мы в соцсетях'; ?></h4>
                    <div class="social-icons">
                        <div class="social-icon"><a href="#"><img src="images/VK-logo.png" alt="ВК"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Max_logo_2025.png" alt="MAX"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Odnoklassniki.png" alt="Одноклассники"></a></div>
                    </div>
                </div>
            </div>

            <div class="partners">
                <div class="partner-logo"><a href="#"><img src="images/rio.png" alt="Российское Историческое Общество"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/edu.png" alt="Министерство образования"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/ivi-ran.png" alt="Институт Всемирной Истории"></a></div>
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