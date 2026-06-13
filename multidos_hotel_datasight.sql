-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 13, 2026 at 09:34 AM
-- Server version: 10.11.17-MariaDB-cll-lve
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `multidos_hotel_datasight`
--

-- --------------------------------------------------------

--
-- Table structure for table `all_receipts_header`
--

CREATE TABLE `all_receipts_header` (
  `id` int(255) NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `box_number` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `other` varchar(255) NOT NULL,
  `other2` varchar(255) NOT NULL,
  `other3` varchar(255) NOT NULL,
  `other4` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_receipts_header`
--

INSERT INTO `all_receipts_header` (`id`, `hospital_name`, `box_number`, `phone_number`, `email`, `other`, `other2`, `other3`, `other4`) VALUES
(1, 'DATASIGHT SOLUTIONS\r\n', '', 'CELL:+254715229634', '', 'PIN:', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `apply`
--

CREATE TABLE `apply` (
  `id` int(2) NOT NULL,
  `name` varchar(50) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `company` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `room_type` varchar(100) DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `checkout_date` date DEFAULT NULL,
  `nights` int(11) DEFAULT 1,
  `room_rate` decimal(10,2) DEFAULT NULL,
  `room_total` decimal(10,2) DEFAULT NULL,
  `extras_total` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) DEFAULT NULL,
  `paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `checkin` datetime DEFAULT NULL,
  `checkout` datetime DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_in`
--

CREATE TABLE `cash_in` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_out`
--

CREATE TABLE `cash_out` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `vat` varchar(255) NOT NULL,
  `pin` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `contact`, `company`, `email`, `vat`, `pin`, `address`, `city`, `state`, `country`, `my_date`, `posted_by`) VALUES
(5, 'SUPPLIER', '999999', '', '', '', '', '', '', '', '', '2026-05-07', 'DEVELOPER'),
(6, 'SUPPLIER', '999999', '', '', '', '', '', '', '', '', '2026-05-23', 'DEVELOPER');

-- --------------------------------------------------------

--
-- Table structure for table `deliveries_payments_updated`
--

