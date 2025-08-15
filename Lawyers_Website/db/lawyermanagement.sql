-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 08:36 AM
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
-- Database: `lawyermanagement`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment_booking`
--

CREATE TABLE `appointment_booking` (
  `booking_id` int(11) NOT NULL,
  `date` varchar(20) NOT NULL,
  `description` varchar(300) NOT NULL,
  `client_name` varchar(200) NOT NULL,
  `client_email` varchar(300) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `law_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment_booking`
--

INSERT INTO `appointment_booking` (`booking_id`, `date`, `description`, `client_name`, `client_email`, `time`, `status`, `user_id`, `law_id`) VALUES
(1, '2025-08-07', 'Hye Sir! I want to Meet You.', 'waqas', 'waqasmultan230@gmail.com', '2025-08-04 06:01:32', 'Accepted', 2, 1),
(2, '2025-08-26', '', 'Waqas', 'waqasmultan230@gmail.com', '2025-08-04 04:54:14', 'pending', 2, 2),
(3, '2025-09-04', 'hi1', 'Waqas', 'waqasmultan230@gmail.com', '2025-08-04 05:04:14', 'pending', 2, 2),
(4, '2025-08-26', 'hi1', 'Waqas', 'waqasmultan230@gmail.com', '2025-08-04 05:53:38', 'Rejected', 2, 1),
(5, '2025-08-24', 'hi', 'Waqas', 'waqasmultan230@gmail.com', '2025-08-04 07:54:15', 'pending', 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `contact_form`
--

CREATE TABLE `contact_form` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_form`
--

