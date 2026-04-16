<?php
require_once '../config/database.php';

$allExhibitions = getAllExhibitions($pdo);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>
    <div class="container">
        <h1 style="margin: 40px 0; color: #3e2b1b;">Выставки</h1>
        
        <div class="exhibitions-grid" style="grid-template-columns: repeat(4, 1fr);">
            <?php foreach ($allExhibitions as $exhibition): ?>
            <div class="exhibition-card">
                <div class="exhibition-img">
                    <img src="<?php echo htmlspecialchars($exhibition['exhib_image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($exhibition['exhib_name']); ?>">
                </div>
                <div class="exhibition-info">
                    <h4><?php echo htmlspecialchars($exhibition['exhib_name']); ?></h4>
                    <p><?php echo htmlspecialchars($exhibition['exhib_description']); ?></p>
                    <a href="exhibition_detail.php?id=<?php echo $exhibition['exhib_id']; ?>" 
                       class="btn-ticket" style="display: inline-block; margin-top: 10px;">
                       Подробнее
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>