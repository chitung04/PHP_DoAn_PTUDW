-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2026 at 09:06 AM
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
-- Database: `iuhshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `comment`, `created_at`) VALUES
(1, 1, 9, 'mua inb zalo 03982781674', '2026-03-03 07:56:11'),
(2, 2, 11, 'mua áo', '2026-03-03 07:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `forum_comments`
--

CREATE TABLE `forum_comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_posts`
--

CREATE TABLE `forum_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `dislikes` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forum_posts`
--

INSERT INTO `forum_posts` (`id`, `user_id`, `title`, `content`, `image`, `views`, `likes`, `dislikes`, `created_at`) VALUES
(1, 8, 'Pass giày', 'Snakes 140k', 'giayms1.jpg', 0, 0, 0, '2026-03-03 07:22:20'),
(2, 8, 'pass áo ', 'ai mua inb zalo 0987955339', 'aoms3.jpg', 0, 0, 0, '2026-03-03 07:58:39');

-- --------------------------------------------------------

--
-- Table structure for table `forum_reactions`
--

CREATE TABLE `forum_reactions` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('like','dislike') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'COD',
  `status` enum('pending','processing','shipping','completed','cancelled') DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `fullname`, `phone`, `email`, `address`, `total_amount`, `payment_method`, `status`, `note`, `created_at`, `updated_at`) VALUES
(1, 12, 'Huỳnh Thị Ngọc Hạnh', '0383446560', 'huynhthingochanh9a3@gmail.com', '353, ấp Hưng An Tây, Hưng Nhượng, Giồng Trôm, Bến Tre', 1100000.00, 'Banking', 'completed', 'giao đúng hạn!!!!', '2026-03-12 13:04:39', '2026-03-12 13:22:56'),
(2, 12, 'Huỳnh Thị Ngọc Hạnh', '0383446560', 'huynhthingochanh9a3@gmail.com', 'TP.HCM', 890000.00, 'Banking', 'completed', '', '2026-03-12 13:08:22', '2026-03-12 13:22:52'),
(3, 14, 'Nguyễn Mai Phương', '0384550241', 'hanh@gmail.com', 'TP.HCM', 2200000.00, 'Banking', 'completed', 'đúng hạn nha shopp!!!', '2026-03-12 13:27:07', '2026-03-12 14:00:13'),
(4, 14, 'Nguyễn Mai Phương', '0384550241', 'hanh@gmail.com', 'TP.HCM', 2750000.00, 'Banking', 'pending', 'ngày 15/3 giao sáng nha', '2026-03-12 14:01:09', '2026-03-12 14:01:09'),
(5, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'CF My Duy, Nghia Dien, Tu nghia, Quang Ngai', 580000.00, 'Banking', 'cancelled', 'cche ten san pham', '2026-03-15 05:20:22', '2026-03-15 05:53:22'),
(8, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'Cf My Duy', 580000.00, 'Banking', 'pending', '', '2026-03-15 05:31:51', '2026-03-15 05:31:51'),
(9, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 580000.00, 'COD', 'cancelled', '36', '2026-03-15 05:48:55', '2026-03-15 07:27:18'),
(10, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'đ', 580000.00, 'Banking', 'pending', 'gg', '2026-03-15 05:49:37', '2026-03-15 05:49:37'),
(11, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 580000.00, 'COD', 'cancelled', '36', '2026-03-15 05:58:56', '2026-03-15 07:27:05'),
(12, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'đ', 550000.00, 'COD', 'processing', 'đ', '2026-03-15 05:59:24', '2026-03-15 07:28:11'),
(13, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 580000.00, 'COD', 'cancelled', '22', '2026-03-15 06:03:13', '2026-03-15 06:14:54'),
(14, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 199999.00, 'COD', 'cancelled', '32', '2026-03-15 06:55:41', '2026-03-15 07:26:54'),
(15, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 100000.00, 'COD', 'cancelled', '', '2026-03-15 06:58:30', '2026-03-15 07:26:58'),
(16, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'ew', 199000.00, 'COD', 'cancelled', '', '2026-03-15 07:00:11', '2026-03-15 07:27:01'),
(17, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 100000.00, 'Banking', 'cancelled', '', '2026-03-15 07:00:38', '2026-03-15 07:26:50'),
(18, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 100000.00, 'COD', 'cancelled', '', '2026-03-15 07:02:59', '2026-03-15 07:26:47'),
(19, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 650000.00, 'COD', 'cancelled', '', '2026-03-15 07:04:34', '2026-03-15 07:26:45'),
(20, 8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', '32', 199999.00, 'Banking', 'cancelled', '', '2026-03-15 07:04:50', '2026-03-15 07:05:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `size` varchar(10) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `size`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 6, 'Quần jean nam IUHxDC', 'M', 2, 550000.00, 1100000.00),
(2, 2, 3, 'Giày sneaker', 'M', 1, 890000.00, 890000.00),
(3, 3, 2, 'Quần jean nam', 'M', 4, 550000.00, 2200000.00),
(4, 4, 2, 'Quần jean nam', 'L', 5, 550000.00, 2750000.00),
(5, 5, 7, 'Quần Tây XLS IUHxDC', 'S', 1, 580000.00, 580000.00),
(8, 8, 7, 'Quần Tây XLS IUHxDC', 'S', 1, 580000.00, 580000.00),
(9, 9, 7, 'Quần Tây XLS IUHxDC', 'S', 1, 580000.00, 580000.00),
(10, 10, 7, 'Quần Tây XLS IUHxDC', 'S', 1, 580000.00, 580000.00),
(11, 11, 7, 'Quần Tây XLS IUHxDC', 'S', 1, 580000.00, 580000.00),
(12, 12, 6, 'Quần jean nam IUHxDC', 'S', 1, 550000.00, 550000.00),
(13, 13, 7, 'Quần Tây XLS IUHxDC', 'M', 1, 580000.00, 580000.00),
(14, 14, 11, 'Quần WRINKLE WASHED BAGGY JEANS IN BROWN', 'S', 1, 199999.00, 199999.00),
(15, 15, 12, 'Áo thun WASHED TEE IN BLACK', 'S', 1, 100000.00, 100000.00),
(16, 16, 10, 'Quần DIAMOND BAGGY SHORT', 'S', 1, 199000.00, 199000.00),
(17, 17, 12, 'Áo thun WASHED TEE IN BLACK', 'S', 1, 100000.00, 100000.00),
(18, 18, 12, 'Áo thun WASHED TEE IN BLACK', 'S', 1, 100000.00, 100000.00),
(19, 19, 5, 'Áo Mùa Đông IUHxDC', 'S', 1, 650000.00, 650000.00),
(20, 20, 13, 'Quần CAMO PANTS IN GREY', 'S', 1, 199999.00, 199999.00);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `image`, `content`, `created_at`) VALUES
(1, 'Xu hướng quần jean nam 2025', 'quanms1.jpg', 'Quần jean form slim-fit đang là xu hướng thời trang nam nổi bật trong năm 2025. Với thiết kế ôm vừa phải, không quá bó nhưng vẫn tôn dáng, kiểu quần này mang lại sự trẻ trung và năng động cho người mặc.\r\n\r\nJean nam năm nay thường sử dụng chất liệu denim co giãn nhẹ, giúp người mặc cảm thấy thoải mái khi di chuyển hoặc hoạt động cả ngày dài. Màu sắc phổ biến bao gồm xanh đậm, xanh nhạt và đen wash nhẹ mang lại vẻ hiện đại.\r\n\r\nBạn có thể kết hợp quần jean với áo thun basic, áo hoodie hoặc áo sơ mi để tạo nên phong cách streetwear cực kỳ cá tính. Ngoài ra, khi phối cùng sneaker trắng hoặc giày thể thao, tổng thể trang phục sẽ trở nên trẻ trung và thời thượng hơn.\r\n\r\nĐây chắc chắn là item không thể thiếu trong tủ đồ của các bạn trẻ yêu thích phong cách năng động và hiện đại.', '2026-03-03 06:58:18'),
(2, 'Áo khoác mùa đông hot nhất', 'aoms1.jpg', 'Áo khoác mùa đông phong cách streetwear đang trở thành xu hướng được nhiều bạn trẻ yêu thích. Với thiết kế dày dặn, giữ ấm tốt và kiểu dáng thời trang, áo khoác không chỉ giúp bảo vệ cơ thể khỏi thời tiết lạnh mà còn thể hiện phong cách cá nhân.\r\n\r\nCác mẫu áo khoác phổ biến hiện nay thường có họa tiết camo, form rộng oversize hoặc phối màu độc đáo. Chất liệu thường được sử dụng là kaki, nỉ hoặc dù chống gió giúp tăng khả năng giữ ấm.\r\n\r\nBạn có thể kết hợp áo khoác với quần jean, quần jogger hoặc quần cargo để tạo nên phong cách trẻ trung và năng động. Khi phối cùng sneaker hoặc boots, tổng thể trang phục sẽ trở nên mạnh mẽ và cá tính hơn.\r\n\r\nĐây là một trong những item không thể thiếu trong tủ đồ mùa đông của các bạn trẻ yêu thích thời trang.', '2026-03-03 06:58:18'),
(3, 'Cách phối áo khoác jean cực ngầu', 'aoms2.jpg', 'Áo khoác jean luôn là item thời trang kinh điển và chưa bao giờ lỗi mốt. Với thiết kế đơn giản nhưng cá tính, áo khoác jean có thể dễ dàng phối với nhiều loại trang phục khác nhau.\r\n\r\nMột trong những cách phối phổ biến nhất là kết hợp áo khoác jean với áo thun trắng và quần jean đen. Cách phối này mang lại phong cách trẻ trung, năng động và rất dễ áp dụng trong cuộc sống hằng ngày.\r\n\r\nNgoài ra, bạn cũng có thể mặc áo khoác jean với hoodie bên trong để tạo phong cách layering cực kỳ thời trang. Khi kết hợp cùng sneaker hoặc giày thể thao, bộ trang phục sẽ trở nên hiện đại và cá tính hơn.\r\n\r\nÁo khoác jean phù hợp cho nhiều hoàn cảnh như đi học, đi chơi hoặc dạo phố, giúp bạn luôn nổi bật với phong cách riêng của mình.', '2026-03-03 06:58:18'),
(4, 'Giày sneaker – xu hướng 2025', 'giayms1.jpg', 'Giày sneaker đang trở thành một trong những xu hướng thời trang được yêu thích nhất trong năm 2025. Với thiết kế đơn giản nhưng hiện đại, sneaker dễ dàng kết hợp với nhiều loại trang phục khác nhau.\r\n\r\nNhững mẫu sneaker trắng basic vẫn luôn là lựa chọn phổ biến bởi sự dễ phối đồ và phù hợp với nhiều phong cách. Ngoài ra, các mẫu sneaker chunky hoặc phối màu nổi bật cũng đang rất được ưa chuộng trong giới trẻ.\r\n\r\nSneaker có thể kết hợp với quần jean, quần short hoặc quần jogger để tạo nên phong cách năng động và thoải mái. Khi đi cùng áo hoodie hoặc áo thun oversize, tổng thể trang phục sẽ mang đậm phong cách streetwear.\r\n\r\nKhông chỉ mang lại sự thoải mái khi di chuyển, sneaker còn giúp người mặc thể hiện cá tính và gu thời trang riêng của mình.', '2026-03-03 06:58:18');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `masanpham` int(11) NOT NULL,
  `tensanpham` varchar(255) NOT NULL,
  `loaisanpham` varchar(100) DEFAULT NULL,
  `giaban` decimal(10,2) DEFAULT NULL,
  `tonkho` int(11) DEFAULT 0,
  `motasanpham` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `size_s` int(11) DEFAULT 0,
  `size_m` int(11) DEFAULT 0,
  `size_l` int(11) DEFAULT 0,
  `size_xl` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `soluongban` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`masanpham`, `tensanpham`, `loaisanpham`, `giaban`, `tonkho`, `motasanpham`, `image`, `size_s`, `size_m`, `size_l`, `size_xl`, `created_at`, `soluongban`) VALUES
(1, 'Áo sơ mi nam', 'Áo', 350000.00, 50, 'Áo sơ mi form slim', 'aoms1.jpg', 10, 15, 15, 10, '2026-03-03 05:57:47', 12),
(2, 'Quần jean nam', 'Quần', 550000.00, 31, 'Quần jean co giãn', 'quanms1.jpg', 5, 6, 10, 10, '2026-03-03 05:57:47', 18),
(3, 'áo khoát WORKWEAR WASHED JACKET IN CAMO', 'Aó', 890000.00, 29, 'WORKWEAR WASHED JACKET IN CAMO Nam phong cách', 'aoms6.jpg', 5, 4, 10, 10, '2026-03-03 05:57:47', 23),
(4, 'Áo Jean IUHxDC', 'Áo', 500000.00, 50, 'Áo jean nam phong cách trẻ trung, thiết kế form slim hiện đại giúp tôn dáng người mặc. Chất liệu jean cao cấp dày dặn nhưng vẫn thoáng khí, mang lại cảm giác thoải mái khi mặc cả ngày. Phù hợp đi học, đi làm hoặc dạo phố, dễ dàng phối cùng quần jean, quần kaki hoặc sneaker.', 'aoms2.jpg', 10, 15, 15, 10, '2026-03-03 06:20:47', 36),
(5, 'Áo Mùa Đông IUHxDC', 'Áo', 650000.00, 39, 'Áo mùa đông nam thiết kế hiện đại với chất vải dày dặn giữ ấm tốt nhưng vẫn mềm mại và thoải mái khi mặc. Form áo trẻ trung, dễ phối với nhiều phong cách từ năng động đến lịch sự. Phù hợp mặc khi đi học, đi làm hoặc đi chơi trong thời tiết lạnh.', 'aoms3.jpg', 7, 12, 12, 8, '2026-03-03 06:20:47', 111),
(6, 'Quần jean nam IUHxDC', 'Quần', 550000.00, 30, 'Quần jean nam co giãn cao cấp với thiết kế form slim fit ôm vừa vặn, tôn dáng và tạo cảm giác năng động. Chất liệu denim co giãn giúp người mặc di chuyển dễ dàng và thoải mái suốt ngày dài. Phù hợp cho nhiều hoàn cảnh như đi học, đi làm hoặc dạo phố.', 'quanms2.jpg', 3, 7, 15, 10, '2026-03-03 06:20:47', 5),
(7, 'Quần Tây XLS IUHxDC', 'Quần', 580000.00, 24, 'Quần tây nam form slim lịch lãm, thiết kế tinh tế phù hợp cho môi trường công sở hoặc các dịp trang trọng. Chất vải mềm mại, đứng form và ít nhăn giúp người mặc luôn giữ được vẻ ngoài chỉn chu. Dễ dàng kết hợp với áo sơ mi hoặc áo polo để tạo phong cách thanh lịch.', 'quanms3.jpg', 0, 9, 10, 5, '2026-03-03 06:20:47', 6),
(8, 'Áo Thun Nam Basic', 'Áo', 129000.00, 40, 'Chất vải thun thoáng mát', 'aoms4.jpg', 10, 15, 10, 5, '2026-03-15 06:41:04', 11),
(9, 'Áo PUFFER VEST IN GREY', 'Áo', 400000.00, 60, 'Áo PUFFER VEST thanh lịch, form rộng oversize phong cách Hàn Quốc', 'aoms5.jpg', 15, 20, 15, 10, '2026-03-15 06:41:04', 66),
(10, 'Quần DIAMOND BAGGY SHORT', 'Quần', 199000.00, 34, 'Quần DIAMOND BAGGY SHORT nam chất vải co giãn', 'quanms4.jpg', 9, 10, 10, 5, '2026-03-15 06:41:04', 79),
(11, 'Quần WRINKLE WASHED BAGGY JEANS IN BROWN', 'Quần', 199999.00, 24, 'Quần WRINKLE WASHED BAGGY JEANS IN BROWN Nam dễ phối đồ', 'quanms5.jpg', 4, 10, 10, 5, '2026-03-15 06:41:04', 67),
(12, 'Áo thun WASHED TEE IN BLACK', 'Áo', 100000.00, 57, 'Áo thun WASHED TEE IN BLACK form rộng oversize phong cách Hàn Quốc', 'aoms6.jpg', 12, 20, 15, 10, '2026-03-15 06:41:04', 14),
(13, 'Quần CAMO PANTS IN GREY', 'Quần', 199999.00, 24, 'Quần CAMO PANTS IN GREY Nam dễ phối đồ', 'quanms6.jpg', 4, 10, 10, 5, '2026-03-15 06:41:04', 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `birthday` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `region` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `phone`, `email`, `password`, `birthday`, `gender`, `role`, `region`, `created_at`) VALUES
(8, 'Nguyễn Văn Duy', '0398278164', 'admin@dprime.com', 'e10adc3949ba59abbe56e057f20f883e', '2004-06-08', 'Nam', 'admin', 'Miền Nam', '2026-03-02 03:33:52'),
(9, 'Nguyễn Văn Duy', '0987955339', 'nguyenvanduy@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '2004-06-08', 'Nam', 'admin', 'Miền Nam', '2026-03-02 04:11:31'),
(11, 'Nguyễn Linh', '0982614014', 'thuhang@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '2004-06-08', 'Nữ', 'user', 'Miền Nam', '2026-03-03 07:59:28'),
(12, 'Huỳnh Thị Ngọc Hạnh', '0383446560', 'huynhthingochanh9a3@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '2004-05-14', 'Nữ', 'admin', 'Miền Nam', '2026-03-12 12:29:30'),
(14, 'Nguyễn Mai Phương', '0384550241', 'hanh@gmail.com', 'e36a2f90240e9e84483504fd4a704452', '2007-02-14', 'Nam', 'user', 'Miền Trung', '2026-03-12 13:26:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forum_comments`
--
ALTER TABLE `forum_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forum_reactions`
--
ALTER TABLE `forum_reactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`masanpham`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email_3` (`email`),
  ADD UNIQUE KEY `phone_2` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `forum_comments`
--
ALTER TABLE `forum_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forum_posts`
--
ALTER TABLE `forum_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `forum_reactions`
--
ALTER TABLE `forum_reactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `masanpham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`masanpham`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
