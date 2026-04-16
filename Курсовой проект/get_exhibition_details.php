<?php
require_once 'config/database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $exhibitionId = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("SELECT exhib_id, exhib_name, exhib_description, 
                                      exhib_description_long, exhib_image_path 
                               FROM exhibitions 
                               WHERE exhib_id = :id");
        $stmt->execute([':id' => $exhibitionId]);
        $exhibition = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($exhibition) {
            if (empty($exhibition['exhib_description_long'])) {
                $exhibition['exhib_description_long'] = $exhibition['exhib_description'] . 
                    ' Подробное описание этой выставки готовится. Приносим извинения за временные неудобства.';
            }
            echo json_encode([
                'success' => true,
                'id' => $exhibition['exhib_id'],
                'name' => htmlspecialchars($exhibition['exhib_name']),
                'description' => htmlspecialchars($exhibition['exhib_description']),
                'description_long' => nl2br(htmlspecialchars($exhibition['exhib_description_long'])),
                'image_path' => htmlspecialchars($exhibition['exhib_image_path'])
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Выставка не найдена']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Ошибка базы данных']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Неверный ID выставки']);
}
?>