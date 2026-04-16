-- phpMyAdmin SQL Dump
-- Создание таблиц для системы бронирования

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Структура таблицы `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `booking_number` varchar(50) NOT NULL,
  `exhib_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `adult_tickets` int(11) DEFAULT 0,
  `child_tickets` int(11) DEFAULT 0,
  `student_tickets` int(11) DEFAULT 0,
  `pensioner_tickets` int(11) DEFAULT 0,
  `total_tickets` int(11) NOT NULL,
  `booking_status` enum('pending','confirmed','cancelled','expired') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `exhibition_inventory`
--

CREATE TABLE `exhibition_inventory` (
  `inventory_id` int(11) NOT NULL,
  `exhib_id` int(11) NOT NULL,
  `total_capacity` int(11) NOT NULL DEFAULT 200,
  `available_tickets` int(11) NOT NULL DEFAULT 200,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Индексы таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_number` (`booking_number`),
  ADD KEY `exhib_id` (`exhib_id`),
  ADD KEY `booking_status` (`booking_status`);

--
-- Индексы таблицы `exhibition_inventory`
--
ALTER TABLE `exhibition_inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD UNIQUE KEY `exhib_id` (`exhib_id`);

--
-- AUTO_INCREMENT для таблицы `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `exhibition_inventory`
--
ALTER TABLE `exhibition_inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`exhib_id`) REFERENCES `exhibitions` (`exhib_id`) ON DELETE CASCADE;

ALTER TABLE `exhibition_inventory`
  ADD CONSTRAINT `exhibition_inventory_ibfk_1` FOREIGN KEY (`exhib_id`) REFERENCES `exhibitions` (`exhib_id`) ON DELETE CASCADE;

--
-- Инициализация запасов билетов для существующих выставок
--
INSERT INTO `exhibition_inventory` (`exhib_id`, `total_capacity`, `available_tickets`)
SELECT `exhib_id`, 200, 200 FROM `exhibitions`
ON DUPLICATE KEY UPDATE 
  `total_capacity` = VALUES(`total_capacity`),
  `available_tickets` = VALUES(`available_tickets`);

COMMIT;