-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 20 jun 2025 om 16:36
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `products`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `components`
--

CREATE TABLE `components` (
  `id` int(11) NOT NULL,
  `Naam` varchar(255) NOT NULL,
  `Prijs` double NOT NULL,
  `Beschrijfing` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `components`
--

INSERT INTO `components` (`id`, `Naam`, `Prijs`, `Beschrijfing`, `image`) VALUES
(3, 'GeForce RTX 3070', 500, 'Nvidia Product', 'Geforce3070.png'),
(4, 'Geforce RTX 5090', 2000, 'Nvidia Product', 'Geforce5090.png'),
(5, 'Geforce RTX 4060', 500, 'Nvidia Product', '4060.png'),
(6, 'Ryzen 9 9900x', 550, 'Ryzen Product', 'R9.png'),
(7, 'Ryzen 7 3800x', 450, 'Ryzen Product', 'R7.png'),
(8, 'Ryzen 5 5600x', 199, 'Ryzen Product', 'R5.png'),
(9, 'Black PC Case', 100, 'No Description', 'Black.png'),
(10, 'White PC Case', 100, 'No Description', 'White.png'),
(11, 'Blue PC Case', 100, 'No Description', 'Blue.png'),
(12, 'ASUS TUF GAMING Z490 PLUS', 600, 'ASUS Z490 PLUS', 'M1.png'),
(13, 'MSI MPG B550 GAMING CARBON WiFi', 800, 'MSI B550', 'M2.png'),
(14, 'GIGABYTE B550 GAMING X V2', 750, 'GIGABYTE B550', 'M3.png');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `rating` decimal(7,2) NOT NULL DEFAULT 1.00,
  `text` text NOT NULL DEFAULT 'geen review achter gelaten',
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `review`
--

INSERT INTO `review` (`id`, `full_name`, `rating`, `text`, `product_id`) VALUES
(3, 'Shermaine', 8.00, '\"werkt goed\"', 4),
(4, 'Calvin', 6.00, '\"Prestatie kan beter\"', 3);


-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `is_admin`) VALUES
(1, 'Test', 'Test', 0),
(2, 'rayen', '$2y$10$IFAr4hbdUyrofj.hN3y26eaM.g1kpU/qGVEgMqp08rh.kYOqzZ1QK', 0),
(4, 'niemand', '$2y$10$.awZTfs4pjrrT//U71rN1OBHnFOj4DOmxxr0vTdYARBo4qyzANoa2', 0),
(6, 'shermaine', '$2y$10$WKRcIJ3ZiN.1qyKCm4YJXe8F06pOdrRnUJVVMoMTSHawxonJhcGEe', 0),
(7, 'admin', '$2y$10$e0NRXq6q6q6q6q6q6q6q6u6q6q6q6q6q6q6q6q6q6q6q6q6q6q6q6', 1),
(9, 'ADMINTEST', '$2y$10$0BYJJ4QEHCRb0jkyQLXpU.DQ0kiH7aneUPrvmfpE0vFtn6R.MIIqa', 1);

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `components`
--
ALTER TABLE `components`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--

-- Indexen voor tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--

-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `components`
--
ALTER TABLE `components`

  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT voor een tabel `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--

-- AUTO_INCREMENT voor een tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--

-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `Product_review` FOREIGN KEY (`product_id`) REFERENCES `components` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
