-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 05 Oca 2026, 20:30:17
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `teacher_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_email` varchar(100) NOT NULL,
  `lesson_topic` varchar(100) DEFAULT 'Belirtilmemiş',
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Beklemede',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `appointments`
--

INSERT INTO `appointments` (`id`, `student_name`, `student_email`, `lesson_topic`, `appointment_date`, `appointment_time`, `status`, `created_at`) VALUES
(1, 'Mehmet Kerim Gündemir', 'gundemirkerim9@gmail.com', 'Belirtilmemiş', '2025-11-13', '09:00:00', 'Onaylandı', '2025-11-08 14:07:33'),
(2, 'Kemal Talha Yüksel', 'kemaltlhyksl@gmail.com', 'Genel İngilizce', '2025-11-21', '14:00:00', 'İptal Edildi', '2025-11-08 17:14:09'),
(3, 'Numan Sarıboğa', 'nmnsrbg12@gmail.com', 'Konuşma Pratiği (Speaking)', '2025-11-30', '16:00:00', 'Beklemede', '2025-11-08 18:20:48'),
(4, 'Samet Balcı', 'blavla123145@gmail.com', 'Sınav Hazırlık (YDT/TOEFL)', '2025-11-16', '13:00:00', 'Onaylandı', '2025-11-09 10:57:27');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
