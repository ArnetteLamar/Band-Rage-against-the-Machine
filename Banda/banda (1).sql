-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05-Nov-2025 às 14:24
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `banda`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `banda`
--

CREATE TABLE `banda` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `passsword` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `telefone` varchar(40) DEFAULT NULL,
  `assunto` varchar(60) NOT NULL,
  `mensagem` text NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `nome`, `email`, `telefone`, `assunto`, `mensagem`, `ip`, `user_agent`, `created_at`) VALUES
(1, 'Arnette Hallman Hallman, Arnette', 'Arnettelamar@gmail.com', '914648781', 'suporte', 'adasdasdadsad', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-05 11:59:47'),
(2, 'Arnette Hallman Hallman, Arnette', 'Arnettelamar@gmail.com', '914648781', 'suporte', 'sefseffsefssffsfsesfefsefsefsefsefsefe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-05 12:00:00'),
(3, 'Arnette Hallman Hallman, Arnette', 'Arnettelamar@gmail.com', '914648781', 'suporte', 'zbbfdzbfdbfdzdfbzbfd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-05 12:22:41');

-- --------------------------------------------------------

--
-- Estrutura da tabela `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed') DEFAULT 'pending',
  `total` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` enum('S','M','L','XL','XXL') NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `stock`) VALUES
(1, 1, 'S', 10),
(2, 1, 'M', 15),
(3, 1, 'L', 8),
(4, 1, 'XL', 5),
(5, 1, 'XXL', 2),
(6, 2, 'S', 5),
(7, 2, 'M', 12),
(8, 2, 'L', 7),
(9, 2, 'XL', 3),
(10, 2, 'XXL', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `profile_pic`) VALUES
(1, 'Joana', 'joana11@hotmail.com', '$2y$10$AcqEf/azGm9jp8DbPGE0feBwWhrMZdPiXVIVKxLmTAw2VTwPrS0LG', 'user', NULL),
(2, 'joanalindademorrer', 'matiasoeiro@hotmail.com', '$2y$10$1rqP7sxVkhbfcG/WxxpGPu3eekWU1yxnG6GB8D0r/mlZgT0GeoQjG', 'user', NULL),
(3, 'pedro', 'pedro1@hotmail.com', '$2y$10$Ob6q6AlYUQO.tfj8cmqU1.69ql9czJwmPyTUEZzIClcOx/gocWuPy', 'user', NULL),
(4, 'joana22', 'joana22@hotmail.com', '$2y$10$EB8hYUm3LymtihDB.unuP.5XMgFL5TG0QSOpp4JwrNTTcwXIxMBc6', 'user', NULL),
(5, 'arnette', 'arnette@hotmail.com', '$2y$10$598vunSfQAGuuM/JWNB32OEHQH9SYMzKE38FBdjHibdobhhT0LHtG', 'user', '/Banda/uploads/avatars/av_1760959216_f83faca2.jpg'),
(6, 'arnette22', 'arnette22@hotmail.com', '$2y$10$vVbhtz1Wk5kAJViHd3hIJOyBTrNeiqufx6Pw27Y9WWGBJ4WqfXGMy', 'user', '/Banda/uploads/avatars/av_1761125581_7d1f5626.jpg'),
(7, 'admin', 'admin@banda.local', '$2y$10$D4f5ohakLWFTJJ7L2D94deNdqdG16iOSHICfi2E0AZd5MiqzsSzha', 'admin', NULL),
(8, 'arnette23', 'arnette23@gmail.com', '$2y$10$nrcM5I6nndazWHIgCNU4vuztj/zveZ8DpsX.7TkRf6rL.mN9uMwZm', 'user', '/Banda/uploads/avatars/av_1761738210_61487941.jpg'),
(9, 'arnette24', 'arnette24@gmail.com', '$2y$10$dWLvgvviZdrab9wxePQaCuZyfu6dIbnbnLOC1zcPCCGocQvjJ1Ioq', 'user', '/Banda/uploads/avatars/u1761738617_8e98cba9.jpg'),
(13, 'joana11', 'arnette25@gmai.com', '$2y$10$s4EVpd0hbtfppHx6iRNub.BdsKy7.yY1Z6dqmwdx/v1SdqLCB9lOi', 'user', '/Banda/uploads/avatars/u1761740991_85a15307.jpg'),
(14, 'manel', 'manel22@hotmail.com', '$2y$10$XpKrGnWffUtZZ61yqEdNcuuvwKRduhkYQYXRFsqfkGbRKqpft3tSu', 'user', '/Banda/uploads/avatars/u1761917323_f343eff4.jpg'),
(15, 'Pedropinto', 'pedropinto@hotmail.com', '$2y$10$wzDUMoXOb0EBNQIauWokOOC6KKXJc0u7TddSs2pbSNRMs9yIRnvW2', 'user', '/Banda/uploads/avatars/u1762341406_3ffd72bb.jpg');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `assunto` (`assunto`),
  ADD KEY `created_at` (`created_at`);

--
-- Índices para tabela `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Índices para tabela `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Índices para tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_product_size` (`product_id`,`size`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variant_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
