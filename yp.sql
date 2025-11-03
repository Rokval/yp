-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-5.7
-- Время создания: Окт 20 2025 г., 10:56
-- Версия сервера: 5.7.44
-- Версия PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `yp`
--

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `address` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contacts` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` datetime NOT NULL,
  `course` enum('переводчик','машинист','педагог','химик') COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment` enum('наличные','карта') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Новая','Идет обучение','Обучение завершено') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Новая',
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `admin_message` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `address`, `contacts`, `date`, `course`, `payment`, `status`, `feedback`, `admin_message`, `user_id`) VALUES
(1, 'ул.Пушкина', 'почта ivan@gmail.com', '2024-09-24 02:26:00', 'педагог', 'наличные', 'Идет обучение', NULL, 'мы подумаем....', 2),
(2, 'ул.Ленина', 'телефон 88005553535', '2024-09-30 15:30:00', 'химик', 'карта', 'Идет обучение', NULL, 'Заявка оказана :)', 2),
(3, 'ул.Олегова', '<i>попытка XSS :)</i>', '2024-09-30 21:21:00', 'машинист', 'карта', 'Обучение завершено', 'тварь. она есть', 'Улицы Олегова не существует, заявка ОТМЕНЕНА!', 4),
(4, 'улица 65 летия победы', '89270949701', '2025-10-20 00:00:00', 'переводчик', 'карта', 'Новая', NULL, NULL, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `slides`
--

CREATE TABLE `slides` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_text` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Узнать больше',
  `button_link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT '#',
  `slide_order` int(11) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `slides`
--

INSERT INTO `slides` (`id`, `title`, `description`, `image_path`, `button_text`, `button_link`, `slide_order`, `is_active`, `created_at`) VALUES
(4, '⚡ Сертификат об окончании', 'После успешного прохождения курса вы получите официальный сертификат. \r\nОн подтвердит ваши новые знания и навыки, \r\nкоторые вы сможете добавить в свое резюме или портфолио.', 'images/slide1.jpg', 'Узнать подробности', 'register.php', 1, 1, '2025-10-16 20:21:36'),
(5, '📚 Структура и содержание курсов', 'Наши курсы четко структурированы по модулям и темам. \r\nНаглядные схемы и графики помогут вам легко понять, из чего состоит программа, \r\nи отслеживать свой прогресс в обучении.', 'images/slide2.jpg', 'Выбрать курсы', 'courses.php', 2, 1, '2025-10-16 20:21:36'),
(6, ' 🎓 Бесплатные онлайн-курсы', 'Получите доступ к нашей обширной библиотеке бесплатных онлайн-курсов. \r\n\r\nВсе материалы доступны в вашем личном кабинете. \r\n\r\nПростая регистрация через email — и вы можете начать учиться прямо сейчас.', 'images/slide3.jpg', 'Узнать подробности', 'courses.php?type=accelerated', 3, 1, '2025-10-16 20:21:36'),
(7, '🎯 Новый курс доступен!', 'Мы запустили новый курс по программированию. Начните карьеру в IT уже сегодня!', 'images/slide4.jpg', 'Записаться сейчас', 'create_application.php', 4, 1, '2025-10-20 06:54:52');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feedback` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `login`, `password`, `fullname`, `phone`, `feedback`) VALUES
(2, 'ivan@gmail.com', 'ivan', '1234', 'Иван Иванович Иванов', '88005553535', ''),
(4, 'oleg@gmail.com', 'oleg', '1234', 'Олег Олегович Олегов', '88005553535', '');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `slides`
--
ALTER TABLE `slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