INSERT INTO `contact_form` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, 'Mudassir Sheikh', 'lumuvor@gmail.com', 'legal case', 'lkjhgfdsa', '2025-07-29 16:53:56'),
(2, '....', '.....@gmail.com', '...', '.....', '2025-07-30 04:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer`
--

CREATE TABLE `lawyer` (
  `lawyer_id` int(11) NOT NULL,
  `first_name` varchar(200) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `contact_Number` varchar(15) NOT NULL,
  `university_College` varchar(100) NOT NULL,
  `degree` varchar(100) NOT NULL,
  `passing_year` varchar(100) NOT NULL,
  `full_address` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `zip_code` varchar(50) NOT NULL,
  `practise_Length` varchar(100) NOT NULL,
  `case_handle` varchar(500) NOT NULL,
  `speciality` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `image` varchar(150) NOT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `lawyer`
--

INSERT INTO `lawyer` (`lawyer_id`, `first_name`, `last_name`, `email`, `password`, `contact_Number`, `university_College`, `degree`, `passing_year`, `full_address`, `city`, `zip_code`, `practise_Length`, `case_handle`, `speciality`, `role`, `image`, `status`) VALUES
(1, 'Mudassir', 'Shiekh', 'mudassir@gmail.com', 'lawyer1', '03211234567', 'karachi uni', 'LLB', '2014', 'Landhi,Karachi', 'Karachi', '2222', '1-5 years', 'Criminal matter, Civil matter', 'Criminal Law', 'lawyer', '1.jpg', 'approved'),
(2, 'Ali', 'Khan', 'ali@gmail.com', 'lawyer2', '03212345678', 'graduate college', 'LLB', '2011', 'Bahawalpur', 'Bahawalpur', '2222', '1-5 years', 'Company law, Contract law, Commercial matter', 'Commercial Law', 'lawyer', '2.jpg', 'approved'),
(3, 'Urwa', 'Khan', 'urwa@gmail.com', 'lawyer3', '03012345678', 'karachi uni', 'LLM', '2016', 'Johar Town Lahore', 'Lahore', '2132', '6-10 years', 'Information Technology, Family Law, Religious Matter', 'Family Law', 'lawyer', '3.jpg', 'approved'),
(4, 'Tina', 'Jhon', 'tina@gmail.com', 'lawyer4', '3213322098283', 'Cambarage uni', 'LLB', '2005', 'Street #01 ,London Uk', 'Karachi', '3333', '1-5 years', 'Criminal matter, Civil matter', 'Taxation Law', 'lawyer', 'lawyer4.png', 'approved'),
(5, 'Safdar', 'Ali', 'safdar@gmail.com', 'lawyer5', '92173327648179', 'karachi uni', 'LLM', '2006', 'Shalamar Town Lahore Punjab Pakistan', 'Lahore', '2222', '6-10 years', 'Writ Jurisdiction, Company law', 'Property Law', 'lawyer', 'lawyer5.png', 'approved'),
(6, 'Alina', 'Dhan', 'alina@gmail.com', 'lawyer6', '217378237922', 'Sir Syed Uni Karachi', 'LLB', '2007', 'Malir Cantt Karachi', 'Karachi', '3333', '11-15 years', 'Contract law, Commercial matter', 'Labour Law', 'lawyer', 'lawyer6.png', NULL),
(7, 'Hayyan', 'Jordan', 'hayyan@gmail.com', 'lawyer7', '093410807348', 'NED uni Karachi', 'LLM', '2008', 'Gulsahn Hadeed Town Karachi', 'Karachi', '3333', '16-20 years', 'Construction law, Information Technology', 'Investment Law', 'lawyer', 'lawyer7.png', NULL),
(8, 'Daina', 'Jan', 'daina@gmail.com', 'lawyer8', '023983804370', 'Cambarage uni', 'LLM', '2009', 'Street #06 Islamabad', 'Islamabad', '2132', 'Most Senior', 'Family Law, Religious Matter', 'Religious Law', 'lawyer', 'lawyer8.png', NULL),
(9, 'Kaleeem', 'Khizar', 'kaleem@gmail.com', 'lawyer9', '912783713434', 'Cambarage uni', 'LLB', '2010', 'Main Road Near Railway Station Multan', 'Multan', '2344', '1-5 years', 'Investment Matter, Labour Law', 'Family Law', 'lawyer', 'lawyer9.png', NULL),
(10, 'Jamina', 'Sr', 'jamina@gmail.com', 'lawyer10', '109734806873', 'Lahore Uni', 'LLM', '2011', 'near Cricket Stadium Rawalpindi', 'Rawalpindi', '1234', '6-10 years', 'Property Law, Taxation Matter', 'IT Law', 'lawyer', 'lawyer10.png', NULL),
(11, 'Tahir', 'Ameen', 'tahir@gmail.com', 'lawyer11', '81692313703', 'Allama Iqbal UNi', 'LLB', '2012', 'Main Road Sahiwal', 'Sahiwal', '2233', '11-15 years', 'Construction law, Others', 'Construction Law', 'lawyer', 'lawyer11.png', NULL),
(12, 'Anaya', 'Ali', 'anaya@gmail.com', 'lawyer12', '0127831934', 'IUB', 'LLM', '2013', 'Uni chowk Bahawalpur', 'Bahawalpur', '2222', '16-20 years', 'Contract law, Commercial matter', 'Commercial Law', 'lawyer', 'lawyer12.png', NULL),
(13, 'Anas', 'Ali', 'anas@gmail.com', 'lawyer13', '19278163231', 'karachi uni', 'LLM', '2014', 'Shahra E Faisal Karachi', 'Karachi', '3333', '1-5 years', 'Company law, Contract law', 'Contract Law', 'lawyer', 'lawyer13.png', NULL),
(14, 'Ubaid', 'Khan', 'ubaid@gmail.com', 'lawyer14', '09123718132', 'Leads College', 'LLB', '2015', 'City Town Fort Abbas', 'Bahawalnagar', '1234', '11-15 years', 'Writ Jurisdiction, Company law', 'Company Law', 'lawyer', 'lawyer14.png', NULL),
(15, 'Maria', 'Shahzadi', 'maria@gmail.com', 'lawyer15', '01273914343', 'Punjab Uni', 'LLM', '2016', 'Near Badshahi Mosque Lahore', 'Lahore', '2344', '16-20 years', 'Civil matter, Writ Jurisdiction', 'Writ Jurisdiction', 'lawyer', 'lawyer15.png', NULL),
(16, 'Aliya', 'Javed', 'aliya@gmail.com', 'lawyer16', '092798946378', 'Punjab College Lahore', 'LLB', '2017', 'Bahriya Town Lahore', 'Lahore', '2222', 'Most Senior', 'Criminal matter, Civil matter', 'Civil Law', 'lawyer', 'lawyer16.png', NULL),
(17, 'Anwar', 'Ali', 'anwar@gmail.com', 'lawyer17', '013974734897', 'Jinnah Science College', 'LLB', '2018', 'DHA Bahawalpur', 'Bahawalpur', '2344', '1-5 years', 'Criminal matter, Others', 'Criminal Law', 'lawyer', 'lawyer17.png', NULL),
(18, 'Shafique', 'Ahmad', 'shafique@gmail.com', 'lawyer18', '029329849293', 'graduate college', 'LLB', '2016', 'Main Road Bahawalnagar', 'Bahawalnagar', '2233', '1-5 years', 'Criminal matter, Contract law, Commercial matter', 'Contract Law', 'lawyer', 'lawyer18.png', NULL),
(19, 'Junaid', 'Ali', 'junaid@gmail.com', 'lawyer19', '032184823883', 'karachi uni', 'LLM', '2013', 'DHA Phase VIII Karachi', 'Karachi', '3333', '6-10 years', 'Family Law, Religious Matter', 'Family Law', 'lawyer', 'lawyer19.png', NULL),
(20, 'Ikram', 'Khan', 'ikram@gmail.com', 'lawyer20', '03238483994', 'Cambarage uni', 'LLM', '2012', 'Main Road Near Railway Station Multan', 'Multan', '2132', '6-10 years', 'Civil matter, Labour Law, Property Law', 'Property Law', 'lawyer', 'lawyer20.png', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `practice_areas`
--

CREATE TABLE `practice_areas` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `speciality` varchar(255) NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `practice_areas`
--

INSERT INTO `practice_areas` (`id`, `title`, `description`, `speciality`, `image`) VALUES
(1, 'Crimnal Law', 'Representation in criminal trials, investigations, and appeals to protect your legal rights.', 'Criminal Law', '../website/assets/img/legalser1.png'),
(2, 'Civil Law', 'Resolving disputes between individuals or organizations over rights, obligations, and liability.', 'Civil Law', '../website/assets/img/legal/ser2.png'),
(3, 'Writ Jurisdiction', 'Handling writ petitions before High Courts for enforcement of fundamental rights and duties.', 'Writ Jurisdiction', '../website/assets/img/legal/ser3.png'),
(4, 'Company Law', 'Legal services related to corporate governance, mergers, compliance, and business regulations.', 'Company Law', '../website/assets/img/legal/ser4.png'),
(5, 'Contract Law', 'Drafting, reviewing, and litigating contracts to protect your business and legal interests.', 'Contract Law', '../website/assets/img/legal/ser5.png'),
(6, 'Commercial Law', 'Legal services for trade, commerce, sales, and business transactions both locally and globally.', 'Commercial Law', '../website/assets/img/legal/ser6.png'),
(7, 'Construction Law', 'Guidance in construction agreements, delays, defects, and legal disputes in the building industry.', 'Construction Law', '../website/assets/img/legal/ser7.png'),
(8, 'IT Law', 'Covering cyber law, data privacy, digital frauds, and technology-related legal matters.', 'IT Law', '../website/assets/img/legal/ser8.png'),
(9, 'Family Law', 'Support in divorce, child custody, domestic violence, maintenance, and inheritance disputes.', 'Family Law', '../website/assets/img/legal/ser9.png'),
(10, 'Religious Law', 'Advising on legal matters related to religious practices, laws, and community obligations.', 'Religious Law', '../website/assets/img/legal/ser10.png'),
(11, 'Investment Law', 'Covering foreign investment laws, regulatory compliance, and dispute resolution.', 'Investment Law', '../website/assets/img/legal/ser11.png'),
(12, 'Labour Law', 'Legal help in employment contracts, termination, workplace safety, and workers’ rights.', 'Labour Law', '../website/assets/img/legal/ser12.png'),
(13, 'Property Law', 'Property ownership, transfer, tenancy disputes, and legal titles handled professionally.', 'Property Law', '../website/assets/img/legal/ser13.png'),
(14, 'Taxation Law', 'Assistance with income tax, sales tax, corporate tax filings, audits, and tax litigation.', 'Taxation Law', '../website/assets/img/legal/ser14.png');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `review` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `user_name`, `review`, `created_at`) VALUES
(1, 2, 'Owais Aslam', 'this website is amazing', '2025-08-11 11:08:33'),
(2, 2, 'Owais Aslam', 'i love this', '2025-08-11 11:08:53');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `u_id` int(11) NOT NULL,
  `first_Name` varchar(100) NOT NULL,
  `last_Name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `city` varchar(100) NOT NULL,
  `zipcode` int(11) NOT NULL,
  `role` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`u_id`, `first_Name`, `last_Name`, `email`, `password`, `phone`, `address`, `city`, `zipcode`, `role`) VALUES
(1, 'Waqas', 'Munir', 'waqasmultan230@gmail.com', 'admin1', '03215464270', 'Bahawalpur', 'Karachi', 3333, 'admin'),
(2, 'Owais', 'Aslam', 'owais@gmail.com', 'user12', '03123456789', 'PECHS block-6 Shahra-e-faisal Karachi', 'Karachi', 3333, 'user'),
(3, 'hamza', 'ansari', 'hamzaasari@gmail.com', 'hamza123', '03370333208', 'Area 4/d, street 65, house 1,landhi 6,karachi', 'Karachi', 1231, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment_booking`
--
ALTER TABLE `appointment_booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_lawyer` (`law_id`);

--
-- Indexes for table `contact_form`
--
ALTER TABLE `contact_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lawyer`
--
ALTER TABLE `lawyer`
  ADD PRIMARY KEY (`lawyer_id`);

--
-- Indexes for table `practice_areas`
--
ALTER TABLE `practice_areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment_booking`
--
ALTER TABLE `appointment_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_form`
--
ALTER TABLE `contact_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lawyer`
--
ALTER TABLE `lawyer`
  MODIFY `lawyer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `practice_areas`
--
ALTER TABLE `practice_areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment_booking`
--
ALTER TABLE `appointment_booking`
  ADD CONSTRAINT `fk_lawyer` FOREIGN KEY (`law_id`) REFERENCES `lawyer` (`lawyer_id`),
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`u_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
