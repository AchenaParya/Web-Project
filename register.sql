-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2024 at 06:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `register`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(3) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `email`, `pass`) VALUES
(11, 'achena2002@gmail.com', 'achena2002'),
(12, 'arpitamandal7029@gmail.com', 'arpita7029');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `bid` int(10) NOT NULL,
  `uid` int(10) NOT NULL,
  `tid` int(10) NOT NULL,
  `service` varchar(30) NOT NULL,
  `problem` varchar(100) NOT NULL,
  `specify` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`bid`, `uid`, `tid`, `service`, `problem`, `specify`, `date`, `time`) VALUES
(4, 7, 2, 'Car Rent', 'Micro Truck', 'for delivery', '2024-05-30', '13:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `service_provider`
--

CREATE TABLE `service_provider` (
  `id` int(11) NOT NULL,
  `tb_user_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `number` varchar(20) NOT NULL,
  `gender` varchar(15) NOT NULL,
  `dob` varchar(16) NOT NULL,
  `address` varchar(100) NOT NULL,
  `service` varchar(30) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `ID proof` varchar(100) NOT NULL,
  `police References` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `password` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_provider`
--

INSERT INTO `service_provider` (`id`, `tb_user_id`, `name`, `email`, `number`, `gender`, `dob`, `address`, `service`, `photo`, `ID proof`, `police References`, `experience`, `password`) VALUES
(2, 22, 'Shibu Jana', 'shibu2000@gmail.com', '8567352065', 'male', '2000-10-03', 'Keranitola,Midnapore,721101', 'Car Rent', '1rEcKJaHR3eKE2qIhfiJ.jpeg', 'KOaecFTfgu0NiPLHiqN7.jpg', 'MgWxYpa2IwBxKysx8296.jpg', '3yrs', '$2y$10$rnh/09Fc0jMY8WxcZq390.wQhiK392mQvX.AT2qSIcfSOTme9oeDm'),
(3, 35, 'Pritam Sarkar', 'pritam215@gmail.com', '8597508045', 'male', '1990-02-15', 'Amtola,Midnapore,721101', 'pest_control', 'bpvJC7S1tLlO9C54XTcO.jpeg', 'Cx2HvETQxhr7oVjcjtw6.jpg', 'StiGH2P90kRc8ongXeDh.jpg', '15yrs', '$2y$10$Odb2d3gJGe2XU.NGmQgAV.ede5cRIPBfpONcBrvYmWOX7lezeVhGe'),
(4, 23, 'Sk Sahil Khan', 'sahil810@gmail.com', '9877568292', 'male', '1998-08-10', 'Razabazar,Midnapore,721101', 'Car Rent', '6S9AnG38NRuxeO1vh5Wt.jpeg', 'ZI1nG9ml2ys1GOzYqkZZ.jpg', 'DqL81sJ6ufWJp1yQM5f8.jpg', '5yrs', '$2y$10$z/YNtyJKrh7q/7Jmnz3sNOtsfYpF.41svMXDtj4hg1okB7EdfDueC'),
(6, 24, 'Rahul Das', 'rahul145@gmail.com', '9732855405', 'male', '1990-05-14', 'Mirbazar,Midnapore,721101', 'Car Rent', 'jA5LvKtMarlUwEqeikkD.jpeg', 'RQTRcQnPYUxfvadcw361.jpg', '71u2uu2dYV8Wn39UQs4d.jpg', '8yrs', '$2y$10$ulOWOwoJ/GLs7dff1APAk.1CTS7bN6b9lSx8C9S.C4JxfIuRcZmaq'),
(7, 25, 'Palash Ghorai', 'palash595@gmail.com', '7872345860', 'male', '1995-05-04', 'Kotwali Bazar,Midnapore,721101', 'technician', 'qVDwzDn9UcbWhSuKGjtn.jpeg', 'Zk9sMhmtxN2A7qS4HmsP.jpg', 'Ipo2FRuIGPRZs3p9WRgG.jpg', '10yrs', '$2y$10$VkatfIX.rbAohqsYrhGmQuwzp48vaGfu.TrVnsORQLA5vR7q.mCvG'),
(8, 26, 'Suraj Mahapatra', 'suraj2002@gmail.com', '7408593252', 'male', '2002-09-14', 'Keranitola,Midnapore,721101', 'technician', 'PF2YoZaiyQrNVcd8IdCj.jpeg', '1UGF3II8nR9387Qt80GQ.jpg', 'vI7GrSIparsPSHzbuFxs.jpg', '4yrs', '$2y$10$6u.2lYODfH/ZvXGQxt9joOe3Ghb67msjTNlkicfWuVGbBq5DwVCBS'),
(9, 27, 'Tapas Jana', 'tapasjana104@gmail.c', '9434651258', 'male', '1995-04-10', 'Mallick Chak,Midnapore,721101', 'plumber', '24fQMiK4rsCE13P0xzGP.jpeg', 'hQJJ1WyHxcwRojzBMbem.jpg', 'bm5FuX9V9zdgzpNNb5tu.jpg', '14yrs', '$2y$10$aBliCWoJYlyP5Lbxpj/DF.2pJ2pEhCvY9uwvthZFqUoMRnGsDMAAa'),
(10, 28, 'Prabhasis Maity', 'maityprabhasis14@gma', '8595225860', 'male', '1998-09-14', 'Jugnitola,Midnapore,721101', 'plumber', 'DS21rEUn7Qliql5vQpJg.jpeg', 'UJTfcMN7EFyY9x89HKvL.jpg', 'FaPjR841gJR8h0emUXrW.jpg', '5yrs', '$2y$10$5Hj17t7MNYS4yGfEk1WKtuIF1rhOPmIaZgbKrzkiE736I6kgjaV9S'),
(11, 30, 'Subhadip Kar', 'subha158@gmail.com', '7407295810', 'male', '1997-08-15', 'Keranitola,Midnapore,721101', 'carpenter', 'tpPUHVONH0slUCW17kIV.jpeg', '9saAW44dYPuJnzJRl4y0.jpg', 'gknyAdxrhHqottqU9FFP.jpg', '5yrs', '$2y$10$dwoXjr6a6Z08iI/B/ip9qu4H1mswt2GNPzdwTWQaCAsyU6ffJVZs.'),
(12, 31, 'Shibam Sahoo', 'shibam1994@gmail.com', '9732566205', 'male', '1994-02-16', 'Razabazar,Midnapore,721101', 'carpenter', '0j1SH1dK2yobQ6yiwtcT.jpeg', 'rGTbN4fK8vsJQo90rasr.jpg', 'ENS8eofhrGT9lsvE6aws.jpg', '8yrs', '$2y$10$32Dymyjd0aM/Irm53eIlTuUrlOuuMOcOYX35G5Ns1R.c9cHKWImyu'),
(13, 32, 'Laxmi Das', 'laxmidas596@gmail.co', '7797568052', 'female', '1967-03-02', 'Saratpalli,Midnapore,721101', 'household_chores', 'nM54sNak5NUZPXAIYdwA.jpeg', 'dgolQkm6JbuvCLFtiXwS.jpg', 'th1HbXhtLqzB41M30jjs.jpg', '20yrs', '$2y$10$EzIk5e2EIg7qgsWor3jfGOaD8nwOPyWJE/LQmOLA1Cd/5hcPJbzuG');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(30) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `number` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` varchar(15) NOT NULL,
  `address` varchar(50) NOT NULL,
  `service` varchar(20) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `ID proof` varchar(100) NOT NULL,
  `police References` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `password` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `name`, `email`, `number`, `gender`, `dob`, `address`, `service`, `photo`, `ID proof`, `police References`, `experience`, `password`) VALUES
(33, 'Shibani Saren', 'shibani147@gmail.com', '9800335268', 'female', '1985-07-14', 'Bidhan Nagar,Midnapore,721101', 'household_chores', 'wsL4uQ4Lhv4HKbUtw9sB.jpeg', 'pqRXX4OPuUx33HCTo5c9.jpg', 'Nj5DfuygRCI4NJ0CAYHq.jpg', '5yrs', '$2y$10$.fRj.4TpTksnFtxl0d5joeUczR0WYTezDq5fr1bBvkaw4jKjYfIiO'),
(34, 'Sima Malakar', 'sima789@gmail.com', '7872543680', 'female', '1982-10-04', 'Ashok Nagar,Midnapore,721101', 'household_chores', 'YREiBhvJW44p9KbimsJs.jpeg', 'en3jzOWzBGjP2KzO5k2V.jpg', 't1VHlxOxJi4SzH8Dqc9c.jpg', '3yrs', '$2y$10$nS.9nQ7RIuxw/Ngf7.UR2ex2H8o4KL16HHJDXCRNk/drsnTkemqXC'),
(35, 'Pritam Sarkar', 'pritam215@gmail.com', '8597508045', 'male', '1990-02-15', 'Amtola,Midnapore,721101', 'pest_control', 'bpvJC7S1tLlO9C54XTcO.jpeg', 'Cx2HvETQxhr7oVjcjtw6.jpg', 'StiGH2P90kRc8ongXeDh.jpg', '15yrs', '$2y$10$Odb2d3gJGe2XU.NGmQgAV.ede5cRIPBfpONcBrvYmWOX7lezeVhGe');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(10) NOT NULL,
  `uname` varchar(30) NOT NULL,
  `uemail` varchar(40) NOT NULL,
  `unumber` varchar(10) NOT NULL,
  `ugender` varchar(10) NOT NULL,
  `udob` varchar(15) NOT NULL,
  `upin` varchar(10) NOT NULL,
  `uhouse` varchar(50) NOT NULL,
  `uroad` varchar(50) NOT NULL,
  `ulandmark` varchar(100) NOT NULL,
  `uimage` varchar(100) NOT NULL,
  `upassword` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uid`, `uname`, `uemail`, `unumber`, `ugender`, `udob`, `upin`, `uhouse`, `uroad`, `ulandmark`, `uimage`, `upassword`) VALUES
(7, 'Achena Parya', 'achena2002@gmail.com', '8597306058', 'female', '2002-08-07', '721101', '101', 'Mallick Chak, Bara Bazar', 'Punjabi Ghar', 'wFQavH2WP99irLOvw80D.jpg', '$2y$10$2mcE60VW9N4qBXAdMre/pexn9FjgWNYFU8fle5uxXYk.ax9/g/zqq'),
(8, 'Arpita Mandal', 'arpita12@gmail.com', '7029612431', 'female', '2002-02-10', '721101', '105', 'Raja Bazar', 'Mio Amore', 'RRAvwlZ77fXcSPuUnS09.jpg', '$2y$10$.aK1RX7uqrsdz1HMiSFdOe9xgYzaWZzaohcOxzXVz99tOur9Lhjqe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`bid`);

--
-- Indexes for table `service_provider`
--
ALTER TABLE `service_provider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `bid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `service_provider`
--
ALTER TABLE `service_provider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
