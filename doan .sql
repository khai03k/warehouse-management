-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 03, 2025 at 02:43 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `doan`
--

-- --------------------------------------------------------

--
-- Table structure for table `dondat`
--

CREATE TABLE `dondat` (
  `SoDonDat` varchar(20) NOT NULL,
  `NgayDat` date NOT NULL,
  `MaKH` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dondat`
--

INSERT INTO `dondat` (`SoDonDat`, `NgayDat`, `MaKH`) VALUES
('DD001', '2024-01-04', 'KH023'),
('DD002', '2024-01-07', 'KH087'),
('DD003', '2024-01-10', 'KH045'),
('DD004', '2024-01-12', 'KH066'),
('DD005', '2024-01-15', 'KH034'),
('DD006', '2024-01-17', 'KH012'),
('DD007', '2024-01-20', 'KH078'),
('DD008', '2024-01-22', 'KH041'),
('DD009', '2024-01-25', 'KH056'),
('DD010', '2024-01-27', 'KH010'),
('DD011', '2024-02-01', 'KH071'),
('DD012', '2024-02-04', 'KH033'),
('DD013', '2024-02-06', 'KH019'),
('DD014', '2024-02-09', 'KH065'),
('DD015', '2024-02-11', 'KH001'),
('DD016', '2024-02-14', 'KH052'),
('DD017', '2024-02-17', 'KH098'),
('DD018', '2024-02-20', 'KH044'),
('DD019', '2024-02-22', 'KH073'),
('DD020', '2024-02-25', 'KH029'),
('DD021', '2024-02-28', 'KH008'),
('DD022', '2024-03-02', 'KH091'),
('DD023', '2024-03-05', 'KH055'),
('DD024', '2024-03-07', 'KH014'),
('DD025', '2024-03-10', 'KH076'),
('DD026', '2024-03-12', 'KH049'),
('DD027', '2024-03-15', 'KH021'),
('DD028', '2024-03-18', 'KH082'),
('DD029', '2024-03-21', 'KH039'),
('DD030', '2024-03-24', 'KH070'),
('DD031', '2024-03-27', 'KH026'),
('DD032', '2024-03-30', 'KH059'),
('DD033', '2024-04-02', 'KH004'),
('DD034', '2024-04-05', 'KH047'),
('DD035', '2024-04-08', 'KH079'),
('DD036', '2024-04-11', 'KH031'),
('DD037', '2024-04-14', 'KH092'),
('DD038', '2024-04-17', 'KH063'),
('DD039', '2024-04-20', 'KH006'),
('DD040', '2024-04-23', 'KH084'),
('DD041', '2024-04-26', 'KH015'),
('DD042', '2024-04-29', 'KH043'),
('DD043', '2024-05-02', 'KH097'),
('DD044', '2024-05-05', 'KH032'),
('DD045', '2024-05-08', 'KH074'),
('DD046', '2024-05-11', 'KH020'),
('DD047', '2024-05-14', 'KH090'),
('DD048', '2024-05-17', 'KH009'),
('DD049', '2024-05-20', 'KH048'),
('DD050', '2024-05-23', 'KH067'),
('DD051', '2024-05-26', 'KH028'),
('DD052', '2024-05-29', 'KH036'),
('DD053', '2024-06-01', 'KH017'),
('DD054', '2024-06-04', 'KH053'),
('DD055', '2024-06-07', 'KH085'),
('DD056', '2024-06-10', 'KH002'),
('DD057', '2024-06-13', 'KH040'),
('DD058', '2024-06-16', 'KH068'),
('DD059', '2024-06-19', 'KH011'),
('DD060', '2024-06-22', 'KH080'),
('DD061', '2024-06-25', 'KH018'),
('DD062', '2024-06-28', 'KH054'),
('DD063', '2024-07-01', 'KH086'),
('DD064', '2024-07-04', 'KH022'),
('DD065', '2024-07-07', 'KH061'),
('DD066', '2024-07-10', 'KH007'),
('DD067', '2024-07-13', 'KH046'),
('DD068', '2024-07-16', 'KH099'),
('DD069', '2024-07-19', 'KH013'),
('DD070', '2024-07-22', 'KH062'),
('DD071', '2024-07-25', 'KH005'),
('DD072', '2024-07-28', 'KH030'),
('DD073', '2024-07-31', 'KH083'),
('DD074', '2024-08-03', 'KH016'),
('DD075', '2024-08-06', 'KH042'),
('DD076', '2024-08-09', 'KH088'),
('DD077', '2024-08-12', 'KH024'),
('DD078', '2024-08-15', 'KH057'),
('DD079', '2024-08-18', 'KH075'),
('DD080', '2024-08-21', 'KH003'),
('DD081', '2024-08-24', 'KH050'),
('DD082', '2024-08-27', 'KH072'),
('DD083', '2024-08-30', 'KH035'),
('DD084', '2024-09-02', 'KH095'),
('DD085', '2024-09-05', 'KH037'),
('DD086', '2024-09-08', 'KH081'),
('DD087', '2024-09-11', 'KH060'),
('DD088', '2024-09-14', 'KH027'),
('DD089', '2024-09-17', 'KH093'),
('DD090', '2024-09-20', 'KH038'),
('DD091', '2024-09-23', 'KH089'),
('DD092', '2024-09-26', 'KH025'),
('DD093', '2024-09-29', 'KH064'),
('DD094', '2024-10-02', 'KH094'),
('DD095', '2024-10-05', 'KH077'),
('DD096', '2024-10-08', 'KH058'),
('DD097', '2024-10-11', 'KH100'),
('DD098', '2024-10-14', 'KH051'),
('DD099', '2024-10-17', 'KH069'),
('DD100', '2024-10-20', 'KH096');

-- --------------------------------------------------------

--
-- Table structure for table `dongdat`
--

CREATE TABLE `dongdat` (
  `SoDonDat` varchar(20) NOT NULL,
  `MaHang` varchar(20) NOT NULL,
  `SLDat` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dongdat`
--

INSERT INTO `dongdat` (`SoDonDat`, `MaHang`, `SLDat`) VALUES
('DD001', 'H011', 70),
('DD002', 'H022', 95),
('DD003', 'H030', 180),
('DD004', 'H015', 110),
('DD005', 'H047', 140),
('DD006', 'H003', 200),
('DD007', 'H036', 125),
('DD008', 'H050', 75),
('DD009', 'H005', 160),
('DD010', 'H019', 95),
('DD011', 'H040', 120),
('DD012', 'H012', 180),
('DD013', 'H034', 105),
('DD014', 'H009', 145),
('DD015', 'H021', 210),
('DD016', 'H018', 80),
('DD017', 'H042', 130),
('DD018', 'H025', 160),
('DD019', 'H007', 195),
('DD020', 'H014', 100),
('DD021', 'H031', 140),
('DD022', 'H002', 170),
('DD023', 'H023', 65),
('DD024', 'H046', 150),
('DD025', 'H010', 115),
('DD026', 'H027', 190),
('DD027', 'H016', 85),
('DD028', 'H050', 160),
('DD029', 'H006', 135),
('DD030', 'H019', 200),
('DD031', 'H041', 175),
('DD032', 'H013', 95),
('DD033', 'H033', 150),
('DD034', 'H022', 120),
('DD035', 'H037', 165),
('DD036', 'H004', 140),
('DD037', 'H029', 180),
('DD038', 'H012', 90),
('DD039', 'H048', 155),
('DD040', 'H017', 130),
('DD041', 'H035', 145),
('DD042', 'H008', 175),
('DD043', 'H024', 100),
('DD044', 'H047', 115),
('DD045', 'H021', 160),
('DD046', 'H011', 85),
('DD047', 'H045', 195),
('DD048', 'H030', 125),
('DD049', 'H028', 150),
('DD050', 'H007', 140),
('DD051', 'H050', 200),
('DD052', 'H002', 100),
('DD053', 'H044', 170),
('DD054', 'H019', 135),
('DD055', 'H016', 190),
('DD056', 'H005', 110),
('DD057', 'H036', 175),
('DD058', 'H020', 125),
('DD059', 'H041', 95),
('DD060', 'H009', 185),
('DD061', 'H025', 130),
('DD062', 'H033', 145),
('DD063', 'H015', 120),
('DD064', 'H047', 200),
('DD065', 'H013', 80),
('DD066', 'H006', 165),
('DD067', 'H023', 140),
('DD068', 'H038', 90),
('DD069', 'H021', 155),
('DD070', 'H050', 180),
('DD071', 'H012', 115),
('DD072', 'H019', 135),
('DD073', 'H046', 200),
('DD074', 'H004', 160),
('DD075', 'H010', 105),
('DD076', 'H035', 145),
('DD077', 'H018', 170),
('DD078', 'H027', 195),
('DD079', 'H009', 125),
('DD080', 'H030', 150),
('DD081', 'H002', 200),
('DD082', 'H042', 85),
('DD083', 'H025', 135),
('DD084', 'H050', 190),
('DD085', 'H011', 140),
('DD086', 'H033', 100),
('DD087', 'H016', 160),
('DD088', 'H022', 120),
('DD089', 'H045', 175),
('DD090', 'H013', 150),
('DD091', 'H037', 95),
('DD092', 'H028', 200),
('DD093', 'H005', 115),
('DD094', 'H048', 170),
('DD095', 'H021', 140),
('DD096', 'H019', 185),
('DD097', 'H036', 125),
('DD098', 'H014', 160),
('DD099', 'H009', 110),
('DD100', 'H040', 145);

-- --------------------------------------------------------

--
-- Table structure for table `donggiao`
--

CREATE TABLE `donggiao` (
  `SoPG` varchar(20) NOT NULL,
  `MaHang` varchar(20) NOT NULL,
  `SLGiao` int DEFAULT NULL,
  `GiaGiao` decimal(18,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `donggiao`
--

INSERT INTO `donggiao` (`SoPG`, `MaHang`, `SLGiao`, `GiaGiao`) VALUES
('PG001', 'H004', 80, 22000.00),
('PG002', 'H015', 120, 25000.00),
('PG003', 'H029', 140, 27000.00),
('PG004', 'H041', 95, 23000.00),
('PG005', 'H013', 160, 21000.00),
('PG006', 'H022', 110, 24000.00),
('PG007', 'H050', 130, 26000.00),
('PG008', 'H006', 175, 20000.00),
('PG009', 'H038', 125, 21500.00),
('PG010', 'H019', 150, 25000.00),
('PG011', 'H027', 145, 28000.00),
('PG012', 'H007', 100, 23000.00),
('PG013', 'H034', 135, 24500.00),
('PG014', 'H012', 170, 20000.00),
('PG015', 'H040', 90, 22500.00),
('PG016', 'H020', 185, 21000.00),
('PG017', 'H018', 200, 26000.00),
('PG018', 'H009', 120, 24000.00),
('PG019', 'H030', 105, 21500.00),
('PG020', 'H021', 165, 23500.00),
('PG021', 'H011', 95, 25000.00),
('PG022', 'H045', 180, 27000.00),
('PG023', 'H036', 135, 20000.00),
('PG024', 'H002', 155, 22000.00),
('PG025', 'H048', 140, 24500.00),
('PG026', 'H010', 170, 23000.00),
('PG027', 'H023', 125, 26000.00),
('PG028', 'H005', 190, 21000.00),
('PG029', 'H033', 115, 24000.00),
('PG030', 'H014', 160, 22500.00),
('PG031', 'H046', 150, 28000.00),
('PG032', 'H039', 120, 23500.00),
('PG033', 'H008', 180, 25000.00),
('PG034', 'H017', 90, 22000.00),
('PG035', 'H037', 175, 20000.00),
('PG036', 'H025', 130, 24500.00),
('PG037', 'H042', 160, 23000.00),
('PG038', 'H006', 110, 26000.00),
('PG039', 'H029', 200, 27000.00),
('PG040', 'H013', 145, 24000.00),
('PG041', 'H032', 95, 22000.00),
('PG042', 'H018', 185, 21000.00),
('PG043', 'H043', 155, 26000.00),
('PG044', 'H012', 140, 23000.00),
('PG045', 'H027', 125, 25000.00),
('PG046', 'H020', 190, 24500.00),
('PG047', 'H009', 135, 22000.00),
('PG048', 'H050', 160, 27000.00),
('PG049', 'H004', 100, 23500.00),
('PG050', 'H041', 175, 28000.00),
('PG051', 'H024', 150, 24000.00),
('PG052', 'H033', 130, 21000.00),
('PG053', 'H010', 185, 25000.00),
('PG054', 'H022', 120, 22000.00),
('PG055', 'H039', 200, 26000.00),
('PG056', 'H015', 140, 23000.00),
('PG057', 'H030', 125, 27500.00),
('PG058', 'H044', 95, 24500.00),
('PG059', 'H021', 180, 28000.00),
('PG060', 'H007', 110, 22500.00),
('PG061', 'H036', 145, 21000.00),
('PG062', 'H048', 160, 24000.00),
('PG063', 'H016', 135, 25000.00),
('PG064', 'H005', 175, 22000.00),
('PG065', 'H019', 150, 27000.00),
('PG066', 'H045', 100, 23000.00),
('PG067', 'H014', 185, 26000.00),
('PG068', 'H034', 125, 23500.00),
('PG069', 'H008', 140, 24500.00),
('PG070', 'H017', 120, 22000.00),
('PG071', 'H031', 190, 27500.00),
('PG072', 'H023', 130, 21000.00),
('PG073', 'H009', 160, 25000.00),
('PG074', 'H040', 150, 28000.00),
('PG075', 'H027', 115, 23500.00),
('PG076', 'H011', 170, 26000.00),
('PG077', 'H020', 95, 22000.00),
('PG078', 'H042', 185, 24500.00),
('PG079', 'H037', 140, 27000.00),
('PG080', 'H012', 200, 23000.00),
('PG081', 'H039', 160, 25000.00),
('PG082', 'H050', 130, 28000.00),
('PG083', 'H006', 150, 22000.00),
('PG084', 'H019', 175, 24500.00),
('PG085', 'H022', 120, 26000.00),
('PG086', 'H030', 135, 23000.00),
('PG087', 'H013', 95, 21500.00),
('PG088', 'H025', 190, 27500.00),
('PG089', 'H044', 145, 24000.00),
('PG090', 'H033', 110, 22500.00),
('PG091', 'H018', 160, 26500.00),
('PG092', 'H009', 125, 23500.00),
('PG093', 'H031', 200, 28000.00),
('PG094', 'H021', 170, 22000.00),
('PG095', 'H014', 140, 25000.00),
('PG096', 'H004', 185, 27000.00),
('PG097', 'H047', 120, 23000.00),
('PG098', 'H035', 160, 26000.00),
('PG099', 'H028', 150, 24000.00),
('PG100', 'H025', 130, 24500.00);

-- --------------------------------------------------------

--
-- Table structure for table `dongmua`
--

CREATE TABLE `dongmua` (
  `SoDonMua` varchar(20) NOT NULL,
  `MaHang` varchar(20) NOT NULL,
  `SLMua` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dongmua`
--

INSERT INTO `dongmua` (`SoDonMua`, `MaHang`, `SLMua`) VALUES
('DM001', 'H005', 120),
('DM002', 'H012', 50),
('DM003', 'H020', 200),
('DM004', 'H033', 75),
('DM005', 'H008', 140),
('DM006', 'H041', 90),
('DM007', 'H019', 180),
('DM008', 'H027', 60),
('DM009', 'H044', 150),
('DM010', 'H016', 110),
('DM011', 'H021', 80),
('DM012', 'H050', 130),
('DM013', 'H007', 95),
('DM014', 'H018', 220),
('DM015', 'H035', 65),
('DM016', 'H009', 155),
('DM017', 'H043', 120),
('DM018', 'H013', 100),
('DM019', 'H028', 170),
('DM020', 'H006', 200),
('DM021', 'H031', 85),
('DM022', 'H024', 190),
('DM023', 'H011', 75),
('DM024', 'H038', 125),
('DM025', 'H004', 140),
('DM026', 'H017', 100),
('DM027', 'H022', 165),
('DM028', 'H045', 70),
('DM029', 'H002', 150),
('DM030', 'H036', 95),
('DM031', 'H010', 200),
('DM032', 'H050', 135),
('DM033', 'H005', 160),
('DM034', 'H020', 80),
('DM035', 'H047', 175),
('DM036', 'H012', 95),
('DM037', 'H034', 145),
('DM038', 'H009', 130),
('DM039', 'H042', 105),
('DM040', 'H027', 190),
('DM041', 'H025', 165),
('DM042', 'H018', 120),
('DM043', 'H040', 85),
('DM044', 'H015', 140),
('DM045', 'H032', 150),
('DM046', 'H021', 110),
('DM047', 'H007', 175),
('DM048', 'H023', 200),
('DM049', 'H013', 95),
('DM050', 'H039', 125),
('DM051', 'H046', 150),
('DM052', 'H016', 80),
('DM053', 'H030', 170),
('DM054', 'H011', 100),
('DM055', 'H037', 135),
('DM056', 'H003', 190),
('DM057', 'H026', 95),
('DM058', 'H035', 140),
('DM059', 'H019', 115),
('DM060', 'H045', 165),
('DM061', 'H048', 200),
('DM062', 'H006', 85),
('DM063', 'H050', 150),
('DM064', 'H033', 125),
('DM065', 'H012', 195),
('DM066', 'H008', 135),
('DM067', 'H029', 175),
('DM068', 'H004', 105),
('DM069', 'H041', 160),
('DM070', 'H017', 140),
('DM071', 'H036', 120),
('DM072', 'H014', 200),
('DM073', 'H021', 90),
('DM074', 'H044', 155),
('DM075', 'H009', 185),
('DM076', 'H025', 130),
('DM077', 'H039', 70),
('DM078', 'H050', 165),
('DM079', 'H007', 145),
('DM080', 'H030', 120),
('DM081', 'H015', 95),
('DM082', 'H019', 175),
('DM083', 'H042', 135),
('DM084', 'H002', 180),
('DM085', 'H048', 115),
('DM086', 'H005', 200),
('DM087', 'H023', 90),
('DM088', 'H016', 150),
('DM089', 'H028', 170),
('DM090', 'H034', 130),
('DM091', 'H010', 85),
('DM092', 'H045', 195),
('DM093', 'H006', 140),
('DM094', 'H037', 155),
('DM095', 'H022', 125),
('DM096', 'H047', 165),
('DM097', 'H013', 100),
('DM098', 'H031', 185),
('DM099', 'H009', 115),
('DM100', 'H023', 145);

-- --------------------------------------------------------

--
-- Table structure for table `dongnhap`
--

CREATE TABLE `dongnhap` (
  `SoPN` varchar(20) NOT NULL,
  `MaHang` varchar(20) NOT NULL,
  `SLNhap` int DEFAULT NULL,
  `GiaNhap` decimal(18,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dongnhap`
--

INSERT INTO `dongnhap` (`SoPN`, `MaHang`, `SLNhap`, `GiaNhap`) VALUES
('PN001', 'H008', 100, 15000.00),
('PN002', 'H017', 200, 18500.00),
('PN003', 'H029', 75, 21000.00),
('PN004', 'H041', 130, 25000.00),
('PN005', 'H022', 180, 19500.00),
('PN006', 'H010', 90, 17000.00),
('PN007', 'H033', 160, 22000.00),
('PN008', 'H014', 140, 20000.00),
('PN009', 'H006', 190, 18500.00),
('PN010', 'H050', 120, 23000.00),
('PN011', 'H018', 105, 25000.00),
('PN012', 'H045', 80, 24000.00),
('PN013', 'H027', 135, 17500.00),
('PN014', 'H012', 110, 18500.00),
('PN015', 'H037', 155, 26000.00),
('PN016', 'H044', 170, 20000.00),
('PN017', 'H024', 90, 19500.00),
('PN018', 'H031', 145, 21000.00),
('PN019', 'H019', 200, 18000.00),
('PN020', 'H005', 100, 16000.00),
('PN021', 'H030', 185, 19500.00),
('PN022', 'H011', 95, 20500.00),
('PN023', 'H036', 140, 22000.00),
('PN024', 'H002', 175, 17000.00),
('PN025', 'H048', 120, 25000.00),
('PN026', 'H009', 150, 18500.00),
('PN027', 'H021', 100, 20000.00),
('PN028', 'H035', 160, 21000.00),
('PN029', 'H043', 125, 19500.00),
('PN030', 'H016', 200, 17500.00),
('PN031', 'H007', 135, 22000.00),
('PN032', 'H026', 155, 20500.00),
('PN033', 'H040', 95, 25000.00),
('PN034', 'H013', 120, 18000.00),
('PN035', 'H050', 145, 20000.00),
('PN036', 'H004', 130, 24000.00),
('PN037', 'H018', 170, 19000.00),
('PN038', 'H023', 115, 18500.00),
('PN039', 'H046', 150, 26000.00),
('PN040', 'H032', 125, 21000.00),
('PN041', 'H006', 200, 19500.00),
('PN042', 'H017', 80, 17500.00),
('PN043', 'H037', 145, 22000.00),
('PN044', 'H028', 190, 20500.00),
('PN045', 'H019', 135, 18500.00),
('PN046', 'H045', 160, 25000.00),
('PN047', 'H012', 120, 23000.00),
('PN048', 'H029', 175, 20000.00),
('PN049', 'H008', 140, 19500.00),
('PN050', 'H041', 110, 21000.00),
('PN051', 'H024', 150, 18500.00),
('PN052', 'H033', 95, 22500.00),
('PN053', 'H010', 200, 17500.00),
('PN054', 'H050', 125, 24000.00),
('PN055', 'H013', 165, 19000.00),
('PN056', 'H022', 130, 20000.00),
('PN057', 'H039', 120, 20500.00),
('PN058', 'H018', 180, 21500.00),
('PN059', 'H027', 95, 26000.00),
('PN060', 'H034', 145, 18500.00),
('PN061', 'H020', 175, 22000.00),
('PN062', 'H047', 90, 19500.00),
('PN063', 'H005', 160, 21000.00),
('PN064', 'H016', 115, 18500.00),
('PN065', 'H038', 140, 25000.00),
('PN066', 'H009', 130, 23000.00),
('PN067', 'H023', 155, 20000.00),
('PN068', 'H036', 120, 19000.00),
('PN069', 'H011', 170, 21000.00),
('PN070', 'H042', 95, 20500.00),
('PN071', 'H015', 180, 24000.00),
('PN072', 'H026', 125, 19500.00),
('PN073', 'H007', 135, 22000.00),
('PN074', 'H021', 160, 18500.00),
('PN075', 'H035', 200, 21500.00),
('PN076', 'H043', 110, 17500.00),
('PN077', 'H014', 145, 20500.00),
('PN078', 'H030', 190, 25000.00),
('PN079', 'H019', 135, 18500.00),
('PN080', 'H044', 155, 20000.00),
('PN081', 'H012', 100, 19000.00),
('PN082', 'H029', 175, 22500.00),
('PN083', 'H008', 120, 18500.00),
('PN084', 'H041', 150, 21000.00),
('PN085', 'H024', 165, 24000.00),
('PN086', 'H033', 90, 20500.00),
('PN087', 'H010', 200, 19500.00),
('PN088', 'H050', 135, 22000.00),
('PN089', 'H013', 145, 25000.00),
('PN090', 'H022', 115, 18000.00),
('PN091', 'H039', 125, 20000.00),
('PN092', 'H018', 170, 21500.00),
('PN093', 'H027', 140, 18500.00),
('PN094', 'H034', 160, 23000.00),
('PN095', 'H020', 180, 21000.00),
('PN096', 'H047', 130, 20000.00),
('PN097', 'H005', 150, 24000.00),
('PN098', 'H016', 90, 19000.00),
('PN099', 'H038', 175, 20500.00),
('PN100', 'H023', 125, 20500.00);

-- --------------------------------------------------------

--
-- Table structure for table `donmua`
--

CREATE TABLE `donmua` (
  `SoDonMua` varchar(20) NOT NULL,
  `NgayMua` date NOT NULL,
  `MaNCC` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `donmua`
--

INSERT INTO `donmua` (`SoDonMua`, `NgayMua`, `MaNCC`) VALUES
('DM001', '2024-01-05', 'NCC023'),
('DM002', '2024-01-07', 'NCC087'),
('DM003', '2024-01-12', 'NCC045'),
('DM004', '2024-01-15', 'NCC066'),
('DM005', '2024-01-18', 'NCC034'),
('DM006', '2024-01-22', 'NCC012'),
('DM007', '2024-01-25', 'NCC078'),
('DM008', '2024-01-27', 'NCC041'),
('DM009', '2024-02-02', 'NCC056'),
('DM010', '2024-02-04', 'NCC010'),
('DM011', '2024-02-06', 'NCC071'),
('DM012', '2024-02-09', 'NCC033'),
('DM013', '2024-02-11', 'NCC019'),
('DM014', '2024-02-14', 'NCC065'),
('DM015', '2024-02-17', 'NCC001'),
('DM016', '2024-02-21', 'NCC052'),
('DM017', '2024-02-25', 'NCC098'),
('DM018', '2024-02-28', 'NCC044'),
('DM019', '2024-03-02', 'NCC073'),
('DM020', '2024-03-05', 'NCC029'),
('DM021', '2024-03-08', 'NCC008'),
('DM022', '2024-03-10', 'NCC091'),
('DM023', '2024-03-12', 'NCC055'),
('DM024', '2024-03-15', 'NCC014'),
('DM025', '2024-03-17', 'NCC076'),
('DM026', '2024-03-20', 'NCC049'),
('DM027', '2024-03-22', 'NCC021'),
('DM028', '2024-03-25', 'NCC082'),
('DM029', '2024-03-28', 'NCC039'),
('DM030', '2024-04-01', 'NCC070'),
('DM031', '2024-04-03', 'NCC026'),
('DM032', '2024-04-05', 'NCC059'),
('DM033', '2024-04-08', 'NCC004'),
('DM034', '2024-04-11', 'NCC047'),
('DM035', '2024-04-14', 'NCC079'),
('DM036', '2024-04-17', 'NCC031'),
('DM037', '2024-04-20', 'NCC092'),
('DM038', '2024-04-22', 'NCC063'),
('DM039', '2024-04-25', 'NCC006'),
('DM040', '2024-04-28', 'NCC084'),
('DM041', '2024-05-01', 'NCC015'),
('DM042', '2024-05-04', 'NCC043'),
('DM043', '2024-05-07', 'NCC097'),
('DM044', '2024-05-10', 'NCC032'),
('DM045', '2024-05-12', 'NCC074'),
('DM046', '2024-05-15', 'NCC020'),
('DM047', '2024-05-18', 'NCC090'),
('DM048', '2024-05-21', 'NCC009'),
('DM049', '2024-05-24', 'NCC048'),
('DM050', '2024-05-27', 'NCC067'),
('DM051', '2024-06-01', 'NCC028'),
('DM052', '2024-06-03', 'NCC036'),
('DM053', '2024-06-06', 'NCC017'),
('DM054', '2024-06-09', 'NCC053'),
('DM055', '2024-06-12', 'NCC085'),
('DM056', '2024-06-15', 'NCC002'),
('DM057', '2024-06-18', 'NCC040'),
('DM058', '2024-06-21', 'NCC068'),
('DM059', '2024-06-24', 'NCC011'),
('DM060', '2024-06-27', 'NCC080'),
('DM061', '2024-07-01', 'NCC018'),
('DM062', '2024-07-03', 'NCC054'),
('DM063', '2024-07-06', 'NCC086'),
('DM064', '2024-07-09', 'NCC022'),
('DM065', '2024-07-12', 'NCC061'),
('DM066', '2024-07-15', 'NCC007'),
('DM067', '2024-07-18', 'NCC046'),
('DM068', '2024-07-21', 'NCC099'),
('DM069', '2024-07-24', 'NCC013'),
('DM070', '2024-07-27', 'NCC062'),
('DM071', '2024-08-01', 'NCC005'),
('DM072', '2024-08-04', 'NCC030'),
('DM073', '2024-08-07', 'NCC083'),
('DM074', '2024-08-10', 'NCC016'),
('DM075', '2024-08-13', 'NCC042'),
('DM076', '2024-08-16', 'NCC088'),
('DM077', '2024-08-19', 'NCC024'),
('DM078', '2024-08-22', 'NCC057'),
('DM079', '2024-08-25', 'NCC075'),
('DM080', '2024-08-28', 'NCC003'),
('DM081', '2024-09-01', 'NCC050'),
('DM082', '2024-09-04', 'NCC072'),
('DM083', '2024-09-07', 'NCC035'),
('DM084', '2024-09-10', 'NCC095'),
('DM085', '2024-09-13', 'NCC037'),
('DM086', '2024-09-16', 'NCC081'),
('DM087', '2024-09-19', 'NCC060'),
('DM088', '2024-09-22', 'NCC027'),
('DM089', '2024-09-25', 'NCC093'),
('DM090', '2024-09-28', 'NCC038'),
('DM091', '2024-10-01', 'NCC089'),
('DM092', '2024-10-04', 'NCC025'),
('DM093', '2024-10-07', 'NCC064'),
('DM094', '2024-10-10', 'NCC094'),
('DM095', '2024-10-13', 'NCC077'),
('DM096', '2024-10-16', 'NCC058'),
('DM097', '2024-10-19', 'NCC100'),
('DM098', '2024-10-22', 'NCC051'),
('DM099', '2024-10-25', 'NCC069'),
('DM100', '2024-10-28', 'NCC096');

-- --------------------------------------------------------

--
-- Table structure for table `hang`
--

CREATE TABLE `hang` (
  `MaHang` varchar(20) NOT NULL,
  `TenH` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `MoTa` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `DVT` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hang`
--

INSERT INTO `hang` (`MaHang`, `TenH`, `MoTa`, `DVT`) VALUES
('H001', 'Gạo ST25', 'Gạo thơm đặc sản Sóc Trăng', 'Kg'),
('H002', 'Đường tinh luyện', 'Đường trắng hạt nhỏ', 'Kg'),
('H003', 'Muối i-ốt', 'Muối ăn tinh khiết bổ sung i-ốt', 'Kg'),
('H004', 'Nước mắm Nam Ngư', 'Nước mắm chai 500ml', 'Chai'),
('H005', 'Dầu ăn Tường An', 'Dầu thực vật 1 lít', 'Chai'),
('H006', 'Nước ngọt Coca-Cola', 'Lon 330ml', 'Thùng'),
('H007', 'Nước suối Lavie', 'Chai 500ml', 'Thùng'),
('H008', 'Bia Heineken', 'Lon 330ml', 'Thùng'),
('H009', 'Sữa Vinamilk 100%', 'Hộp 1 lít', 'Thùng'),
('H010', 'Bánh quy Cosy', 'Gói 200g', 'Thùng'),
('H011', 'Mì Hảo Hảo', 'Gói mì ăn liền 75g', 'Thùng'),
('H012', 'Cà phê Trung Nguyên', 'Gói bột 500g', 'Gói'),
('H013', 'Trà xanh C2', 'Chai 455ml', 'Thùng'),
('H014', 'Sữa chua TH True Milk', 'Lốc 4 hộp 100g', 'Lốc'),
('H015', 'Phô mai Con Bò Cười', 'Hộp 8 miếng', 'Hộp'),
('H016', 'Thịt heo ba rọi', 'Thịt heo tươi', 'Kg'),
('H017', 'Thịt gà ta', 'Gà làm sẵn', 'Kg'),
('H018', 'Thịt bò Úc', 'Thịt bò đông lạnh', 'Kg'),
('H019', 'Cá basa fillet', 'Cá đông lạnh', 'Kg'),
('H020', 'Tôm sú', 'Tôm đông lạnh', 'Kg'),
('H021', 'Trứng gà công nghiệp', 'Hộp 10 trứng', 'Hộp'),
('H022', 'Trứng vịt muối', 'Trứng đã muối chín', 'Quả'),
('H023', 'Xúc xích Đức Việt', 'Gói 500g', 'Gói'),
('H024', 'Giò lụa', 'Chả lụa gói 500g', 'Kg'),
('H025', 'Nước tương Maggi', 'Chai 500ml', 'Chai'),
('H026', 'Tương ớt Chinsu', 'Chai 250g', 'Chai'),
('H027', 'Bột ngọt Ajinomoto', 'Gói 400g', 'Kg'),
('H028', 'Bột mì Meizan', 'Gói 1kg', 'Kg'),
('H029', 'Bột gạo', 'Gói 1kg', 'Kg'),
('H030', 'Bột nếp', 'Gói 1kg', 'Kg'),
('H031', 'Bánh tráng cuốn', 'Bánh tráng khô', 'Kg'),
('H032', 'Bánh phở tươi', 'Bánh phở gói 500g', 'Kg'),
('H033', 'Mì spaghetti Barilla', 'Gói 500g', 'Kg'),
('H034', 'Dầu oliu Extra Virgin', 'Chai 500ml', 'Chai'),
('H035', 'Nước ép cam Twister', 'Chai 1 lít', 'Chai'),
('H036', 'Nước ép táo Tropicana', 'Chai 1 lít', 'Chai'),
('H037', 'Rượu vang Đà Lạt', 'Chai 750ml', 'Chai'),
('H038', 'Bia Sài Gòn Lager', 'Lon 330ml', 'Thùng'),
('H039', 'Kem Wall’s Vanilla', 'Hộp 450ml', 'Hộp'),
('H040', 'Socola Kitkat', 'Thanh 35g', 'Thùng'),
('H041', 'Snack Oishi', 'Gói 50g', 'Thùng'),
('H042', 'Khoai tây Lay’s', 'Gói 80g', 'Thùng'),
('H043', 'Nước tăng lực Redbull', 'Lon 250ml', 'Thùng'),
('H044', 'Mì ly Modern', 'Ly mì 70g', 'Thùng'),
('H045', 'Sữa Milo', 'Hộp 180ml', 'Thùng'),
('H046', 'Bánh Pía Sóc Trăng', 'Bánh hộp 500g', 'Hộp'),
('H047', 'Kẹo dừa Bến Tre', 'Gói 200g', 'Gói'),
('H048', 'Kẹo cao su Doublemint', 'Gói 10 viên', 'Gói'),
('H049', 'Bánh trung thu Kinh Đô', 'Hộp 4 bánh', 'Hộp'),
('H050', 'Giấy vệ sinh Bless You', 'Lốc 10 cuộn', 'Lốc'),
('H051', 'Khăn giấy rút Pulppy', 'Hộp 180 tờ', 'Hộp'),
('H052', 'Nước rửa chén Sunlight', 'Chai 750ml', 'Chai'),
('H053', 'Bột giặt Omo', 'Túi 3kg', 'Kg'),
('H054', 'Nước xả vải Comfort', 'Chai 2 lít', 'Chai'),
('H055', 'Nước lau sàn Gift', 'Chai 1 lít', 'Chai'),
('H056', 'Nước tẩy Vim', 'Chai 900ml', 'Chai'),
('H057', 'Xà bông Lifebuoy', 'Bánh 90g', 'Thùng'),
('H058', 'Sữa tắm Dove', 'Chai 1 lít', 'Chai'),
('H059', 'Dầu gội Clear', 'Chai 650ml', 'Chai'),
('H060', 'Kem đánh răng Colgate', 'Tuýp 200g', 'Tuýp'),
('H061', 'Bàn chải P/S', 'Cái bàn chải đánh răng', 'Cái'),
('H062', 'Dao bếp inox', 'Dao thái Inox', 'Cái'),
('H063', 'Chảo chống dính Sunhouse', 'Chảo nhôm phủ chống dính', 'Cái'),
('H064', 'Nồi cơm điện Sharp', 'Nồi cơm điện 1.8 lít', 'Cái'),
('H065', 'Ấm đun siêu tốc Philips', 'Ấm nước 1.5 lít', 'Cái'),
('H066', 'Quạt máy Asia', 'Quạt điện để bàn', 'Cái'),
('H067', 'Máy lạnh Daikin', 'Điều hòa 1.5HP', 'Bộ'),
('H068', 'Máy giặt LG', 'Máy giặt cửa trên 8kg', 'Bộ'),
('H069', 'Tủ lạnh Toshiba', 'Tủ lạnh 2 cánh 250L', 'Bộ'),
('H070', 'Ti vi Samsung', 'Smart TV 43 inch', 'Bộ'),
('H071', 'Laptop Dell Inspiron', 'Laptop Core i5', 'Bộ'),
('H072', 'Điện thoại iPhone 14', 'Điện thoại 128GB', 'Cái'),
('H073', 'Điện thoại Samsung A54', 'Điện thoại 128GB', 'Cái'),
('H074', 'Tai nghe Sony WH-1000XM4', 'Tai nghe Bluetooth chống ồn', 'Cái'),
('H075', 'Chuột Logitech M331', 'Chuột không dây', 'Cái'),
('H076', 'Bàn phím cơ Keychron K2', 'Bàn phím cơ Bluetooth', 'Cái'),
('H077', 'USB Kingston 32GB', 'USB 3.0', 'Cái'),
('H078', 'Ổ cứng SSD Samsung 1TB', 'Ổ cứng 2.5 inch', 'Cái'),
('H079', 'Thẻ nhớ Sandisk 64GB', 'Thẻ nhớ microSD', 'Cái'),
('H080', 'Máy in Canon LBP 2900', 'Máy in laser trắng đen', 'Bộ'),
('H081', 'Camera Dahua 2MP', 'Camera giám sát', 'Bộ'),
('H082', 'Loa Bluetooth JBL', 'Loa di động', 'Cái'),
('H083', 'Micro karaoke Sony', 'Micro có dây', 'Cái'),
('H084', 'Máy xay sinh tố Philips', 'Cối xay 1.5 lít', 'Bộ'),
('H085', 'Máy ép chậm Panasonic', 'Máy ép hoa quả', 'Bộ'),
('H086', 'Bếp gas Rinnai', 'Bếp gas đôi', 'Bộ'),
('H087', 'Bếp từ Kangaroo', 'Bếp từ đơn', 'Bộ'),
('H088', 'Máy hút bụi Electrolux', 'Máy hút bụi gia đình', 'Bộ'),
('H089', 'Máy sấy tóc Panasonic', 'Máy sấy mini', 'Cái'),
('H090', 'Đèn LED Philips 18W', 'Bóng đèn LED tiết kiệm điện', 'Cái'),
('H091', 'Ổ cắm điện Điện Quang', 'Ổ cắm đa năng 3 chấu', 'Cái'),
('H092', 'Dây sạc Anker', 'Cáp sạc nhanh USB-C', 'Cái'),
('H093', 'Pin sạc dự phòng Xiaomi', 'Pin 10000mAh', 'Cái'),
('H094', 'Xe đạp Martin 107', 'Xe đạp học sinh', 'Cái'),
('H095', 'Xe máy Honda Wave Alpha', 'Xe số 110cc', 'Cái'),
('H096', 'Xe tay ga Honda Vision', 'Xe tay ga 110cc', 'Cái'),
('H097', 'Mũ bảo hiểm Andes', 'Mũ bảo hiểm nửa đầu', 'Cái'),
('H098', 'Áo mưa Rando', 'Áo mưa 2 đầu', 'Cái'),
('H099', 'Balo Laptop Coolbell', 'Balo chống sốc', 'Cái'),
('H100', 'Vali Du lịch Samsonite', 'Vali kéo 24 inch', 'Cái');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKH` varchar(20) NOT NULL,
  `TenKH` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `DiaChi` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `DienThoai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`MaKH`, `TenKH`, `DiaChi`, `DienThoai`) VALUES
('KH001', 'Nguyễn Văn An', 'Hà Nội', '0912345001'),
('KH002', 'Trần Thị Bình', 'TP.HCM', '0976543002'),
('KH003', 'Lê Văn Cường', 'Đà Nẵng', '0934567003'),
('KH004', 'Phạm Thị Dung', 'Hải Phòng', '0987654004'),
('KH005', 'Hoàng Văn Em', 'Cần Thơ', '0912789005'),
('KH006', 'Đỗ Thị Phương', 'Quảng Ninh', '0909876006'),
('KH007', 'Ngô Văn Hải', 'Bình Dương', '0932123007'),
('KH008', 'Vũ Thị Hiền', 'Long An', '0978321008'),
('KH009', 'Trịnh Văn Hùng', 'Thanh Hóa', '0913456009'),
('KH010', 'Phan Thị Hoa', 'Khánh Hòa', '0981234010'),
('KH011', 'Nguyễn Thị Hương', 'Vĩnh Phúc', '0934567011'),
('KH012', 'Phạm Văn Khánh', 'Hà Nam', '0976543012'),
('KH013', 'Lý Thị Lan', 'Ninh Bình', '0912789013'),
('KH014', 'Mai Văn Lộc', 'Nghệ An', '0987654014'),
('KH015', 'Nguyễn Thị Mai', 'Bà Rịa - Vũng Tàu', '0932123015'),
('KH016', 'Trần Văn Minh', 'Quảng Bình', '0978321016'),
('KH017', 'Phạm Thị Nga', 'Hà Tĩnh', '0913456017'),
('KH018', 'Nguyễn Văn Nam', 'Thái Nguyên', '0981234018'),
('KH019', 'Hoàng Thị Ngọc', 'Lào Cai', '0934567019'),
('KH020', 'Lê Văn Phong', 'Nam Định', '0976543020'),
('KH021', 'Nguyễn Thị Phúc', 'Bắc Giang', '0912789021'),
('KH022', 'Vũ Văn Quang', 'Lạng Sơn', '0987654022'),
('KH023', 'Nguyễn Thị Quyên', 'Hà Giang', '0932123023'),
('KH024', 'Trần Văn Sang', 'Yên Bái', '0978321024'),
('KH025', 'Phạm Thị Sen', 'Phú Thọ', '0913456025'),
('KH026', 'Nguyễn Văn Sơn', 'Kon Tum', '0981234026'),
('KH027', 'Lê Thị Thanh', 'Gia Lai', '0934567027'),
('KH028', 'Nguyễn Văn Thắng', 'Đắk Lắk', '0976543028'),
('KH029', 'Phan Thị Thảo', 'Đắk Nông', '0912789029'),
('KH030', 'Nguyễn Văn Thiện', 'Quảng Trị', '0987654030'),
('KH031', 'Trần Thị Thu', 'Huế', '0932123031'),
('KH032', 'Nguyễn Văn Toàn', 'Quảng Nam', '0978321032'),
('KH033', 'Nguyễn Thị Trang', 'Quảng Ngãi', '0913456033'),
('KH034', 'Hoàng Văn Trí', 'Bình Định', '0981234034'),
('KH035', 'Phạm Thị Tuyết', 'Phú Yên', '0934567035'),
('KH036', 'Nguyễn Văn Tùng', 'An Giang', '0976543036'),
('KH037', 'Đinh Thị Vân', 'Đồng Tháp', '0912789037'),
('KH038', 'Nguyễn Văn Việt', 'Tiền Giang', '0987654038'),
('KH039', 'Trần Thị Vui', 'Bến Tre', '0932123039'),
('KH040', 'Nguyễn Văn Vượng', 'Trà Vinh', '0978321040'),
('KH041', 'Phạm Thị Xuân', 'Sóc Trăng', '0913456041'),
('KH042', 'Nguyễn Văn Yên', 'Bạc Liêu', '0981234042'),
('KH043', 'Lê Thị Ánh', 'Cà Mau', '0934567043'),
('KH044', 'Nguyễn Văn Bắc', 'Kiên Giang', '0976543044'),
('KH045', 'Trần Thị Bình An', 'Vĩnh Long', '0912789045'),
('KH046', 'Nguyễn Văn Châu', 'Bình Thuận', '0987654046'),
('KH047', 'Phạm Thị Duyên', 'Ninh Thuận', '0932123047'),
('KH048', 'Nguyễn Văn Đạt', 'Lâm Đồng', '0978321048'),
('KH049', 'Hoàng Thị Giang', 'Tây Ninh', '0913456049'),
('KH050', 'Nguyễn Văn Hiếu', 'Bình Phước', '0981234050'),
('KH051', 'Trần Thị Hòa', 'Hà Nội', '0934567051'),
('KH052', 'Nguyễn Văn Hùng', 'TP.HCM', '0976543052'),
('KH053', 'Phạm Thị Hương', 'Đà Nẵng', '0912789053'),
('KH054', 'Nguyễn Văn Khoa', 'Hải Phòng', '0987654054'),
('KH055', 'Lê Thị Kim', 'Cần Thơ', '0932123055'),
('KH056', 'Nguyễn Văn Lâm', 'Khánh Hòa', '0978321056'),
('KH057', 'Phạm Thị Liên', 'Thanh Hóa', '0913456057'),
('KH058', 'Nguyễn Văn Long', 'Nam Định', '0981234058'),
('KH059', 'Trần Thị Loan', 'Nghệ An', '0934567059'),
('KH060', 'Nguyễn Văn Mạnh', 'Hà Tĩnh', '0976543060'),
('KH061', 'Phạm Thị Minh', 'Vĩnh Phúc', '0912789061'),
('KH062', 'Nguyễn Văn Ngọc', 'Bà Rịa - Vũng Tàu', '0987654062'),
('KH063', 'Trần Thị Nguyệt', 'Quảng Bình', '0932123063'),
('KH064', 'Nguyễn Văn Phúc', 'Hà Nam', '0978321064'),
('KH065', 'Phạm Thị Quế', 'Ninh Bình', '0913456065'),
('KH066', 'Nguyễn Văn Quân', 'Nghệ An', '0981234066'),
('KH067', 'Trần Thị Quyên', 'Thái Nguyên', '0934567067'),
('KH068', 'Nguyễn Văn Sinh', 'Lào Cai', '0976543068'),
('KH069', 'Phạm Thị Tâm', 'Hà Giang', '0912789069'),
('KH070', 'Nguyễn Văn Thành', 'Yên Bái', '0987654070'),
('KH071', 'Lê Thị Thanh Hoa', 'Phú Thọ', '0932123071'),
('KH072', 'Nguyễn Văn Thảo', 'Bắc Giang', '0978321072'),
('KH073', 'Phạm Thị Thu Hà', 'Lạng Sơn', '0913456073'),
('KH074', 'Nguyễn Văn Thịnh', 'Hà Nội', '0981234074'),
('KH075', 'Trần Thị Thùy', 'TP.HCM', '0934567075'),
('KH076', 'Nguyễn Văn Thọ', 'Đà Nẵng', '0976543076'),
('KH077', 'Phạm Thị Thủy', 'Hải Phòng', '0912789077'),
('KH078', 'Nguyễn Văn Tiến', 'Cần Thơ', '0987654078'),
('KH079', 'Trần Thị Trang', 'Quảng Ninh', '0932123079'),
('KH080', 'Nguyễn Văn Trí', 'Bình Dương', '0978321080'),
('KH081', 'Phạm Thị Tuyết Mai', 'Long An', '0913456081'),
('KH082', 'Nguyễn Văn Tuấn', 'Đồng Nai', '0981234082'),
('KH083', 'Trần Thị Vân', 'Huế', '0934567083'),
('KH084', 'Nguyễn Văn Vân', 'Quảng Nam', '0976543084'),
('KH085', 'Phạm Thị Xuân', 'Quảng Ngãi', '0912789085'),
('KH086', 'Nguyễn Văn Việt', 'Bình Định', '0987654086'),
('KH087', 'Trần Thị Yến', 'Phú Yên', '0932123087'),
('KH088', 'Nguyễn Văn Y', 'An Giang', '0978321088'),
('KH089', 'Phạm Thị Ánh', 'Tiền Giang', '0913456089'),
('KH090', 'Nguyễn Văn Bắc', 'Trà Vinh', '0981234090'),
('KH091', 'Trần Thị Bình', 'Sóc Trăng', '0934567091'),
('KH092', 'Nguyễn Văn C', 'Bạc Liêu', '0976543092'),
('KH093', 'Phạm Thị Dung', 'Cà Mau', '0912789093'),
('KH094', 'Nguyễn Văn Dũng', 'Kiên Giang', '0987654094'),
('KH095', 'Trần Thị Giang', 'Vĩnh Long', '0932123095'),
('KH096', 'Nguyễn Văn Hải', 'Bình Thuận', '0978321096'),
('KH097', 'Phạm Thị Hiền', 'Ninh Thuận', '0913456097'),
('KH098', 'Nguyễn Văn Hòa', 'Lâm Đồng', '0981234098'),
('KH099', 'Trần Thị Hồng', 'Tây Ninh', '0934567099'),
('KH100', 'Nguyễn Văn Hùng', 'Bình Phước', '0976543100');

-- --------------------------------------------------------

--
-- Table structure for table `kho`
--

CREATE TABLE `kho` (
  `MaKho` varchar(20) NOT NULL,
  `TenKho` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `DiaChi` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kho`
--

INSERT INTO `kho` (`MaKho`, `TenKho`, `DiaChi`) VALUES
('K001', 'Kho Hà Nội', 'Số 12, Quận Hoàng Mai, Hà Nội'),
('K002', 'Kho Bắc Ninh', 'KCN Tiên Sơn, Bắc Ninh'),
('K003', 'Kho Hải Phòng', 'Số 25, Quận Lê Chân, Hải Phòng'),
('K004', 'Kho Quảng Ninh', 'Quốc lộ 18, Hạ Long, Quảng Ninh'),
('K005', 'Kho Nam Định', 'Số 88, TP. Nam Định'),
('K006', 'Kho Thanh Hóa', 'QL1A, TP. Thanh Hóa'),
('K007', 'Kho Nghệ An', 'Số 15, TP. Vinh, Nghệ An'),
('K008', 'Kho Đà Nẵng', 'KCN Hòa Khánh, Đà Nẵng'),
('K009', 'Kho Thừa Thiên Huế', 'Số 19, TP. Huế'),
('K010', 'Kho Quảng Nam', 'Tam Kỳ, Quảng Nam'),
('K011', 'Kho Quảng Ngãi', 'Số 23, TP. Quảng Ngãi'),
('K012', 'Kho Bình Định', 'Số 34, TP. Quy Nhơn, Bình Định'),
('K013', 'Kho Khánh Hòa', 'KCN Suối Dầu, Khánh Hòa'),
('K014', 'Kho Bình Dương', 'Số 56, TX. Thuận An, Bình Dương'),
('K015', 'Kho Đồng Nai', 'KCN Biên Hòa 2, Đồng Nai'),
('K016', 'Kho TP.HCM', 'KCN Tân Bình, TP.HCM'),
('K017', 'Kho Long An', 'Đức Hòa, Long An'),
('K018', 'Kho Cần Thơ', 'Số 22, Quận Cái Răng, Cần Thơ'),
('K019', 'Kho An Giang', 'TP. Long Xuyên, An Giang'),
('K020', 'Kho Kiên Giang', 'TP. Rạch Giá, Kiên Giang');

-- --------------------------------------------------------

--
-- Table structure for table `khohang`
--

CREATE TABLE `khohang` (
  `MaKho` varchar(20) NOT NULL,
  `MaHang` varchar(20) NOT NULL,
  `SLNhap` int DEFAULT '0',
  `SLGiao` int DEFAULT '0',
  `TonKho` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

CREATE TABLE `nguoidung` (
  `TenDangNhap` varchar(50) NOT NULL,
  `MatKhau` varchar(255) NOT NULL,
  `HoTen` varchar(255) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `DienThoai` varchar(20) DEFAULT NULL,
  `MaVaiTro` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`TenDangNhap`, `MatKhau`, `HoTen`, `Email`, `DienThoai`, `MaVaiTro`) VALUES
('admin', 'admin', 'Nguyễn Văn A', 'nguyenvana@gmail.com', '0901234567', 1),
('gust001', '123', 'Nguyễn Đình Mạnh', 'nguyendinhmanh@gmail.com', '0904567899', 2);

-- --------------------------------------------------------

--
-- Table structure for table `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `MaNCC` varchar(20) NOT NULL,
  `TenNCC` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `DiaChi` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `DienThoai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nhacungcap`
--

INSERT INTO `nhacungcap` (`MaNCC`, `TenNCC`, `DiaChi`, `DienThoai`) VALUES
('NCC001', 'Công ty TNHH Ánh Dương', 'Hà Nội', '912345678'),
('NCC002', '2', '3', '3'),
('NCC003', 'Doanh nghiệp Tư nhân Hoa Sen', 'Đà Nẵng', '376543210'),
('NCC004', 'Công ty TNHH Hòa Phát', 'Hải Phòng', '851234567'),
('NCC005', 'Công ty TNHH Sao Mai', 'Cần Thơ', '978123456'),
('NCC006', 'Công ty TNHH Đại Dương Xanh', 'Quảng Ninh', '912783456'),
('NCC007', 'Công ty TNHH Minh Quang', 'Bình Dương', '934567812'),
('NCC008', 'Công ty TNHH Long An Phát', 'Long An', '832123456'),
('NCC009', 'Công ty TNHH Sơn Hà', 'Thanh Hóa', '965432178'),
('NCC010', 'Công ty TNHH Tân Tiến', 'Khánh Hòa', '923456781'),
('NCC011', 'Công ty TNHH Hoàng Gia', 'Vĩnh Phúc', '976543281'),
('NCC012', 'Công ty TNHH Ánh Sao', 'Hà Nam', '912789456'),
('NCC013', 'Công ty TNHH Đại Nam', 'Ninh Bình', '932123457'),
('NCC014', 'Công ty TNHH Hưng Thịnh', 'Nghệ An', '987654312'),
('NCC015', 'Công ty TNHH Phú Mỹ', 'Bà Rịa - Vũng Tàu', '945678123'),
('NCC016', 'Công ty TNHH Hòa Bình', 'Quảng Bình', '398765432'),
('NCC017', 'Công ty TNHH Thuận Phát', 'Hà Tĩnh', '971234567'),
('NCC018', 'Công ty TNHH An Phát', 'Thái Nguyên', '913456782'),
('NCC019', 'Công ty TNHH Việt Hưng', 'Lào Cai', '934567890'),
('NCC020', 'Công ty TNHH Hải Đăng', 'Nam Định', '981234567'),
('NCC021', 'Công ty TNHH Phúc An', 'Bắc Giang', '923123456'),
('NCC022', 'Công ty TNHH Đại Việt', 'Lạng Sơn', '978765432'),
('NCC023', 'Công ty TNHH Thiên Long', 'Hà Giang', '932789456'),
('NCC024', 'Công ty TNHH Sơn Tùng', 'Yên Bái', '909876543'),
('NCC025', 'Công ty TNHH Thăng Long', 'Phú Thọ', '956781234'),
('NCC026', 'Công ty TNHH Sao Bắc Đẩu', 'Kon Tum', '976543901'),
('NCC027', 'Công ty TNHH Hoàng Long', 'Gia Lai', '982789456'),
('NCC028', 'Công ty TNHH An Khánh', 'Đắk Lắk', '919876543'),
('NCC029', 'Công ty TNHH Xuân Mai', 'Đắk Nông', '978321456'),
('NCC030', 'Công ty TNHH Đại Thành', 'Quảng Trị', '934561237'),
('NCC031', 'Công ty Cổ phần Bình Minh', '2', '987654321'),
('NCC032', 'Công ty TNHH Trường An', 'Quảng Nam', '911234569'),
('NCC033', 'Công ty TNHH Hải Hà', 'Quảng Ngãi', '987896543'),
('NCC034', 'Công ty TNHH Phúc Lộc', 'Bình Định', '945678901'),
('NCC035', 'Công ty TNHH Long Phú', 'Phú Yên', '971234987'),
('NCC036', 'Công ty TNHH Thành Công', 'An Giang', '912876543'),
('NCC037', 'Công ty TNHH Đại Phát', 'Đồng Tháp', '976543129'),
('NCC038', 'Công ty TNHH Minh Tâm', 'Tiền Giang', '983123456'),
('NCC039', 'Công ty TNHH Phúc Thịnh', 'Bến Tre', '923456123'),
('NCC040', 'Công ty TNHH An Nhiên', 'Trà Vinh', '976781234'),
('NCC041', 'Công ty TNHH Hòa An', 'Sóc Trăng', '919876123'),
('NCC042', 'Công ty TNHH Nam Việt', 'Bạc Liêu', '932123459'),
('NCC043', 'Công ty TNHH Thái Sơn', 'Cà Mau', '901234987'),
('NCC044', 'Công ty TNHH Hưng Long', 'Kiên Giang', '973214567'),
('NCC045', 'Công ty TNHH Thuận An', 'Vĩnh Long', '987651203'),
('NCC046', 'Công ty TNHH Đông Phương', 'Bình Thuận', '934567891'),
('NCC047', 'Công ty TNHH Phương Nam', 'Ninh Thuận', '918765432'),
('NCC048', 'Công ty TNHH Hoàng Phát', 'Lâm Đồng', '987654001'),
('NCC049', 'Công ty TNHH Đại Lộc', 'Tây Ninh', '976543987'),
('NCC050', 'Công ty TNHH An Khang', 'Bình Phước', '931234568'),
('NCC051', 'Công ty TNHH Minh Anh', 'Hà Nội', '976543012'),
('NCC052', 'Công ty TNHH Việt Thành', 'TP.HCM', '934567123'),
('NCC053', 'Công ty TNHH Nhật Minh', 'Đà Nẵng', '913456789'),
('NCC054', 'Công ty TNHH Sơn Lâm', 'Hải Phòng', '971234876'),
('NCC055', 'Công ty TNHH Thiên Minh', 'Cần Thơ', '945678912'),
('NCC056', 'Công ty TNHH Thành Đạt', 'Khánh Hòa', '987654098'),
('NCC057', 'Công ty TNHH Hưng Phát', 'Thanh Hóa', '973123456'),
('NCC058', 'Công ty TNHH Ánh Sao Mai', 'Nam Định', '918765342'),
('NCC059', 'Công ty TNHH Hoàng Hưng', 'Nghệ An', '976543890'),
('NCC060', 'Công ty TNHH An Phú', 'Hà Tĩnh', '931234987'),
('NCC061', 'Công ty TNHH Long Hưng', 'Vĩnh Phúc', '987654012'),
('NCC062', 'Công ty TNHH Đại Hải', 'Bà Rịa - Vũng Tàu', '976543981'),
('NCC063', 'Công ty TNHH Thiên An', 'Quảng Bình', '912345987'),
('NCC064', 'Công ty TNHH Minh Hoàng', 'Hà Nam', '934561209'),
('NCC065', 'Công ty TNHH Việt Tiến', 'Ninh Bình', '976543009'),
('NCC066', 'Công ty TNHH Xuân Phúc', 'Nghệ An', '945678129'),
('NCC067', 'Công ty TNHH Đại Nam Phát', 'Thái Nguyên', '978912345'),
('NCC068', 'Công ty TNHH Sao Việt', 'Lào Cai', '912765432'),
('NCC069', 'Công ty TNHH Hồng Phúc', 'Hà Giang', '934567892'),
('NCC070', 'Công ty TNHH Bảo Long', 'Yên Bái', '987654329'),
('NCC071', 'Công ty TNHH Tân Việt', 'Phú Thọ', '923456789'),
('NCC072', 'Công ty TNHH An Hưng', 'Bắc Giang', '913456721'),
('NCC073', 'Công ty TNHH Hưng Việt', 'Lạng Sơn', '932123498'),
('NCC074', 'Công ty TNHH Phúc An Khang', 'Hà Nội', '976543021'),
('NCC075', 'Công ty TNHH Đại Lộc Phát', 'TP.HCM', '987654333'),
('NCC076', 'Công ty TNHH Nam Sơn', 'Đà Nẵng', '918765234'),
('NCC077', 'Công ty TNHH Long Hải', 'Hải Phòng', '976543333'),
('NCC078', 'Công ty TNHH Thành Vinh', 'Cần Thơ', '987654328'),
('NCC079', 'Công ty TNHH Tân Thành', 'Quảng Ninh', '912345670'),
('NCC080', 'Công ty TNHH Việt Hòa', 'Bình Dương', '934567801'),
('NCC081', 'Công ty TNHH Minh Quân', 'Long An', '976543988'),
('NCC082', 'Công ty TNHH Hòa Nam', 'Đồng Nai', '918765430'),
('NCC083', 'Công ty TNHH Phú Lâm', 'Huế', '945678909'),
('NCC084', 'Công ty TNHH Việt Nhật', 'Quảng Nam', '931234561'),
('NCC085', 'Công ty TNHH Hưng Gia', 'Quảng Ngãi', '976543201'),
('NCC086', 'Công ty TNHH Sơn Hải', 'Bình Định', '912345012'),
('NCC087', 'Công ty TNHH Đại Phúc', 'Phú Yên', '987654309'),
('NCC088', 'Công ty TNHH Hòa Lộc', 'An Giang', '934567999'),
('NCC089', 'Công ty TNHH Đông Nam', 'Tiền Giang', '976543102'),
('NCC090', 'Công ty TNHH An Lộc', 'Trà Vinh', '912345098'),
('NCC091', 'Công ty TNHH Phúc Lợi', 'Sóc Trăng', '987654327'),
('NCC092', 'Công ty TNHH Nam Hưng', 'Bạc Liêu', '934567129'),
('NCC093', 'Công ty TNHH Hồng Hà', 'Cà Mau', '918765111'),
('NCC094', 'Công ty TNHH Minh Tâm', 'Kiên Giang', '976543444'),
('NCC095', 'Công ty TNHH Đại Hòa', 'Vĩnh Long', '987654111'),
('NCC096', 'Công ty TNHH Phúc Hưng', 'Bình Thuận', '912345222'),
('NCC097', 'Công ty TNHH Nam Lộc', 'Ninh Thuận', '934567666'),
('NCC098', 'Công ty TNHH Ánh Sao Bắc', 'Lâm Đồng', '976543999'),
('NCC099', 'Công ty TNHH Hồng Minh', 'Tây Ninh', '912345888'),
('NCC100', 'Công ty TNHH Thiên Việt', 'Bình Phước', '987654222');

-- --------------------------------------------------------

--
-- Table structure for table `phieuchi`
--

CREATE TABLE `phieuchi` (
  `SoPC` varchar(20) NOT NULL,
  `NgayChi` date NOT NULL,
  `SoTienTra` decimal(18,2) DEFAULT NULL,
  `TenNCC` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `TenQLKho` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `SoPN` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phieuchi`
--

INSERT INTO `phieuchi` (`SoPC`, `NgayChi`, `SoTienTra`, `TenNCC`, `TenQLKho`, `SoPN`) VALUES
('PC041', '2024-05-13', 83000000.00, 'Công ty TNHH Ánh Sao', 'Nguyen Van O1', 'PN017'),
('PC042', '2024-05-16', 46500000.00, 'Công ty CP Minh Anh', 'Tran Thi P1', 'PN021'),
('PC043', '2024-05-19', 92000000.00, 'Doanh nghiệp Hải Đăng', 'Le Van Q1', 'PN024'),
('PC044', '2024-05-22', 31000000.00, 'Công ty TNHH Hòa Phát', 'Pham Thi R1', 'PN027'),
('PC045', '2024-05-25', 67000000.00, 'Công ty CP Đại Việt', 'Nguyen Van S1', 'PN030'),
('PC046', '2024-05-28', 49000000.00, 'Công ty TNHH Thiên Long', 'Tran Thi T1', 'PN033'),
('PC047', '2024-05-31', 70500000.00, 'Doanh nghiệp Phúc Thịnh', 'Le Van U1', 'PN036'),
('PC048', '2024-06-03', 84000000.00, 'Công ty TNHH An Lạc', 'Pham Thi V1', 'PN038'),
('PC049', '2024-06-06', 27500000.00, 'Công ty CP Sơn Hà', 'Nguyen Van W1', 'PN042'),
('PC050', '2024-06-09', 61500000.00, 'Công ty TNHH Phương Bắc', 'Tran Thi X1', 'PN045'),
('PC051', '2024-06-12', 95500000.00, 'Doanh nghiệp Đông Phương', 'Le Van Y1', 'PN048'),
('PC052', '2024-06-15', 34000000.00, 'Công ty TNHH Hưng Long', 'Pham Thi Z1', 'PN051'),
('PC053', '2024-06-18', 76500000.00, 'Công ty CP Kim Anh', 'Nguyen Van A2', 'PN054'),
('PC054', '2024-06-21', 42500000.00, 'Doanh nghiệp Ánh Dương', 'Tran Thi B2', 'PN057'),
('PC055', '2024-06-24', 89500000.00, 'Công ty TNHH Mai Anh', 'Le Van C2', 'PN060'),
('PC056', '2024-06-27', 35500000.00, 'Công ty CP Bình An', 'Pham Thi D2', 'PN063'),
('PC057', '2024-06-30', 72000000.00, 'Doanh nghiệp Hòa Thuận', 'Nguyen Van E2', 'PN066'),
('PC058', '2024-07-03', 46000000.00, 'Công ty TNHH Thái Sơn', 'Tran Thi F2', 'PN069'),
('PC059', '2024-07-06', 91000000.00, 'Công ty CP Tân Bình', 'Le Van G2', 'PN072'),
('PC060', '2024-07-09', 28500000.00, 'Doanh nghiệp Quang Minh', 'Pham Thi H2', 'PN075'),
('PC061', '2024-07-12', 64000000.00, 'Công ty TNHH Á Châu', 'Nguyen Van I2', 'PN078'),
('PC062', '2024-07-15', 53000000.00, 'Công ty CP An Phú', 'Tran Thi J2', 'PN081'),
('PC063', '2024-07-18', 87500000.00, 'Doanh nghiệp Kim Ngân', 'Le Van K2', 'PN084'),
('PC064', '2024-07-21', 32000000.00, 'Công ty TNHH Hoàng Gia', 'Pham Thi L2', 'PN087'),
('PC065', '2024-07-24', 69500000.00, 'Công ty CP Tân Tiến', 'Nguyen Van M2', 'PN090'),
('PC066', '2024-07-27', 48500000.00, 'Doanh nghiệp Hưng Phát', 'Tran Thi N2', 'PN093'),
('PC067', '2024-07-30', 93000000.00, 'Công ty TNHH Đại Thành', 'Le Van O2', 'PN096'),
('PC068', '2024-08-02', 36000000.00, 'Công ty CP Phú Cường', 'Pham Thi P2', 'PN099'),
('PC069', '2024-08-05', 81500000.00, 'Doanh nghiệp Đông Nam', 'Nguyen Van Q2', 'PN003'),
('PC070', '2024-08-08', 29000000.00, 'Công ty TNHH An Phát', 'Tran Thi R2', 'PN006'),
('PC071', '2024-08-11', 57000000.00, 'Công ty CP Minh Tâm', 'Le Van S2', 'PN009'),
('PC072', '2024-08-14', 74500000.00, 'Doanh nghiệp Vạn Lộc', 'Pham Thi T2', 'PN013'),
('PC073', '2024-08-17', 41000000.00, 'Công ty TNHH Kim Long', 'Nguyen Van U2', 'PN019'),
('PC074', '2024-08-20', 88500000.00, 'Công ty CP Phúc An', 'Tran Thi V2', 'PN022'),
('PC075', '2024-08-23', 36500000.00, 'Doanh nghiệp Trí Việt', 'Le Van W2', 'PN026'),
('PC076', '2024-08-26', 63500000.00, 'Công ty TNHH Đại Phú', 'Pham Thi X2', 'PN029'),
('PC077', '2024-08-29', 49500000.00, 'Công ty CP Hải Long', 'Nguyen Van Y2', 'PN035'),
('PC078', '2024-09-01', 97000000.00, 'Công ty TNHH Hưng Gia', 'Tran Thi Z2', 'PN041'),
('PC079', '2024-09-04', 34000000.00, 'Doanh nghiệp Tân Hưng', 'Le Van A3', 'PN047'),
('PC080', '2024-09-07', 72000000.00, 'Công ty TNHH Đông Hải', 'Pham Thi B3', 'PN050'),
('PC081', '2024-09-10', 27500000.00, 'Công ty CP Quang Trung', 'Nguyen Van C3', 'PN053'),
('PC082', '2024-09-13', 64500000.00, 'Công ty TNHH Minh Hòa', 'Tran Thi D3', 'PN056'),
('PC083', '2024-09-16', 92500000.00, 'Doanh nghiệp Thái Bình', 'Le Van E3', 'PN059'),
('PC084', '2024-09-19', 31000000.00, 'Công ty TNHH An Phú', 'Pham Thi F3', 'PN062'),
('PC085', '2024-09-22', 56500000.00, 'Công ty CP Kim Sơn', 'Nguyen Van G3', 'PN065'),
('PC086', '2024-09-25', 80500000.00, 'Doanh nghiệp Đại Hưng', 'Tran Thi H3', 'PN068'),
('PC087', '2024-09-28', 43500000.00, 'Công ty TNHH Hoàng Hà', 'Le Van I3', 'PN071'),
('PC088', '2024-10-01', 75500000.00, 'Công ty CP An Khánh', 'Pham Thi J3', 'PN074'),
('PC089', '2024-10-04', 32000000.00, 'Doanh nghiệp Tân An', 'Nguyen Van K3', 'PN077'),
('PC090', '2024-10-07', 58500000.00, 'Công ty TNHH Việt Dũng', 'Tran Thi L3', 'PN080'),
('PC091', '2024-10-10', 94000000.00, 'Công ty CP Phú Mỹ', 'Le Van M3', 'PN083'),
('PC092', '2024-10-13', 37500000.00, 'Doanh nghiệp Phát Đạt', 'Pham Thi N3', 'PN086'),
('PC093', '2024-10-16', 61000000.00, 'Công ty TNHH Hòa Phú', 'Nguyen Van O3', 'PN089'),
('PC094', '2024-10-19', 84500000.00, 'Công ty CP Thành Tín', 'Tran Thi P3', 'PN092'),
('PC095', '2024-10-22', 29000000.00, 'Doanh nghiệp Minh Tín', 'Le Van Q3', 'PN095'),
('PC096', '2024-10-25', 66500000.00, 'Công ty TNHH Hoàng Phúc', 'Pham Thi R3', 'PN098'),
('PC097', '2024-10-28', 49500000.00, 'Công ty CP Đại Hòa', 'Nguyen Van S3', 'PN001'),
('PC098', '2024-10-31', 73000000.00, 'Doanh nghiệp Đông Phú', 'Tran Thi T3', 'PN020'),
('PC099', '2024-11-03', 36500000.00, 'Công ty TNHH Quang Minh', 'Le Van U3', 'PN044'),
('PC100', '2024-11-06', 91500000.00, 'Công ty CP Ánh Dương', 'Pham Thi V3', 'PN085');

-- --------------------------------------------------------

--
-- Table structure for table `phieugiao`
--

CREATE TABLE `phieugiao` (
  `SoPG` varchar(20) NOT NULL,
  `NgayGiao` date NOT NULL,
  `TongTienGiao` decimal(18,2) DEFAULT NULL,
  `MaKho` varchar(20) NOT NULL,
  `SoDonDat` varchar(20) DEFAULT NULL,
  `TrangThai` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phieugiao`
--

INSERT INTO `phieugiao` (`SoPG`, `NgayGiao`, `TongTienGiao`, `MaKho`, `SoDonDat`, `TrangThai`) VALUES
('PG001', '2024-01-06', 18500000.00, 'K003', 'DD002', 'Đã giao'),
('PG002', '2024-01-09', 42000000.00, 'K015', 'DD010', 'Chờ giao'),
('PG003', '2024-01-13', 25000000.00, 'K008', 'DD021', 'Đã giao'),
('PG004', '2024-01-16', 36500000.00, 'K017', 'DD004', 'Đã giao'),
('PG005', '2024-01-20', 57000000.00, 'K012', 'DD030', 'Chờ giao'),
('PG006', '2024-01-23', 49000000.00, 'K005', 'DD017', 'Đã giao'),
('PG007', '2024-01-26', 31000000.00, 'K019', 'DD026', 'Đã giao'),
('PG008', '2024-01-29', 75500000.00, 'K001', 'DD015', 'Chờ giao'),
('PG009', '2024-02-02', 22000000.00, 'K014', 'DD038', 'Đã giao'),
('PG010', '2024-02-05', 60000000.00, 'K007', 'DD050', 'Đã giao'),
('PG011', '2024-02-08', 43000000.00, 'K016', 'DD007', 'Đã giao'),
('PG012', '2024-02-11', 35500000.00, 'K010', 'DD061', 'Chờ giao'),
('PG013', '2024-02-14', 70500000.00, 'K004', 'DD043', 'Đã giao'),
('PG014', '2024-02-17', 26500000.00, 'K013', 'DD033', 'Đã giao'),
('PG015', '2024-02-20', 39500000.00, 'K020', 'DD011', 'Đã giao'),
('PG016', '2024-02-23', 53500000.00, 'K009', 'DD073', 'Chờ giao'),
('PG017', '2024-02-26', 31500000.00, 'K018', 'DD018', 'Đã giao'),
('PG018', '2024-03-01', 69000000.00, 'K006', 'DD025', 'Đã giao'),
('PG019', '2024-03-04', 27500000.00, 'K002', 'DD055', 'Đã giao'),
('PG020', '2024-03-07', 45000000.00, 'K011', 'DD036', 'Chờ giao'),
('PG021', '2024-03-10', 59000000.00, 'K017', 'DD005', 'Đã giao'),
('PG022', '2024-03-13', 30500000.00, 'K012', 'DD070', 'Đã giao'),
('PG023', '2024-03-16', 72000000.00, 'K019', 'DD082', 'Đã giao'),
('PG024', '2024-03-19', 34000000.00, 'K001', 'DD009', 'Đã giao'),
('PG025', '2024-03-22', 63000000.00, 'K015', 'DD059', 'Chờ giao'),
('PG026', '2024-03-25', 28000000.00, 'K007', 'DD027', 'Đã giao'),
('PG027', '2024-03-28', 54000000.00, 'K013', 'DD064', 'Đã giao'),
('PG028', '2024-03-31', 45500000.00, 'K020', 'DD003', 'Đã giao'),
('PG029', '2024-04-03', 69500000.00, 'K004', 'DD085', 'Chờ giao'),
('PG030', '2024-04-06', 31500000.00, 'K010', 'DD041', 'Đã giao'),
('PG031', '2024-04-09', 52500000.00, 'K018', 'DD076', 'Đã giao'),
('PG032', '2024-04-12', 60500000.00, 'K006', 'DD012', 'Đã giao'),
('PG033', '2024-04-15', 33000000.00, 'K002', 'DD023', 'Đã giao'),
('PG034', '2024-04-18', 74500000.00, 'K011', 'DD068', 'Chờ giao'),
('PG035', '2024-04-21', 29500000.00, 'K017', 'DD034', 'Đã giao'),
('PG036', '2024-04-24', 51500000.00, 'K012', 'DD046', 'Đã giao'),
('PG037', '2024-04-27', 60500000.00, 'K019', 'DD080', 'Đã giao'),
('PG038', '2024-04-30', 37500000.00, 'K001', 'DD014', 'Chờ giao'),
('PG039', '2024-05-03', 48500000.00, 'K015', 'DD028', 'Đã giao'),
('PG040', '2024-05-06', 57000000.00, 'K007', 'DD060', 'Đã giao'),
('PG041', '2024-05-09', 28000000.00, 'K013', 'DD001', 'Đã giao'),
('PG042', '2024-05-12', 67500000.00, 'K020', 'DD039', 'Chờ giao'),
('PG043', '2024-05-15', 39500000.00, 'K004', 'DD022', 'Đã giao'),
('PG044', '2024-05-18', 71500000.00, 'K010', 'DD095', 'Đã giao'),
('PG045', '2024-05-21', 35500000.00, 'K018', 'DD008', 'Đã giao'),
('PG046', '2024-05-24', 61000000.00, 'K006', 'DD065', 'Đã giao'),
('PG047', '2024-05-27', 44000000.00, 'K002', 'DD019', 'Chờ giao'),
('PG048', '2024-05-30', 78000000.00, 'K011', 'DD048', 'Đã giao'),
('PG049', '2024-06-02', 32500000.00, 'K017', 'DD081', 'Đã giao'),
('PG050', '2024-06-05', 57000000.00, 'K012', 'DD037', 'Đã giao'),
('PG051', '2024-06-08', 25500000.00, 'K019', 'DD075', 'Đã giao'),
('PG052', '2024-06-11', 69500000.00, 'K001', 'DD013', 'Chờ giao'),
('PG053', '2024-06-14', 34500000.00, 'K015', 'DD029', 'Đã giao'),
('PG054', '2024-06-17', 62500000.00, 'K007', 'DD063', 'Đã giao'),
('PG055', '2024-06-20', 47000000.00, 'K013', 'DD084', 'Đã giao'),
('PG056', '2024-06-23', 79000000.00, 'K020', 'DD035', 'Đã giao'),
('PG057', '2024-06-26', 30500000.00, 'K004', 'DD016', 'Đã giao'),
('PG058', '2024-06-29', 68500000.00, 'K010', 'DD074', 'Chờ giao'),
('PG059', '2024-07-02', 39500000.00, 'K018', 'DD053', 'Đã giao'),
('PG060', '2024-07-05', 53000000.00, 'K006', 'DD032', 'Đã giao'),
('PG061', '2024-07-08', 27500000.00, 'K002', 'DD093', 'Đã giao'),
('PG062', '2024-07-11', 64000000.00, 'K011', 'DD020', 'Đã giao'),
('PG063', '2024-07-14', 71500000.00, 'K017', 'DD097', 'Chờ giao'),
('PG064', '2024-07-17', 32500000.00, 'K012', 'DD047', 'Đã giao'),
('PG065', '2024-07-20', 58500000.00, 'K019', 'DD057', 'Đã giao'),
('PG066', '2024-07-23', 45500000.00, 'K001', 'DD024', 'Đã giao'),
('PG067', '2024-07-26', 69000000.00, 'K015', 'DD071', 'Đã giao'),
('PG068', '2024-07-29', 29500000.00, 'K007', 'DD006', 'Chờ giao'),
('PG069', '2024-08-01', 51000000.00, 'K013', 'DD042', 'Đã giao'),
('PG070', '2024-08-04', 74000000.00, 'K020', 'DD090', 'Đã giao'),
('PG071', '2024-08-07', 36000000.00, 'K004', 'DD054', 'Đã giao'),
('PG072', '2024-08-10', 62500000.00, 'K010', 'DD077', 'Đã giao'),
('PG073', '2024-08-13', 49000000.00, 'K018', 'DD058', 'Chờ giao'),
('PG074', '2024-08-16', 75500000.00, 'K006', 'DD072', 'Đã giao'),
('PG075', '2024-08-19', 28000000.00, 'K002', 'DD087', 'Đã giao'),
('PG076', '2024-08-22', 60500000.00, 'K011', 'DD040', 'Đã giao'),
('PG077', '2024-08-25', 43000000.00, 'K017', 'DD092', 'Đã giao'),
('PG078', '2024-08-28', 78500000.00, 'K012', 'DD031', 'Chờ giao'),
('PG079', '2024-08-31', 30500000.00, 'K019', 'DD089', 'Đã giao'),
('PG080', '2024-09-03', 64000000.00, 'K001', 'DD044', 'Đã giao'),
('PG081', '2024-09-06', 49500000.00, 'K015', 'DD078', 'Đã giao'),
('PG082', '2024-09-09', 71500000.00, 'K007', 'DD096', 'Đã giao'),
('PG083', '2024-09-12', 34000000.00, 'K013', 'DD056', 'Chờ giao'),
('PG084', '2024-09-15', 59000000.00, 'K020', 'DD002', 'Đã giao'),
('PG085', '2024-09-18', 27500000.00, 'K004', 'DD036', 'Đã giao'),
('PG086', '2024-09-21', 70500000.00, 'K010', 'DD067', 'Đã giao'),
('PG087', '2024-09-24', 41500000.00, 'K018', 'DD098', 'Đã giao'),
('PG088', '2024-09-27', 63500000.00, 'K006', 'DD022', 'Đã giao'),
('PG089', '2024-09-30', 35000000.00, 'K002', 'DD051', 'Chờ giao'),
('PG090', '2024-10-03', 78500000.00, 'K011', 'DD079', 'Đã giao'),
('PG091', '2024-10-06', 29500000.00, 'K017', 'DD094', 'Đã giao'),
('PG092', '2024-10-09', 52500000.00, 'K012', 'DD045', 'Đã giao'),
('PG093', '2024-10-12', 67500000.00, 'K019', 'DD025', 'Đã giao'),
('PG094', '2024-10-15', 31500000.00, 'K001', 'DD088', 'Chờ giao'),
('PG095', '2024-10-18', 60500000.00, 'K015', 'DD062', 'Đã giao'),
('PG096', '2024-10-21', 78000000.00, 'K007', 'DD007', 'Đã giao'),
('PG097', '2024-10-24', 43500000.00, 'K013', 'DD083', 'Đã giao'),
('PG098', '2024-10-27', 69000000.00, 'K020', 'DD052', 'Đã giao'),
('PG099', '2024-10-30', 32500000.00, 'K004', 'DD099', 'Chờ giao'),
('PG100', '2024-11-02', 72000000.00, 'K010', 'DD063', 'Đã giao');

-- --------------------------------------------------------

--
-- Table structure for table `phieunhap`
--

CREATE TABLE `phieunhap` (
  `SoPN` varchar(20) NOT NULL,
  `NgayNhap` date NOT NULL,
  `TongTienNhap` decimal(18,2) DEFAULT NULL,
  `MaKho` varchar(20) NOT NULL,
  `SoDonMua` varchar(20) DEFAULT NULL,
  `TrangThai` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phieunhap`
--

INSERT INTO `phieunhap` (`SoPN`, `NgayNhap`, `TongTienNhap`, `MaKho`, `SoDonMua`, `TrangThai`) VALUES
('PN001', '2024-01-08', 25000000.00, 'K005', 'DM003', 'Đã nhập'),
('PN002', '2024-01-12', 76000000.00, 'K012', 'DM007', 'Chờ nhập'),
('PN003', '2024-01-15', 34000000.00, 'K018', 'DM015', 'Đã nhập'),
('PN004', '2024-01-18', 52000000.00, 'K004', 'DM009', 'Đã nhập'),
('PN005', '2024-01-20', 89500000.00, 'K010', 'DM022', 'Chờ nhập'),
('PN006', '2024-01-24', 47000000.00, 'K019', 'DM014', 'Đã nhập'),
('PN007', '2024-01-28', 65500000.00, 'K002', 'DM027', 'Đã nhập'),
('PN008', '2024-02-02', 31500000.00, 'K013', 'DM031', 'Chờ nhập'),
('PN009', '2024-02-05', 60000000.00, 'K017', 'DM045', 'Đã nhập'),
('PN010', '2024-02-07', 78500000.00, 'K008', 'DM052', 'Đã nhập'),
('PN011', '2024-02-10', 25000000.00, 'K016', 'DM011', 'Đã nhập'),
('PN012', '2024-02-13', 90500000.00, 'K009', 'DM066', 'Chờ nhập'),
('PN013', '2024-02-17', 33000000.00, 'K020', 'DM059', 'Đã nhập'),
('PN014', '2024-02-20', 72000000.00, 'K003', 'DM024', 'Đã nhập'),
('PN015', '2024-02-23', 45500000.00, 'K011', 'DM078', 'Đã nhập'),
('PN016', '2024-02-26', 89000000.00, 'K015', 'DM018', 'Chờ nhập'),
('PN017', '2024-03-02', 37000000.00, 'K006', 'DM083', 'Đã nhập'),
('PN018', '2024-03-05', 54000000.00, 'K014', 'DM040', 'Đã nhập'),
('PN019', '2024-03-09', 81500000.00, 'K007', 'DM095', 'Đã nhập'),
('PN020', '2024-03-12', 29500000.00, 'K001', 'DM020', 'Chờ nhập'),
('PN021', '2024-03-15', 61000000.00, 'K018', 'DM006', 'Đã nhập'),
('PN022', '2024-03-18', 48500000.00, 'K010', 'DM030', 'Đã nhập'),
('PN023', '2024-03-21', 93500000.00, 'K013', 'DM076', 'Đã nhập'),
('PN024', '2024-03-25', 72000000.00, 'K019', 'DM044', 'Chờ nhập'),
('PN025', '2024-03-28', 26500000.00, 'K004', 'DM055', 'Đã nhập'),
('PN026', '2024-04-01', 55000000.00, 'K012', 'DM036', 'Đã nhập'),
('PN027', '2024-04-04', 64000000.00, 'K020', 'DM050', 'Đã nhập'),
('PN028', '2024-04-07', 82000000.00, 'K011', 'DM002', 'Đã nhập'),
('PN029', '2024-04-10', 40500000.00, 'K005', 'DM021', 'Chờ nhập'),
('PN030', '2024-04-13', 97000000.00, 'K008', 'DM088', 'Đã nhập'),
('PN031', '2024-04-16', 34500000.00, 'K017', 'DM067', 'Đã nhập'),
('PN032', '2024-04-20', 56000000.00, 'K016', 'DM033', 'Đã nhập'),
('PN033', '2024-04-23', 76500000.00, 'K002', 'DM081', 'Đã nhập'),
('PN034', '2024-04-26', 31500000.00, 'K015', 'DM025', 'Chờ nhập'),
('PN035', '2024-04-29', 84500000.00, 'K009', 'DM099', 'Đã nhập'),
('PN036', '2024-05-02', 39500000.00, 'K006', 'DM010', 'Đã nhập'),
('PN037', '2024-05-05', 92000000.00, 'K014', 'DM057', 'Đã nhập'),
('PN038', '2024-05-08', 53000000.00, 'K001', 'DM012', 'Chờ nhập'),
('PN039', '2024-05-12', 78000000.00, 'K013', 'DM043', 'Đã nhập'),
('PN040', '2024-05-15', 25500000.00, 'K003', 'DM038', 'Đã nhập'),
('PN041', '2024-05-18', 60500000.00, 'K019', 'DM019', 'Đã nhập'),
('PN042', '2024-05-21', 87000000.00, 'K007', 'DM086', 'Chờ nhập'),
('PN043', '2024-05-24', 32000000.00, 'K018', 'DM064', 'Đã nhập'),
('PN044', '2024-05-28', 74000000.00, 'K010', 'DM008', 'Đã nhập'),
('PN045', '2024-05-31', 46500000.00, 'K017', 'DM071', 'Đã nhập'),
('PN046', '2024-06-03', 92500000.00, 'K011', 'DM100', 'Đã nhập'),
('PN047', '2024-06-06', 28000000.00, 'K016', 'DM039', 'Chờ nhập'),
('PN048', '2024-06-09', 51000000.00, 'K002', 'DM060', 'Đã nhập'),
('PN049', '2024-06-12', 83500000.00, 'K015', 'DM028', 'Đã nhập'),
('PN050', '2024-06-15', 39000000.00, 'K008', 'DM037', 'Đã nhập'),
('PN051', '2024-06-18', 64000000.00, 'K004', 'DM054', 'Đã nhập'),
('PN052', '2024-06-21', 97000000.00, 'K012', 'DM079', 'Chờ nhập'),
('PN053', '2024-06-24', 42000000.00, 'K020', 'DM017', 'Đã nhập'),
('PN054', '2024-06-28', 76500000.00, 'K006', 'DM032', 'Đã nhập'),
('PN055', '2024-07-01', 28500000.00, 'K014', 'DM041', 'Đã nhập'),
('PN056', '2024-07-04', 61000000.00, 'K019', 'DM005', 'Đã nhập'),
('PN057', '2024-07-07', 94500000.00, 'K001', 'DM068', 'Chờ nhập'),
('PN058', '2024-07-10', 35500000.00, 'K013', 'DM016', 'Đã nhập'),
('PN059', '2024-07-13', 79500000.00, 'K003', 'DM035', 'Đã nhập'),
('PN060', '2024-07-16', 51000000.00, 'K018', 'DM061', 'Đã nhập'),
('PN061', '2024-07-19', 87500000.00, 'K007', 'DM026', 'Chờ nhập'),
('PN062', '2024-07-22', 29500000.00, 'K010', 'DM085', 'Đã nhập'),
('PN063', '2024-07-25', 54500000.00, 'K017', 'DM090', 'Đã nhập'),
('PN064', '2024-07-28', 96500000.00, 'K016', 'DM056', 'Đã nhập'),
('PN065', '2024-07-31', 33500000.00, 'K009', 'DM075', 'Đã nhập'),
('PN066', '2024-08-03', 72500000.00, 'K002', 'DM065', 'Đã nhập'),
('PN067', '2024-08-06', 49500000.00, 'K015', 'DM046', 'Chờ nhập'),
('PN068', '2024-08-09', 81500000.00, 'K011', 'DM029', 'Đã nhập'),
('PN069', '2024-08-12', 36500000.00, 'K005', 'DM070', 'Đã nhập'),
('PN070', '2024-08-15', 90500000.00, 'K008', 'DM042', 'Đã nhập'),
('PN071', '2024-08-18', 52000000.00, 'K004', 'DM077', 'Chờ nhập'),
('PN072', '2024-08-21', 78500000.00, 'K012', 'DM013', 'Đã nhập'),
('PN073', '2024-08-24', 41000000.00, 'K020', 'DM048', 'Đã nhập'),
('PN074', '2024-08-27', 86500000.00, 'K006', 'DM063', 'Đã nhập'),
('PN075', '2024-08-30', 29500000.00, 'K014', 'DM021', 'Đã nhập'),
('PN076', '2024-09-02', 62500000.00, 'K019', 'DM089', 'Chờ nhập'),
('PN077', '2024-09-05', 93500000.00, 'K001', 'DM004', 'Đã nhập'),
('PN078', '2024-09-08', 36500000.00, 'K013', 'DM097', 'Đã nhập'),
('PN079', '2024-09-11', 74500000.00, 'K003', 'DM023', 'Đã nhập'),
('PN080', '2024-09-14', 28500000.00, 'K018', 'DM072', 'Chờ nhập'),
('PN081', '2024-09-17', 55500000.00, 'K007', 'DM034', 'Đã nhập'),
('PN082', '2024-09-20', 98500000.00, 'K010', 'DM053', 'Đã nhập'),
('PN083', '2024-09-23', 37500000.00, 'K017', 'DM087', 'Đã nhập'),
('PN084', '2024-09-26', 64500000.00, 'K016', 'DM058', 'Đã nhập'),
('PN085', '2024-09-29', 81500000.00, 'K002', 'DM093', 'Đã nhập'),
('PN086', '2024-10-02', 29500000.00, 'K015', 'DM007', 'Chờ nhập'),
('PN087', '2024-10-05', 70500000.00, 'K009', 'DM036', 'Đã nhập'),
('PN088', '2024-10-08', 98500000.00, 'K005', 'DM082', 'Đã nhập'),
('PN089', '2024-10-11', 35500000.00, 'K008', 'DM011', 'Đã nhập'),
('PN090', '2024-10-14', 87500000.00, 'K012', 'DM019', 'Chờ nhập'),
('PN091', '2024-10-17', 42000000.00, 'K020', 'DM062', 'Đã nhập'),
('PN092', '2024-10-20', 76500000.00, 'K006', 'DM028', 'Đã nhập'),
('PN093', '2024-10-23', 29500000.00, 'K014', 'DM084', 'Đã nhập'),
('PN094', '2024-10-26', 64500000.00, 'K019', 'DM050', 'Đã nhập'),
('PN095', '2024-10-29', 81500000.00, 'K001', 'DM032', 'Đã nhập'),
('PN096', '2024-11-01', 31500000.00, 'K013', 'DM098', 'Chờ nhập'),
('PN097', '2024-11-04', 60500000.00, 'K003', 'DM041', 'Đã nhập'),
('PN098', '2024-11-07', 96500000.00, 'K018', 'DM100', 'Đã nhập'),
('PN099', '2024-11-10', 33500000.00, 'K007', 'DM074', 'Đã nhập'),
('PN100', '2024-11-13', 72500000.00, 'K010', 'DM009', 'Đã nhập');

-- --------------------------------------------------------

--
-- Table structure for table `phieuthu`
--

CREATE TABLE `phieuthu` (
  `SoPT` varchar(20) NOT NULL,
  `NgayThu` date NOT NULL,
  `SoTienNop` decimal(18,2) DEFAULT NULL,
  `TenKH` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `TenQLKho` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `SoPG` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phieuthu`
--

INSERT INTO `phieuthu` (`SoPT`, `NgayThu`, `SoTienNop`, `TenKH`, `TenQLKho`, `SoPG`) VALUES
('PT001', '2024-01-10', 35000000.00, 'Nguyễn Văn Khách 01', 'Quan Ly Kho 1', 'PG001'),
('PT002', '2024-01-14', 72000000.00, 'Trần Thị Khách 02', 'Quan Ly Kho 2', 'PG002'),
('PT003', '2024-01-17', 48000000.00, 'Lê Văn Khách 03', 'Quan Ly Kho 3', 'PG003'),
('PT004', '2024-01-20', 82000000.00, 'Phạm Thị Khách 04', 'Quan Ly Kho 4', 'PG004'),
('PT005', '2024-01-24', 26000000.00, 'Hoàng Văn Khách 05', 'Quan Ly Kho 5', 'PG005'),
('PT006', '2024-01-27', 54000000.00, 'Nguyễn Thị Khách 06', 'Quan Ly Kho 6', 'PG006'),
('PT007', '2024-01-30', 91000000.00, 'Đặng Văn Khách 07', 'Quan Ly Kho 7', 'PG007'),
('PT008', '2024-02-03', 31500000.00, 'Vũ Thị Khách 08', 'Quan Ly Kho 8', 'PG008'),
('PT009', '2024-02-06', 65000000.00, 'Ngô Văn Khách 09', 'Quan Ly Kho 9', 'PG009'),
('PT010', '2024-02-09', 78000000.00, 'Bùi Thị Khách 10', 'Quan Ly Kho 10', 'PG010'),
('PT011', '2024-02-12', 28000000.00, 'Trịnh Văn Khách 11', 'Quan Ly Kho 11', 'PG011'),
('PT012', '2024-02-15', 59500000.00, 'Đoàn Thị Khách 12', 'Quan Ly Kho 12', 'PG012'),
('PT013', '2024-02-18', 86000000.00, 'Nguyễn Văn Khách 13', 'Quan Ly Kho 13', 'PG013'),
('PT014', '2024-02-21', 32500000.00, 'Phan Thị Khách 14', 'Quan Ly Kho 14', 'PG014'),
('PT015', '2024-02-24', 67500000.00, 'Nguyễn Văn Khách 15', 'Quan Ly Kho 15', 'PG015'),
('PT016', '2024-02-27', 43500000.00, 'Trần Thị Khách 16', 'Quan Ly Kho 16', 'PG016'),
('PT017', '2024-03-02', 79500000.00, 'Lê Văn Khách 17', 'Quan Ly Kho 17', 'PG017'),
('PT018', '2024-03-05', 36500000.00, 'Phạm Thị Khách 18', 'Quan Ly Kho 18', 'PG018'),
('PT019', '2024-03-08', 71000000.00, 'Hoàng Văn Khách 19', 'Quan Ly Kho 19', 'PG019'),
('PT020', '2024-03-11', 28500000.00, 'Nguyễn Thị Khách 20', 'Quan Ly Kho 20', 'PG020'),
('PT021', '2024-03-14', 64500000.00, 'Đặng Văn Khách 21', 'Quan Ly Kho 1', 'PG021'),
('PT022', '2024-03-17', 91500000.00, 'Vũ Thị Khách 22', 'Quan Ly Kho 2', 'PG022'),
('PT023', '2024-03-20', 37000000.00, 'Ngô Văn Khách 23', 'Quan Ly Kho 3', 'PG023'),
('PT024', '2024-03-23', 59500000.00, 'Bùi Thị Khách 24', 'Quan Ly Kho 4', 'PG024'),
('PT025', '2024-03-26', 88500000.00, 'Trịnh Văn Khách 25', 'Quan Ly Kho 5', 'PG025'),
('PT026', '2024-03-29', 31000000.00, 'Đoàn Thị Khách 26', 'Quan Ly Kho 6', 'PG026'),
('PT027', '2024-04-01', 62500000.00, 'Nguyễn Văn Khách 27', 'Quan Ly Kho 7', 'PG027'),
('PT028', '2024-04-04', 93500000.00, 'Phan Thị Khách 28', 'Quan Ly Kho 8', 'PG028'),
('PT029', '2024-04-07', 36500000.00, 'Nguyễn Văn Khách 29', 'Quan Ly Kho 9', 'PG029'),
('PT030', '2024-04-10', 69000000.00, 'Trần Thị Khách 30', 'Quan Ly Kho 10', 'PG030'),
('PT031', '2024-04-13', 42000000.00, 'Lê Văn Khách 31', 'Quan Ly Kho 11', 'PG031'),
('PT032', '2024-04-16', 74500000.00, 'Phạm Thị Khách 32', 'Quan Ly Kho 12', 'PG032'),
('PT033', '2024-04-19', 35500000.00, 'Hoàng Văn Khách 33', 'Quan Ly Kho 13', 'PG033'),
('PT034', '2024-04-22', 68000000.00, 'Nguyễn Thị Khách 34', 'Quan Ly Kho 14', 'PG034'),
('PT035', '2024-04-25', 40500000.00, 'Đặng Văn Khách 35', 'Quan Ly Kho 15', 'PG035'),
('PT036', '2024-04-28', 75500000.00, 'Vũ Thị Khách 36', 'Quan Ly Kho 16', 'PG036'),
('PT037', '2024-05-01', 29500000.00, 'Ngô Văn Khách 37', 'Quan Ly Kho 17', 'PG037'),
('PT038', '2024-05-04', 62500000.00, 'Bùi Thị Khách 38', 'Quan Ly Kho 18', 'PG038'),
('PT039', '2024-05-07', 89500000.00, 'Trịnh Văn Khách 39', 'Quan Ly Kho 19', 'PG039'),
('PT040', '2024-05-10', 35000000.00, 'Đoàn Thị Khách 40', 'Quan Ly Kho 20', 'PG040'),
('PT041', '2024-05-13', 83000000.00, 'Nguyễn Văn Khách 41', 'Quan Ly Kho 1', 'PG041'),
('PT042', '2024-05-16', 46500000.00, 'Trần Thị Khách 42', 'Quan Ly Kho 2', 'PG042'),
('PT043', '2024-05-19', 92000000.00, 'Lê Văn Khách 43', 'Quan Ly Kho 3', 'PG043'),
('PT044', '2024-05-22', 31000000.00, 'Phạm Thị Khách 44', 'Quan Ly Kho 4', 'PG044'),
('PT045', '2024-05-25', 67000000.00, 'Hoàng Văn Khách 45', 'Quan Ly Kho 5', 'PG045'),
('PT046', '2024-05-28', 49000000.00, 'Nguyễn Thị Khách 46', 'Quan Ly Kho 6', 'PG046'),
('PT047', '2024-05-31', 70500000.00, 'Đặng Văn Khách 47', 'Quan Ly Kho 7', 'PG047'),
('PT048', '2024-06-03', 84000000.00, 'Vũ Thị Khách 48', 'Quan Ly Kho 8', 'PG048'),
('PT049', '2024-06-06', 27500000.00, 'Ngô Văn Khách 49', 'Quan Ly Kho 9', 'PG049'),
('PT050', '2024-06-09', 61500000.00, 'Bùi Thị Khách 50', 'Quan Ly Kho 10', 'PG050'),
('PT051', '2024-06-12', 95500000.00, 'Trịnh Văn Khách 51', 'Quan Ly Kho 11', 'PG051'),
('PT052', '2024-06-15', 34000000.00, 'Đoàn Thị Khách 52', 'Quan Ly Kho 12', 'PG052'),
('PT053', '2024-06-18', 76500000.00, 'Nguyễn Văn Khách 53', 'Quan Ly Kho 13', 'PG053'),
('PT054', '2024-06-21', 42500000.00, 'Phan Thị Khách 54', 'Quan Ly Kho 14', 'PG054'),
('PT055', '2024-06-24', 89500000.00, 'Nguyễn Văn Khách 55', 'Quan Ly Kho 15', 'PG055'),
('PT056', '2024-06-27', 35500000.00, 'Trần Thị Khách 56', 'Quan Ly Kho 16', 'PG056'),
('PT057', '2024-06-30', 72000000.00, 'Lê Văn Khách 57', 'Quan Ly Kho 17', 'PG057'),
('PT058', '2024-07-03', 46000000.00, 'Phạm Thị Khách 58', 'Quan Ly Kho 18', 'PG058'),
('PT059', '2024-07-06', 91000000.00, 'Hoàng Văn Khách 59', 'Quan Ly Kho 19', 'PG059'),
('PT060', '2024-07-09', 28500000.00, 'Nguyễn Thị Khách 60', 'Quan Ly Kho 20', 'PG060'),
('PT061', '2024-07-12', 64000000.00, 'Đặng Văn Khách 61', 'Quan Ly Kho 1', 'PG061'),
('PT062', '2024-07-15', 53000000.00, 'Vũ Thị Khách 62', 'Quan Ly Kho 2', 'PG062'),
('PT063', '2024-07-18', 87500000.00, 'Ngô Văn Khách 63', 'Quan Ly Kho 3', 'PG063'),
('PT064', '2024-07-21', 32000000.00, 'Bùi Thị Khách 64', 'Quan Ly Kho 4', 'PG064'),
('PT065', '2024-07-24', 69500000.00, 'Trịnh Văn Khách 65', 'Quan Ly Kho 5', 'PG065'),
('PT066', '2024-07-27', 48500000.00, 'Đoàn Thị Khách 66', 'Quan Ly Kho 6', 'PG066'),
('PT067', '2024-07-30', 93000000.00, 'Nguyễn Văn Khách 67', 'Quan Ly Kho 7', 'PG067'),
('PT068', '2024-08-02', 36000000.00, 'Phan Thị Khách 68', 'Quan Ly Kho 8', 'PG068'),
('PT069', '2024-08-05', 81500000.00, 'Nguyễn Văn Khách 69', 'Quan Ly Kho 9', 'PG069'),
('PT070', '2024-08-08', 29000000.00, 'Trần Thị Khách 70', 'Quan Ly Kho 10', 'PG070'),
('PT071', '2024-08-11', 57000000.00, 'Lê Văn Khách 71', 'Quan Ly Kho 11', 'PG071'),
('PT072', '2024-08-14', 74500000.00, 'Phạm Thị Khách 72', 'Quan Ly Kho 12', 'PG072'),
('PT073', '2024-08-17', 41000000.00, 'Hoàng Văn Khách 73', 'Quan Ly Kho 13', 'PG073'),
('PT074', '2024-08-20', 88500000.00, 'Nguyễn Thị Khách 74', 'Quan Ly Kho 14', 'PG074'),
('PT075', '2024-08-23', 36500000.00, 'Đặng Văn Khách 75', 'Quan Ly Kho 15', 'PG075'),
('PT076', '2024-08-26', 63500000.00, 'Vũ Thị Khách 76', 'Quan Ly Kho 16', 'PG076'),
('PT077', '2024-08-29', 49500000.00, 'Ngô Văn Khách 77', 'Quan Ly Kho 17', 'PG077'),
('PT078', '2024-09-01', 97000000.00, 'Bùi Thị Khách 78', 'Quan Ly Kho 18', 'PG078'),
('PT079', '2024-09-04', 34000000.00, 'Trịnh Văn Khách 79', 'Quan Ly Kho 19', 'PG079'),
('PT080', '2024-09-07', 72000000.00, 'Đoàn Thị Khách 80', 'Quan Ly Kho 20', 'PG080'),
('PT081', '2024-09-10', 27500000.00, 'Nguyễn Văn Khách 81', 'Quan Ly Kho 1', 'PG081'),
('PT082', '2024-09-13', 64500000.00, 'Phan Thị Khách 82', 'Quan Ly Kho 2', 'PG082'),
('PT083', '2024-09-16', 92500000.00, 'Nguyễn Văn Khách 83', 'Quan Ly Kho 3', 'PG083'),
('PT084', '2024-09-19', 31000000.00, 'Trần Thị Khách 84', 'Quan Ly Kho 4', 'PG084'),
('PT085', '2024-09-22', 56500000.00, 'Lê Văn Khách 85', 'Quan Ly Kho 5', 'PG085'),
('PT086', '2024-09-25', 80500000.00, 'Phạm Thị Khách 86', 'Quan Ly Kho 6', 'PG086'),
('PT087', '2024-09-28', 43500000.00, 'Hoàng Văn Khách 87', 'Quan Ly Kho 7', 'PG087'),
('PT088', '2024-10-01', 75500000.00, 'Nguyễn Thị Khách 88', 'Quan Ly Kho 8', 'PG088'),
('PT089', '2024-10-04', 32000000.00, 'Đặng Văn Khách 89', 'Quan Ly Kho 9', 'PG089'),
('PT090', '2024-10-07', 58500000.00, 'Vũ Thị Khách 90', 'Quan Ly Kho 10', 'PG090'),
('PT091', '2024-10-10', 94000000.00, 'Ngô Văn Khách 91', 'Quan Ly Kho 11', 'PG091'),
('PT092', '2024-10-13', 37500000.00, 'Bùi Thị Khách 92', 'Quan Ly Kho 12', 'PG092'),
('PT093', '2024-10-16', 61000000.00, 'Trịnh Văn Khách 93', 'Quan Ly Kho 13', 'PG093'),
('PT094', '2024-10-19', 84500000.00, 'Đoàn Thị Khách 94', 'Quan Ly Kho 14', 'PG094'),
('PT095', '2024-10-22', 29000000.00, 'Nguyễn Văn Khách 95', 'Quan Ly Kho 15', 'PG095'),
('PT096', '2024-10-25', 66500000.00, 'Phan Thị Khách 96', 'Quan Ly Kho 16', 'PG096'),
('PT097', '2024-10-28', 49500000.00, 'Nguyễn Văn Khách 97', 'Quan Ly Kho 17', 'PG097'),
('PT098', '2024-10-31', 73000000.00, 'Trần Thị Khách 98', 'Quan Ly Kho 18', 'PG098'),
('PT099', '2024-11-03', 36500000.00, 'Lê Văn Khách 99', 'Quan Ly Kho 19', 'PG099'),
('PT100', '2024-11-06', 91500000.00, 'Phạm Thị Khách 100', 'Quan Ly Kho 20', 'PG100');

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `id` int NOT NULL,
  `masanpham` varchar(30) NOT NULL,
  `tensanpham` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `gianhap` int NOT NULL,
  `giaban` int NOT NULL,
  `tonkho` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id`, `masanpham`, `tensanpham`, `gianhap`, `giaban`, `tonkho`) VALUES
(1, 'DT-OPPO-RN5', 'Dien Thoai Oppo Reno5 Marvel 1', 8590000, 9190000, 200),
(2, 'DT-SAMSUNG-ZF3256', 'Dien Thoai Samsung Galaxy Z Fold3 5G 256GB', 37990000, 41990000, 2),
(3, 'DT-SAMSUNG-ZF3512', 'Dien Thoai Samsung Galaxy Z Fold3 5G 512GB', 38990000, 43990000, 10),
(4, 'DT-XIAOMI-11LNE', 'Dien Thoai Xiaomi 11 Lite 5G NE', 9000000, 9490000, 5),
(7, 'TN-AIRPODKD', 'Tai nghe Bluetooth AirPods Pro Wireless Charge Apple MWP22', 4590000, 6870000, 20),
(8, 'TN-BEATSST3KD', 'Tai nghe chup tai Beats Studio3 Wireless MX422/ MX432', 5900000, 7100000, 5),
(9, 'TNH-SANDISK200', 'The nho MicroSD 200 GB SanDisk Class 10', 889000, 1110000, 100),
(10, 'DT-SAMSUNGZF3256', 'Dien Thoai Samsung Galaxy Z Flip3 5G 256GB', 19800000, 22000000, 5),
(17, 'LT-DELLVOSTRO5581', 'LAPTOP DELL VOSTRO 5581 8GB RAM 256BG SSD NVIDIA RTX 3080', 22980000, 25990000, 7),
(18, '1', '1', 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `reset_token`, `token_expiry`) VALUES
(1, 'admin', 'vankhai20003k@gmail.com', '$2y$10$wWLaDvHJJ1vC4EIH0vj7re0jNcEyD1LJD/cobqskyD/rmfuB6E8Fq', '2021-10-14 08:39:15', NULL, NULL),
(2, 'vantoan', NULL, '$2y$10$0BrxTAlYMC3VLv2aJnrp3uLpzyIMAuTmuSkIgfKXaoOyccKUbFBJK', '2021-10-15 09:49:19', NULL, NULL),
(3, 'nhom9', NULL, '$2y$10$WIhC1TdSJV1Q5imU2qrlXurOYqMBRoJSW5g5ADyNdcxseIl.AKUJ6', '2021-10-16 04:50:46', NULL, NULL),
(4, 'tuiii', NULL, '$2y$10$/D1VavdrOVnrX0q1amLNl.NV2swlEhAWWlJf95Rq7N74jS0DEOJbu', '2021-10-16 09:43:06', NULL, NULL),
(5, 'thuthu', NULL, '$2y$10$M2W2wUhNtIQQ0kAc7ONNL.WFu7M5opsqKnlJP/QpZCx9iluoAJwCS', '2021-10-17 07:48:59', NULL, NULL),
(6, 'vncon', NULL, '$2y$10$1Mzg7YbwEcoXwBl2XWPVj.Y5jTyGAiHNHG1uiy6h5GTBkBy4CxWnO', '2021-10-18 21:43:31', NULL, NULL),
(7, 'dellnhe', NULL, '$2y$10$Ih50yE2TLEm8To0P9n8VEegW4vHjNQJgHoXTf3rmtJ9Rg7J5lPTOq', '2021-10-19 09:20:21', NULL, NULL),
(8, 'vn', NULL, '$2y$10$bNotqDCnGPMDjJxgxrRG7eO5S8FcYJZCJY6yUM9QSGtb3pkuZ6sjm', '2021-10-20 02:04:51', NULL, NULL),
(9, 'tamtam', NULL, '$2y$10$SVQc1GLpsCguoa4TakfzAeSfr5UhiXhP/O0v6bmuU/iyal52EZ0Fe', '2021-10-21 03:14:54', NULL, NULL),
(10, 'tung1234', NULL, '$2y$10$msqrtKBLvLCBecRgBqvDy.HBWhj5YGKKY0xHsWcTAnIM0rxqW28x2', '2021-10-21 03:16:52', NULL, NULL),
(11, 'admin213', NULL, '$2y$10$qdd5KC5s/PCoaDdcf0qu4eRAh9PRm/Y3CVuFy5lzZS2trc27r5Z8m', '2025-09-26 22:24:00', NULL, NULL),
(12, '123', NULL, '$2y$10$PxhNWZxJiCcbrd8kwhFZIOosQVrUp7eemV9AQ86WCLwjXzLeFLIau', '2025-09-30 21:02:16', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaitro`
--

CREATE TABLE `vaitro` (
  `MaVaiTro` int NOT NULL,
  `TenVaiTro` varchar(50) NOT NULL,
  `MoTa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vaitro`
--

INSERT INTO `vaitro` (`MaVaiTro`, `TenVaiTro`, `MoTa`) VALUES
(1, 'Quản trị', 'Quyền quản trị viên'),
(2, 'Khách hàng', 'Quyền khách hàng');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dondat`
--
ALTER TABLE `dondat`
  ADD PRIMARY KEY (`SoDonDat`),
  ADD KEY `MaKH` (`MaKH`);

--
-- Indexes for table `dongdat`
--
ALTER TABLE `dongdat`
  ADD PRIMARY KEY (`SoDonDat`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `donggiao`
--
ALTER TABLE `donggiao`
  ADD PRIMARY KEY (`SoPG`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `dongmua`
--
ALTER TABLE `dongmua`
  ADD PRIMARY KEY (`SoDonMua`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `dongnhap`
--
ALTER TABLE `dongnhap`
  ADD PRIMARY KEY (`SoPN`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `donmua`
--
ALTER TABLE `donmua`
  ADD PRIMARY KEY (`SoDonMua`),
  ADD KEY `MaNCC` (`MaNCC`);

--
-- Indexes for table `hang`
--
ALTER TABLE `hang`
  ADD PRIMARY KEY (`MaHang`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKH`);

--
-- Indexes for table `kho`
--
ALTER TABLE `kho`
  ADD PRIMARY KEY (`MaKho`);

--
-- Indexes for table `khohang`
--
ALTER TABLE `khohang`
  ADD PRIMARY KEY (`MaKho`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`TenDangNhap`),
  ADD KEY `fk_nguoidung_vaitro` (`MaVaiTro`);

--
-- Indexes for table `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`MaNCC`);

--
-- Indexes for table `phieuchi`
--
ALTER TABLE `phieuchi`
  ADD PRIMARY KEY (`SoPC`),
  ADD KEY `SoPN` (`SoPN`);

--
-- Indexes for table `phieugiao`
--
ALTER TABLE `phieugiao`
  ADD PRIMARY KEY (`SoPG`),
  ADD KEY `MaKho` (`MaKho`),
  ADD KEY `SoDonDat` (`SoDonDat`);

--
-- Indexes for table `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`SoPN`),
  ADD KEY `MaKho` (`MaKho`),
  ADD KEY `SoDonMua` (`SoDonMua`);

--
-- Indexes for table `phieuthu`
--
ALTER TABLE `phieuthu`
  ADD PRIMARY KEY (`SoPT`),
  ADD KEY `SoPG` (`SoPG`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaitro`
--
ALTER TABLE `vaitro`
  ADD PRIMARY KEY (`MaVaiTro`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vaitro`
--
ALTER TABLE `vaitro`
  MODIFY `MaVaiTro` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dondat`
--
ALTER TABLE `dondat`
  ADD CONSTRAINT `dondat_ibfk_1` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`);

--
-- Constraints for table `dongdat`
--
ALTER TABLE `dongdat`
  ADD CONSTRAINT `dongdat_ibfk_1` FOREIGN KEY (`SoDonDat`) REFERENCES `dondat` (`SoDonDat`),
  ADD CONSTRAINT `dongdat_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang` (`MaHang`);

--
-- Constraints for table `donggiao`
--
ALTER TABLE `donggiao`
  ADD CONSTRAINT `donggiao_ibfk_1` FOREIGN KEY (`SoPG`) REFERENCES `phieugiao` (`SoPG`),
  ADD CONSTRAINT `donggiao_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang` (`MaHang`);

--
-- Constraints for table `dongmua`
--
ALTER TABLE `dongmua`
  ADD CONSTRAINT `dongmua_ibfk_1` FOREIGN KEY (`SoDonMua`) REFERENCES `donmua` (`SoDonMua`),
  ADD CONSTRAINT `dongmua_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang` (`MaHang`);

--
-- Constraints for table `dongnhap`
--
ALTER TABLE `dongnhap`
  ADD CONSTRAINT `dongnhap_ibfk_1` FOREIGN KEY (`SoPN`) REFERENCES `phieunhap` (`SoPN`),
  ADD CONSTRAINT `dongnhap_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang` (`MaHang`);

--
-- Constraints for table `donmua`
--
ALTER TABLE `donmua`
  ADD CONSTRAINT `donmua_ibfk_1` FOREIGN KEY (`MaNCC`) REFERENCES `nhacungcap` (`MaNCC`);

--
-- Constraints for table `khohang`
--
ALTER TABLE `khohang`
  ADD CONSTRAINT `khohang_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `khohang_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang` (`MaHang`);

--
-- Constraints for table `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD CONSTRAINT `fk_nguoidung_vaitro` FOREIGN KEY (`MaVaiTro`) REFERENCES `vaitro` (`MaVaiTro`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `phieuchi`
--
ALTER TABLE `phieuchi`
  ADD CONSTRAINT `phieuchi_ibfk_1` FOREIGN KEY (`SoPN`) REFERENCES `phieunhap` (`SoPN`);

--
-- Constraints for table `phieugiao`
--
ALTER TABLE `phieugiao`
  ADD CONSTRAINT `phieugiao_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `phieugiao_ibfk_2` FOREIGN KEY (`SoDonDat`) REFERENCES `dondat` (`SoDonDat`);

--
-- Constraints for table `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `phieunhap_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `phieunhap_ibfk_2` FOREIGN KEY (`SoDonMua`) REFERENCES `donmua` (`SoDonMua`);

--
-- Constraints for table `phieuthu`
--
ALTER TABLE `phieuthu`
  ADD CONSTRAINT `phieuthu_ibfk_1` FOREIGN KEY (`SoPG`) REFERENCES `phieugiao` (`SoPG`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
