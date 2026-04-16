function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length > 11) value = value.slice(0, 11);
    
    if (value.length === 11 && value[0] === '7') {
        let formatted = '+7';
        if (value.length > 1) formatted += ' (' + value.slice(1, 4);
        if (value.length > 4) formatted += ') ' + value.slice(4, 7);
        if (value.length > 7) formatted += '-' + value.slice(7, 9);
        if (value.length > 9) formatted += '-' + value.slice(9, 11);
        input.value = formatted;
    }
}

function validateEmail(email) {
    const re = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const digits = phone.replace(/\D/g, '');
    return digits.length === 11 && (digits[0] === '7' || digits[0] === '8');
}

function updateTicketSummary() {
    const quantities = document.querySelectorAll('.ticket-quantity');
    const selectedTickets = [];
    let total = 0;
    
    quantities.forEach(input => {
        const count = parseInt(input.value) || 0;
        const ticketName = input.getAttribute('data-ticket-name');
        if (count > 0) {
            selectedTickets.push({
                name: ticketName,
                count: count
            });
            total += count;
        }
    });
    
    const listContainer = document.getElementById('selectedTicketsList');
    if (listContainer) {
        if (selectedTickets.length === 0) {
            listContainer.innerHTML = '<p style="color: #999;">No tickets selected</p>';
        } else {
            let html = '';
            selectedTickets.forEach(ticket => {
                html += `<div class="selected-ticket-item">${ticket.name}: ${ticket.count} pcs.</div>`;
            });
            listContainer.innerHTML = html;
        }
    }
    
    const totalTicketsSpan = document.getElementById('totalTickets');
    if (totalTicketsSpan) {
        totalTicketsSpan.textContent = `Total tickets: ${total}`;
    }
}

window.formatPhoneNumber = formatPhoneNumber;
window.validateEmail = validateEmail;
window.validatePhone = validatePhone;
window.updateTicketSummary = updateTicketSummary;

document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            formatPhoneNumber(this);
        });
    }
    
    const bookBtn = document.getElementById('bookBtn');
    if (bookBtn) {
        bookBtn.addEventListener('click', function(e) {
            const phone = document.getElementById('phone');
            const email = document.getElementById('email');
            
            if (phone && !validatePhone(phone.value)) {
                e.preventDefault();
                alert('Please enter a valid phone number (e.g., +7 (999) 123-45-67)');
                phone.focus();
                return false;
            }
            
            if (email && !validateEmail(email.value)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                email.focus();
                return false;
            }
        });
    }
    
    const ticketQuantities = document.querySelectorAll('.ticket-quantity');
    ticketQuantities.forEach(input => {
        input.addEventListener('change', updateTicketSummary);
        input.addEventListener('input', updateTicketSummary);
    });
});

let currentAvailability = 0;
        
