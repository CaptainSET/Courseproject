<?php
require_once '../config/database.php';

$bookings = getAllBookings($pdo);
$inventory = getAllInventory($pdo);
$stats = getBookingStats($pdo);
$exhibitions = getAllExhibitions($pdo);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: #8b1e1e;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #8b1e1e;
            margin: 10px 0;
        }
        
        .section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .section h2 {
            color: #5e2e1c;
            margin-bottom: 20px;
            border-bottom: 2px solid #b87333;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f9f5f0;
            font-weight: bold;
            color: #5e2e1c;
        }
        
        tr:hover {
            background: #f9f5f0;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-confirmed {
            background: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-expired {
            background: #e2e3e5;
            color: #383d41;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        select, input[type="number"] {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        button {
            background: #8b1e1e;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        button:hover {
            background: #5e2e1c;
        }
        
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-inline {
            display: inline-block;
            margin: 0;
        }
        
        .inventory-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .inventory-form input {
            width: 100px;
        }
        
        .btn-small {
            padding: 4px 12px;
            font-size: 12px;
        }
        
        .ticket-types {
            font-size: 12px;
        }
        
        .ticket-types div {
            margin: 2px 0;
        }
        
        .booking-actions {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }
        
        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px;
            }
            
            .inventory-form {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="header">
            <h1>Администрирование</h1>
        </div>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success">Количество билетов обновлено</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['status_updated'])): ?>
            <div class="alert alert-success">Статус бронирования обновлен</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                Ошибка: 
                <?php 
                switch($_GET['error']) {
                    case 'exceeds_capacity':
                        echo 'Новое количество билетов не может превышать максимальную вместимость выставки';
                        break;
                    case 'invalid_value':
                        echo 'Введите корректное количество билетов';
                        break;
                    case 'update_failed':
                        echo 'Не удалось обновить данные';
                        break;
                    case 'invalid_status':
                        echo 'Некорректный статус бронирования';
                        break;
                    default:
                        echo 'Неизвестная ошибка';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Всего бронирований</h3>
                <div class="stat-number"><?php echo $stats['total_bookings']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Ожидают подтверждения</h3>
                <div class="stat-number"><?php echo $stats['pending']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Подтвержденные</h3>
                <div class="stat-number"><?php echo $stats['confirmed']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Отмененные</h3>
                <div class="stat-number"><?php echo $stats['cancelled']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Всего билетов продано</h3>
                <div class="stat-number"><?php echo $stats['total_tickets_sold']; ?></div>
            </div>
        </div>
        
        <div class="section">
            <h2>Управление билетным фондом</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название выставки</th>
                        <th>Максимум билетов</th>
                        <th>Доступно билетов</th>
                        <th>Продано</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $item): ?>
                    <tr>
                        <td><?php echo $item['exhib_id']; ?></td>
                        <td><?php echo htmlspecialchars($item['exhib_name']); ?></td>
                        <td><?php echo $item['total_capacity']; ?></td>
                        <td>
                            <strong style="color: <?php echo $item['available_tickets'] < 50 ? '#dc3545' : '#28a745'; ?>">
                                <?php echo $item['available_tickets']; ?>
                            </strong>
                        </td>
                        <td><?php echo $item['total_capacity'] - $item['available_tickets']; ?></td>
                        <td>
                            <form method="POST" action="../handlers/update_booking_status.php" class="inventory-form">
                                <input type="hidden" name="exhib_id" value="<?php echo $item['exhib_id']; ?>">
                                <input type="number" name="available_tickets" value="<?php echo $item['available_tickets']; ?>" 
                                       min="0" max="<?php echo $item['total_capacity']; ?>" required>
                                <button type="submit" name="update_inventory">Обновить</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="section">
            <h2>Список бронирований</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Номер брони</th>
                            <th>Выставка</th>
                            <th>Посетитель</th>
                            <th>Контакты</th>
                            <th>Дата/Время</th>
                            <th>Билеты</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="10" style="text-align: center;">Нет бронирований</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['booking_id']; ?></td>
                                <td><strong><?php echo $booking['booking_number']; ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['exhib_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['full_name']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($booking['phone']); ?><br>
                                    <?php echo htmlspecialchars($booking['email']); ?>
                                </td>
                                <td>
                                    <?php echo date('d.m.Y', strtotime($booking['visit_date'])); ?><br>
                                    <?php echo $booking['visit_time']; ?>
                                </td>
                                <td class="ticket-types">
                                    <?php if ($booking['adult_tickets'] > 0): ?>
                                        <div>Взрослые: <?php echo $booking['adult_tickets']; ?></div>
                                    <?php endif; ?>
                                    <?php if ($booking['child_tickets'] > 0): ?>
                                        <div>Детские: <?php echo $booking['child_tickets']; ?></div>
                                    <?php endif; ?>
                                    <?php if ($booking['student_tickets'] > 0): ?>
                                        <div>Студенческие: <?php echo $booking['student_tickets']; ?></div>
                                    <?php endif; ?>
                                    <?php if ($booking['pensioner_tickets'] > 0): ?>
                                        <div>Пенсионные: <?php echo $booking['pensioner_tickets']; ?></div>
                                    <?php endif; ?>
                                    <strong>Всего: <?php echo $booking['total_tickets']; ?></strong>
                                </td>
                                <td>
                                    <span class="status-<?php echo $booking['booking_status']; ?>">
                                        <?php 
                                        $statuses = [
                                            'pending' => 'Ожидает',
                                            'confirmed' => 'Подтверждено',
                                            'cancelled' => 'Отменено',
                                            'expired' => 'Просрочено'
                                        ];
                                        echo $statuses[$booking['booking_status']];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($booking['created_at'])); ?></td>
                                <td>
                                    <form method="POST" action="../handlers/update_booking_status.php" class="booking-actions">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                        <select name="booking_status">
                                            <option value="pending" <?php echo $booking['booking_status'] == 'pending' ? 'selected' : ''; ?>>Ожидает</option>
                                            <option value="confirmed" <?php echo $booking['booking_status'] == 'confirmed' ? 'selected' : ''; ?>>Подтверждено</option>
                                            <option value="cancelled" <?php echo $booking['booking_status'] == 'cancelled' ? 'selected' : ''; ?>>Отменено</option>
                                            <option value="expired" <?php echo $booking['booking_status'] == 'expired' ? 'selected' : ''; ?>>Просрочено</option>
                                        </select>
                                        <button type="submit" name="update_booking" class="btn-small">Обновить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>