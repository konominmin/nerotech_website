-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 09:14 AM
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
-- Database: `nerotech`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` varchar(10) NOT NULL,
  `profile` text NOT NULL,
  `Username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `Phonenumber` varchar(20) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `profile`, `Username`, `email`, `Phonenumber`, `password`) VALUES
('C-0002', '../Admin/image/Media.jpg', 'Min', 'kadh@gmail.com', '09795263032', '$2y$10$vkphlL7lutKCGb0CxlbApuuHlMDOBFwr9OZzTQ9.mfCRIrnbG33au'),
('C-0003', '../Admin/image/iStock-1149242526_1590743557.jpg', 'Zaw Zaw', 'Zaw@gmail.com', '098932329', '$2y$10$RE6P9i/oI3wqaHaBmP/EYO/2kOeF9bBFZJ6x58s7JRw.UNGWl8aci'),
('C-0004', '../Admin/image/icons8-admin-50.png', 'May Myo', 'May@gmail.com', '0913902901', '$2y$10$yF1DE6baM0.ASUs6k7u9Je/hu5GjlUZ8/0aj2oSmLegzIEyC7cEni');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackid` varchar(10) NOT NULL,
  `CustomerID` varchar(10) DEFAULT NULL,
  `feedback` text NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedbackid`, `CustomerID`, `feedback`, `date`) VALUES
('FB67f0b117', 'C-0002', 'I compared prices with other stores and building it myself — your site offered competitive rates without cutting corners. Transparent pricing, no hidden fees, and genuine parts. Best value for money I’ve found.', '2025-04-05'),
('FB680c58f3', 'C-0002', 'Not only does my custom PC perform incredibly well, but it also looks stunning! The case design, airflow, and RGB lighting are spot-on. You can tell it was built with care.', '2025-04-26'),
('FB6811bf1b', 'C-0004', 'I ordered a workstation for 3D rendering and video editing. Not only did it arrive quickly, but it also handles heavy workloads like a champ. The team helped me pick the best CPU-GPU combo for my budget. Great value and service.', '2025-04-30'),
('FB6811bf42', 'C-0004', 'As someone new to building PCs, I was nervous. But your step-by-step builder made it simple. Everything was explained clearly, and I appreciated the compatibility checks. The final product exceeded my expectations — smooth performance, no bloatware, and it looks amazing!', '2025-04-30');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `ItemId` varchar(10) NOT NULL,
  `ItemtypeId` varchar(10) DEFAULT NULL,
  `Name` varchar(200) NOT NULL,
  `Itemimage` text NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `CoreAndThread` varchar(10) DEFAULT NULL,
  `CachSize` varchar(10) DEFAULT NULL,
  `Basespeed` varchar(50) DEFAULT NULL,
  `Boostspeed` varchar(50) DEFAULT NULL,
  `IntegratedGraphric` enum('Yes','NO') DEFAULT NULL,
  `MemorySize` int(11) DEFAULT NULL,
  `MemoryType` varchar(20) DEFAULT NULL,
  `PCIeVersion` varchar(30) DEFAULT NULL,
  `Busspeed` int(11) DEFAULT NULL,
  `StorageType` enum('SSD','HDD','NVMeSSD','M.2SSD') DEFAULT NULL,
  `Capacity` int(11) DEFAULT NULL,
  `ReadSpeed` int(11) DEFAULT NULL,
  `Writespeed` int(11) DEFAULT NULL,
  `Wattage` int(11) DEFAULT NULL,
  `Erating` varchar(50) DEFAULT NULL,
  `Module` enum('Fully-Modular','Semi-Modular','Non-Modular') DEFAULT NULL,
  `SocketType` varchar(30) DEFAULT NULL,
  `FormFactor` varchar(20) DEFAULT NULL,
  `RAMSlots` int(11) DEFAULT NULL,
  `PCIeSlots` varchar(200) DEFAULT NULL,
  `ScreenSize` float DEFAULT NULL,
  `RemainingItems` int(11) DEFAULT NULL,
  `Price` decimal(10,0) DEFAULT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`ItemId`, `ItemtypeId`, `Name`, `Itemimage`, `Brand`, `CoreAndThread`, `CachSize`, `Basespeed`, `Boostspeed`, `IntegratedGraphric`, `MemorySize`, `MemoryType`, `PCIeVersion`, `Busspeed`, `StorageType`, `Capacity`, `ReadSpeed`, `Writespeed`, `Wattage`, `Erating`, `Module`, `SocketType`, `FormFactor`, `RAMSlots`, `PCIeSlots`, `ScreenSize`, `RemainingItems`, `Price`, `Description`) VALUES