CREATE TABLE `deliveries_payments_updated` (
  `id` int(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `paid_for_which_client` varchar(100) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `payment_time` varchar(100) NOT NULL,
  `paid_by` varchar(100) NOT NULL,
  `payment_mode` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deliveries_payments_updated2`
--

CREATE TABLE `deliveries_payments_updated2` (
  `id` int(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `paid_for_which_client` varchar(100) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `payment_time` varchar(100) NOT NULL,
  `paid_by` varchar(100) NOT NULL,
  `payment_mode` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `account_locked` varchar(255) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `role`, `account_locked`) VALUES
(79, 'DEVELOPER', '202cb962ac59075b964b07152d234b70', 'SUPERVISOR', 'NO'),
(87, 'DEVELOPER', '202cb962ac59075b964b07152d234b70', 'WAITER', 'NO'),
(92, 'DEVELOPER', '81dc9bdb52d04dc20036dbd8313ed055', 'ADMIN', 'NO'),
(93, 'DEVELOPER', '81dc9bdb52d04dc20036dbd8313ed055', 'ADMIN', 'NO'),
(94, 'USER1 ', '34a7487b1cc0d823a01b433226af2580', 'ADMIN', 'NO');

-- --------------------------------------------------------

--
-- Table structure for table `loses`
--

CREATE TABLE `loses` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `multi_payment_transactions`
--

CREATE TABLE `multi_payment_transactions` (
  `id` int(255) NOT NULL,
  `cash` varchar(100) NOT NULL DEFAULT '0',
  `mpesa_paid` varchar(100) NOT NULL DEFAULT '0',
  `other_payments` varchar(100) NOT NULL DEFAULT '0',
  `which_bank` varchar(100) NOT NULL DEFAULT 'NA',
  `transaction_date` varchar(100) NOT NULL,
  `transaction_time` varchar(100) NOT NULL,
  `posted_by` varchar(100) NOT NULL,
  `purchase_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `multi_payment_transactions2`
--

CREATE TABLE `multi_payment_transactions2` (
  `id` int(255) NOT NULL,
  `cash` varchar(100) NOT NULL DEFAULT '0',
  `mpesa_paid` varchar(100) NOT NULL DEFAULT '0',
  `other_payments` varchar(100) NOT NULL DEFAULT '0',
  `which_bank` varchar(100) NOT NULL DEFAULT 'NA',
  `transaction_date` varchar(100) NOT NULL,
  `transaction_time` varchar(100) NOT NULL,
  `posted_by` varchar(100) NOT NULL,
  `purchase_id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `multi_payment_transactions_multi`
--

CREATE TABLE `multi_payment_transactions_multi` (
  `id` int(255) NOT NULL,
  `cash` varchar(100) NOT NULL DEFAULT '0',
  `mpesa_paid` varchar(100) NOT NULL DEFAULT '0',
  `other_payments` varchar(100) NOT NULL DEFAULT '0',
  `which_bank` varchar(100) NOT NULL,
  `transaction_date` varchar(100) NOT NULL,
  `transaction_time` varchar(100) NOT NULL,
  `posted_by` varchar(100) NOT NULL,
  `purchase_id` varchar(100) NOT NULL,
  `authorised` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `n_payments`
--

CREATE TABLE `n_payments` (
  `id` int(200) NOT NULL,
  `payment_mode` varchar(100) NOT NULL,
  `the_amount` varchar(100) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `payment_time` varchar(100) NOT NULL,
  `posted_by` varchar(100) NOT NULL,
  `for_which_table` varchar(100) NOT NULL,
  `transaction_type` varchar(100) NOT NULL,
  `transaction_model` varchar(200) NOT NULL,
  `my_foreign_key` varchar(100) NOT NULL,
  `client_name` varchar(200) NOT NULL DEFAULT 'POS',
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opening_stock`
--

CREATE TABLE `opening_stock` (
  `id` int(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price_retail` varchar(20) NOT NULL,
  `price_cost` varchar(20) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `last_price` varchar(20) NOT NULL,
  `bar_code` varchar(255) NOT NULL,
  `shift_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `opening_stock`
--

INSERT INTO `opening_stock` (`id`, `product_primary_key`, `product_name`, `price_retail`, `price_cost`, `quantity`, `last_price`, `bar_code`, `shift_id`) VALUES
(1, '1', 'TEST', '100', '70', '10', '100', 'PRD2033', '2'),
(2, '1', 'TEST', '100', '70', '10', '100', 'PRD2033', '3'),
(3, '1', 'TEST', '100', '70', '10', '100', 'PRD2033', '4'),
(4, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '5'),
(5, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '6'),
(6, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '7'),
(7, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '8'),
(8, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '9'),
(9, '1', 'TEST', '100', '70', '19', '100', 'PRD2033', '10'),
(10, '1', 'TEST', '100', '70', '15', '100', 'PRD2033', '11'),
(11, '6', 'DASANI', '120', '80', '9', '120', 'PRD3467', '11'),
(12, '1', 'TEST', '100', '70', '18', '100', 'PRD2033', '12'),
(13, '6', 'DASANI', '120', '80', '10', '120', 'PRD3467', '12'),
(14, '1', 'TEST', '100', '70', '18', '100', 'PRD2033', '13'),
(15, '1', 'TEST', '100', '70', '18', '100', 'PRD2033', '14'),
(16, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '15'),
(17, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '16'),
(18, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '17'),
(19, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '18'),
(20, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '19'),
(21, '1', 'TEST', '100', '70', '17', '100', 'PRD2033', '20');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `deposit` varchar(255) NOT NULL,
  `balance` varchar(255) NOT NULL,
  `mode` varchar(255) NOT NULL,
  `customer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders_multipayment`
--

CREATE TABLE `orders_multipayment` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `cash` varchar(255) NOT NULL,
  `mpesa` varchar(255) NOT NULL,
  `balance` varchar(255) NOT NULL,
  `customer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders_statement`
--

CREATE TABLE `orders_statement` (
  `id` int(255) NOT NULL,
  `initial_amount` varchar(255) NOT NULL,
  `payment` varchar(255) NOT NULL,
  `balance` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `tracking_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders_statement_multipayment`
--

CREATE TABLE `orders_statement_multipayment` (
  `id` int(255) NOT NULL,
  `initial_amount` varchar(255) NOT NULL,
  `cash` varchar(255) NOT NULL,
  `mpesa` varchar(255) NOT NULL,
  `balance` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `tracking_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_receipts`
--

CREATE TABLE `order_receipts` (
  `id` int(255) NOT NULL,
  `table_number` varchar(255) NOT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `waiter_name` varchar(255) NOT NULL,
  `order_items` text NOT NULL,
  `order_time` datetime NOT NULL,
  `status` enum('pending','cleared') NOT NULL,
  `payment_mode` varchar(50) NOT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `cashier_name` varchar(100) DEFAULT NULL,
  `order_type` varchar(20) DEFAULT 'table',
  `is_cancelled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_receipts`
--

INSERT INTO `order_receipts` (`id`, `table_number`, `room_number`, `waiter_name`, `order_items`, `order_time`, `status`, `payment_mode`, `buying_price`, `cashier_name`, `order_type`, `is_cancelled`) VALUES
(1, '1', NULL, 'DEVELOPER', '[{\"name\":\"TEST\",\"quantity\":1,\"price\":100}]', '2026-05-27 11:49:21', 'pending', '', 0.00, NULL, 'table', 0);

-- --------------------------------------------------------

--
-- Table structure for table `order_sales`
--

CREATE TABLE `order_sales` (
  `id` int(11) NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `table_number` varchar(50) NOT NULL,
  `waiter_name` varchar(50) NOT NULL,
  `items` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `sale_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(255) NOT NULL,
  `initial_amount` int(255) NOT NULL,
  `amount_paid` int(255) NOT NULL,
  `balance` int(255) NOT NULL,
  `tracking_supplier_id` int(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `notes` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments_supplier`
--

CREATE TABLE `payments_supplier` (
  `id` int(255) NOT NULL,
  `initial_amount` int(255) NOT NULL,
  `amount_paid` int(255) NOT NULL,
  `balance` int(255) NOT NULL,
  `tracking_supplier_id` int(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `notes` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_modes`
--

CREATE TABLE `payment_modes` (
  `id` int(255) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_modes`
--

INSERT INTO `payment_modes` (`id`, `name`) VALUES
(1, 'CASH'),
(3, 'KCB'),
(4, 'EQUITY'),
(5, 'FAMILY'),
(6, 'ABSA'),
(7, 'COPERATIVE'),
(8, 'DTB'),
(9, 'SIDIAN'),
(10, 'IAM'),
(13, 'AGENT'),
(14, 'MULTI-PAYMENT'),
(15, 'DOUBLE'),
(16, 'PAYBILL'),
(17, 'MPESA');

-- --------------------------------------------------------

--
-- Table structure for table `payment_modes2`
--

CREATE TABLE `payment_modes2` (
  `id` int(255) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_modes2`
--

INSERT INTO `payment_modes2` (`id`, `name`) VALUES
(1, 'CASH'),
(3, 'KCB'),
(4, 'EQUITY'),
(5, 'FAMILY'),
(6, 'ABSA'),
(7, 'COPERATIVE'),
(8, 'DTB'),
(9, 'SIDIAN'),
(10, 'IAM'),
(13, 'AGENT'),
(15, 'PAYBILL'),
(16, 'MPESA');

-- --------------------------------------------------------

--
-- Table structure for table `pool_entries`
--

CREATE TABLE `pool_entries` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price_retail` varchar(20) NOT NULL,
  `wholesale_price` decimal(10,2) NOT NULL,
  `price_cost` varchar(20) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `last_price` varchar(20) NOT NULL,
  `vat` varchar(255) NOT NULL DEFAULT '0',
  `bar_code` varchar(255) NOT NULL,
  `supplier` varchar(100) NOT NULL DEFAULT 'NA',
  `price_wholesale` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `product_name`, `category`, `description`, `price_retail`, `wholesale_price`, `price_cost`, `quantity`, `last_price`, `vat`, `bar_code`, `supplier`, `price_wholesale`) VALUES
(1, 'TEST', 'SOFT DRINK', '300ML', '100', 0.00, '70', '17', '100', '0', 'PRD2033', 'SUPPLIER', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `product2`
--

CREATE TABLE `product2` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price_retail` varchar(20) NOT NULL,
  `price_cost` varchar(20) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `last_price` varchar(20) NOT NULL,
  `vat` varchar(255) NOT NULL DEFAULT '0',
  `bar_code` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product3`
--

CREATE TABLE `product3` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price_retail` varchar(255) NOT NULL,
  `price_cost` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `last_price` varchar(255) NOT NULL,
  `vat` varchar(255) NOT NULL,
  `bar_code` varchar(255) NOT NULL,
  `supplier` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'AVAILABLE',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `room_type`, `price`, `status`, `description`) VALUES
(6, '1', 'HALFBOARD', 4000.00, 'OCCUPIED', 'HALFBOARD');

-- --------------------------------------------------------

--
-- Table structure for table `room_charges`
--

CREATE TABLE `room_charges` (
  `id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_packages`
--

CREATE TABLE `room_packages` (
  `id` int(11) NOT NULL,
  `package_name` varchar(100) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `status` varchar(20) DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_packages`
--

INSERT INTO `room_packages` (`id`, `package_name`, `price`, `status`) VALUES
(5, 'BEAD AND BREAKFAST', 4000.00, 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `amount_tendered` varchar(255) NOT NULL,
  `change_given` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL,
  `cashier_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_delivery`
--

CREATE TABLE `sales_delivery` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_delivery2`
--

CREATE TABLE `sales_delivery2` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_direct`
--

CREATE TABLE `sales_direct` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `amount_tendered` varchar(255) NOT NULL,
  `change_given` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_direct_multi`
--

CREATE TABLE `sales_direct_multi` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `amount_tendered` varchar(255) NOT NULL,
  `change_given` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL,
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item`
--

CREATE TABLE `sales_item` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT 'OWN_SHOP',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO',
  `transaction_model` varchar(200) NOT NULL,
  `client_name` varchar(200) NOT NULL DEFAULT 'WALK_IN',
  `back_dated` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_items`
--

CREATE TABLE `sales_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_delivery`
--

CREATE TABLE `sales_item_delivery` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_delivery2`
--

CREATE TABLE `sales_item_delivery2` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_direct`
--

CREATE TABLE `sales_item_direct` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '.',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_direct_multi`
--

CREATE TABLE `sales_item_direct_multi` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '.',
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_multi`
--

CREATE TABLE `sales_item_multi` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '.',
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_multi_payment`
--

CREATE TABLE `sales_item_multi_payment` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '.',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_multi_payment_multi`
--

CREATE TABLE `sales_item_multi_payment_multi` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `the_shift_id` varchar(255) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '.',
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO',
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_quote`
--

CREATE TABLE `sales_item_quote` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `cost_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `received_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_receive`
--

CREATE TABLE `sales_item_receive` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `cost_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `received_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_stock_tracking`
--

CREATE TABLE `sales_item_stock_tracking` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` date NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `patient_number` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `initial_qty` varchar(255) NOT NULL,
  `qty_sold` varchar(255) NOT NULL,
  `balance_after_selling` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_supplier`
--

CREATE TABLE `sales_item_supplier` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_transfer`
--

CREATE TABLE `sales_item_transfer` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_item_transfer_from_other_shops`
--

CREATE TABLE `sales_item_transfer_from_other_shops` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `purchase_id` varchar(255) NOT NULL,
  `selling_price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `total` varchar(255) DEFAULT NULL,
  `buying_price` varchar(255) NOT NULL,
  `cost_price_total` varchar(255) DEFAULT NULL,
  `vat_total` varchar(255) NOT NULL,
  `vat_rate` varchar(255) NOT NULL,
  `sold_by` varchar(255) NOT NULL,
  `product_primary_key` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `custom_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `reconciled` varchar(100) NOT NULL DEFAULT 'NO',
  `received` varchar(200) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_multi`
--

CREATE TABLE `sales_multi` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `amount_tendered` varchar(255) NOT NULL,
  `change_given` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL,
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_multi_payment`
--

CREATE TABLE `sales_multi_payment` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `cash` varchar(255) NOT NULL,
  `mpesa` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_multi_payment_multi`
--

CREATE TABLE `sales_multi_payment_multi` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `cash` varchar(255) NOT NULL,
  `mpesa` varchar(255) NOT NULL,
  `shift_number` varchar(255) NOT NULL,
  `reconciliation_done` varchar(100) NOT NULL DEFAULT 'NO',
  `authorised` varchar(100) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_quote`
--

CREATE TABLE `sales_quote` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_receive`
--

CREATE TABLE `sales_receive` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_suppliers`
--

CREATE TABLE `sales_suppliers` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_transfer`
--

CREATE TABLE `sales_transfer` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_transfer_from_other_shops`
--

CREATE TABLE `sales_transfer_from_other_shops` (
  `id` int(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `my_time` varchar(255) NOT NULL,
  `bill_status` varchar(255) NOT NULL,
  `served_by` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `receipt_total` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shifts_tracking`
--

CREATE TABLE `shifts_tracking` (
  `id` int(255) NOT NULL,
  `shift_date` varchar(255) NOT NULL,
  `shift_time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shifts_tracking`
--

INSERT INTO `shifts_tracking` (`id`, `shift_date`, `shift_time`) VALUES
(1, '2026-05-07', '08:53 AM'),
(2, '2026-05-09', '06:51 PM'),
(3, '2026-05-10', '09:54 AM'),
(4, '2026-05-12', '11:45 AM'),
(5, '2026-05-15', '04:39 PM'),
(6, '2026-05-16', '07:01 PM'),
(7, '2026-05-17', '02:43 PM'),
(8, '2026-05-21', '07:06 AM'),
(9, '2026-05-22', '04:22 PM'),
(10, '2026-05-23', '11:56 AM'),
(11, '2026-05-24', '12:13 PM'),
(12, '2026-05-25', '10:20 AM'),
(13, '2026-05-26', '09:51 AM'),
(14, '2026-05-27', '10:29 AM'),
(15, '2026-05-28', '12:08 PM'),
(16, '2026-05-30', '04:31 PM'),
(17, '2026-06-01', '01:17 PM'),
(18, '2026-06-04', '01:29 PM'),
(19, '2026-06-06', '03:20 PM'),
(20, '2026-06-08', '01:04 PM');

-- --------------------------------------------------------

--
-- Table structure for table `stays`
--

CREATE TABLE `stays` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `package` varchar(50) DEFAULT NULL,
  `checkin_date` datetime DEFAULT NULL,
  `checkout_date` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'ACTIVE',
  `balance` decimal(10,2) DEFAULT 0.00,
  `email` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `id_number` varchar(50) DEFAULT NULL,
  `id_type` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `vehicle_plate` varchar(30) DEFAULT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `passport_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stays`
--

INSERT INTO `stays` (`id`, `guest_name`, `phone`, `room_number`, `package`, `checkin_date`, `checkout_date`, `status`, `balance`, `email`, `country`, `state`, `id_number`, `id_type`, `created_at`, `vehicle_plate`, `invoice_no`, `company`, `national_id`, `passport_no`) VALUES
(11, 'DAN', '0725346789', '1', 'BEAD AND BREAKFAST', '2026-05-17 14:56:35', NULL, 'ACTIVE', 0.00, 'N/A', 'Kenya', 'NAIROBI', '3456786', 'national_id', '2026-05-17 11:56:35', NULL, NULL, 'N/A', '3456786', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `store`
--

CREATE TABLE `store` (
  `id` int(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price_retail` varchar(20) NOT NULL,
  `price_cost` varchar(20) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `last_price` varchar(20) NOT NULL,
  `vat` varchar(255) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `my_date` varchar(255) NOT NULL,
  `posted_by` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact`, `company`, `my_date`, `posted_by`) VALUES
(42, 'ayoti distributers', '0712667854', 'ayoti distributers', '2025-08-19', 'DEV');

-- --------------------------------------------------------

--
-- Table structure for table `waiter_orders`
--

CREATE TABLE `waiter_orders` (
  `id` int(255) NOT NULL,
  `table_number` int(255) NOT NULL,
  `waiter_name` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `destination` enum('kitchen','bar') NOT NULL,
  `status` enum('pending','cleared') NOT NULL,
  `order_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `all_receipts_header`
--
ALTER TABLE `all_receipts_header`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `apply`
--
ALTER TABLE `apply`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_in`
--
ALTER TABLE `cash_in`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cash_out`
--
ALTER TABLE `cash_out`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deliveries_payments_updated`
--
ALTER TABLE `deliveries_payments_updated`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deliveries_payments_updated2`
--
ALTER TABLE `deliveries_payments_updated2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loses`
--
ALTER TABLE `loses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `multi_payment_transactions`
--
ALTER TABLE `multi_payment_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `multi_payment_transactions2`
--
ALTER TABLE `multi_payment_transactions2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `multi_payment_transactions_multi`
--
ALTER TABLE `multi_payment_transactions_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `n_payments`
--
ALTER TABLE `n_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opening_stock`
--
ALTER TABLE `opening_stock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_multipayment`
--
ALTER TABLE `orders_multipayment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_statement`
--
ALTER TABLE `orders_statement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_statement_multipayment`
--
ALTER TABLE `orders_statement_multipayment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_receipts`
--
ALTER TABLE `order_receipts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_sales`
--
ALTER TABLE `order_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments_supplier`
--
ALTER TABLE `payments_supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_modes`
--
ALTER TABLE `payment_modes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_modes2`
--
ALTER TABLE `payment_modes2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pool_entries`
--
ALTER TABLE `pool_entries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product2`
--
ALTER TABLE `product2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_charges`
--
ALTER TABLE `room_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_packages`
--
ALTER TABLE `room_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_delivery`
--
ALTER TABLE `sales_delivery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_delivery2`
--
ALTER TABLE `sales_delivery2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_direct`
--
ALTER TABLE `sales_direct`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_direct_multi`
--
ALTER TABLE `sales_direct_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item`
--
ALTER TABLE `sales_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_delivery`
--
ALTER TABLE `sales_item_delivery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_delivery2`
--
ALTER TABLE `sales_item_delivery2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_direct`
--
ALTER TABLE `sales_item_direct`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_direct_multi`
--
ALTER TABLE `sales_item_direct_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_multi`
--
ALTER TABLE `sales_item_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_multi_payment`
--
ALTER TABLE `sales_item_multi_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_multi_payment_multi`
--
ALTER TABLE `sales_item_multi_payment_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_quote`
--
ALTER TABLE `sales_item_quote`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_receive`
--
ALTER TABLE `sales_item_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_stock_tracking`
--
ALTER TABLE `sales_item_stock_tracking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_supplier`
--
ALTER TABLE `sales_item_supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_transfer`
--
ALTER TABLE `sales_item_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_item_transfer_from_other_shops`
--
ALTER TABLE `sales_item_transfer_from_other_shops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_multi`
--
ALTER TABLE `sales_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_multi_payment`
--
ALTER TABLE `sales_multi_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_multi_payment_multi`
--
ALTER TABLE `sales_multi_payment_multi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_quote`
--
ALTER TABLE `sales_quote`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_receive`
--
ALTER TABLE `sales_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_suppliers`
--
ALTER TABLE `sales_suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_transfer`
--
ALTER TABLE `sales_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_transfer_from_other_shops`
--
ALTER TABLE `sales_transfer_from_other_shops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shifts_tracking`
--
ALTER TABLE `shifts_tracking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stays`
--
ALTER TABLE `stays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store`
--
ALTER TABLE `store`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `waiter_orders`
--
ALTER TABLE `waiter_orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `all_receipts_header`
--
ALTER TABLE `all_receipts_header`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `apply`
--
ALTER TABLE `apply`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cash_in`
--
ALTER TABLE `cash_in`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cash_out`
--
ALTER TABLE `cash_out`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `deliveries_payments_updated`
--
ALTER TABLE `deliveries_payments_updated`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deliveries_payments_updated2`
--
ALTER TABLE `deliveries_payments_updated2`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `loses`
--
ALTER TABLE `loses`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `multi_payment_transactions`
--
ALTER TABLE `multi_payment_transactions`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `multi_payment_transactions2`
--
ALTER TABLE `multi_payment_transactions2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `multi_payment_transactions_multi`
--
ALTER TABLE `multi_payment_transactions_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `n_payments`
--
ALTER TABLE `n_payments`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `opening_stock`
--
ALTER TABLE `opening_stock`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders_multipayment`
--
ALTER TABLE `orders_multipayment`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders_statement`
--
ALTER TABLE `orders_statement`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders_statement_multipayment`
--
ALTER TABLE `orders_statement_multipayment`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_receipts`
--
ALTER TABLE `order_receipts`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_sales`
--
ALTER TABLE `order_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments_supplier`
--
ALTER TABLE `payments_supplier`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_modes`
--
ALTER TABLE `payment_modes`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `payment_modes2`
--
ALTER TABLE `payment_modes2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pool_entries`
--
ALTER TABLE `pool_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product2`
--
ALTER TABLE `product2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `room_charges`
--
ALTER TABLE `room_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_packages`
--
ALTER TABLE `room_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `sales_delivery`
--
ALTER TABLE `sales_delivery`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_delivery2`
--
ALTER TABLE `sales_delivery2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_direct`
--
ALTER TABLE `sales_direct`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_direct_multi`
--
ALTER TABLE `sales_direct_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item`
--
ALTER TABLE `sales_item`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `sales_item_delivery`
--
ALTER TABLE `sales_item_delivery`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_delivery2`
--
ALTER TABLE `sales_item_delivery2`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_direct`
--
ALTER TABLE `sales_item_direct`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_direct_multi`
--
ALTER TABLE `sales_item_direct_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_multi`
--
ALTER TABLE `sales_item_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_multi_payment`
--
ALTER TABLE `sales_item_multi_payment`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_multi_payment_multi`
--
ALTER TABLE `sales_item_multi_payment_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_quote`
--
ALTER TABLE `sales_item_quote`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_receive`
--
ALTER TABLE `sales_item_receive`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_stock_tracking`
--
ALTER TABLE `sales_item_stock_tracking`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_supplier`
--
ALTER TABLE `sales_item_supplier`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sales_item_transfer`
--
ALTER TABLE `sales_item_transfer`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_item_transfer_from_other_shops`
--
ALTER TABLE `sales_item_transfer_from_other_shops`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_multi`
--
ALTER TABLE `sales_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_multi_payment`
--
ALTER TABLE `sales_multi_payment`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_multi_payment_multi`
--
ALTER TABLE `sales_multi_payment_multi`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_quote`
--
ALTER TABLE `sales_quote`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_receive`
--
ALTER TABLE `sales_receive`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_suppliers`
--
ALTER TABLE `sales_suppliers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_transfer`
--
ALTER TABLE `sales_transfer`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_transfer_from_other_shops`
--
ALTER TABLE `sales_transfer_from_other_shops`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shifts_tracking`
--
ALTER TABLE `shifts_tracking`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `stays`
--
ALTER TABLE `stays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `store`
--
ALTER TABLE `store`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `waiter_orders`
--
ALTER TABLE `waiter_orders`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
