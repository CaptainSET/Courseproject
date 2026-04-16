<?php
require_once 'config/database.php';
$selectedExhibitionId = isset($_GET['exhib_id']) ? (int)$_GET['exhib_id'] : null;
$allExhibitions = getAllExhibitions($pdo);
$_SESSION['lang'] = 'en';
$current_lang = 'en';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Booking - Historical Museum</title>
    <link rel="stylesheet" href="styles/main.css">
    <script type="text/javascript" src="js/jquery.js"></script>
    <script src="js/en.js"></script>
</head>

<body>
    <div class="top-bar">
        <div class="container">
            <div>Historical Museum · Yaroslavl, Dobrohotova, 10</div>
            <a href="#" class="accessibility-link">Accessibility version</a>
            <a href="checkout.php" class="language-link">Русский</a>
        </div>
    </div>

    <header class="header-main">
        <div class="container">
            <a href="index-en.php" style="text-decoration: none">
                <div class="logo">
                    <div class="logo-img" style="background: #b87333; width: 50px; height: 50px; border-radius: 50%;">
                        <img src = "images/logo.png">
                    </div>
                    <span>Museum of Great History</span>
                </div>
            </a>
            <div class="search-area">
                <div class="search-form">
                    <input type="text" placeholder="Search website">
                    <button>Search</button>
                </div>
                <a href="checkout-en.php" class="tickets-link">Book tickets</a>
            </div>
        </div>
    </header>

    <nav class="nav-menu">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="index-en.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#" class="nav-link">About Museum</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Exhibitions</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Visitors</a></li>
            </ul>
        </div>
    </nav>

    <div id="bookingModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <span class="close-modal"></span>
            <div id="bookingModalContent">
                <div class="modal-loading">Loading...</div>
            </div>
        </div>
    </div>

    <main class="container" style="min-height: 500px; padding: 40px 0;">
        <h1 style="color: #3e2b1b; margin-bottom: 30px;">Ticket Booking</h1>
        
        <div id="availabilityMessage" class="availability-message"></div>
        
        <div class="checkout-form">
            <form id="bookingForm">
                <div class="form-group">
                    <label for="exhibition">Select Exhibition:</label>
                    <select name="exhibition_id" id="exhibition" required class="form-control" onchange="checkAvailability()">
                        <option value="">-- Select Exhibition --</option>
                        <?php foreach ($allExhibitions as $exhibition): ?>
                            <option value="<?php echo $exhibition['exhib_id']; ?>" 
                                <?php echo ($selectedExhibitionId == $exhibition['exhib_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($exhibition['exhib_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Ticket Type:</label>
                    <div class="ticket-type-grid">
                        <div class="ticket-type-item">
                            <label>
                                <input type="number" class="ticket-quantity" data-ticket-type="adult" data-ticket-name="Adult" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> 
                                Adult
                            </label>
                        </div>
                        <div class="ticket-type-item">
                            <label>
                                <input type="number" class="ticket-quantity" data-ticket-type="child" data-ticket-name="Child" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> 
                                Child (under 14)
                            </label>
                        </div>
                        <div class="ticket-type-item">
                            <label>
                                <input type="number" class="ticket-quantity" data-ticket-type="student" data-ticket-name="Student" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> 
                                Student
                            </label>
                        </div>
                        <div class="ticket-type-item">
                            <label>
                                <input type="number" class="ticket-quantity" data-ticket-type="pensioner" data-ticket-name="Senior" min="0" max="10" value="0" onchange="updateTicketSummary(); checkAvailability()"> 
                                Senior
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="visit_date">Visit Date:</label>
                    <input type="date" id="visit_date" name="visit_date" required 
                           value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>"
                           class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="visit_time">Visit Time:</label>
                    <select id="visit_time" name="visit_time" required class="form-control">
                        <option value="10:00">10:00 AM</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="12:00">12:00 PM</option>
                        <option value="13:00">1:00 PM</option>
                        <option value="14:00">2:00 PM</option>
                        <option value="15:00">3:00 PM</option>
                        <option value="16:00">4:00 PM</option>
                        <option value="17:00">5:00 PM</option>
                        <option value="18:00">6:00 PM</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" required class="form-control" placeholder="Ivan Ivanov">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" required class="form-control" placeholder="+7 (999) 123-45-67">
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required class="form-control" placeholder="example@mail.com">
                </div>
                
                <div class="ticket-summary" id="ticketSummary">
                    <h3>Selected Tickets:</h3>
                    <div id="selectedTicketsList"></div>
                    <div class="total-tickets" id="totalTickets">Total tickets: 0</div>
                </div>
                
                <button type="button" class="btn-submit" id="bookBtn">
                    Book Now
                </button>
            </form>
        </div>

        <div style="margin-top: 30px; color: #666; font-size: 14px;">
            <p>* Discounted tickets are available upon presentation of relevant documents</p>
            <p>* Pushkin Card is accepted</p>
            <p>* Booking is free. Payment is made at the museum ticket office on the day of visit</p>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4 style="color: #e0b081;">Historical Museum</h4>
                    <p>© 2026, all rights reserved</p>
                </div>
                <div>
                    <h4>Contacts</h4>
                    <p>Yaroslavl, Dobrohotova St., 10</p>
                    <p>Phone: +7 (4852) 00-00-00</p>
                </div>
                <div>
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/VK-logo.png" alt="VKontakte">
                            </a>
                        </div>
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/Max_logo_2025.png" alt="MAX">
                            </a>
                        </div>
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/Odnoklassniki.png" alt="Odnoklassniki">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script>
    function getTotalTickets() {
        const quantities = document.querySelectorAll('.ticket-quantity');
        let total = 0;
        quantities.forEach(input => {
            total += parseInt(input.value) || 0;
        });
        return total;
    }
    
    function updateTicketSummary() {
        const quantities = document.querySelectorAll('.ticket-quantity');
        const selectedTickets = [];
        let total = 0;
        
        quantities.forEach(input => {
            const count = parseInt(input.value) || 0;
            const ticketName = input.getAttribute('data-ticket-name');
            if (count > 0) {
                selectedTickets.push({ name: ticketName, count: count });
                total += count;
            }
        });
        
        const listContainer = document.getElementById('selectedTicketsList');
        if (selectedTickets.length === 0) {
            listContainer.innerHTML = '<p style="color: #999;">Tickets not selected</p>';
        } else {
            let html = '';
            selectedTickets.forEach(ticket => {
                html += `<div class="selected-ticket-item">${ticket.name}: ${ticket.count} </div>`;
            });
            listContainer.innerHTML = html;
        }
        
        document.getElementById('totalTickets').textContent = `Total tickets: ${total}`;
    }
    
    function checkAvailability() {
        const exhibitionId = document.getElementById('exhibition').value;
        const totalTickets = getTotalTickets();
        
        if (!exhibitionId) {
            document.getElementById('availabilityMessage').innerHTML = '';
            return;
        }
        
        $.ajax({
            url: 'handlers/check-availability.php',
            type: 'GET',
            data: { exhib_id: exhibitionId, tickets: totalTickets },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    if (totalTickets > 0 && !data.enough) {
                        document.getElementById('availabilityMessage').innerHTML = 
                            '<div class="alert alert-warning">Not enough tickets! Available: ' + 
                            data.available + ' </div>';
                        document.getElementById('bookBtn').disabled = true;
                    } else {
                        document.getElementById('availabilityMessage').innerHTML = 
                            '<div class="alert alert-success">Tickets available: ' + data.available + ' </div>';
                        document.getElementById('bookBtn').disabled = false;
                    }
                }
            }
        });
    }
    
    document.getElementById('bookBtn').addEventListener('click', function() {
        const exhibitionSelect = document.getElementById('exhibition');
        const exhibitionId = exhibitionSelect.value;
        
        if (!exhibitionId) {
            alert('Select exhibition');
            return;
        }
        
        const adult = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="adult"]').value) || 0;
        const child = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="child"]').value) || 0;
        const student = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="student"]').value) || 0;
        const pensioner = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="pensioner"]').value) || 0;
        const total = adult + child + student + pensioner;
        
        if (total === 0) {
            alert('Choose at least one ticket');
            return;
        }
        
        const fullName = document.getElementById('full_name').value;
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        
        if (!fullName || !phone || !email) {
            alert('Fill all fields');
            return;
        }
        
        $.ajax({
            url: 'handlers/process_booking.php',
            type: 'POST',
            data: {
                exhib_id: exhibitionId,
                adult_tickets: adult,
                child_tickets: child,
                student_tickets: student,
                pensioner_tickets: pensioner,
                total_tickets: total,
                visit_date: document.getElementById('visit_date').value,
                visit_time: document.getElementById('visit_time').value,
                full_name: fullName,
                phone: phone,
                email: email
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Booking successful! Booking number: ' + response.booking_number);
                    location.reload();
                } else {
                    alert('Error: ' + response.error);
                }
            },
            error: function() {
                alert('Error on send');
            }
        });
    });
    
    document.querySelectorAll('.ticket-quantity').forEach(input => {
        input.addEventListener('change', function() {
            updateTicketSummary();
            checkAvailability();
        });
    });
    
    document.getElementById('exhibition').addEventListener('change', checkAvailability);
    document.getElementById('visit_date').addEventListener('change', checkAvailability);
    
    updateTicketSummary();
</script>
</body>
</html>