function checkAvailability() {
    const exhibitionId = document.getElementById('exhibition').value;
    const totalTickets = getTotalTickets();
            
    if (!exhibitionId) {
        document.getElementById('availabilityMessage').innerHTML = '';
        return;
    }
            
    if (totalTickets > 0) {
        $.ajax({
            url: 'handlers/check_availability.php',
            type: 'GET',
            data: { exhib_id: exhibitionId, tickets: totalTickets },
            dataType: 'json',
            success: function(data) {
                currentAvailability = data.available;
                if (data.available < totalTickets) {
                    document.getElementById('availabilityMessage').innerHTML = 
                        '<div class="alert alert-warning">Insufficient tickets! Available: ' + 
                        data.available + ' pcs. Selected: ' + totalTickets + ' pcs.</div>';
                    document.getElementById('bookBtn').disabled = true;
                    document.getElementById('bookBtn').style.opacity = '0.5';
                } else {
                    document.getElementById('availabilityMessage').innerHTML = 
                        '<div class="alert alert-success">✓ Tickets available: ' + 
                    data.available + ' pcs.</div>';
                    document.getElementById('bookBtn').disabled = false;
                    document.getElementById('bookBtn').style.opacity = '1';
                }
            }
        });
    } else {
        $.ajax({
            url: 'handlers/check_availability.php',
            type: 'GET',
            data: { exhib_id: exhibitionId },
                    dataType: 'json',
                    success: function(data) {
                        currentAvailability = data.available;
                        document.getElementById('availabilityMessage').innerHTML = 
                            '<div class="alert alert-info">Tickets available: ' + data.available + ' pcs.</div>';
                    }
                });
            }
        }
        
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
                    selectedTickets.push({
                        name: ticketName,
                        count: count
                    });
                    total += count;
                }
            });
            
            const listContainer = document.getElementById('selectedTicketsList');
            if (selectedTickets.length === 0) {
                listContainer.innerHTML = '<p style="color: #999;">No tickets selected</p>';
            } else {
                let html = '';
                selectedTickets.forEach(ticket => {
                    html += `<div class="selected-ticket-item">${ticket.name}: ${ticket.count} pcs.</div>`;
                });
                listContainer.innerHTML = html;
            }
            
            document.getElementById('totalTickets').textContent = `Total tickets: ${total}`;
        }
        
        document.getElementById('bookBtn').addEventListener('click', function() {
            const exhibitionSelect = document.getElementById('exhibition');
            const exhibitionId = exhibitionSelect.value;
            const exhibitionName = exhibitionSelect.options[exhibitionSelect.selectedIndex]?.text;
            
            if (!exhibitionId) {
                alert('Please select an exhibition');
                return;
            }
            
            const adultTickets = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="adult"]').value) || 0;
            const childTickets = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="child"]').value) || 0;
            const studentTickets = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="student"]').value) || 0;
            const pensionerTickets = parseInt(document.querySelector('.ticket-quantity[data-ticket-type="pensioner"]').value) || 0;
            const totalTickets = adultTickets + childTickets + studentTickets + pensionerTickets;
            
            if (totalTickets === 0) {
                alert('Please select at least one ticket');
                return;
            }
            
            const visitDate = document.getElementById('visit_date').value;
            const visitTime = document.getElementById('visit_time').value;
            const fullName = document.getElementById('full_name').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            
            if (!fullName || !phone || !email) {
                alert('Please fill in all contact information fields');
                return;
            }
            
            $.ajax({
                url: 'handlers/process_booking.php',
                type: 'POST',
                data: {
                    exhib_id: exhibitionId,
                    adult_tickets: adultTickets,
                    child_tickets: childTickets,
                    student_tickets: studentTickets,
                    pensioner_tickets: pensionerTickets,
                    total_tickets: totalTickets,
                    visit_date: visitDate,
                    visit_time: visitTime,
                    full_name: fullName,
                    phone: phone,
                    email: email
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showBookingConfirmation(response.booking_number, exhibitionName, 
                            adultTickets, childTickets, studentTickets, pensionerTickets, 
                            visitDate, visitTime, fullName, phone, email);
                        checkAvailability();
                    } else {
                        alert('Error: ' + response.error);
                    }
                },
                error: function() {
                    alert('Error submitting data');
                }
            });
        });
        
        function showBookingConfirmation(bookingNumber, exhibitionName, adult, child, student, pensioner, 
                                         visitDate, visitTime, fullName, phone, email) {
            const modal = document.getElementById('bookingModal');
            const modalContent = document.getElementById('bookingModalContent');
            
            modal.style.display = 'block';
            
            let ticketsHtml = '<div class="booking-tickets-list">';
            if (adult > 0) ticketsHtml += `<div class="booking-ticket-item">Adult: ${adult} pcs.</div>`;
            if (child > 0) ticketsHtml += `<div class="booking-ticket-item">Child: ${child} pcs.</div>`;
            if (student > 0) ticketsHtml += `<div class="booking-ticket-item">Student: ${student} pcs.</div>`;
            if (pensioner > 0) ticketsHtml += `<div class="booking-ticket-item">Senior: ${pensioner} pcs.</div>`;
            ticketsHtml += '</div>';
            
            let totalTickets = adult + child + student + pensioner;
            
            let html = `
                <h2 class="modal-title">Booking Successfully Created!</h2>
                <div class="booking-summary">
                    <div class="booking-field">
                        <strong>Booking Number:</strong> ${bookingNumber}
                    </div>
                    <div class="booking-field">
                        <strong>Exhibition:</strong> ${exhibitionName}
                    </div>
                    <div class="booking-field">
                        <strong>Date and Time:</strong> ${visitDate} at ${visitTime}
                    </div>
                    <div class="booking-field">
                        <strong>Visitor:</strong> ${fullName}
                    </div>
                    <div class="booking-field">
                        <strong>Phone:</strong> ${phone}
                    </div>
                    <div class="booking-field">
                        <strong>Email:</strong> ${email}
                    </div>
                    <div class="booking-field">
                        <strong>Selected Tickets:</strong>
                    </div>
                    ${ticketsHtml}
                    <div class="booking-total">
                        <strong>Total Tickets:</strong> ${totalTickets}
                    </div>
                    <div class="booking-field">
                        <strong>Status:</strong> <span style="color: #ff9800;">Pending Confirmation</span>
                    </div>
                    <div class="booking-field">
                        <strong>Booking valid until:</strong> ${new Date(Date.now() + 24*60*60*1000).toLocaleString()}
                    </div>
                </div>
                <div class="modal-buttons">
                    <button class="modal-btn modal-btn-close" onclick="closeBookingModal()">Close</button>
                </div>
            `;
            
            modalContent.innerHTML = html;
            
            document.getElementById('bookingForm').reset();
            document.querySelectorAll('.ticket-quantity').forEach(input => input.value = '0');
            updateTicketSummary();
            document.getElementById('visit_date').value = new Date().toISOString().split('T')[0];
        }
        
        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('bookingModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        document.querySelector('.close-modal').onclick = function() {
            document.getElementById('bookingModal').style.display = 'none';
        }
        
        window.onload = function() {
            updateTicketSummary();
            if (document.getElementById('exhibition').value) {
                checkAvailability();
            }
        };