-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: sql107.infinityfree.com
-- Üretim Zamanı: 16 Ara 2026, 04:11:52
-- Sunucu sürümü: 11.8.10-MariaDB
-- PHP Sürümü: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `if0_43710154_topkapivote`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `polls`
--

CREATE TABLE `polls` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `closes_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `polls`
--

INSERT INTO `polls` (`id`, `user_id`, `title`, `description`, `image_path`, `status`, `closes_at`, `created_at`) VALUES
(1, 2, 'Final Haftasi Kutuphane Calisma Saatleri', 'Donem sonu sinav haftasinda kutuphanenin kac satte kadar acik kalmasini istersiniz?', NULL, 'open', '2026-12-31 23:59:00', '2026-12-16 08:14:55'),
(2, 3, 'Bahar Donemi Teknik Kulup Etkinligi', 'Ilk bahar etkinliginde hangi alanda atolye veya seminer duzenlensin?', NULL, 'open', '2026-12-28 20:00:00', '2026-12-16 08:14:55'),
(3, 1, 'Kampus Yemekhanesi Menu Tercihi', 'Haftalik menuye eklenecek yeni secenek icin sonuclanan oylama.', NULL, 'closed', '2026-12-01 18:00:00', '2026-12-16 08:14:55');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `poll_options`
--

CREATE TABLE `poll_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `poll_id` int(10) UNSIGNED NOT NULL,
  `option_text` varchar(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `poll_options`
--

INSERT INTO `poll_options` (`id`, `poll_id`, `option_text`) VALUES
(1, 1, '22:00 a kadar acik kalsin'),
(2, 1, '00:00 (Gece yarisina) kadar acik kalsin'),
(3, 1, '7/24 acik kalsin'),
(4, 2, 'Web ve Veritabani Gelistirme'),
(5, 2, 'Veri Analizi ve Yapay Zeka'),
(6, 2, 'Siber Guvenlik ve Ag Temelleri'),
(7, 3, 'Izgara Tavuk ve Bulgur Pilavi'),
(8, 3, 'Zeytinyagli Tabagi ve Corba');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('member','admin') NOT NULL DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Cemalettin Dogukan Alp Turk', 'admin@topkapi.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-12-16 08:14:55'),
(2, 'Bugra Akgun', 'member@topkapi.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-16 08:14:55'),
(3, 'Arda Yasin Kayretli', 'arda@topkapi.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', '2026-12-16 08:14:55'),
(4, 'kaan turk', 'dokitrr@gmail.com', '$2y$12$xtUf6BV2BoWTVIilw/VStOU3j.rnrvrRIXbgiu8k0kcA5SO1uEjqC', 'admin', '2026-12-16 08:46:18');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `votes`
--

CREATE TABLE `votes` (
  `id` int(10) UNSIGNED NOT NULL,
  `poll_id` int(10) UNSIGNED NOT NULL,
  `option_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `votes`
--

INSERT INTO `votes` (`id`, `poll_id`, `option_id`, `user_id`, `created_at`) VALUES
(1, 1, 2, 2, '2026-12-16 08:14:55'),
(2, 1, 3, 3, '2026-12-16 08:14:55'),
(3, 2, 4, 2, '2026-12-16 08:14:55'),
(4, 3, 7, 2, '2026-12-16 08:14:55'),
(5, 3, 7, 3, '2026-12-16 08:14:55'),
(6, 1, 2, 4, '2026-12-16 08:46:42');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `polls`
--
ALTER TABLE `polls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_polls_user` (`user_id`),
  ADD KEY `idx_polls_status_closes` (`status`,`closes_at`);

--
-- Tablo için indeksler `poll_options`
--
ALTER TABLE `poll_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_options_poll` (`poll_id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- Tablo için indeksler `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_votes_poll_user` (`poll_id`,`user_id`),
  ADD KEY `idx_votes_option` (`option_id`),
  ADD KEY `idx_votes_user` (`user_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `polls`
--
ALTER TABLE `polls`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `poll_options`
--
ALTER TABLE `poll_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `polls`
--
ALTER TABLE `polls`
  ADD CONSTRAINT `fk_polls_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `poll_options`
--
ALTER TABLE `poll_options`
  ADD CONSTRAINT `fk_options_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Tablo kısıtlamaları `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_votes_option` FOREIGN KEY (`option_id`) REFERENCES `poll_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_votes_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_votes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
