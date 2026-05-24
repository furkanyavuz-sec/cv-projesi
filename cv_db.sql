-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 24 May 2026, 16:30:43
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `cv_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `certificate_name` varchar(150) NOT NULL,
  `organization` varchar(150) NOT NULL,
  `issue_date` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `education`
--

CREATE TABLE `education` (
  `id` int(11) NOT NULL,
  `school_name` varchar(150) NOT NULL,
  `department` varchar(150) NOT NULL,
  `start_date` varchar(20) NOT NULL,
  `end_date` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `education`
--

INSERT INTO `education` (`id`, `school_name`, `department`, `start_date`, `end_date`) VALUES
(1, 'İstanbul Teknik Üniversitesi', 'Siber Güvenlik Analistliği ve Operatörlüğü', 'Eylül 2025', 'Günümüz');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `experience`
--

CREATE TABLE `experience` (
  `id` int(11) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `position` varchar(150) NOT NULL,
  `start_date` varchar(20) NOT NULL,
  `end_date` varchar(20) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `experience`
--

INSERT INTO `experience` (`id`, `company_name`, `position`, `start_date`, `end_date`, `description`) VALUES
(1, 'İTÜ InfoSec Kulübü', 'Denetim Kurulu Başkanı (Liderlik & Organizasyon)', 'Aktif', '', 'Kulüp faaliyetlerinin organizasyonel süreçlerinin takibi ve sorumluluk yönetimi alanlarında aktif rol üstlenmekteyim. Üniversite öncesinde 9 yıl süren profesyonel spor geçmişim ve takım kaptanlığı deneyimim sayesinde disiplin, ekip koordinasyonu ve liderlik konularında güçlü bir altyapı kazandım.'),
(2, 'TÜBİTAK 2209-A Araştırma Projesi', 'OSIRIS - OSINT Tabanlı Güvenlik Analiz Projesi', 'Akademik Dönem', '', 'TÜBİTAK 2209-A kapsamında yürütülen OSINT tabanlı güvenlik analiz projesinde, Python kullanarak açık kaynaklı verilerin otomatik toplanmasına yönelik veri kazıma ve API entegrasyon süreçlerinde görev aldım. Elde edilen verilerin OWASP ve NIST çerçevelerine uygun şekilde sınıflandırılması ve risk puanlaması süreçlerine katkı sağladım.');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `general_info`
--

CREATE TABLE `general_info` (
  `id` int(11) NOT NULL,
  `name_surname` varchar(100) NOT NULL,
  `city` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `about_me` text NOT NULL,
  `lab_solved` varchar(50) DEFAULT '400+ LABS',
  `focus` varchar(50) DEFAULT 'PURPLE TEAM',
  `certs_count` varchar(50) DEFAULT '2 CERTIFIED',
  `status_work` varchar(50) DEFAULT 'OPEN TO WORK',
  `ctf_count` int(11) DEFAULT 42
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `general_info`
--

INSERT INTO `general_info` (`id`, `name_surname`, `city`, `email`, `phone`, `title`, `about_me`, `lab_solved`, `focus`, `certs_count`, `status_work`, `ctf_count`) VALUES
(1, 'Abdülkadir Furkan Yavuz', 'İstanbul, Beykoz', 'yavuza23@itu.edu.tr', '+90 545 934 15 83', 'Siber Güvenlik MYO Öğrencisi', 'İstanbul Teknik Üniversitesi Siber Güvenlik Meslek Yüksekokulu öğrencisiyim. Ağ güvenliği, işletim sistemleri ve web uygulama güvenliği alanlarında teknik yetkinlik geliştirmekte; edindiğim teorik bilgileri TryHackMe ve Hackviser gibi platformlarda gerçekleştirdiğim uygulamalı çalışmalarla pekiştirmekteyim. Bu pratik çalışmalarımın bir neticesi olarak, Hackviser platformundaki siber güvenlik laboratuvarlarını çözerek genel sıralamada en iyi %1\'lik dilime girdim. Aynı zamanda, ofansif ve defansif siber güvenlik deneyimimi geliştirmek amacıyla Siber Vatan eğitim programlarına aktif olarak katılmakta ve çeşitli CTF yarışmalarında mücadele etmekteyim. TÜBİTAK 2209-A kapsamında yürütülen OSINT odaklı bir güvenlik ürünü geliştiren ekipte aktif rol almakta, güvenlik analiz süreçlerine katkı sağlamaktayım. Teknik bilgi birikimimi veri güvenliği, sistem sürekliliği ve kurumsal BT operasyonları çerçevesinde geliştirmeyi ve kurumsal ortamlarda etkin şekilde uygulamayı hedeflemekteyim.', '400+ LABS', 'PURPLE TEAM', '2 CERTIFIED', 'OPEN TO WORK', 42);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hobbies`
--

CREATE TABLE `hobbies` (
  `id` int(11) NOT NULL,
  `hobby_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'test', 'test@gmail.com', 'test', '2026-05-24 14:16:18');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `skill_name` varchar(100) NOT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `skills`
--

INSERT INTO `skills` (`id`, `skill_name`, `level`) VALUES
(1, 'TCP/IP, DNS, DHCP, HTTP/HTTPS Protokolleri', 1),
(2, 'VLAN yapılandırması, statik/dinamik yönlendirme', 1),
(3, 'Cisco Packet Tracer ile ağ senaryoları', 1),
(4, 'Linux (Debian/Kali) sistem yönetimi ve Bash scripting', 1),
(5, 'Windows sistem yönetimi ve güvenlik yapılandırmaları', 1),
(6, 'OWASP Top 10 prensipleri', 2),
(7, 'Log analizi (SIEM) ve temel olay müdahale süreçleri', 2),
(8, 'Zafiyet Analizi ve Atak Vektörleri (XSS, SQL Injection)', 2),
(9, 'Web uygulama güvenliğine yönelik temel test yaklaşımları', 2),
(10, 'Python: Otomasyon ve OSINT odaklı araç geliştirme', 3),
(11, 'C#: Nesne Yönelimli Programlama (OOP)', 3),
(12, 'Ağ segmentasyonu ve erişim kontrol mekanizmaları', 4),
(13, 'IT/OT güvenlik gereksinimleri hakkında temel bilgi', 4),
(14, 'Cloud Security kavramları (AWS/Azure)', 4);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `experience`
--
ALTER TABLE `experience`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `general_info`
--
ALTER TABLE `general_info`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `hobbies`
--
ALTER TABLE `hobbies`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `education`
--
ALTER TABLE `education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `experience`
--
ALTER TABLE `experience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `general_info`
--
ALTER TABLE `general_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `hobbies`
--
ALTER TABLE `hobbies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
