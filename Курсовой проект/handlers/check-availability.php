//Проверка доступности билетов (обработчик)
<?php
require_once dirname(__DIR__) . '/config/database.php';
header('Content-Type: application/json');

if (isset($_GET['exhib_id'])) {
    $exhib_id = (int)$_GET['exhib_id'];
    $available = getAvailableTickets($pdo, $exhib_id);
    
    if (isset($_GET['tickets'])) {
        $tickets_needed = (int)$_GET['tickets'];
        $enough = $available >= $tickets_needed;
        echo json_encode([
            'success' => true,
            'available' => $available,
            'enough' => $enough
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'available' => $available
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Exhibition ID required'
    ]);
}
?>