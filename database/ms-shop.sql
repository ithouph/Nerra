-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 14, 2019 at 10:14 PM
-- Server version: 10.1.30-MariaDB
-- PHP Version: 7.2.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ms-shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id_category` int(11) NOT NULL,
  `category_name` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `category_datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cat_daily`
--

CREATE TABLE `cat_daily` (
  `cat_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `cat_income` int(11) NOT NULL,
  `cat_consom` int(11) NOT NULL,
  `uids` int(11) NOT NULL,
  `cat_datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id` int(11) NOT NULL,
  `primary_type` enum('false','true') NOT NULL,
  `name` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `phone` varchar(55) NOT NULL,
  `address` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `mail` varchar(55) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id`, `primary_type`, `name`, `phone`, `address`, `mail`, `datee`) VALUES
(1, 'true', 'MS.CLIENT', '+(222) 31141312', 'MR/NKTT/TYZ', 'ms.client@mail.com', '12/12/2019');

-- --------------------------------------------------------

--
-- Table structure for table `consommation`
--

CREATE TABLE `consommation` (
  `id` int(11) NOT NULL,
  `uids` int(11) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `sold` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL,
  `dys` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `debts`
--

CREATE TABLE `debts` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `uids` int(11) NOT NULL,
  `paying_off` int(11) NOT NULL,
  `debts` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `devis`
--

CREATE TABLE `devis` (
  `id` int(11) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `client_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `devis_sale`
--

CREATE TABLE `devis_sale` (
  `id` int(11) NOT NULL,
  `ref` varchar(20) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `clients_id` int(11) NOT NULL,
  `qte` int(11) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `sell_total` int(11) NOT NULL,
  `prix_unite` int(11) NOT NULL,
  `prix_totale` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL,
  `stid` int(11) NOT NULL,
  `dvid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `expired`
--

CREATE TABLE `expired` (
  `id` int(11) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `client_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `expired_pay`
--

CREATE TABLE `expired_pay` (
  `id` int(11) NOT NULL,
  `exids` int(11) NOT NULL,
  `cids` int(11) NOT NULL,
  `sold` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `expired_sale`
--

CREATE TABLE `expired_sale` (
  `id` int(11) NOT NULL,
  `ref` varchar(20) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `clients_id` int(11) NOT NULL,
  `qte` int(11) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `sell_total` int(11) NOT NULL,
  `prix_unite` int(11) NOT NULL,
  `prix_totale` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL,
  `stid` int(11) NOT NULL,
  `sdid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `facture`
--

CREATE TABLE `facture` (
  `id` int(11) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `client_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `infos`
--

CREATE TABLE `infos` (
  `id` int(11) NOT NULL,
  `title` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `logo` varchar(10) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `mail` varchar(55) NOT NULL,
  `address` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `bio` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `datee` varchar(10) NOT NULL,
  `ser_nameric` varchar(11) NOT NULL,
  `date_expire` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `infos`
--

INSERT INTO `infos` (`id`, `title`, `logo`, `phone`, `mail`, `address`, `bio`, `datee`, `ser_nameric`, `date_expire`) VALUES
(1, 'YOUR SHOP', '541.png', '+(222) 31141312', 'example@email.com', 'MR/NKTT/TVZ', 'Here can be your description or a other our stuations ', '09/12/2019', 'CNU310BZ02', '14/12/2019');

-- --------------------------------------------------------

--
-- Table structure for table `stockage`
--

CREATE TABLE `stockage` (
  `id` int(11) NOT NULL,
  `ref` varchar(20) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `qte` int(11) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `total_amount` int(11) NOT NULL,
  `prix_vente` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(20) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `usernamee` varchar(20) NOT NULL,
  `passwordd` varchar(20) NOT NULL,
  `user_type` enum('master','admin','user') NOT NULL DEFAULT 'admin',
  `user_status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `phone` varchar(20) NOT NULL,
  `mail` varchar(55) NOT NULL,
  `datee` varchar(10) NOT NULL,
  `order_by` enum('id','ref','designation','qte','datee') NOT NULL DEFAULT 'id',
  `lang` enum('en','fr','ar') NOT NULL DEFAULT 'en'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nom`, `usernamee`, `passwordd`, `user_type`, `user_status`, `phone`, `mail`, `datee`, `order_by`, `lang`) VALUES
(1, 'Master', 'ms.master', '7OjONPgFNKsX5oX', 'master', 'Active', '+(222) 31141312', 'ms.master@mail.com', '14/12/2019', 'id', 'en');

-- --------------------------------------------------------

--
-- Table structure for table `ventes`
--

CREATE TABLE `ventes` (
  `id` int(11) NOT NULL,
  `ref` varchar(20) NOT NULL,
  `designation` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `clients_id` int(11) NOT NULL,
  `qte` int(11) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `sell_total` int(11) NOT NULL,
  `prix_unite` int(11) NOT NULL,
  `prix_totale` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL,
  `dys` year(4) NOT NULL,
  `stid` int(11) NOT NULL,
  `fcid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `workers`
--

CREATE TABLE `workers` (
  `id` int(11) NOT NULL,
  `name` varchar(55) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `phone` varchar(20) NOT NULL,
  `saleur` int(11) NOT NULL,
  `datee` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

--
-- Indexes for table `cat_daily`
--
ALTER TABLE `cat_daily`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `consommation`
--
ALTER TABLE `consommation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debts`
--
ALTER TABLE `debts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `devis`
--
ALTER TABLE `devis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `devis_sale`
--
ALTER TABLE `devis_sale`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expired`
--
ALTER TABLE `expired`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expired_pay`
--
ALTER TABLE `expired_pay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expired_sale`
--
ALTER TABLE `expired_sale`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `infos`
--
ALTER TABLE `infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stockage`
--
ALTER TABLE `stockage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workers`
--
ALTER TABLE `workers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id_category` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cat_daily`
--
ALTER TABLE `cat_daily`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `consommation`
--
ALTER TABLE `consommation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debts`
--
ALTER TABLE `debts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `devis`
--
ALTER TABLE `devis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `devis_sale`
--
ALTER TABLE `devis_sale`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expired`
--
ALTER TABLE `expired`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expired_pay`
--
ALTER TABLE `expired_pay`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expired_sale`
--
ALTER TABLE `expired_sale`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `facture`
--
ALTER TABLE `facture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `infos`
--
ALTER TABLE `infos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stockage`
--
ALTER TABLE `stockage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workers`
--
ALTER TABLE `workers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
