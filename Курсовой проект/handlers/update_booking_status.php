<?php
require_once dirname(__DIR__) . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Обновление статуса бронирования
    if (isset($_POST['update_booking']) && isset($_POST['booking_id']) && isset($_POST['booking_status'])) {
        $booking_id = (int)$_POST['booking_id'];
        $status = $_POST['booking_status'];
        $allowed_statuses = ['pending', 'confirmed', 'cancelled', 'expired'];
        
        if (!in_array($status, $allowed_statuses)) {
            header('Location: ../admin/admin.php?error=invalid_status');
            exit;
        }
        
        $result = updateBookingStatus($pdo, $booking_id, $status);
        
        if ($result) {
            header('Location: ../admin/admin.php?status_updated=1');
        } else {
            header('Location: ../admin/admin.php?error=update_failed');
        }
        exit;
    }
    
    // Обновление инвентаря
    if (isset($_POST['update_inventory']) && isset($_POST['exhib_id']) && isset($_POST['available_tickets'])) {
        $exhib_id = (int)$_POST['exhib_id'];
        $new_available = (int)$_POST['available_tickets'];
        
        $stmt = $pdo->prepare("SELECT total_capacity FROM exhibition_inventory WHERE exhib_id = ?");
        $stmt->execute([$exhib_id]);
        $inventory = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$inventory) {
            $stmt = $pdo->prepare("INSERT INTO exhibition_inventory (exhib_id, total_capacity, available_tickets) VALUES (?, 200, ?)");
            $stmt->execute([$exhib_id, $new_available]);
            header('Location: ../admin/admin.php?updated=1');
            exit;
        }
        
        if ($new_available > $inventory['total_capacity']) {
            header('Location: ../admin/admin.php?error=exceeds_capacity');
            exit;
        }
        
        if ($new_available >= 0) {
            $result = updateExhibitionInventory($pdo, $exhib_id, $new_available);
            
            if ($result) {
                header('Location: ../admin/admin.php?updated=1');
            } else {
                header('Location: ../admin/admin.php?error=update_failed');
            }
        } else {
            header('Location: ../admin/admin.php?error=invalid_value');
        }
        exit;
    }
}

header('Location: ../admin/admin.php');
exit;
?>