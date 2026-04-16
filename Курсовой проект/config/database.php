<?php
$host = 'localhost';
$dbname = 'courseproj';
$username = 'root';
$password = '';

$current_lang = isset($_GET['lang']) ? $_GET['lang'] : 'ru';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

function getCurrentLang() {
    global $current_lang;
    return $current_lang;
}

function getAllExhibitions($pdo, $lang = null) {
    global $current_lang;
    $lang = $lang ?: $current_lang;
    
    if ($lang === 'en') {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name_en as exhib_name, 
                exhib_description_en as exhib_description,
                COALESCE(exhib_description_long_en, exhib_description_en, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            ORDER BY exhib_id
        ");
    } else {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name, 
                exhib_description,
                COALESCE(exhib_description_long, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            ORDER BY exhib_id
        ");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSliderExhibitions($pdo, $lang = null) {
    global $current_lang;
    $lang = $lang ?: $current_lang;
    
    if ($lang === 'en') {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name_en as exhib_name, 
                exhib_description_en as exhib_description,
                COALESCE(exhib_description_long_en, exhib_description_en, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            LIMIT 6
        ");
    } else {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name, 
                exhib_description,
                COALESCE(exhib_description_long, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            LIMIT 6
        ");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPopularExhibitions($pdo, $lang = null) {
    global $current_lang;
    $lang = $lang ?: $current_lang;
    
    if ($lang === 'en') {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name_en as exhib_name, 
                exhib_description_en as exhib_description,
                COALESCE(exhib_description_long_en, exhib_description_en, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            LIMIT 8 OFFSET 6
        ");
    } else {
        $stmt = $pdo->query("
            SELECT 
                exhib_id, 
                exhib_name, 
                exhib_description,
                COALESCE(exhib_description_long, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            LIMIT 8 OFFSET 6
        ");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getExhibitionById($pdo, $id, $lang = null) {
    global $current_lang;
    $lang = $lang ?: $current_lang;
    
    if ($lang === 'en') {
        $stmt = $pdo->prepare("
            SELECT 
                exhib_id, 
                exhib_name_en as exhib_name, 
                exhib_description_en as exhib_description,
                COALESCE(exhib_description_long_en, exhib_description_en, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            WHERE exhib_id = ?
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                exhib_id, 
                exhib_name, 
                exhib_description,
                COALESCE(exhib_description_long, exhib_description) as exhib_description_long,
                exhib_image_path 
            FROM exhibitions 
            WHERE exhib_id = ?
        ");
    }
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getAvailableTickets($pdo, $exhib_id) {
    $stmt = $pdo->prepare("SELECT available_tickets, total_capacity FROM exhibition_inventory WHERE exhib_id = ?");
    $stmt->execute([$exhib_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['available_tickets'] : 200;
}

function checkAvailability($pdo, $exhib_id, $tickets_count) {
    $available = getAvailableTickets($pdo, $exhib_id);
    return $available >= $tickets_count;
}

function createBooking($pdo, $data) {
    try {
        $pdo->beginTransaction();
        
        $available = getAvailableTickets($pdo, $data['exhib_id']);
        if ($available < $data['total_tickets']) {
            throw new Exception("Not enough tickets. Available: $available");
        }
        
        $booking_number = 'BK' . date('Ymd') . rand(1000, 9999);
        
        $stmt = $pdo->prepare("
            INSERT INTO bookings (
                booking_number, exhib_id, full_name, phone, email, 
                visit_date, visit_time, adult_tickets, child_tickets, 
                student_tickets, pensioner_tickets, total_tickets, 
                booking_status, expires_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', DATE_ADD(NOW(), INTERVAL 24 HOUR))
        ");
        
        $stmt->execute([
            $booking_number,
            $data['exhib_id'],
            $data['full_name'],
            $data['phone'],
            $data['email'],
            $data['visit_date'],
            $data['visit_time'],
            $data['adult_tickets'],
            $data['child_tickets'],
            $data['student_tickets'],
            $data['pensioner_tickets'],
            $data['total_tickets']
        ]);
        
        $booking_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("
            UPDATE exhibition_inventory 
            SET available_tickets = available_tickets - ? 
            WHERE exhib_id = ? AND available_tickets >= ?
        ");
        $stmt->execute([$data['total_tickets'], $data['exhib_id'], $data['total_tickets']]);
        
        $pdo->commit();
        
        return [
            'success' => true,
            'booking_id' => $booking_id,
            'booking_number' => $booking_number
        ];
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

function getAllBookings($pdo, $status = null) {
    $sql = "
        SELECT b.*, e.exhib_name 
        FROM bookings b
        JOIN exhibitions e ON b.exhib_id = e.exhib_id
    ";
    
    if ($status) {
        $sql .= " WHERE b.booking_status = ?";
        $sql .= " ORDER BY b.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status]);
    } else {
        $sql .= " ORDER BY b.created_at DESC";
        $stmt = $pdo->query($sql);
    }
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBookingStats($pdo) {
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_bookings,
            SUM(CASE WHEN booking_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN booking_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
            SUM(CASE WHEN booking_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
            SUM(total_tickets) as total_tickets_sold
        FROM bookings
    ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateBookingStatus($pdo, $booking_id, $status) {
    $stmt = $pdo->prepare("UPDATE bookings SET booking_status = ? WHERE booking_id = ?");
    return $stmt->execute([$status, $booking_id]);
}

function updateExhibitionInventory($pdo, $exhib_id, $new_available) {
    $stmt = $pdo->prepare("
        UPDATE exhibition_inventory 
        SET available_tickets = ? 
        WHERE exhib_id = ?
    ");
    return $stmt->execute([$new_available, $exhib_id]);
}

function getAllInventory($pdo) {
    $stmt = $pdo->query("
        SELECT i.*, e.exhib_name 
        FROM exhibition_inventory i
        JOIN exhibitions e ON i.exhib_id = e.exhib_id
        ORDER BY e.exhib_id
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLanguageSwitchUrl($targetLang) {
    $current_file = basename($_SERVER['PHP_SELF']);
    return $current_file . '?lang=' . $targetLang;
}
?>