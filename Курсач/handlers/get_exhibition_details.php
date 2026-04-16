<?php
require_once dirname(__DIR__) . '/config/database.php';

$lang = isset($_GET['lang']) ? $_GET['lang'] : 'ru';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $exhibitionId = (int)$_GET['id'];
    
    try {
        $exhibition = getExhibitionById($pdo, $exhibitionId, $lang);
        
        if ($exhibition) {
            if (empty($exhibition['exhib_description_long'])) {
                if ($lang === 'en') {
                    $exhibition['exhib_description_long'] = $exhibition['exhib_description'] . 
                        ' Detailed description of this exhibition is being prepared.';
                } else {
                    $exhibition['exhib_description_long'] = $exhibition['exhib_description'] . 
                        ' Подробное описание этой выставки готовится.';
                }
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
            echo json_encode(['success' => false, 'error' => $lang === 'en' ? 'Exhibition not found' : 'Выставка не найдена']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'error' => $lang === 'en' ? 'Invalid exhibition ID' : 'Неверный ID выставки']);
}
?>