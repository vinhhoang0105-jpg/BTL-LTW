-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 04:00 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ltw`
--

-- --------------------------------------------------------

--
-- Table structure for table `cohoi`
--

CREATE TABLE `cohoi` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(190) DEFAULT NULL,
  `value` decimal(15,2) DEFAULT NULL,
  `stage` varchar(40) DEFAULT NULL,
  `priority` varchar(20) DEFAULT NULL,
  `expected_close` date DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cohoi`
--

INSERT INTO `cohoi` (`id`, `customer_id`, `assigned_to`, `title`, `value`, `stage`, `priority`, `expected_close`, `closed_at`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Hợp đồng cung cấp phần mềm', 50000000.00, 'Negotiating', 'High', '2026-11-30', NULL, 'Khách hàng đang thương lượng giá trị hợp đồng', '2026-10-31 20:54:43', '2026-10-31 20:54:43'),
(2, 2, 3, 'Hợp đồng dịch vụ bảo trì', 25000000.00, 'Negotiating', 'Medium', '2026-12-15', NULL, 'Đã gửi báo giá cho khách hàng', '2026-10-31 20:54:43', '2026-10-31 20:54:43'),
(3, 3, 2, 'Hợp đồng thiết bị văn phòng', 15000000.00, 'Won', 'Low', '2026-10-20', '2026-11-04 15:03:37', 'Khách hàng đã đồng ý ký hợp đồng', '2026-10-31 20:54:43', '2026-10-31 20:54:43'),
(4, 4, 3, 'Hợp đồng tư vấn doanh nghiệp', 80000000.00, 'Won', 'High', '2026-12-30', NULL, 'Cơ hội kinh doanh mới', '2026-10-31 20:54:43', '2026-10-31 20:54:43'),
(11, 1, 1, 'Gói IELTS 6.5', 15000000.00, 'Lost', NULL, NULL, NULL, NULL, '2026-07-15 10:00:00', NULL),
(12, 2, 1, 'Gói Giao tiếp', 5000000.00, 'Lost', NULL, NULL, NULL, NULL, '2026-08-20 14:30:00', NULL),
(13, 3, 2, 'Gói VIP', 30000000.00, 'Won', NULL, NULL, NULL, NULL, '2026-09-10 09:15:00', NULL),
(14, 1, 2, 'Gói Doanh nghiệp', 50000000.00, 'New', NULL, NULL, NULL, NULL, '2026-10-05 16:45:00', NULL),
(15, 2, 1, 'ABCDEF', 600000.00, 'New', NULL, '2026-11-23', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hoatdong`
--

CREATE TABLE `hoatdong` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` varchar(30) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoatdong`
--

INSERT INTO `hoatdong` (`id`, `customer_id`, `user_id`, `type`, `content`, `created_at`) VALUES
(1, 1, 2, 'Call', 'Đã gọi điện tư vấn sản phẩm cho khách hàng', '2026-10-31 20:54:43'),
(2, 1, 3, 'Email', 'Đã gửi bảng báo giá qua email', '2026-10-31 20:54:43'),
(3, 2, 3, 'Meeting', 'Đã gặp khách hàng để trao đổi nhu cầu', '2026-10-31 20:54:43'),
(4, 3, 2, 'Call', 'Đã gọi điện xác nhận hợp đồng', '2026-10-31 20:54:43'),
(5, 4, 3, 'Email', 'Đã gửi tài liệu giới thiệu dịch vụ', '2026-10-31 20:54:43'),
(6, 5, 2, 'Note', 'Khách hàng quan tâm đến sản phẩm mới', '2026-10-31 20:54:43'),
(7, 1, 1, 'Gặp mặt', 'Gặp mặt khách hàng tại HH02A', NULL),
(12, 1, 1, 'Cuộc gọi', 'cuộc gọi gấp', '2026-11-02 01:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `company` varchar(190) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `customer_group` varchar(40) DEFAULT NULL,
  `source` varchar(40) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`id`, `name`, `company`, `email`, `phone`, `date_of_birth`, `address`, `customer_group`, `source`, `assigned_to`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Nguyễn Minh Tuấn', 'Công ty ABC', 'tuan@gmail.com', '0901234566', '1995-05-12', 'Hà Nội', 'VIP', 'Website', NULL, '2026-10-31 20:54:43', '2026-10-31 20:54:43', NULL),
(2, 'Trần Thị Lan', 'Công ty XYZ', 'lan@gmail.com', '0912345679', '1998-08-20', 'Hà Nội', 'Tiềm năng', 'Facebook', NULL, '2026-10-31 20:54:43', '2026-10-31 20:54:43', NULL),
(3, 'Lê Hoàng Anh', 'Công ty Minh Phát', 'nam@gmail.com', '0923456789', '1990-03-15', 'Hải Phòng', 'VIP', 'Giới thiệu', NULL, '2026-10-31 20:54:43', '2026-10-31 20:54:43', NULL),
(4, 'Phạm Thu Hà', 'Công ty Thành Công', 'ha@gmail.com', '0934567890', '1997-11-25', 'Đà Nẵng', 'VIP', 'Website', NULL, '2026-10-31 20:54:43', '2026-10-31 20:54:43', NULL),
(5, 'Đỗ Quốc Bảo', 'Công ty Đại Nam', 'bao@gmail.com', '0945678901', '1993-06-10', 'TP. Hồ Chí Minh', 'Tiềm năng', 'Facebook', NULL, '2026-10-31 20:54:43', '2026-10-31 20:54:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lichhen`
--

CREATE TABLE `lichhen` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(190) DEFAULT NULL,
  `type` varchar(30) DEFAULT NULL,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `remind_at` datetime DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichhen`
--

INSERT INTO `lichhen` (`id`, `customer_id`, `assigned_to`, `title`, `type`, `starts_at`, `ends_at`, `remind_at`, `status`, `notes`, `created_at`) VALUES
(2, 2, 3, 'Tư vấn dịch vụ', 'Call', '2026-11-10 14:00:00', '2026-11-03 14:30:00', '2026-11-03 13:30:00', 'Scheduled', 'Trao đổi nhu cầu sử dụng sản phẩm', '2026-10-31 20:54:43'),
(4, 4, 3, 'Demo sản phẩm', 'Call', '2026-11-19 15:00:00', '2026-11-05 15:30:00', '2026-11-05 14:30:00', 'Scheduled', 'Thảo luận điều khoản hợp đồng', '2026-10-31 20:54:43'),
(5, 2, 1, 'Hợp đồng tiềm năng', NULL, '2026-11-05 15:53:00', NULL, NULL, 'Scheduled', NULL, NULL),
(7, 5, 1, '111111111111', 'Other', '2026-11-06 17:34:00', '2026-11-05 17:34:00', NULL, 'Scheduled', '', '2026-11-05 15:34:41'),
(8, 3, 1, 'Gặp tư vấn dịch vụ', 'VIP', '2026-11-04 22:15:00', '2026-11-04 22:15:00', NULL, 'Scheduled', 'Ghi chú nội dung', '2026-11-15 22:15:37'),
(9, 3, 1, 'a', 'Call', '2026-11-15 22:16:00', '2026-11-15 14:16:00', NULL, 'Scheduled', 'a', '2026-11-15 22:16:56'),
(11, 3, 2, '123456', 'VIP', '2026-11-16 22:27:00', '2026-11-14 12:27:00', NULL, 'Scheduled', '12345', '2026-11-15 22:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Nguyễn Văn An', 'an@gmail.com', '123456', 'admin', '2026-10-31 13:54:43'),
(2, 'Trần Thị Bình', 'binh@gmail.com', '123456', 'staff', '2026-10-31 13:54:43'),
(3, 'Lê Văn Cường', 'cuong@gmail.com', '123456', 'staff', '2026-10-31 13:54:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cohoi`
--
ALTER TABLE `cohoi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cohoi_khachhang` (`customer_id`),
  ADD KEY `fk_cohoi_nguoidung` (`assigned_to`);

--
-- Indexes for table `hoatdong`
--
ALTER TABLE `hoatdong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hoatdong_khachhang` (`customer_id`),
  ADD KEY `fk_hoatdong_nguoidung` (`user_id`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lichhen`
--
ALTER TABLE `lichhen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lichhen_khachhang` (`customer_id`),
  ADD KEY `fk_lichhen_nguoidung` (`assigned_to`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cohoi`
--
ALTER TABLE `cohoi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `hoatdong`
--
ALTER TABLE `hoatdong`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `lichhen`
--
ALTER TABLE `lichhen`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cohoi`
--
ALTER TABLE `cohoi`
  ADD CONSTRAINT `fk_cohoi_khachhang` FOREIGN KEY (`customer_id`) REFERENCES `khachhang` (`id`),
  ADD CONSTRAINT `fk_cohoi_nguoidung` FOREIGN KEY (`assigned_to`) REFERENCES `nguoidung` (`id`);

--
-- Constraints for table `hoatdong`
--
ALTER TABLE `hoatdong`
  ADD CONSTRAINT `fk_hoatdong_khachhang` FOREIGN KEY (`customer_id`) REFERENCES `khachhang` (`id`),
  ADD CONSTRAINT `fk_hoatdong_nguoidung` FOREIGN KEY (`user_id`) REFERENCES `nguoidung` (`id`);

--
-- Constraints for table `lichhen`
--
ALTER TABLE `lichhen`
  ADD CONSTRAINT `fk_lichhen_khachhang` FOREIGN KEY (`customer_id`) REFERENCES `khachhang` (`id`),
  ADD CONSTRAINT `fk_lichhen_nguoidung` FOREIGN KEY (`assigned_to`) REFERENCES `nguoidung` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