('P-0001', 'PT-0001', 'intel i9-13900k', 'image/515Atp1B7AL.jpg', 'Intel', '24 Cores /', '36 MB', '3.0 GHz', '5.8 Ghz', 'Yes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 12, 600, ''),
('P-0002', 'PT-0006', 'ASUS TUF Gaming B550-PLUS WiFi II', 'image/fan.png', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'AM4', 'ATX', 4, '1× PCIe 4.0 x16, 1× PCIe 3.0 x16, 2× PCIe 3.0 x1', NULL, 8, 150, 'Description: Durable DDR4 motherboard with military-grade components, Wi-Fi 6, and comprehensive cooling.'),
('P-0003', 'PT-0002', 'Corsair Vengeance LPX 16GB (2x8GB) 3200MHz', 'image/18dc29f9e1a72e70a7daa0157ef94f13-hi.jpg', 'Corsair', '16', 'DDR5', NULL, NULL, NULL, 16, 'DDR5', NULL, 3200, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15, 60, 'Reliable performance with a low-profile design, ideal for compact builds.'),
('P-0004', 'PT-0009', 'Alienware AW2523HF', 'image/Screenshot 2025-04-18 001122.png', 'Alienware', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 24.5, 7, 400, 'Resolution: Full HD (1920 x 1080)  Refresh Rate: 360Hz  Panel Type: IPS  Features: FreeSync Premium, HDR support, ultra-fast response time'),
('P-0005', 'PT-0009', 'Samsung Odyssey G60SD', 'image/Screenshot 2025-04-18 001448.png', 'Samsung ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 7, 700, 'Resolution: QHD (2560 x 1440)  Refresh Rate: 360Hz  Panel Type: QD-OLED  Features: FreeSync Premium Pro, HDR support, ultra-fast response time'),
('P-0006', 'PT-0007', 'Cooler Master MasterBox MB511 ARGB', 'image/mb511argb-sec1-1.png', 'Cooler Master', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 20, 90, 'Mid-tower case with mesh front panel and three pre-installed ARGB fans, offering excellent airflow and aesthetics.'),
('P-0007', 'PT-0005', 'ARESGAME AGV650', 'image/7176q6MLsjL.jpg', 'ARESGAME', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 650, '80+ Bronze', 'Fully-Modular', NULL, NULL, NULL, NULL, NULL, 20, 55, ''),
('P-0008', 'PT-0004', 'Seagate Barracuda 2TB', 'image/barracuda-2tb-dm008-hero-left-270x270.png', 'Seagate', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'HDD', 2000, 160, 140, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 49, '3.5\" 7200 RPM desktop drive'),
('P-0009', 'PT-0003', 'Gigabyte Windforce GeForce RTX 4070 12GB', 'image/images (1).jpg', 'Gigabyte', '6', 'GDDR6X', '1920', '2475', NULL, 6, 'GDDR6X', 'PCIe 4.0 x16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Gigabyte Windforce RTX 4070 12', NULL, NULL, NULL, NULL, 10, 993, 'Gigabyte Windforce RTX 4070 GDDR6X 12 GB PCIe 4.0 x16with efficient cooling and high performance.'),
('P-0010', 'PT-0006', 'MSI MAG B550 Tomahawk MAX WiFi', 'image/download.jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'AM4', 'ATX', 4, ' 1× PCIe 4.0 x16, 1× PCIe 3.0 x16, 2× PCIe 3.0 x1', NULL, 10, 170, ' Durable DDR4 motherboard with military-grade components, Wi-Fi 6, and comprehensive cooling'),
('P-0011', 'PT-0009', 'MSI MPG 321URX QD-OLED', 'image/kv-xs.webp', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 32, 12, 1200, 'Resolution: 4K UHD  Refresh Rate: 144Hz  Panel Type: QD-OLED  Features: Exceptional color reproduction, deep blacks, suitable for gaming and content creation'),
('P-0012', 'PT-0009', 'MSI MAG271QPX QD-OLED', 'image/kv-xs.webp', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 27, 12, 800, 'Resolution: QHD (2560 x 1440)  Refresh Rate: 360Hz  Panel Type: OLED  Features: FreeSync Premium, HDR400, ultra-fast response time'),
('P-0013', 'PT-0008', 'Noctua NH-D15 G2', 'image/download (2).jpg', 'Noctua', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 130, 'Compatibility: AM4, AM5, LGA1700'),
('P-0014', 'PT-0009', 'Dell S3222DGM', 'image/Screenshot 2025-04-18 002327.png', 'Dell', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 32, 15, 330, 'Resolution: QHD (2560 x 1440)  Refresh Rate: 165Hz  Panel Type: VA  Features: Curved screen, high refresh rate'),
('P-0016', 'PT-0010', 'MSI GT77 Titan (2023)', 'image/kv-laptop.png', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17.3, 6, 5000, 'Processor: Intel Core i9-13980HX  Graphics: NVIDIA GeForce RTX 4090 Memory: Up to 128GB DDR5  Storage: Up to 4TB NVMe SSD  A desktop replacement powerhouse designed for extreme gaming and content creation, featuring top-tier components and robust cooling.'),
('P-0017', 'PT-0011', 'ASUS ROG Strix Scope II 96 Wireless (2025)', 'image/asus-strix-scope-ii-96-wireless-00.webp', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 234, 11, 'Type: 96% Wireless  Features: Hot-swappable switches, per-key RGB, SpeedNova wireless technology'),
('P-0018', 'PT-0010', 'MSI GE78 Raider (2024)', 'image/images (5).jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 17, 7, 3000, 'Processor: Intel Core i9-13980HX  Graphics: NVIDIA GeForce RTX 4080 Processor: Intel Core i9-13980HX  Graphics: NVIDIA GeForce RTX 4080'),
('P-0019', 'PT-0010', ' MSI Cyborg 15 (2023)', 'image/download (1).jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15.6, 12, 900, 'Processor: Intel Core i5-12450H  Graphics: NVIDIA GeForce RTX 2050 Display: 15.6\" FHD, 144Hz  Memory: 16GB DDR5  Storage: 512GB NVMe SSD'),
('P-0020', 'PT-0010', 'ASUS ROG Zephyrus G14 (2025)', 'image/images (6).jpg', 'ASUS ROG ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 14, 12, 2200, 'Processor: AMD Ryzen AI 9 HX 370  Graphics: NVIDIA GeForce RTX 5070 Ti  Display: 14\" 3K OLED, 120Hz  Memory: 16GB DDR5  Storage: 1TB NVMe SSD'),
('P-0021', 'PT-0010', 'ASUS ROG Strix G16 (2024)', 'image/images (7).jpg', 'ASUS ROG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 16, 11, 1800, 'Processor: Intel Core i7-13650HX  Graphics: NVIDIA GeForce RTX 4060  Display: 16\" FHD, 165Hz  Memory: 16GB DDR5  Storage: 1TB PCIe Gen4 SSD'),
('P-0023', 'PT-0001', 'Core i9-14900k', 'image/51ZKpp9PV0L.jpg', 'Intel', '24 Core/ 3', '36MB', '3.2 Ghz', '6.0 Ghz', 'Yes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 15, 700, ''),
('P-0024', 'PT-0001', 'Ryzen 9 7950x', 'image/csm_luke_chesser_tgrBcf7S_dY_unsplash_49af4fd126.jpg', 'AMD', '16 Cores /', '64 MB', '4.5 GHz', '5.7 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM5', NULL, NULL, NULL, NULL, 20, 760, ''),
('P-0025', 'PT-0001', 'Ryzen 9 9950X3D', 'image/61dukbEGziL.jpg', 'AMD', '16 Core / ', '128 MB', '4.3 GHz', '5.7', 'Yes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM5', NULL, NULL, NULL, NULL, 12, 800, ''),
('P-0026', 'PT-0001', 'Intel Core i3-14100', 'image/package-front.jpg', 'Intel', '4/8', '12 MB', '3.5 GHz', '4.70 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 20, 145, ''),
('P-0027', 'PT-0001', 'Intel Core i5-12600K', 'image/intel_bx8071512600k_core_i5_12600k_8_core_lga_1635335191_1663645.jpg', 'Intel', '10 Core /1', '20 MB', '3.70 GHz', '4.90 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 20, 329, ''),
('P-0028', 'PT-0001', 'Core i5-13600k', 'image/51jyaxxUM1L.jpg', 'Intel', '14/20', '24 MB', '3.50 GHz', '5.10 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 10, 350, ''),
('P-0029', 'PT-0001', 'Intel Core i5-14600K', 'image/51jyaxxUM1L.jpg', 'Intel', '14', '24 MB', '3.50 GHz', '5.30 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 8, 360, ''),
('P-0030', 'PT-0001', 'Intel Core i7-14700K', 'image/61C1DOLRK4L._AC_UF894,1000_QL80_.jpg', 'Intel', '20/28', '33 MB', '3.40 GHz', '5.60 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LGA1700', NULL, NULL, NULL, NULL, 8, 450, ''),
('P-0031', 'PT-0001', 'AMD Ryzen 5 5600x', 'image/AMD-5600-1.jpg', 'AMD', '6/12', '32 MB', '3.70 GHz', '4.60 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM4', NULL, NULL, NULL, NULL, 8, 320, ''),
('P-0032', 'PT-0001', 'AMD Ryzen 5 7600X', 'image/41j61j9aZGL._AC_UF894,1000_QL80_.jpg', 'AMD', '6/12', '32 MB', '4.70 GHz', '5.30 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM5', NULL, NULL, NULL, NULL, 8, 370, ''),
('P-0033', 'PT-0001', 'AMD Ryzen 5 9600X', 'image/AMD-Ryzen-5-9600X-Zen-5-Desktop-CPU-1.jpg', 'AMD', '6/12', '32 MB', '3.90 GHz', '5.40 GHz', 'NO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM5', NULL, NULL, NULL, NULL, 8, 390, ''),
('P-0034', 'PT-0001', 'AMD Ryzen 7 9700X', 'image/images.jpg', 'AMD', '8/16', '32 MB', '3.80 GHz', '5.50 GHz', 'Yes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'AM5', NULL, NULL, NULL, NULL, 8, 450, ''),
('P-0035', 'PT-0003', 'ASUS ROG Strix GeForce RTX 4060 Ti 8GB OC Edition', 'image/810nXjVGMSL.jpg', 'ASUS', '8', 'GDDR6', '2310', '2580', NULL, 8, 'GDDR6', 'PCIe 4.0 x16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ASUS ROG Strix RTX 4060 Ti wit', NULL, NULL, NULL, NULL, 3, 470, 'ASUS ROG Strix RTX 4060 Ti with advanced cooling and factory overclock.'),
('P-0036', 'PT-0003', 'ASUS TUF Gaming Radeon RX 7700 XT OC Edition', 'image/81AoTbnoAtL.jpg', 'ASUS', '12', 'GDDR6', '1900', '2544', NULL, 12, 'GDDR6', 'PCIe 4.0 x16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ASUS TUF RX 7700 XT  12 GB GDD', NULL, NULL, NULL, NULL, 6, 450, 'ASUS TUF RX 7700 XT  12 GB GDDR6 PCIe 4,0 x16 with robust build and enhanced cooling.'),
('P-0037', 'PT-0003', 'ASUS ROG Strix GeForce RTX 5090', 'image/hero.jpg', 'ASUS', '32', NULL, '2010', '2400', NULL, 32, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 2000, 'Flagship GPU with 21,760 CUDA cores, delivering exceptional performance for 4K gaming and AI tasks'),
('P-0038', 'PT-0003', 'MSI Gaming X Trio GeForce RTX 5080', 'image/msi_rtx5080_gaming_trio.jpg', 'MSI', '16', NULL, '2300', '2620', NULL, 16, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 1500, 'High-performance GPU with 10,752 CUDA cores, ideal for high-resolution gaming.'),
('P-0039', 'PT-0003', ' Gigabyte AORUS GeForce RTX 5070 Ti Master', 'image/Png.png', 'Gigabyte', '16', NULL, '2300', '2450', NULL, 16, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 800, 'Balanced performance GPU with 8,960 CUDA cores, suitable for 1440p gaming.'),
('P-0040', 'PT-0003', 'Zotac Gaming GeForce RTX 5060 Ti Twin Edge OC 16GB', 'image/zt-b50620e-10m-image01.jpg', 'Zotac', NULL, NULL, '2400', '2570', NULL, 16, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 500, 'Budget-friendly GPU with 4,608 CUDA cores, supporting DLSS 4 and Multi Frame Generation.'),
('P-0041', 'PT-0003', 'PNY GeForce RTX 5060 Ti 8GB XLR8 Gaming REVEL', 'image/10-PNY-RTX-5060-Ti-8GB-ARGB-OC-EPIC-X-Triple-Fan-gr.png', 'PNY', '8', NULL, '2400', '2570', NULL, 8, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 420, 'Affordable GPU with 4,608 CUDA cores, ideal for 1080p gaming.'),
('P-0042', 'PT-0003', 'Gigabyte GeForce RTX 5060 Eagle 8G', 'image/Png (1).png', 'Gigabyte', NULL, NULL, '2400', '2570', NULL, 8, 'GDDR7', 'PCIe 5.0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 360, ' Entry-level GPU with 3,840 CUDA cores, offering solid performance for budget-conscious gamers.'),
('P-0043', 'PT-0002', 'G.Skill Ripjaws V 16GB (2x8GB) 3600MHz', 'image/618SEnJR1nL._AC_UF894,1000_QL80_.jpg', 'G.Skill', NULL, NULL, NULL, NULL, NULL, 16, 'DDR4', NULL, 3600, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 70, ' Optimized for Intel and AMD platforms, offering high speed and stability.'),
('P-0044', 'PT-0002', 'Corsair Dominator Platinum RGB 32GB (2x16GB) 3200MHz', 'image/9dcd5a78-f513-44fc-990b-57216e544aae._CR664,0,800,600_PT0_SX600__.jpg', 'Corsair', NULL, NULL, NULL, NULL, NULL, 32, 'DDR4', NULL, 3200, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, 160, ' Premium build with customizable RGB lighting and excellent performance.'),
('P-0045', 'PT-0002', 'TeamGroup T-Force Vulcan DDR5 16GB (2x8GB) 5200MHz', 'image/81hdicO40nL.jpg', 'TeamGroup', NULL, NULL, NULL, NULL, NULL, 16, 'DDR5', NULL, 5200, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, 110, 'Entry-level DDR5 kit offering improved performance over DDR4.'),
('P-0046', 'PT-0002', 'G.Skill Trident Z5 RGB 32GB (2x16GB) 6000MHz', 'image/71DiVTefKBL.jpg', ' G.Skill', NULL, 'DDR5', NULL, NULL, NULL, 32, 'DDR5', NULL, 6000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 230, 'High-performance kit with vibrant RGB lighting, ideal for gaming rigs.'),
('P-0047', 'PT-0002', 'Kingston FURY Renegade DDR5 64GB (2x32GB) 6400MHz', 'image/FURY_Renegade_Silver_Black_RGB_DDR5_1_pkg-zm-lg.jpg', 'Kingston', NULL, NULL, NULL, NULL, NULL, 64, 'DDR5', NULL, 6400, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 320, 'Ultra-fast memory with CUDIMM technology for enhanced stability.'),
('P-0048', 'PT-0004', 'Kingston A400 240GB', 'image/ktc-product-ssd-a400-sa400s37-240gb-3-lg.jpg', 'Kingston', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SSD', 240, 500, 350, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 30, ' 2.5” SATA III SSD, affordable upgrade'),
('P-0049', 'PT-0004', 'Samsung 970 EVO Plus 500GB', 'image/Dqo6SjVLcPXuRb7vJt4LoL-1200-80.jpg', 'Samsung', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SSD', 500, 3500, 3200, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 85, 'M.2 PCIe Gen3, high-performance NVMe SSD'),
('P-0050', 'PT-0004', 'ADATA XPG SX8200 Pro 1TB', 'image/ADATA-XPG-SX8200-Pro-1TB-SSD-2.jpg', 'ADATA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SSD', 1000, 3500, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 100, ' Gen3x4 NVMe with SLC caching'),
('P-0051', 'PT-0004', 'Corsair MP600 1TB', 'image/images (2).jpg', 'Corsair', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SSD', 1000, 4950, 4250, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, 130, 'PCIe Gen4 blazing speed'),
('P-0052', 'PT-0004', 'Samsung 980 PRO 1TB', 'image/61Mo8ug0aQS.jpg', 'Samsung', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SSD', 1000, 7000, 5000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 150, ' Premium Gen4 NVMe SSD'),
('P-0053', 'PT-0006', 'ASUS TUF Gaming B650-PLUS WiFi', 'image/81ogi-krqkL._AC_UF894,1000_QL80_.jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'AM5', 'ATX', 4, '1× PCIe 5.0 x16, 1× PCIe 4.0 x16, 2× PCIe 4.0 x1', NULL, 10, 220, 'Durable board with PCIe 5.0 support and Wi-Fi 6.'),
('P-0054', 'PT-0006', 'MSI MPG X670E Carbon WiFi', 'image/1024.png', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'AM5', 'ATX', 4, '2× PCIe 5.0 x16, 1× PCIe 4.0 x1', NULL, 10, 380, 'Feature-rich DDR5 board with robust power delivery and PCIe 5.0 support.'),
('P-0055', 'PT-0006', 'ASUS ROG Crosshair X670E Hero', 'image/dec2abf7-738b-4364-ad3b-61317d087188.jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'AM5', 'ATX', 4, '2× PCIe 5.0 x16, 1× PCIe 4.0 x1', NULL, 6, 550, 'High-end gaming motherboard with extensive connectivity and overclocking features.'),
('P-0056', 'PT-0006', 'MSI MEG Z690 ACE', 'image/1024 (1).png', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'LGA1700', 'E-ATX', 4, '2× PCIe 5.0 ... × PCIe 4.0 ... 1', NULL, 6, 600, 'High-performance DDR5 motherboard with premium aesthetics, robust power delivery, and extensive storage options'),
('P-0057', 'PT-0006', 'ASUS ROG Maximus Z690 Formula', 'image/81fUCaEA7gL._AC_UF894,1000_QL80_.jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'LGA1700', 'ATX', 4, '2× PCIe 5.0 ... × PCIe 4.0 ... 1', NULL, 6, 550, ' Premium DDR5 motherboard with advanced cooling, AI overclocking, and extensive connectivity options.'),
('P-0058', 'PT-0006', 'ASUS ROG Strix Z690-A Gaming WiFi D4', 'image/maxresdefault.jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'LGA1700', 'ATX', 4, '1× PCIe 5.0 ... 2× PCIe 4.0 ... 1', NULL, 10, 290, 'Gaming-focused DDR4 motherboard with AI enhancements, Wi-Fi 6E, and robust power delivery'),
('P-0059', 'PT-0006', 'ASUS TUF Gaming Z790-PLUS WiFi', 'image/41HFw9XvcoL._SY200_.jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 128, NULL, NULL, NULL, NULL, NULL, 'LGA1700', 'ATX', 4, '1× PCIe 5.0 x16, 1× PCIe 4.0 x16, 2× PCIe 4.0 x1', NULL, 8, 250, ' Durable DDR5 motherboard with military-grade components, Wi-Fi 6E, and comprehensive cooling solutions.'),
('P-0060', 'PT-0005', 'Gigabyte GP-P650B', 'image/51sBdv5tFRL._AC_UF1000,1000_QL80_.jpg', 'Gigabyte', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 650, '80+ Bronze', 'Non-Modular', NULL, NULL, NULL, NULL, NULL, 10, 57, ''),
('P-0061', 'PT-0005', 'EVGA 750 GQ', 'image/71z2ttTn6KL._AC_UF894,1000_QL80_.jpg', 'EVGA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 750, '80+ Gold', 'Semi-Modular', NULL, NULL, NULL, NULL, NULL, 10, 90, ''),
('P-0062', 'PT-0005', 'Enermax REVOLUTION D.F. 750W', 'image/71twaetQUfL._AC_UF894,1000_QL80_.jpg', 'Enermax', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 750, '80+ Gold', 'Fully-Modular', NULL, NULL, NULL, NULL, NULL, 7, 115, ''),
('P-0063', 'PT-0005', 'Corsair HX1000i', 'image/61l3Oy85wfL.jpg', 'Corsair', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1000, ' 80+ Platinum', 'Fully-Modular', NULL, NULL, NULL, NULL, NULL, 6, 260, ''),
('P-0064', 'PT-0005', ' Corsair HX1200i', 'image/HX1200i_08.avif', 'Corsair', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1200, '80+ Platinum', 'Fully-Modular', NULL, NULL, NULL, NULL, NULL, 6, 280, ''),
('P-0065', 'PT-0007', 'NZXT H510', 'image/images (3).jpg', 'NZXT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 7, 160, ' Sleek mid-tower with tempered glass side panel, cable management system, and USB-C front panel connector.'),
('P-0066', 'PT-0007', 'Lian Li LANCOOL II Mesh', 'image/lan2-mesh-rgb-03-1.jpg', 'Lian Li', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 8, 200, 'Mid-tower with mesh front panel, hinged tempered glass side panels, and modular cable management.'),
('P-0067', 'PT-0007', 'Thermaltake V200 Tempered Glass RGB Edition', 'image/v200-1200x630.jpg', 'Thermaltake', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 15, 160, 'Mid-tower with tempered glass side panel and three pre-installed 120mm RGB fans'),
('P-0068', 'PT-0007', 'be quiet! Pure Base 500DX', 'image/71Bjv4umsWL._AC_UF1000,1000_QL80_.jpg', ' be quiet!', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 9, 200, 'High airflow case with ARGB lighting, three Pure Wings 2 fans, and noise-dampening materials'),
('P-0069', 'PT-0007', 'Corsair iCUE 7000X RGB', 'image/images (4).jpg', 'Corsair', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ' E-ATX', NULL, NULL, NULL, 7, 360, 'Full-tower with tempered glass panels, four included RGB fans, and iCUE software integration.'),
('P-0070', 'PT-0007', 'SZSKYING Sea View Gaming PC Case', 'image/71HNcDL9VIL.jpg', 'SZSKYING', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATX', NULL, NULL, NULL, 10, 100, ' Features a 270° full-view tempered glass design with mesh panels for optimal airflow. Supports multiple cooling configurations and includes USB 3.0 and USB 2.0 ports'),
('P-0071', 'PT-0009   ', 'Dell UltraSharp U3225QE', 'image/Screenshot 2025-04-18 000817.png', 'Dell', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 32, 6, 1000, 'Resolution: 4K UHD (3840 x 2160)  Refresh Rate: 120Hz  Panel Type: IPS Black  Features: Thunderbolt 4 docking, DisplayHDR 600, built-in KVM switch, extensive connectivity options'),
('P-0072', 'PT-0008', 'Thermalright Peerless Assassin 120 SE', 'image/71XP3HKyHDL._SL1500_.jpg', 'Thermalright', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 40, 'Compatibility: AM4, AM5, LGA1700'),
('P-0073', 'PT-0008', 'Cooler Master Hyper 212 Black Edition', 'image/download (3).jpg', 'Cooler Master', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 36, 'Cooler Master'),
('P-0074', 'PT-0008', 'DeepCool AK400 Digital', 'image/download (4).jpg', 'DeepCool', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 35, 'Compatibility: AM4, AM5, LGA1700'),
('P-0075', 'PT-0008', 'ID-COOLING FX360 INF', 'image/download (5).jpg', 'ID-COOLING', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, 130, 'Compatibility: AM4, AM5, LGA1700  Description: A 360mm AIO cooler that delivers excellent cooling performance with low noise levels, making it a great value option.'),
('P-0076', 'PT-0008', 'NZXT Kraken 240', 'image/1681859000-01_kraken_black_fp-fans_240.png', 'NZXT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 160, 'Compatibility: AM4, AM5, LGA1700  Description: Features a 240mm radiator and customizable RGB lighting, providing both performance and visual appeal.'),
('P-0077', 'PT-0008', 'Corsair iCUE H60x RGB Elite', 'image/71hhYJ9Y0OL._AC_UF894,1000_QL80_.jpg', 'Corsair', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 9, 110, 'Compatibility: AM4, AM5, LGA1700  Description: A 120mm AIO cooler with RGB lighting, suitable for compact builds requiring efficient cooling.'),
('P-0078', 'PT-0008', 'ARCTIC Liquid Freezer III 360mm', 'image/Liquid_Freezer_III_360_ARGB_Black_Rainbow_G01_eha_3_awards.png', 'ARCTIC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, 140, 'Compatibility: AM4, AM5, LGA1700  Description: Offers efficient cooling with a 360mm radiator and integrated cable management for a clean setup.'),
('P-0079', 'PT-0011', 'MSI Vigor GK20 (2022)', 'image/images (8).jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 40, 'Type: Membrane  Features: RGB backlighting, anti-ghosting, ergonomic keycaps'),
('P-0080', 'PT-0011', 'MSI Vigor GK50 Low Profile (2023)', 'image/81MdPLkm7YL.jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 80, 'Type: Low-profile mechanical  Features: RGB Mystic Light, ultra-thin design, anti-ghosting'),
('P-0081', 'PT-0011', 'MSI Forge GK100 Combo (2025)', 'image/images (9).jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 160, 'Type: Mechanical  Features: RGB backlighting, dedicated media controls, anti-ghosting'),
('P-0082', 'PT-0011', 'ASUS ROG Falchion RX Low Profile (2025)', 'image/images (10).jpg', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 130, 'Type: Low-profile mechanical  Features: Wireless connectivity, compact design, customizable keycaps'),
('P-0083', 'PT-0011', 'MSI Clutch GM08 Gaming Mouse (2025)', 'image/images (11).jpg', 'MSI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 80, 'Type: Wired Features: Ergonomic design, customizable buttons, RGB lighting'),
('P-0084', 'PT-0011', 'ASUS ROG Chakram X Wireless Gaming Mouse', 'image/h525.png', 'ASUS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 160, 'Type: Wireless  Sensor: ROG AimPoint  DPI: Up to 36,000 Features: 12 programmable buttons, magnetic charging stand, RGB Aura Sync'),
('P-0085', 'PT-0011', ' Razer Viper V3 Pro', 'image/razer-viper-v3-pro-1200x630.webp', ' Razer', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 160, 'Product: Viper V3 Pro  Product Type: Gaming Mouse  Description: Lightweight wireless mouse designed for FPS gaming, featuring the Focus Pro 35K optical sensor, Gen-3 optical switches, and a symmetrical ambidextrous shape.'),
('P-0086', 'PT-0011', 'HyperX Cloud III', 'image/hyperx_cloud_iii_black_66x0048_main_1_bfecd48a-b9e8-4541-a818-1a1aff87b883_2048x2048.webp', 'HyperX', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8, 64, 'Wired gaming headset with angled 53mm drivers, DTS Spatial Audio, memory foam ear cushions, and a durable aluminum frame.'),
('P-0087', 'PT-0011', 'HyperX Cloud III Wireless', 'image/hyperx_cloud_iii_wireless_red_77z46aa_main_1.webp', 'HyperX', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, 100, 'Description: Wireless gaming headset offering up to 120 hours of battery life, 53mm drivers, and signature HyperX comfort.'),
('P-0088', 'PT-0011', 'CyberPower CP1500PFCLCD', 'image/cyberpower_cp1500pfclcd_1500va_pfc_ups_lcd_981759.jpg', 'CyberPower ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 230, 'With 1500VA/1000W capacity, this UPS is suitable for gaming PCs and workstations. It provides pure sine wave output, 12 outlets, AVR (Automatic Voltage Regulation), and an LCD panel'),
('P-0089', 'PT-0011', 'APC Smart-UPS 2200VA (SMT2200C)', 'image/APC_SMT2200_Smart_UPS_2200VA_LCD_120V_735701.jpg', 'APC ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20, 1300, 'Designed for high-end systems, this UPS offers 2200VA capacity with SmartConnect for remote monitoring. It delivers pure sine wave output and is suitable for power-hungry devices.');

-- --------------------------------------------------------

--
-- Table structure for table `itemtype`
--

CREATE TABLE `itemtype` (
  `ItemtypeId` varchar(10) NOT NULL,
  `ItemType` varchar(50) NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itemtype`
--

INSERT INTO `itemtype` (`ItemtypeId`, `ItemType`, `Description`) VALUES
('PT-0001', 'CPU', 'CPU for the Desktop'),
('PT-0002', 'RAM', 'RAMfor the Desktop'),
('PT-0003', 'GPU', 'GPU for the Desktop'),
('PT-0004', 'Storage', 'DATA Storage drive for Dasktop '),
('PT-0005', 'Power Supply', 'Power Supply for Desktop'),
('PT-0006', 'MotherBoard', 'MotherBoard for desktop'),
('PT-0007', 'Casing', 'Casing for the whole dasktop'),
('PT-0008', 'CPU Cooler', 'Colder for CPU'),
('PT-0009', 'Monitor', 'Display for the desktop'),
('PT-0010', 'laptop', 'Laptops list'),
('PT-0011', 'Accessories and other', 'other item for PC'),
('PT-0012', 'GPUsdd', 'GPU for the Desktop');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `orderid` varchar(10) NOT NULL,
  `CustomerID` varchar(10) DEFAULT NULL,
  `Address` text NOT NULL,
  `totalprice` decimal(10,0) NOT NULL,
  `payment` enum('Cash','Credit Card','Debit Card','Paypal') DEFAULT NULL,
  `date` date NOT NULL,
  `status` enum('Pending','Done','delivering') DEFAULT NULL,
  `deliverydate` date DEFAULT NULL,
  `deliverytype` enum('free','paid') NOT NULL,
  `deliveryprice` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`orderid`, `CustomerID`, `Address`, `totalprice`, `payment`, `date`, `status`, `deliverydate`, `deliverytype`, `deliveryprice`) VALUES
('ORD-0001', 'C-0002', 'Yangon Mayangon', 2086, 'Paypal', '2025-04-18', 'Done', '2025-04-18', 'free', 0),
('ORD-0002', 'C-0002', 'Yangon', 500, 'Paypal', '2025-04-19', 'Pending', NULL, 'paid', 300),
('ORD-0003', 'C-0002', 'Yangon', 1600, 'Paypal', '2025-04-19', 'Pending', NULL, 'free', 0),
('ORD-0004', 'C-0002', 'Yangong', 100, 'Paypal', '2025-04-20', 'Pending', NULL, 'paid', 300);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetail`
--

CREATE TABLE `orderdetail` (
  `orderid` varchar(10) NOT NULL,
  `itemid` varchar(10) NOT NULL,
  `PrebuildID` varchar(10) DEFAULT NULL,
  `price` decimal(10,0) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetail`
--

INSERT INTO `orderdetail` (`orderid`, `itemid`, `PrebuildID`, `price`, `quantity`) VALUES
('ORD-0001', 'P-0003', 'PB-0001', 60, 1),
('ORD-0001', 'P-0004', 'PB-0001', 400, 1),
('ORD-0001', 'P-0006', 'PB-0001', 90, 1),
('ORD-0001', 'P-0007', 'PB-0001', 55, 1),
('ORD-0001', 'P-0026', 'PB-0001', 145, 1),
('ORD-0001', 'P-0042', 'PB-0001', 360, 1),
('ORD-0001', 'P-0048', 'PB-0001', 30, 1),
('ORD-0001', 'P-0058', 'PB-0001', 290, 1),
('ORD-0001', 'P-0073', 'PB-0001', 36, 1),
('ORD-0001', 'P-0082', NULL, 130, 1),
('ORD-0001', 'P-0084', NULL, 160, 1),
('ORD-0001', 'P-0087', NULL, 100, 1),
('ORD-0001', 'P-0088', NULL, 230, 1),
('ORD-0002', 'P-0040', NULL, 500, 1),
('ORD-0004', 'P-0087', NULL, 100, 1);

-- --------------------------------------------------------

--
-- Table structure for table `prebuild`
--

CREATE TABLE `prebuild` (
  `PrebuildID` varchar(10) NOT NULL,
  `Image` text NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prebuild`
--

INSERT INTO `prebuild` (`PrebuildID`, `Image`, `Name`, `Description`) VALUES
('PB-0001', 'image/mb511argb-sec1-1.png', 'Intel 1080p Starter', 'Intel 1080P full performance build'),
('PB-0002', 'image/mb511argb-sec1-1.png', 'AMD Ryzen5', 'AMD 1080p '),
('PB-0003', 'image/lan2-mesh-rgb-03-1.jpg', 'Intel 1440p Performance', 'Mid-Range Gaming Setup'),
('PB-0004', 'image/lan2-mesh-rgb-03-1.jpg', 'Intel DDR5 Performance', '(Great for 1440p Ultra / Entry 4K Gaming)'),
('PB-0005', 'image/71Bjv4umsWL._AC_UF1000,1000_QL80_.jpg', 'AMD AM5', '(Great for 1440p Ultra / Entry 4K Gaming)'),
('PB-0006', 'image/images (4).jpg', 'Intel Extreme', '(4K Gaming / High FPS 1440p)'),
('PB-0007', 'image/lan2-mesh-rgb-03-1.jpg', 'AMD Ryzen 9 Beast', '(Great for 1440p Ultra / Entry 4K Gaming)'),
('PB-0008', 'image/71Bjv4umsWL._AC_UF1000,1000_QL80_.jpg', 'Budeget gaming', 'Afforable 50 Series gaming PC');

-- --------------------------------------------------------

--
-- Table structure for table `prebuilddetail`
--

CREATE TABLE `prebuilddetail` (
  `PrebuildID` varchar(10) NOT NULL,
  `ItemId` varchar(10) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `TotalPrice` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prebuilddetail`
--

INSERT INTO `prebuilddetail` (`PrebuildID`, `ItemId`, `quantity`, `TotalPrice`) VALUES
('PB-0001', 'P-0003', 1, 1466),
('PB-0001', 'P-0004', 1, 1466),
('PB-0001', 'P-0006', 1, 1466),
('PB-0001', 'P-0007', 1, 1466),
('PB-0001', 'P-0026', 1, 1466),
('PB-0001', 'P-0042', 1, 1466),
('PB-0001', 'P-0048', 1, 1466),
('PB-0001', 'P-0058', 1, 1466),
('PB-0001', 'P-0073', 1, 1466),
('PB-0002', 'P-0002', 1, 1557),
('PB-0002', 'P-0006', 1, 1557),
('PB-0002', 'P-0014', 1, 1557),
('PB-0002', 'P-0031', 1, 1557),
('PB-0002', 'P-0041', 1, 1557),
('PB-0002', 'P-0043', 1, 1557),
('PB-0002', 'P-0049', 1, 1557),
('PB-0002', 'P-0060', 1, 1557),
('PB-0002', 'P-0074', 1, 1557),
('PB-0003', 'P-0005', 1, 2985),
('PB-0003', 'P-0030', 1, 2985),
('PB-0003', 'P-0039', 1, 2985),
('PB-0003', 'P-0044', 1, 2985),
('PB-0003', 'P-0052', 1, 2985),
('PB-0003', 'P-0059', 1, 2985),
('PB-0003', 'P-0062', 1, 2985),
('PB-0003', 'P-0066', 1, 2985),
('PB-0003', 'P-0076', 1, 2985),
('PB-0004', 'P-0012', 1, 3065),
('PB-0004', 'P-0029', 1, 3065),
('PB-0004', 'P-0039', 1, 3065),
('PB-0004', 'P-0046', 1, 3065),
('PB-0004', 'P-0052', 1, 3065),
('PB-0004', 'P-0059', 1, 3065),
('PB-0004', 'P-0062', 1, 3065),
('PB-0004', 'P-0066', 1, 3065),
('PB-0004', 'P-0076', 1, 3065),
('PB-0005', 'P-0014', 1, 1940),
('PB-0005', 'P-0032', 1, 1940),
('PB-0005', 'P-0036', 1, 1940),
('PB-0005', 'P-0045', 1, 1940),
('PB-0005', 'P-0051', 1, 1940),
('PB-0005', 'P-0053', 1, 1940),
('PB-0005', 'P-0061', 1, 1940),
('PB-0005', 'P-0068', 1, 1940),
('PB-0005', 'P-0072', 1, 1940),
('PB-0006', 'P-0011', 1, 5275),
('PB-0006', 'P-0013', 1, 5275),
('PB-0006', 'P-0023', 1, 5275),
('PB-0006', 'P-0038', 1, 5275),
('PB-0006', 'P-0047', 1, 5275),
('PB-0006', 'P-0049', 1, 5275),
('PB-0006', 'P-0052', 1, 5275),
('PB-0006', 'P-0057', 1, 5275),
('PB-0006', 'P-0064', 1, 5275),
('PB-0006', 'P-0069', 1, 5275),
('PB-0007', 'P-0024', 1, 5310),
('PB-0007', 'P-0037', 1, 5310),
('PB-0007', 'P-0046', 1, 5310),
('PB-0007', 'P-0051', 1, 5310),
('PB-0007', 'P-0055', 1, 5310),
('PB-0007', 'P-0064', 1, 5310),
('PB-0007', 'P-0066', 1, 5310),
('PB-0007', 'P-0071', 1, 5310),
('PB-0007', 'P-0076', 1, 5310),
('PB-0008', 'P-0003', 1, 1919),
('PB-0008', 'P-0004', 1, 1919),
('PB-0008', 'P-0007', 1, 1919),
('PB-0008', 'P-0008', 1, 1919),
('PB-0008', 'P-0026', 1, 1919),
('PB-0008', 'P-0041', 1, 1919),
('PB-0008', 'P-0057', 1, 1919),
('PB-0008', 'P-0066', 1, 1919),
('PB-0008', 'P-0072', 1, 1919);

-- --------------------------------------------------------

--
-- Table structure for table `resupplyed`
--

CREATE TABLE `resupplyed` (
  `ResupplyID` varchar(10) NOT NULL,
  `SupplierID` varchar(10) DEFAULT NULL,
  `StaffID` varchar(10) DEFAULT NULL,
  `Description` varchar(255) NOT NULL,
  `status` enum('Pending','Done') DEFAULT NULL,
  `date` date NOT NULL,
  `TotalPrice` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resupplyed`
--

INSERT INTO `resupplyed` (`ResupplyID`, `SupplierID`, `StaffID`, `Description`, `status`, `date`, `TotalPrice`) VALUES
('R-0001', 'SL-0001', 'S-0001', 'dasd', 'Done', '2025-02-17', 14),
('R-0002', 'SL-0001', 'S-0001', 'ww', 'Pending', '2025-02-17', 8268),
('R-0003', 'SL-0001', 'S-0001', '432', 'Pending', '2025-02-17', 7104),
('R-0004', 'SL-0001', 'S-0001', 'efs', 'Pending', '2025-02-17', 16004),
('R-0005', 'SL-0001', 'S-0001', 'efs', 'Pending', '2025-02-17', 15657),
('R-0006', 'SL-0001', 'S-0001', 'wr', 'Pending', '2025-02-17', 86688),
('R-0007', 'SL-0001', 'S-0001', 'wr', 'Pending', '2025-02-17', 151308),
('R-0008', 'SL-0001', 'S-0001', 'ef', 'Pending', '2025-02-17', 85216),
('R-0009', 'SL-0001', 'S-0001', 'ef', 'Pending', '2025-02-17', 85216),
('R-0010', 'SL-0001', 'S-0001', '32', 'Pending', '2025-02-17', 5184),
('R-0011', 'SL-0001', 'S-0001', '32', 'Pending', '2025-02-17', 59204),
('R-0012', 'SL-0001', 'S-0001', 'sfd', 'Pending', '2025-02-17', 87750),
('R-0013', 'SL-0001', 'S-0001', 'cpu', 'Done', '2025-04-07', 1476),
('R-0014', 'SL-0003', 'S-0001', 'For CPU', 'Pending', '2025-04-26', 24);

-- --------------------------------------------------------

--
-- Table structure for table `resupplyetail`
--

CREATE TABLE `resupplyetail` (
  `ResupplyID` varchar(10) NOT NULL,
  `ItemId` varchar(10) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `Price` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resupplyetail`
--

INSERT INTO `resupplyetail` (`ResupplyID`, `ItemId`, `quantity`, `Price`) VALUES
('R-0001', 'P-0002', 0, 0),
('R-0001', 'P-0010', 0, 0),
('R-0002', 'P-0004', 0, 0),
('R-0002', 'P-0012', 0, 0),
('R-0003', 'P-0011', 0, 0),
('R-0003', 'P-0012', 0, 0),
('R-0004', 'P-0003', 0, 0),
('R-0004', 'P-0010', 0, 0),
('R-0005', 'P-0003', 0, 0),
('R-0005', 'P-0016', 0, 0),
('R-0006', 'P-0002', 0, 0),
('R-0007', 'P-0002', 0, 0),
('R-0007', 'P-0005', 0, 0),
('R-0009', 'P-0002', 3242, 2),
('R-0009', 'P-0013', 324, 243),
('R-0011', 'P-0001', 2224, 2),
('R-0012', 'P-0003', 343, 234),
('R-0012', 'P-0014', 32, 234),
('R-0013', 'P-0001', 12, 123),
('R-0014', 'P-0001', 2, 12);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` varchar(10) NOT NULL,
  `profile` text NOT NULL,
  `Username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `Phonenumber` varchar(20) NOT NULL,
  `role` enum('Manager','Assitant Manager','Sale Leader','Technical Leader','Sale Staff','Technical Staff','Intenship','Unrole') DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `profile`, `Username`, `email`, `Phonenumber`, `role`, `password`, `address`) VALUES
('S-0001', 'image/icons8-inspector-100.png', 'Htet Phyo Aung', 'HtetPhyo@gmail.com', '0978239829', 'Manager', '$2y$10$bWyx2iF1bR5k8cXNQ5MAoOx0Wvqnq.0hmLM942yF68tY1gGXm3ssm', 'Thingangyun'),
('S-0002', 'image/icons8-pokemon-trainer-100.png', 'Nilar Win', 'Nilar@gmail.com', '09795263443', 'Assitant Manager', '$2y$10$I0GZfQ2YSJn5N4tXgOhKKeTL0MP7fhrSr2k7FzuoNKN9Ed1lTGNQO', 'yangon'),
('ST-0001', 'image/icons8-school-director-100.png', 'Aung Ko', 'Aung@gmail.com', '09828492903', 'Technical Leader', '$2y$10$6hVUEGZhPxCkECeIBht6zeqlOSXTu0Vq1yAPetL9y6XgId05rP1NC', 'Yangon'),
('ST-0002', 'image/icons8-manager-100.png', 'Zaw Min', 'Zaw@gmail.com', '09938394', 'Sale Leader', '$2y$10$dqAavMfjLuBPd1CZn5BSy.bkU5DLdqWyp8IQ3g1lCPdwcYWTJpEhy', 'Yangon'),
('ST-0003', 'image/icons8-project-manager-100.png', 'Kyaw Gyi', 'kyawgyi@example.com', '09112233445', 'Technical Staff', '$2y$10$/ZwiRLzjzpBHXYemFfqVzuJLei42OpD/j1Dh8Zbmi95i9D1RcbmFq', 'Yangon'),
('ST-0004', 'image/icons8-human-100.png', 'Min Zaw', 'minzaw@example.com', '099429423948', 'Technical Staff', '$2y$10$NpPLbkZynf1cryED7SVf/ulSo.Fc5c1gEkS9HhHtyNMFXD3bUxC42', 'Yangon'),
('ST-0005', 'image/icons8-game-developer-100.png', 'Lin Swe', 'linswe@gmail.com', '0948329439', 'Intenship', '$2y$10$ypj2eS2kIPqW.f7ypgWWJOFNLZlI8GWOp/sK6eeuLzSKiiJGafaX2', 'Yangon'),
('ST-0006', 'image/icons8-game-developer-100 (1).png', 'Hnin Myat', 'hninmyat@gmail.com', '0994249234', 'Manager', '$2y$10$NjO9i7ZcHF2IobMbZ0oANOqzGBApA7sUOoADZe4KcIi0j9Q2OdcHy', 'Yangon'),
('ST-0007', 'image/icons8-human-100.png', 'Moe Kyaw', 'moekyaw@gmail.com', '0939423009', 'Sale Staff', '$2y$10$4M0IVOgiE/RSECmGndWn5eRoN09GnBLq7RvXYhZC9n3m4fnHCvGAe', 'Yangon'),
('ST-0008', 'image/icons8-manager-100.png', 'Admin', 'Admin@gmail.com', '09120092', 'Manager', '$2y$10$TALFVNbb3hOD5K/tDnOo4egcMOA23JaqK7S7xmbEknCH1Ymv/Mo9i', 'Yangon');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `SupplierID` varchar(10) NOT NULL,
  `Suppliername` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `Phonenumber` varchar(20) NOT NULL,
  `Companyname` varchar(50) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`SupplierID`, `Suppliername`, `email`, `Phonenumber`, `Companyname`, `Description`, `address`) VALUES
('SL-0001', 'Jone ', 'Jone@gmail.com', '01795263032', 'After Co.Ltd', 'For main compoments', 'Singapore'),
('SL-0002', 'Yadana', 'Yadana@gmail.com', '009200012', 'Jawa Co.Ltd', 'For Laptop, keyboard, mouse Mornitoor', 'Thailand'),
('SL-0003', 'Shiba', 'yori@gmail.com', '059723939443', 'Shiroro', 'For PSU And others', 'Japan'),
('SL-0004', 'Qusing Min', 'Qusing@gmail.com', '093492334923', 'Asuha', 'For Casing and Other', 'China');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `Phonenumber` (`Phonenumber`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackid`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`ItemId`),
  ADD UNIQUE KEY `Name` (`Name`),
  ADD KEY `ItemtypeId` (`ItemtypeId`);

--
-- Indexes for table `itemtype`
--
ALTER TABLE `itemtype`
  ADD PRIMARY KEY (`ItemtypeId`),
  ADD UNIQUE KEY `ItemType` (`ItemType`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`orderid`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `orderdetail`
--
ALTER TABLE `orderdetail`
  ADD PRIMARY KEY (`orderid`,`itemid`),
  ADD KEY `itemid` (`itemid`),
  ADD KEY `PrebuildID` (`PrebuildID`);

--
-- Indexes for table `prebuild`
--
ALTER TABLE `prebuild`
  ADD PRIMARY KEY (`PrebuildID`);

--
-- Indexes for table `prebuilddetail`
--
ALTER TABLE `prebuilddetail`
  ADD PRIMARY KEY (`PrebuildID`,`ItemId`),
  ADD KEY `ItemId` (`ItemId`);

--
-- Indexes for table `resupplyed`
--
ALTER TABLE `resupplyed`
  ADD PRIMARY KEY (`ResupplyID`),
  ADD KEY `SupplierID` (`SupplierID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `resupplyetail`
--
ALTER TABLE `resupplyetail`
  ADD PRIMARY KEY (`ResupplyID`,`ItemId`),
  ADD KEY `ItemId` (`ItemId`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`SupplierID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`);

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `item_ibfk_1` FOREIGN KEY (`ItemtypeId`) REFERENCES `itemtype` (`ItemtypeId`);

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`);

--
-- Constraints for table `orderdetail`
--
ALTER TABLE `orderdetail`
  ADD CONSTRAINT `orderdetail_ibfk_1` FOREIGN KEY (`orderid`) REFERENCES `order` (`orderid`),
  ADD CONSTRAINT `orderdetail_ibfk_2` FOREIGN KEY (`itemid`) REFERENCES `item` (`ItemId`),
  ADD CONSTRAINT `orderdetail_ibfk_3` FOREIGN KEY (`PrebuildID`) REFERENCES `prebuild` (`PrebuildID`);

--
-- Constraints for table `prebuilddetail`
--
ALTER TABLE `prebuilddetail`
  ADD CONSTRAINT `prebuilddetail_ibfk_1` FOREIGN KEY (`PrebuildID`) REFERENCES `prebuild` (`PrebuildID`),
  ADD CONSTRAINT `prebuilddetail_ibfk_2` FOREIGN KEY (`ItemId`) REFERENCES `item` (`ItemId`);

--
-- Constraints for table `resupplyed`
--
ALTER TABLE `resupplyed`
  ADD CONSTRAINT `resupplyed_ibfk_1` FOREIGN KEY (`SupplierID`) REFERENCES `supplier` (`SupplierID`),
  ADD CONSTRAINT `resupplyed_ibfk_2` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);

--
-- Constraints for table `resupplyetail`
--
ALTER TABLE `resupplyetail`
  ADD CONSTRAINT `resupplyetail_ibfk_1` FOREIGN KEY (`ItemId`) REFERENCES `item` (`ItemId`),
  ADD CONSTRAINT `resupplyetail_ibfk_2` FOREIGN KEY (`ResupplyID`) REFERENCES `resupplyed` (`ResupplyID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
