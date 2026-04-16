<?php
require_once 'config/database.php';
$selectedExhibitionId = isset($_GET['exhib_id']) ? (int)$_GET['exhib_id'] : null;
$allExhibitions = getAllExhibitions($pdo);
$currentLang = getCurrentLang();
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $currentLang === 'en' ? 'Ticket Booking - Historical Museum' : 'Бронирование билетов - Исторический музей'; ?></title>
    <meta name="description" content="Забронировать билеты в исторический музей. Выбор даты и времени посещения. Льготные билеты, Пушкинская карта.">
    <meta name="keywords" content="билеты в музей, купить билет в музей, расписание музеев, экскурсии в музее, музей для детей, бронирование билетов">
    <link rel="stylesheet" href="styles/main.css">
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
                <li class="nav-item"><a href="index.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="nav-link"><?php echo $currentLang === 'en' ? 'Home' : 'Главная'; ?></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'About Museum' : 'О музее'; ?></a></li>
                <li class="nav-item"><a href="poster.php<?php echo $currentLang === 'en' ? '?lang=en' : ''; ?>" class="nav-link"><?php echo $currentLang === 'en' ? 'Exhibitions' : 'Экспозиции'; ?></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><?php echo $currentLang === 'en' ? 'Visitors' : 'Посетителям'; ?></a></li>
            </ul>
        </div>
    </nav>

    <div id="bookingModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <span class="close-modal"></span>
            <div id="bookingModalContent"><div class="modal-loading"><?php echo $currentLang === 'en' ? 'Loading...' : 'Загрузка...'; ?></div></div>
        </div>
    </div>

    <main class="container" style="min-height: 500px; padding: 40px 0;">
        <h1 style="color: #3e2b1b; margin-bottom: 30px;"><?php echo $currentLang === 'en' ? 'Ticket Booking' : 'Бронирование билетов'; ?></h1>
        <div id="availabilityMessage" class="availability-message"></div>
        <div class="checkout-form">
            <form id="bookingForm">
                <div class="form-group">
                    <label for="exhibition"><?php echo $currentLang === 'en' ? 'Select Exhibition:' : 'Выберите выставку:'; ?></label>
                    <select name="exhibition_id" id="exhibition" required class="form-control" onchange="checkAvailability()">
                        <option value="">-- <?php echo $currentLang === 'en' ? 'Select Exhibition' : 'Выберите выставку'; ?> --</option>
                        <?php foreach ($allExhibitions as $exhibition): ?>
                            <option value="<?php echo $exhibition['exhib_id']; ?>" <?php echo ($selectedExhibitionId == $exhibition['exhib_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($exhibition['exhib_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label><?php echo $currentLang === 'en' ? 'Ticket Type:' : 'Тип билета:'; ?></label>
                    <div class="ticket-type-grid">
                        <div class="ticket-type-item"><label><input type="number" class="ticket-quantity" data-ticket-type="adult" data-ticket-name="<?php echo $currentLang === 'en' ? 'Adult' : 'Взрослый'; ?>" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> <?php echo $currentLang === 'en' ? 'Adult' : 'Взрослый'; ?></label></div>
                        <div class="ticket-type-item"><label><input type="number" class="ticket-quantity" data-ticket-type="child" data-ticket-name="<?php echo $currentLang === 'en' ? 'Child' : 'Детский'; ?>" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> <?php echo $currentLang === 'en' ? 'Child (under 14)' : 'Детский (до 14 лет)'; ?></label></div>
                        <div class="ticket-type-item"><label><input type="number" class="ticket-quantity" data-ticket-type="student" data-ticket-name="<?php echo $currentLang === 'en' ? 'Student' : 'Студенческий'; ?>" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> <?php echo $currentLang === 'en' ? 'Student' : 'Студенческий'; ?></label></div>
                        <div class="ticket-type-item"><label><input type="number" class="ticket-quantity" data-ticket-type="pensioner" data-ticket-name="<?php echo $currentLang === 'en' ? 'Senior' : 'Пенсионный'; ?>" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> <?php echo $currentLang === 'en' ? 'Senior' : 'Пенсионный'; ?></label></div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="visit_date"><?php echo $currentLang === 'en' ? 'Visit Date:' : 'Дата посещения:'; ?></label>
                    <input type="date" id="visit_date" name="visit_date" required value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="visit_time"><?php echo $currentLang === 'en' ? 'Visit Time:' : 'Время посещения:'; ?></label>
                    <select id="visit_time" name="visit_time" required class="form-control">
                        <option value="10:00">10:00</option><option value="11:00">11:00</option><option value="12:00">12:00</option>
                        <option value="13:00">13:00</option><option value="14:00">14:00</option><option value="15:00">15:00</option>
                        <option value="16:00">16:00</option><option value="17:00">17:00</option><option value="18:00">18:00</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="full_name"><?php echo $currentLang === 'en' ? 'Full Name:' : 'ФИО:'; ?></label>
                    <input type="text" id="full_name" name="full_name" required class="form-control" placeholder="<?php echo $currentLang === 'en' ? 'Ivan Ivanov' : 'Иванов Иван Иванович'; ?>">
                </div>
                <div class="form-group">
                    <label for="phone"><?php echo $currentLang === 'en' ? 'Phone:' : 'Телефон:'; ?></label>
                    <input type="tel" id="phone" name="phone" required class="form-control" placeholder="+7 (999) 123-45-67">
                </div>
                <div class="form-group">
                    <label for="email"><?php echo $currentLang === 'en' ? 'Email:' : 'Электронная почта:'; ?></label>
                    <input type="email" id="email" name="email" required class="form-control" placeholder="example@mail.ru">
                </div>
                <div class="ticket-summary" id="ticketSummary">
                    <h3><?php echo $currentLang === 'en' ? 'Selected Tickets:' : 'Выбранные билеты:'; ?></h3>
                    <div id="selectedTicketsList"></div>
                    <div class="total-tickets" id="totalTickets"><?php echo $currentLang === 'en' ? 'Total tickets: 0' : 'Всего билетов: 0'; ?></div>
                </div>
                <button type="button" class="btn-submit" id="bookBtn"><?php echo $currentLang === 'en' ? 'Book Now' : 'Забронировать'; ?></button>
            </form>
        </div>
        <div style="margin-top: 30px; color: #666; font-size: 14px;">
            <p><?php echo $currentLang === 'en' ? '* Discounted tickets are available upon presentation of relevant documents' : '* Льготные билеты доступны только при предъявлении соответствующих документов'; ?></p>
            <p><?php echo $currentLang === 'en' ? '* Pushkin Card is accepted' : '* Действует Пушкинская карта'; ?></p>
            <p><?php echo $currentLang === 'en' ? '* Booking is free. Payment is made at the museum ticket office on the day of visit' : '* Бронирование бесплатное. Оплата производится в кассе музея в день посещения'; ?></p>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div><h4 style="color: #e0b081;"><?php echo $currentLang === 'en' ? 'Historical Museum' : 'Исторический музей'; ?></h4><p>© 2026, <?php echo $currentLang === 'en' ? 'all rights reserved' : 'все права защищены'; ?></p></div>
                <div><h4><?php echo $currentLang === 'en' ? 'Contacts' : 'Контакты'; ?></h4><p><?php echo $currentLang === 'en' ? 'Yaroslavl, Dobrohotova St., 10' : 'г. Ярославль, ул. Доброхотова, 10'; ?></p><p><?php echo $currentLang === 'en' ? 'Phone: +7 (4852) 00-00-00' : 'Телефон: +7 (4852) 00-00-00'; ?></p></div>
                <div><h4><?php echo $currentLang === 'en' ? 'Follow Us' : 'Мы в соцсетях'; ?></h4><div class="social-icons"><div class="social-icon"><a href="#"><img src="images/VK-logo.png" alt="VK"></a></div><div class="social-icon"><a href="#"><img src="images/Max_logo_2025.png" alt="MAX"></a></div><div class="social-icon"><a href="#"><img src="images/Odnoklassniki.png" alt="OK"></a></div></div></div>
            </div>
        </div>
    </footer>

    <script>
    var currentLang = "<?php echo $currentLang; ?>";
    var modal = document.getElementById('bookingModal');
    var modalContent = document.getElementById('bookingModalContent');
    var span = document.getElementsByClassName('close-modal')[0];
    if (span) span.onclick = function() { modal.style.display = 'none'; }
    window.onclick = function(event) { if (event.target == modal) modal.style.display = 'none'; }
    function closeBookingModal() { modal.style.display = 'none'; }
    
    function getTotalTickets() {
        let total = 0;
        document.querySelectorAll('.ticket-quantity').forEach(input => { total += parseInt(input.value) || 0; });
        return total;
    }
    
    function updateTicketSummary() {
        const selectedTickets = [];
        let total = 0;
        document.querySelectorAll('.ticket-quantity').forEach(input => {
            const count = parseInt(input.value) || 0;
            const ticketName = input.getAttribute('data-ticket-name');
            if (count > 0) { selectedTickets.push({ name: ticketName, count: count }); total += count; }
        });
        const listContainer = document.getElementById('selectedTicketsList');
        if (selectedTickets.length === 0) {
            listContainer.innerHTML = '<p style="color: #999;">' + (currentLang === 'en' ? 'No tickets selected' : 'Билеты не выбраны') + '</p>';
        } else {
            let html = '';
            selectedTickets.forEach(ticket => { html += `<div class="selected-ticket-item">${ticket.name}: ${ticket.count} 
            ${currentLang === 'en' ? 'pcs.' : 'шт.'}</div>`; });
            listContainer.innerHTML = html;
        }
        document.getElementById('totalTickets').textContent = (currentLang === 'en' ? 'Total tickets: ' : 'Всего билетов: ') + total;
    }
    
    function checkAvailability() {
        const exhibitionId = document.getElementById('exhibition').value;
        const totalTickets = getTotalTickets();
        if (!exhibitionId) { document.getElementById('availabilityMessage').innerHTML = ''; return; }
        $.ajax({
            url: 'handlers/check-availability.php',
            type: 'GET',
            data: { exhib_id: exhibitionId, tickets: totalTickets },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    if (totalTickets > 0 && !data.enough) {
                        document.getElementById('availabilityMessage').innerHTML = '<div class="alert alert-warning">' + (currentLang === 'en' ? 'Not enough tickets! Available: ' : 'Недостаточно билетов! Доступно: ') + data.available + (currentLang === 'en' ? ' pcs.' : ' шт.') + '</div>';
                        document.getElementById('bookBtn').disabled = true;
                    } else {
                        document.getElementById('availabilityMessage').innerHTML = '<div class="alert alert-success">' + (currentLang === 'en' ? 'Tickets available: ' : 'Доступно билетов: ') + data.available + (currentLang === 'en' ? ' pcs.' : ' шт.') + '</div>';
                        document.getElementById('bookBtn').disabled = false;
                    }
                }
            }
        });
    }
    
    document.getElementById('bookBtn').addEventListener('click', function() {
        const exhibitionId = document.getElementById('exhibition').value;
        if (!exhibitionId) { alert(currentLang === 'en' ? 'Select exhibition' : 'Выберите выставку'); return; }
        const adult = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="adult"]').value) || 0;
        const child = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="child"]').value) || 0;
        const student = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="student"]').value) || 0;
        const pensioner = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="pensioner"]').value) || 0;
        const total = adult + child + student + pensioner;
        if (total === 0) { alert(currentLang === 'en' ? 'Select at least one ticket' : 'Выберите хотя бы один билет'); return; }
        const fullName = document.getElementById('full_name').value;
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        if (!fullName || !phone || !email) { alert(currentLang === 'en' ? 'Fill all fields' : 'Заполните все поля'); return; }
        $.ajax({
            url: 'handlers/process_booking.php',
            type: 'POST',
            data: {
                exhib_id: exhibitionId, adult_tickets: adult, child_tickets: child, student_tickets: student,
                pensioner_tickets: pensioner, total_tickets: total, visit_date: document.getElementById('visit_date').value,
                visit_time: document.getElementById('visit_time').value, full_name: fullName, phone: phone, email: email
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert((currentLang === 'en' ? 'Booking successful! Number: ' : 'Бронирование успешно! Номер: ') + response.booking_number);
                    location.reload();
                } else { alert((currentLang === 'en' ? 'Error: ' : 'Ошибка: ') + response.error); }
            },
            error: function() { alert(currentLang === 'en' ? 'Error on send' : 'Ошибка при отправке'); }
        });
    });
    
    document.querySelectorAll('.ticket-quantity').forEach(input => {
        input.addEventListener('change', function() { updateTicketSummary(); checkAvailability(); });
    });
    document.getElementById('exhibition').addEventListener('change', checkAvailability);
    document.getElementById('visit_date').addEventListener('change', checkAvailability);
    updateTicketSummary();
    </script>
</body>
</html>