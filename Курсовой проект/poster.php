<?php
require_once 'config/database.php';
$allExhibitions = getAllExhibitions($pdo);
$currentLang = getCurrentLang();
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'default';

if ($sortBy === 'name_asc') {
    usort($allExhibitions, function($a, $b) {
        return strcmp($a['exhib_name'], $b['exhib_name']);
    });
} elseif ($sortBy === 'name_desc') {
    usort($allExhibitions, function($a, $b) {
        return strcmp($b['exhib_name'], $a['exhib_name']);
    });
}
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $currentLang === 'en' ? 'Exhibitions - Historical Museum' : 'Афиша выставок - Исторический музей'; ?></title>
    <meta name="description" content="Забронировать билеты в исторический музей Ярославля. Выбор даты и времени посещения. Льготные билеты, Пушкинская карта.">
    <meta name="keywords" content="билеты в музей, купить билет в музей, расписание музеев, экскурсии в музее, музей для детей, бронирование билетов">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/sub.css">
    <script type="text/javascript" src="js/jquery.js"></script>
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
                    <div class="logo-img" style="background: #b87333; width: 50px; height: 50px; border-radius: 50%;"><img src="images/logo.png"></div>
                    <span><?php echo $currentLang === 'en' ? 'Museum of Great History' : 'Музей великой истории'; ?></span>
                </div>
            </a>
            <div class="search-area">
                <div class="search-form">
                    <input type="text" id="searchInput" placeholder="<?php echo $currentLang === 'en' ? 'Search exhibitions...' : 'Поиск по выставкам...'; ?>">
                    <button onclick="searchExhibitions()"><?php echo $currentLang === 'en' ? 'Search' : 'Найти'; ?></button>
                </div>
                <a href="checkout.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="tickets-link"><?php echo $currentLang === 'en' ? 'Book tickets' : 'Забронировать билеты'; ?></a>
            </div>
        </div>
    </header>

    <nav class="nav-menu">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="index.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="nav-link"><?php echo $currentLang === 'en' ? 'Home' : 'Главная'; ?></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'About Museum' : 'О музее'; ?></a>
                    <ul class="submenu"><li><a href="#"><?php echo $currentLang === 'en' ? 'History' : 'История'; ?></a></li></ul>
                </li>
                <li class="nav-item"><a href="poster.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="nav-link" style="background: #5e3a2a;"><?php echo $currentLang === 'en' ? 'Exhibitions' : 'Экспозиции'; ?></a>
                    <ul class="submenu"><li><a href="poster.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>"><?php echo $currentLang === 'en' ? 'All Exhibitions' : 'Все выставки'; ?></a></li></ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Collections' : 'Коллекции'; ?></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Visitors' : 'Посетителям'; ?></a>
                    <ul class="submenu"><li><a href="checkout.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>"><?php echo $currentLang === 'en' ? 'Tickets' : 'Билеты'; ?></a></li></ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Science & Education' : 'Наука и образование'; ?></a></li>
            </ul>
        </div>
    </nav>

    <div class="breadcrumbs">
        <div class="container">
            <a href="index.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>"><?php echo $currentLang === 'en' ? 'Home' : 'Главная'; ?></a> › <span><?php echo $currentLang === 'en' ? 'Exhibitions' : 'Экспозиции и выставки'; ?></span>
        </div>
    </div>

    <div id="exhibitionModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modalContent"><div class="modal-loading"><?php echo $currentLang === 'en' ? 'Loading...' : 'Загрузка...'; ?></div></div>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title"><?php echo $currentLang === 'en' ? 'All Exhibitions' : 'Все выставки и экспозиции'; ?></h1>
        
        <div class="filter-bar">
            <div class="filter-group">
                <label><?php echo $currentLang === 'en' ? 'Sort by:' : 'Сортировка:'; ?></label>
                <select id="sortSelect" class="filter-select" onchange="applyFilters()">
                    <option value="default" <?php echo $sortBy == 'default' ? 'selected' : ''; ?>><?php echo $currentLang === 'en' ? 'Default' : 'По умолчанию'; ?></option>
                    <option value="name_asc" <?php echo $sortBy == 'name_asc' ? 'selected' : ''; ?>><?php echo $currentLang === 'en' ? 'Name (A-Z)' : 'Название (А-Я)'; ?></option>
                    <option value="name_desc" <?php echo $sortBy == 'name_desc' ? 'selected' : ''; ?>><?php echo $currentLang === 'en' ? 'Name (Z-A)' : 'Название (Я-А)'; ?></option>
                </select>
            </div>
            <div class="filter-group">
                <label><?php echo $currentLang === 'en' ? 'Show:' : 'Показывать:'; ?></label>
                <select id="perPageSelect" class="filter-select">
                    <option value="6">6 <?php echo $currentLang === 'en' ? 'exhibitions' : 'выставок'; ?></option>
                    <option value="9">9 <?php echo $currentLang === 'en' ? 'exhibitions' : 'выставок'; ?></option>
                    <option value="12">12 <?php echo $currentLang === 'en' ? 'exhibitions' : 'выставок'; ?></option>
                    <option value="all"><?php echo $currentLang === 'en' ? 'All exhibitions' : 'Все выставки'; ?></option>
                </select>
            </div>
        </div>

        <div id="exhibitionsGrid" class="event-grid"></div>
        <div id="pagination" class="pagination"></div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div><h4 style="color: #e0b081;"><?php echo $currentLang === 'en' ? 'Historical Museum' : 'Исторический музей'; ?></h4><p>© 2026, <?php echo $currentLang === 'en' ? 'all rights reserved' : 'все права защищены'; ?></p><a href="#" class="map-link"><?php echo $currentLang === 'en' ? 'Sitemap' : 'Карта сайта'; ?></a></div>
                <div><h4><?php echo $currentLang === 'en' ? 'Newsletter' : 'Подписка на новости'; ?></h4><div class="subscribe-form"><input type="email" placeholder="<?php echo $currentLang === 'en' ? 'Your email' : 'Ваш e-mail'; ?>"><button><?php echo $currentLang === 'en' ? 'Subscribe' : 'Подписаться'; ?></button></div></div>
                <div><h4><?php echo $currentLang === 'en' ? 'Follow Us' : 'Мы в соцсетях'; ?></h4><div class="social-icons"><div class="social-icon"><a href="#"><img src="images/VK-logo.png" alt="VK"></a></div><div class="social-icon"><a href="#"><img src="images/Max_logo_2025.png" alt="MAX"></a></div><div class="social-icon"><a href="#"><img src="images/Odnoklassniki.png" alt="OK"></a></div></div></div>
            </div>
            <div class="partners"><div class="partner-logo"><a href="#"><img src="images/rio.png" alt="RIO"></a></div><div class="partner-logo"><a href="#"><img src="images/edu.png" alt="Edu"></a></div><div class="partner-logo"><a href="#"><img src="images/ivi-ran.png" alt="IVI"></a></div></div>
        </div>
    </footer>

    <script>
        const exhibitionsData = <?php echo json_encode($allExhibitions); ?>;
        let currentPage = 1;
        let itemsPerPage = 9;
        var currentLang = "<?php echo $currentLang; ?>";
        var modal = document.getElementById('exhibitionModal');
        var modalContent = document.getElementById('modalContent');
        var span = document.getElementsByClassName('close-modal')[0];
        if (span) span.onclick = function() { modal.style.display = 'none'; }
        window.onclick = function(event) { if (event.target == modal) modal.style.display = 'none'; }
        function closeModal() { modal.style.display = 'none'; }
        
        function displayExhibitions() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const perPageSelect = document.getElementById('perPageSelect');
            itemsPerPage = perPageSelect.value === 'all' ? exhibitionsData.length : parseInt(perPageSelect.value);
            let filteredData = exhibitionsData.filter(exhibition => 
                exhibition.exhib_name.toLowerCase().includes(searchTerm) ||
                exhibition.exhib_description.toLowerCase().includes(searchTerm));
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = filteredData.slice(startIndex, endIndex);
            const grid = document.getElementById('exhibitionsGrid');
            if (paginatedData.length === 0) {
                grid.innerHTML = '<div class="no-results">' + (currentLang === 'en' ? 'No results found' : 'По вашему запросу ничего не найдено') + '</div>';
                document.getElementById('pagination').innerHTML = '';
                return;
            }
            let html = '';
            paginatedData.forEach(exhibition => {
                const shortDesc = exhibition.exhib_description.length > 100 ? exhibition.exhib_description.substring(0, 100) + '...' : exhibition.exhib_description;
                html += `<div class="event-card" onclick="showExhibitionDetails(${exhibition.exhib_id})">
                    <div class="event-img"><img src="${exhibition.exhib_image_path}" alt="${exhibition.exhib_name}"></div>
                    <div class="event-content">
                        <span class="event-type">${currentLang === 'en' ? 'Exhibition' : 'Выставка'}</span>
                        <h3 class="event-title">${escapeHtml(exhibition.exhib_name)}</h3>
                        <div class="event-description">${escapeHtml(shortDesc)}</div>
                        <button class="btn-buy" onclick="event.stopPropagation(); window.location.href='checkout.php?exhib_id=${exhibition.exhib_id}${currentLang === 'en' ? '&lang=en' : ''}'">${currentLang === 'en' ? 'Book Tickets' : 'Забронировать билет'}</button>
                    </div>
                </div>`;
            });
            grid.innerHTML = html;
            displayPagination(filteredData.length);
        }
        
        function displayPagination(totalItems) {
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const paginationDiv = document.getElementById('pagination');
            if (totalPages <= 1) { paginationDiv.innerHTML = ''; return; }
            let html = '';
            if (currentPage > 1) html += `<a href="#" onclick="changePage(${currentPage - 1}); return false;">« ${currentLang === 'en' ? 'Previous' : 'Предыдущая'}</a>`;
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) html += `<span class="active">${i}</span>`;
                else html += `<a href="#" onclick="changePage(${i}); return false;">${i}</a>`;
            }
            if (currentPage < totalPages) html += `<a href="#" onclick="changePage(${currentPage + 1}); return false;">${currentLang === 'en' ? 'Next' : 'Следующая'} »</a>`;
            paginationDiv.innerHTML = html;
        }
        
        function changePage(page) { currentPage = page; displayExhibitions(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
        function applyFilters() { const sortBy = document.getElementById('sortSelect').value; window.location.href = 'poster.php?sort=' + sortBy + '&lang=' + currentLang; }
        function searchExhibitions() { currentPage = 1; displayExhibitions(); }
        function escapeHtml(text) { const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        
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
                        html += '<a href="checkout.php?exhib_id=' + data.id + (currentLang === 'en' ? '&lang=en' : '') + '" class="modal-btn modal-btn-buy">' + (currentLang === 'en' ? 'Book Tickets' : 'Забронировать билет') + '</a>';
                        html += '<button class="modal-btn modal-btn-close" onclick="closeModal()">' + (currentLang === 'en' ? 'Close' : 'Закрыть') + '</button>';
                        html += '</div>';
                        modalContent.innerHTML = html;
                    } else {
                        modalContent.innerHTML = '<div class="modal-loading">' + (currentLang === 'en' ? 'Error loading data' : 'Ошибка загрузки данных') + '</div>';
                    }
                },
                error: function() { modalContent.innerHTML = '<div class="modal-loading">' + (currentLang === 'en' ? 'Error loading data' : 'Ошибка при загрузке данных') + '</div>'; }
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            displayExhibitions();
            document.getElementById('perPageSelect').addEventListener('change', function() { currentPage = 1; displayExhibitions(); });
            document.getElementById('searchInput').addEventListener('keypress', function(e) { if (e.key === 'Enter') searchExhibitions(); });
        });
    </script>
</body>
</html>