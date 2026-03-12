-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Мар 12 2026 г., 14:46
-- Версия сервера: 8.0.24
-- Версия PHP: 8.0.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `otel`
--

-- --------------------------------------------------------

--
-- Структура таблицы `dop_ys`
--

CREATE TABLE `dop_ys` (
  `K_ysl` smallint NOT NULL,
  `Naim` char(255) NOT NULL,
  `Cena` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `dop_ys`
--

INSERT INTO `dop_ys` (`K_ysl`, `Naim`, `Cena`) VALUES
(301, 'Беспроводной интернет', '700.00'),
(302, 'Завтрак в номер', '700.00'),
(303, 'Экскурсия по достопримечательностям', '1700.00'),
(304, 'Автомобильная стоянка вблизи отеля', '300.00'),
(305, 'Дискотеки', '250.00'),
(306, 'Игровые залы', '500.00'),
(307, 'Бильярдные залы', '700.00');

-- --------------------------------------------------------

--
-- Структура таблицы `klient`
--

CREATE TABLE `klient` (
  `K_post` smallint NOT NULL,
  `Fam` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Im` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Otch` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Nom_ydost` int NOT NULL,
  `data_r` date DEFAULT NULL,
  `telef` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `e_mail` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `klient`
--

INSERT INTO `klient` (`K_post`, `Fam`, `Im`, `Otch`, `Nom_ydost`, `data_r`, `telef`, `e_mail`) VALUES
(1, 'Максимова', 'Екатерина', 'Борисовна', 695892, '2018-05-20', '+7 (982) 782-29-32', NULL),
(2, 'Горохов', 'Артём', 'Маркович', 365798, '2018-05-20', '+7 (986) 962-22-15', NULL),
(3, 'Ерофеев', 'Марк', 'Артемьевич', 369854, '2018-05-20', '+7 (986) 782-72-32', NULL),
(4, 'Андреева', 'Софья', 'Романовна', 369848, '2018-05-20', '+7 (986) 982-22-31', NULL),
(7, 'Нечаева', 'София', 'Ярославовна', 585345, '2000-05-20', '+7 (986) 982-22-32', 'wdfghy@mail.com'),
(8, 'Иванов ', 'Иван', 'Иванович', 1236547891, '2001-05-26', '+7 (987) 457-78-56', 'wertyu@mail.com'),
(9, 'Иванов', 'Иван', 'Иванович', 1234567895, '2000-11-02', '+7 (982) 987-67-32', 'ivan3456@mail.com');

-- --------------------------------------------------------

--
-- Структура таблицы `nomera`
--

CREATE TABLE `nomera` (
  `Nom_kom` smallint NOT NULL,
  `Klass` varchar(20) NOT NULL,
  `Kolvo_mest` smallint NOT NULL,
  `Stoimost` decimal(10,2) NOT NULL,
  `Opisanie` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `nomera`
--

INSERT INTO `nomera` (`Nom_kom`, `Klass`, `Kolvo_mest`, `Stoimost`, `Opisanie`) VALUES
(13, 'Стандарт', 2, '2700.00', 'Двухместный номер'),
(14, 'Стандарт', 1, '2100.00', 'Одноместный номер'),
(15, 'Премиум', 1, '3500.00', 'Одноместный номер'),
(16, 'Стандарт', 4, '7800.00', 'Четырёхместный номер'),
(17, 'Стандарт', 1, '2100.00', 'Одноместный номер'),
(21, 'Стандарт', 2, '2700.00', 'Двухместный номер'),
(22, 'Премиум', 2, '2100.00', 'Двухместный номер'),
(23, 'Премиум', 1, '3500.00', 'Одноместный номер'),
(24, 'Стандарт', 4, '7800.00', 'Четырёхместный номер'),
(25, 'Стандарт', 3, '2600.00', 'Трёхместный номер'),
(31, 'Стандарт', 2, '2700.00', 'Двухместный номер'),
(32, 'Премиум', 2, '2100.00', 'Двухместный номер'),
(33, 'Премиум', 1, '3500.00', 'Одноместный номер'),
(34, 'Стандарт', 4, '7800.00', 'Четырёхместный номер'),
(35, 'Стандарт', 3, '2600.00', 'Трёхместный номер');

-- --------------------------------------------------------

--
-- Структура таблицы `okaz_dy`
--

CREATE TABLE `okaz_dy` (
  `Kod` smallint NOT NULL,
  `usluga` smallint DEFAULT NULL,
  `Nom_kom` smallint NOT NULL,
  `Data_okaz` date NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'планируется'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `okaz_dy`
--

INSERT INTO `okaz_dy` (`Kod`, `usluga`, `Nom_kom`, `Data_okaz`, `Status`) VALUES
(1, 301, 13, '2023-04-21', 'планируется'),
(2, 302, 13, '2023-04-14', 'планируется'),
(3, 302, 31, '2023-04-16', 'планируется'),
(4, 302, 23, '2023-04-19', 'планируется'),
(5, 302, 33, '2023-04-15', 'планируется'),
(6, 302, 22, '2023-04-01', 'планируется'),
(7, 301, 24, '2023-04-29', 'планируется');

-- --------------------------------------------------------

--
-- Структура таблицы `sotrudniki`
--

CREATE TABLE `sotrudniki` (
  `K_sot` smallint NOT NULL,
  `Im` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Fam` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Otech` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Login` char(100) NOT NULL,
  `Pass` char(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `sotrudniki`
--

INSERT INTO `sotrudniki` (`K_sot`, `Im`, `Fam`, `Otech`, `Login`, `Pass`) VALUES
(1, 'Данил', 'Садиев', 'Александрович', 'admin', '123321'),
(2, 'Юлия', 'Воронова', 'Пертовна', 'sisadmin', '123321'),
(3, 'Михаил', 'Шитро', 'Васильевич', 'menedger', '123321');

-- --------------------------------------------------------

--
-- Структура таблицы `zan_nom`
--

CREATE TABLE `zan_nom` (
  `Nom` smallint NOT NULL,
  `Nom_kom` smallint NOT NULL,
  `K_post` smallint NOT NULL,
  `Data_zas` date NOT NULL,
  `Data_vus` date NOT NULL,
  `Status` varchar(30) DEFAULT 'Ожидает оплаты',
  `Komm` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `zan_nom`
--

INSERT INTO `zan_nom` (`Nom`, `Nom_kom`, `K_post`, `Data_zas`, `Data_vus`, `Status`, `Komm`) VALUES
(1, 13, 1, '2000-01-22', '2020-01-24', 'Ожидает оплаты', NULL),
(2, 23, 4, '2022-07-15', '2022-08-29', 'Ожидает оплаты', NULL),
(3, 23, 2, '2023-03-01', '2023-03-10', 'Ожидает оплаты', NULL),
(6, 13, 1, '2023-03-31', '2023-03-16', 'Ожидает оплаты', NULL),
(7, 14, 4, '2023-03-31', '2023-03-16', 'Ожидает оплаты', NULL),
(8, 31, 2, '2023-04-01', '2023-04-07', 'Ожидает оплаты', NULL),
(10, 24, 4, '2023-04-21', '2023-04-15', 'Ожидает оплаты', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `dop_ys`
--
ALTER TABLE `dop_ys`
  ADD PRIMARY KEY (`K_ysl`),
  ADD KEY `Naim` (`Naim`);

--
-- Индексы таблицы `klient`
--
ALTER TABLE `klient`
  ADD PRIMARY KEY (`K_post`);

--
-- Индексы таблицы `nomera`
--
ALTER TABLE `nomera`
  ADD PRIMARY KEY (`Nom_kom`);

--
-- Индексы таблицы `okaz_dy`
--
ALTER TABLE `okaz_dy`
  ADD PRIMARY KEY (`Kod`),
  ADD KEY `Nom_kom` (`Nom_kom`),
  ADD KEY `usluga` (`usluga`);

--
-- Индексы таблицы `sotrudniki`
--
ALTER TABLE `sotrudniki`
  ADD PRIMARY KEY (`K_sot`);

--
-- Индексы таблицы `zan_nom`
--
ALTER TABLE `zan_nom`
  ADD PRIMARY KEY (`Nom`),
  ADD KEY `Nom_kom` (`Nom_kom`),
  ADD KEY `K_post` (`K_post`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `klient`
--
ALTER TABLE `klient`
  MODIFY `K_post` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `okaz_dy`
--
ALTER TABLE `okaz_dy`
  MODIFY `Kod` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `sotrudniki`
--
ALTER TABLE `sotrudniki`
  MODIFY `K_sot` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `zan_nom`
--
ALTER TABLE `zan_nom`
  MODIFY `Nom` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `okaz_dy`
--
ALTER TABLE `okaz_dy`
  ADD CONSTRAINT `okaz_dy_ibfk_1` FOREIGN KEY (`Nom_kom`) REFERENCES `nomera` (`Nom_kom`),
  ADD CONSTRAINT `okaz_dy_ibfk_2` FOREIGN KEY (`usluga`) REFERENCES `dop_ys` (`K_ysl`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `zan_nom`
--
ALTER TABLE `zan_nom`
  ADD CONSTRAINT `zan_nom_ibfk_1` FOREIGN KEY (`Nom_kom`) REFERENCES `nomera` (`Nom_kom`),
  ADD CONSTRAINT `zan_nom_ibfk_4` FOREIGN KEY (`K_post`) REFERENCES `klient` (`K_post`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
