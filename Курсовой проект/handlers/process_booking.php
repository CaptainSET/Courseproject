<?php
require_once dirname(__DIR__) . '/config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $errors = [];
    
    if (empty($_POST['exhib_id'])) {
        $errors[] = 'Не выбрана выставка';
    }
    
    if (empty($_POST['full_name']) || strlen(trim($_POST['full_name'])) < 3) {
        $errors[] = 'Введите корректное ФИО';
    }
    
    if (empty($_POST['phone']) || strlen(preg_replace('/\D/', '', $_POST['phone'])) < 10) {
        $errors[] = 'Введите корректный номер телефона';
    }
    
    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    if (empty($_POST['visit_date'])) {
        $errors[] = 'Выберите дату посещения';
    }
    
    if (empty($_POST['visit_time'])) {
        $errors[] = 'Выберите время посещения';
    }
    
    $total_tickets = (int)$_POST['total_tickets'];
    if ($total_tickets <= 0) {
        $errors[] = 'Выберите хотя бы один билет';
    }
    
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'error' => implode(', ', $errors)
        ]);
        exit;
    }
    
    $data = [
        'exhib_id' => (int)$_POST['exhib_id'],
        'full_name' => trim($_POST['full_name']),
        'phone' => trim($_POST['phone']),
        'email' => trim($_POST['email']),
        'visit_date' => $_POST['visit_date'],
        'visit_time' => $_POST['visit_time'],
        'adult_tickets' => (int)$_POST['adult_tickets'],
        'child_tickets' => (int)$_POST['child_tickets'],
        'student_tickets' => (int)$_POST['student_tickets'],
        'pensioner_tickets' => (int)$_POST['pensioner_tickets'],
        'total_tickets' => $total_tickets
    ];
    
    $result = createBooking($pdo, $data);
    
    echo json_encode($result);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Неверный метод запроса'
    ]);
}
?>