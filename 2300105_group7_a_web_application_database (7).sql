-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2025 at 05:24 AM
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
-- Database: `2300105_group7_a_web_application_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_accounts`
--

CREATE TABLE `group7_a_accounts` (
  `user_id` int(11) NOT NULL,
  `sex` varchar(20) NOT NULL,
  `email_address` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `cellphone_number` varchar(20) DEFAULT NULL,
  `date_created` datetime DEFAULT current_timestamp(),
  `previleges` int(2) DEFAULT NULL,
  `address_postal` varchar(250) DEFAULT NULL,
  `address_province` varchar(250) DEFAULT NULL,
  `address_city_municipality` varchar(250) DEFAULT NULL,
  `address_barangay` varchar(250) DEFAULT NULL,
  `address_purok_village` varchar(250) DEFAULT NULL,
  `address_street_address` varchar(250) DEFAULT NULL,
  `first_name` varchar(250) NOT NULL,
  `middle_name` varchar(250) DEFAULT 'None',
  `last_name` varchar(250) NOT NULL,
  `suffix` varchar(250) DEFAULT 'None',
  `birthdate` date DEFAULT NULL,
  `image_signature` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_accounts`
--

INSERT INTO `group7_a_accounts` (`user_id`, `sex`, `email_address`, `password`, `cellphone_number`, `date_created`, `previleges`, `address_postal`, `address_province`, `address_city_municipality`, `address_barangay`, `address_purok_village`, `address_street_address`, `first_name`, `middle_name`, `last_name`, `suffix`, `birthdate`, `image_signature`) VALUES
(2076, 'Female', 'wensamwar5@gmail.com', '123', '+639171234567', '2025-04-07 07:54:20', 0, '6100', 'Negros Occidental', 'Bacolod', 'Tangub', 'San Lorenzo Homes', 'Block 10 Lot 7 Phase 1', 'Owen', 'Belonio', 'Lindo', '', '2003-04-21', NULL),
(2077, 'Male', 'paolo123@gmail.com', '234', '+639251234567', '2025-04-07 07:55:42', 0, '6100', 'Negros Occidental', 'Bacolod', 'Alijis', 'Greensville 1', 'Block 1', 'Juan Paolo', 'Ramirez', 'Rathbun', '', '2004-09-13', NULL),
(2078, 'female', 'diana123@usls.edu.ph', '345', '+639321234567', '2025-04-07 07:56:57', 0, '6100', 'Negros Occidental', 'Bacolod', 'Estefania', 'Greensville 1', 'Block 1', 'Diana', '', 'Stefanscu', '', '2005-01-30', NULL),
(2079, 'male', 'xatarahGoopio@gmail.com', '456', '+639491234567', '2025-04-07 07:58:30', 0, '6100', 'Negros Occidental', 'Bacolod', 'Fortune Towne', 'Estefania Village', 'Block 9', 'Xatarah', '', 'Goopio', '', '2003-12-07', NULL),
(2090, 'male', 'sc30@gmail.com', '890', NULL, '2025-04-14 07:47:03', 0, '6100', 'Negros Occidental', 'Bacolod', 'Banago', '1', '1', 'Zeo', '', 'Balatayo', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_affiliations`
--

CREATE TABLE `group7_a_affiliations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `affiliation` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_affiliations`
--

INSERT INTO `group7_a_affiliations` (`id`, `user_id`, `affiliation`) VALUES
(1, 2076, 'Philippine Society of Otorhinolaryngology - Head and Neck Surgery - Otorhinolaryngology - Head and N'),
(2, 2076, 'Philippine Medical Association - General Practice'),
(3, 2076, 'Bacolod City Medical Society - General Practice'),
(4, 2077, 'Philippine Pediatric Society - Pediatrics - Adolescent Medicine'),
(5, 2077, 'Philippine Medical Association - General Practice'),
(6, 2077, 'Negros Occidental Medical Society - General Practice'),
(7, 2078, 'Philippine Dermatological Society - Dermatology'),
(8, 2078, 'Philippine Medical Association - General Practice'),
(9, 2078, 'Society of Dermatologic Surgeons of the Philippines - Dermatologic Surgery'),
(10, 2079, 'Philippine Neurological Association - Neurology'),
(11, 2079, 'Philippine College of Physicians - Internal Medicine'),
(12, 2079, 'Negros Island Neurological Society - Neurology'),
(13, 2090, 'Philippine College of Radiology - Radiology - Diagnostic Radiology'),
(14, 2090, 'Philippine Medical Association - General Practice'),
(15, 2090, 'Radiology Society of the Philippines - Radiology - Diagnostic Radiology');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_appointments`
--

CREATE TABLE `group7_a_appointments` (
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `existing_patient` varchar(3) NOT NULL,
  `clinic` varchar(255) NOT NULL,
  `schedule` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `sex` varchar(20) NOT NULL,
  `cellphone_number` varchar(20) NOT NULL,
  `email_address` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `doctor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_appointments`
--

INSERT INTO `group7_a_appointments` (`appointment_id`, `user_id`, `existing_patient`, `clinic`, `schedule`, `reason`, `sex`, `cellphone_number`, `email_address`, `date_created`, `doctor_id`) VALUES
(3092, 2078, '0', '', '2025-05-31', 'FOLLOW-UP CHECK-UP: Stiff neck', 'female', '+639321234567', 'diana123@usls.edu.ph', '2025-05-24 00:07:09', 2076);

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_booking`
--

CREATE TABLE `group7_a_booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `checkup_date` date NOT NULL,
  `checkup_time` time NOT NULL,
  `checkup_status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_certifications`
--

CREATE TABLE `group7_a_certifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `certification` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_certifications`
--

INSERT INTO `group7_a_certifications` (`id`, `user_id`, `certification`) VALUES
(1, 2076, 'Board Certified in Otorhinolaryngology'),
(2, 2076, 'Advanced Head and Neck Surgery Certification'),
(3, 2077, 'Pediatric Advanced Life Support (PALS)'),
(4, 2077, 'Board Certified Pediatrician'),
(5, 2078, 'Board Certified Dermatologist'),
(6, 2078, 'Cosmetic Dermatology Training Certification'),
(7, 2079, 'Board Certified Neurologist'),
(8, 2079, 'Neurocritical Care Fellowship Certificate'),
(9, 2090, 'Board Certified Radiologist'),
(10, 2090, 'Advanced Diagnostic Imaging Certification');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_clinic_info`
--

CREATE TABLE `group7_a_clinic_info` (
  `user_id` int(11) NOT NULL,
  `clinic_name` varchar(250) NOT NULL,
  `clinic_address` varchar(250) NOT NULL,
  `clinic_availability` int(1) NOT NULL,
  `clinic_fee` decimal(10,2) NOT NULL,
  `clinic_ratings` decimal(3,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_clinic_info`
--

INSERT INTO `group7_a_clinic_info` (`user_id`, `clinic_name`, `clinic_address`, `clinic_availability`, `clinic_fee`, `clinic_ratings`) VALUES
(2076, 'Tangub Wellness Clinic', 'Block 10 Lot 7 Phase 1, Tangub, Bacolod', 1, 500.00, 4.50),
(2077, 'Alijis Family Clinic', 'Block 1, Greensville 1, Alijis, Bacolod', 1, 450.00, 4.30),
(2078, 'Estefania Medical Center', 'Block 1, Greensville 1, Estefania, Bacolod', 1, 550.00, 4.70),
(2079, 'Goopio Health Hub', 'Block 9, Estefania Village, Fortune Towne, Bacolod', 1, 600.00, 4.60),
(2090, 'Banago Community Clinic', '1, Purok 1, Banago, Bacolod', 0, 400.00, 4.20);

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_clinic_schedule`
--

CREATE TABLE `group7_a_clinic_schedule` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `day_of_week` varchar(150) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_clinic_schedule`
--

INSERT INTO `group7_a_clinic_schedule` (`id`, `user_id`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 2076, 'M', '08:00:00', '17:00:00'),
(2, 2076, 'T', '08:00:00', '17:00:00'),
(3, 2076, 'W', '08:00:00', '17:00:00'),
(4, 2076, 'Th', '08:00:00', '17:00:00'),
(5, 2076, 'F', '08:00:00', '17:00:00'),
(6, 2077, 'M', '09:00:00', '17:00:00'),
(7, 2077, 'T', '09:00:00', '17:00:00'),
(8, 2077, 'W', '09:00:00', '17:00:00'),
(9, 2077, 'Th', '09:00:00', '17:00:00'),
(10, 2077, 'Sun', '09:00:00', '17:00:00'),
(11, 2078, 'M', '10:00:00', '16:00:00'),
(12, 2078, 'T', '10:00:00', '16:00:00'),
(13, 2078, 'W', '10:00:00', '16:00:00'),
(14, 2078, 'Th', '10:00:00', '16:00:00'),
(15, 2078, 'F', '10:00:00', '16:00:00'),
(16, 2079, 'M', '08:30:00', '17:30:00'),
(17, 2079, 'T', '08:30:00', '17:30:00'),
(18, 2079, 'W', '08:30:00', '17:30:00'),
(19, 2079, 'Th', '08:30:00', '17:30:00'),
(20, 2079, 'F', '08:30:00', '17:30:00'),
(21, 2090, 'M', '07:00:00', '15:00:00'),
(22, 2090, 'T', '07:00:00', '15:00:00'),
(23, 2090, 'W', '07:00:00', '15:00:00'),
(24, 2090, 'Th', '07:00:00', '15:00:00'),
(25, 2090, 'F', '07:00:00', '15:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_consultation_accessibility`
--

CREATE TABLE `group7_a_consultation_accessibility` (
  `user_id` int(11) NOT NULL,
  `walk_in` int(1) NOT NULL,
  `in_person` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_doctor_specialty`
--

CREATE TABLE `group7_a_doctor_specialty` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialty` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_doctor_specialty`
--

INSERT INTO `group7_a_doctor_specialty` (`id`, `user_id`, `specialty`) VALUES
(1, 2076, 'Otorhinolaryngology - Head and Neck Surgery'),
(2, 2077, 'Internal Medicine - Infectious Disease'),
(3, 2078, 'Pediatrics - Adolescent Medicine'),
(4, 2079, 'Surgery - Thoracic Surgery'),
(5, 2090, 'Radiology - Diagnostic Radiology');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_experience`
--

CREATE TABLE `group7_a_experience` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `experience` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_experience`
--

INSERT INTO `group7_a_experience` (`id`, `user_id`, `experience`) VALUES
(1, 2076, '7 years'),
(2, 2077, '5 years'),
(3, 2078, '3 years'),
(4, 2079, '8 years'),
(5, 2090, '10 years');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_faqs`
--

CREATE TABLE `group7_a_faqs` (
  `faq_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question` varchar(250) NOT NULL,
  `answer` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_faqs`
--

INSERT INTO `group7_a_faqs` (`faq_id`, `user_id`, `question`, `answer`) VALUES
(1, 2076, 'What are your clinic hours?', 'Monday to Friday, 9 AM to 5 PM'),
(2, 2076, 'Do you accept walk-ins?', 'Yes, but appointments are preferred'),
(3, 2077, 'Can I bring my child for a check-up without prior notice?', 'Yes, but expect waiting time.'),
(4, 2077, 'Do you provide vaccination services?', 'Yes, for children and adolescents'),
(5, 2078, 'What skin conditions do you treat?', 'Acne, eczema, psoriasis, and more'),
(6, 2078, 'Is teleconsultation available?', 'Yes, by appointment via email'),
(7, 2079, 'Do you handle neurological emergencies?', 'Only with a referral to our hospital partners'),
(8, 2079, 'Are EEG and MRI services available?', 'MRI only via referral; EEG not currently offered'),
(9, 2090, 'What imaging services do you provide?', 'X-ray, ultrasound, and CT scan'),
(10, 2090, 'Do I need a referral for diagnostic imaging?', 'Yes, a doctor\'s request is required');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_finished_appointments`
--

CREATE TABLE `group7_a_finished_appointments` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL DEFAULT 0,
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `schedule` date NOT NULL,
  `appointment_finished_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_finished_appointments`
--

INSERT INTO `group7_a_finished_appointments` (`id`, `appointment_id`, `doctor_id`, `user_id`, `schedule`, `appointment_finished_date`) VALUES
(19, 3004, 2076, 2077, '2025-04-22', '2025-05-18 23:15:06'),
(25, 3080, 2076, 2078, '2025-05-23', '2025-05-20 10:49:21'),
(26, 3079, 2076, 2076, '2025-05-18', '2025-05-20 21:23:05'),
(29, 3082, 2076, 2078, '2025-05-21', '2025-05-24 00:33:35');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_medical_history`
--

CREATE TABLE `group7_a_medical_history` (
  `medical_history_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `diagnosis` varchar(250) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `clinic` varchar(250) NOT NULL,
  `validity` date NOT NULL,
  `date_created` datetime DEFAULT current_timestamp(),
  `appointmentId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_medical_history`
--

INSERT INTO `group7_a_medical_history` (`medical_history_id`, `user_id`, `diagnosis`, `doctor`, `clinic`, `validity`, `date_created`, `appointmentId`) VALUES
(1, 2076, 'Hypertension', 'Dr. Ana Santos', 'Bacolod Medical Centerssss', '2025-04-06', '2025-04-07 08:00:00', 3030),
(2, 2076, 'Diabetes Type 2', 'Dr. Reynaldo Dela Cruz', 'Bacolod General Clinic', '2025-03-15', '2025-04-07 08:05:00', 0),
(3, 2077, 'Asthma', 'Dr. Sofia Mendoza', 'Estefania Health Clinic', '2025-02-20', '2025-04-07 08:10:00', 3004),
(4, 2077, 'Anemia', 'Dr. Mark De Guzman', 'Greensville Medical Center', '2025-01-10', '2025-04-07 08:15:00', 0),
(5, 2078, 'High Cholesterol', 'Dr. Clara Villanueva', 'USLS Medical Clinic', '2025-02-28', '2025-04-07 08:20:00', 0),
(6, 2078, 'Migraine', 'Dr. Ivan Lopez', 'Estefania Medical Center', '2025-03-03', '2025-04-07 08:25:00', 0),
(7, 2079, 'Back Pain', 'Dr. Pedro Garcia', 'Fortune Towne Medical Clinic', '2025-03-12', '2025-04-07 08:30:00', 0),
(8, 2079, 'Depression', 'Dr. Maria Aquino', 'Estefania Village Health Center', '2025-04-01', '2025-04-07 08:35:00', 0),
(9, 2076, 'Osteoarthritis', 'Dr. Lucia Ramos', 'Bacolod Orthopedic Clinic', '2025-03-25', '2025-04-07 08:40:00', 0),
(10, 2077, 'Tuberculosis', 'Dr. Evelyn Tan', 'Greensville Pulmonary Clinic', '2025-01-30', '2025-04-07 08:45:00', 0),
(11, 2078, 'Gastritis', 'Dr. Christopher Lanuza', 'USLS General Hospital', '2025-03-10', '2025-04-07 08:50:00', 0),
(12, 2079, 'Arthritis', 'Dr. Julius Cruz', 'Fortune Towne Joint Clinic', '2025-02-18', '2025-04-07 08:55:00', 0),
(13, 2076, 'Sinusitis', 'Dr. Vicky Dizon', 'Bacolod ENT Center', '2025-04-04', '2025-04-07 09:00:00', 0),
(14, 2077, 'Peptic Ulcer', 'Dr. Nora Reyesssss', 'Estefania Gastro Clinic', '2025-03-22', '2025-04-07 09:05:00', 0),
(15, 2078, 'Thyroid Disorder', 'Dr. Joel Perez', 'Estefania Endocrinology Center', '2025-02-14', '2025-04-07 09:10:00', 0),
(16, 2079, 'Skin Infection', 'Dr. Jasmine Lim', 'Fortune Towne Skin Care', '2025-03-20', '2025-04-07 09:15:00', 0),
(17, 2076, 'Sleep Apnea Type 1', 'Dr. Ronald Cruz', 'Bacolod Sleep Clinic', '2025-01-28', '2025-04-07 09:20:00', 0),
(18, 2077, 'Acid Reflux', 'Dr. Teresa Santiago', 'Greensville Gastro Center', '2025-03-05', '2025-04-07 09:25:00', 0),
(19, 2078, 'Epilepsy', 'Dr. Robert Garcia', 'USLS Neurology Clinic', '2025-04-02', '2025-04-07 09:30:00', 0),
(20, 2079, 'Hypertension', 'Dr. Samuel Cruz', 'Fortune Towne Health Center', '2025-04-01', '2025-04-07 09:35:00', 0),
(30, 2077, 'Diabetes', 'Dr. Owen Curry', 'Riverside MAB Clinic Room 409', '2025-04-21', '2025-04-19 12:37:18', 0),
(31, 2077, 'Diabetes 2', 'Dr. Owen Curry', 'Riverside MAB Clinic Room 409', '2025-04-30', '2025-04-20 23:18:24', 0),
(32, 2077, 'Diabetes Type 3', 'Dr. Owen Curry', 'Riverside MAB Clinic Room 409', '2025-05-23', '2025-05-18 18:55:37', 0),
(33, 2077, 'Tonsilitis', 'Dr. Owen Curry', 'Riverside MAB Clinic Room 409', '2025-05-26', '2025-05-19 00:25:43', 0),
(36, 2078, 'Diabetes', 'Dr. Owen Lindo', 'Medical Plaza', '2025-06-18', '2025-05-19 10:41:20', 3006),
(43, 2078, 'Stiff Neck Type 1', 'Dr. Owen Gilbert Lindo', 'Riverside MAB Clinic Room 405', '2025-05-27', '2025-05-20 10:49:03', 3080),
(45, 2076, 'Runny Nose', 'Dr. Owen  Lindo', 'Riverside MAB Clinic Room 409', '2025-05-27', '2025-05-20 21:22:44', 3079),
(46, 2078, 'High Fever', 'Dr. Owen Lindo', 'Riverside MAB Clinic Room 409', '2025-05-26', '2025-05-24 00:24:20', 3082);

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_medical_history_prescription`
--

CREATE TABLE `group7_a_medical_history_prescription` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `medical_history_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `quantity` int(10) NOT NULL,
  `frequency` varchar(20) NOT NULL,
  `note` varchar(250) NOT NULL,
  `appointmentId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_medical_history_prescription`
--

INSERT INTO `group7_a_medical_history_prescription` (`id`, `user_id`, `medical_history_id`, `medicine_name`, `quantity`, `frequency`, `note`, `appointmentId`) VALUES
(1, 2076, 1, 'Amlodipine', 30, 'Once daily', 'For blood pressure control', 3030),
(2, 2076, 2, 'Metformin', 60, 'Twice daily', 'Take with meals', 3004),
(3, 2077, 3, 'Salbutamol Inhaler', 1, 'As needed', 'Use during asthma attacks', 3004),
(4, 2077, 4, 'Ferrous Sulfate', 90, 'Once daily', 'Best taken on empty stomach', 0),
(5, 2078, 5, 'Atorvastatin', 30, 'Once daily', 'For cholesterol management', 0),
(6, 2078, 6, 'Sumatriptan', 10, 'As needed', 'Take at onset of migraine', 0),
(7, 2079, 7, 'Ibuprofen', 30, 'Thrice daily', 'Take after meals', 0),
(8, 2079, 8, 'Sertraline', 30, 'Once daily', 'For depression management', 0),
(9, 2076, 9, 'Celecoxib', 30, 'Once daily', 'Anti-inflammatory for joint pain', 0),
(10, 2077, 10, 'Rifampicin + Isoniazid', 60, 'Once daily', 'Part of TB treatment regimen', 0),
(11, 2078, 11, 'Omeprazole', 30, 'Once daily', 'Take before breakfast', 0),
(12, 2079, 12, 'Naproxen', 30, 'Twice daily', 'Anti-inflammatory for arthritis pain', 0),
(13, 2076, 13, 'Cetirizine', 30, 'Once daily', 'Relieves sinus allergy symptoms', 0),
(14, 2077, 14, 'Pantoprazole', 30, 'Once daily', 'For acid suppression', 0),
(15, 2078, 15, 'Levothyroxine', 30, 'Once daily', 'Take on empty stomach in the morning', 0),
(16, 2079, 16, 'Clindamycin Cream', 1, 'Twice daily', 'Apply to affected skin', 0),
(17, 2076, 17, 'CPAP Therapy 2', 1, 'Nightly use', 'Continuous positive airway pressure machine recommended', 0),
(18, 2077, 18, 'Ranitidine', 30, 'Twice daily', 'Helps reduce acid reflux', 0),
(19, 2078, 19, 'Valproic Acid', 60, 'Twice daily', 'Take regularly to prevent seizures', 0),
(20, 2079, 20, 'Losartan', 30, 'Once daily', 'Helps control high blood pressure', 0),
(25, 2077, 30, 'Neozep', 8, 'Every 4 Hours', 'Don\'t Forget', 0),
(26, 2077, 31, 'Insulin', 16, 'Every 4 Hours', 'Don\'t Forget', 0),
(27, 2077, 32, 'Insulin', 40, '8x/Day', 'Don\'t Forget', 0),
(28, 2077, 33, 'Biogesic', 3, 'Every 8 Hours', 'Drink Lots of Water', 0),
(31, 2078, 36, 'Insulin', 30, '1x/day', 'Take after breakfast', 3006),
(38, 2078, 43, 'Salonpas', 6, '2x/Day', 'Apply in the morning and night for follow-up appointment', 3080),
(40, 2076, 45, 'Decolgen', 7, 'Every 8 Hours', 'Take every after meal', 3079),
(41, 2078, 46, 'Biogesic', 12, '4x Daily', 'Drink a lot of water', 3082);

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_payment_logs`
--

CREATE TABLE `group7_a_payment_logs` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) DEFAULT NULL,
  `date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `amount_credit` decimal(10,2) DEFAULT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `payment_mode` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group7_a_payment_logs`
--

INSERT INTO `group7_a_payment_logs` (`id`, `patient_name`, `date_time`, `description`, `amount_credit`, `reference_no`, `payment_mode`) VALUES
(8, 'Juan Paolo Rathbun', '2025-05-20 00:00:00', 'General Check-up', 500.00, 'none', 'Cash'),
(10, 'Xatarah Goopio', '2025-05-19 13:11:16', 'Vaccination - Polio', 3000.00, 'none', 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `group7_a_visit_history`
--

CREATE TABLE `group7_a_visit_history` (
  `visit_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `clinic_name` varchar(250) NOT NULL,
  `checkup_purpose` varchar(250) NOT NULL,
  `checkup_date` date NOT NULL,
  `follow_up` varchar(250) DEFAULT NULL,
  `payment_status` enum('Paid','Unpaid','Pending') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sample`
--

CREATE TABLE `sample` (
  `appointment_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sample`
--

INSERT INTO `sample` (`appointment_id`, `appointment_date`) VALUES
(3003, '2025-05-08'),
(3008, '2025-04-26'),
(3003, '2025-05-09'),
(3009, '2025-05-01'),
(12, '2025-04-25'),
(0, '2025-04-25'),
(NULL, NULL),
(11212, '0000-00-00'),
(1234, '2025-05-02'),
(1234, '2025-07-25'),
(1234, '2025-05-13'),
(11234, '2025-05-13'),
(2147483647, '2025-05-13'),
(2147483647, '2025-05-13'),
(2147483647, '2025-05-13'),
(2147483647, '2025-05-15'),
(2147483647, '2025-05-14'),
(2147483647, '2025-05-14'),
(2147483647, '2025-05-14'),
(2147483647, '2025-05-14'),
(2147483647, '2025-05-14'),
(2147483647, '2025-05-29'),
(2147483647, '2025-05-27'),
(2147483647, '2025-05-14'),
(2147483647, '2025-06-01');

-- --------------------------------------------------------

--
-- Table structure for table `sampleusers`
--

CREATE TABLE `sampleusers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sampleusers`
--

INSERT INTO `sampleusers` (`id`, `name`, `email`) VALUES
(1, 'John Lindo', 'john@example.com'),
(2, 'Jane Smith', 'jane@example.com'),
(3, 'John Doe', 'john@example.com'),
(4, 'Jane Smith', 'jane@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `group7_a_accounts`
--
ALTER TABLE `group7_a_accounts`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email_address` (`email_address`),
  ADD UNIQUE KEY `password` (`password`),
  ADD UNIQUE KEY `cellphone_number` (`cellphone_number`);

--
-- Indexes for table `group7_a_affiliations`
--
ALTER TABLE `group7_a_affiliations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_appointments`
--
ALTER TABLE `group7_a_appointments`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `group7_a_booking`
--
ALTER TABLE `group7_a_booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_certifications`
--
ALTER TABLE `group7_a_certifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_clinic_info`
--
ALTER TABLE `group7_a_clinic_info`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `group7_a_clinic_schedule`
--
ALTER TABLE `group7_a_clinic_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_consultation_accessibility`
--
ALTER TABLE `group7_a_consultation_accessibility`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `group7_a_doctor_specialty`
--
ALTER TABLE `group7_a_doctor_specialty`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_experience`
--
ALTER TABLE `group7_a_experience`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_faqs`
--
ALTER TABLE `group7_a_faqs`
  ADD PRIMARY KEY (`faq_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_finished_appointments`
--
ALTER TABLE `group7_a_finished_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group7_a_medical_history`
--
ALTER TABLE `group7_a_medical_history`
  ADD PRIMARY KEY (`medical_history_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `group7_a_medical_history_prescription`
--
ALTER TABLE `group7_a_medical_history_prescription`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `medical_history_id` (`medical_history_id`);

--
-- Indexes for table `group7_a_payment_logs`
--
ALTER TABLE `group7_a_payment_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group7_a_visit_history`
--
ALTER TABLE `group7_a_visit_history`
  ADD PRIMARY KEY (`visit_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sampleusers`
--
ALTER TABLE `sampleusers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `group7_a_accounts`
--
ALTER TABLE `group7_a_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2091;

--
-- AUTO_INCREMENT for table `group7_a_affiliations`
--
ALTER TABLE `group7_a_affiliations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `group7_a_appointments`
--
ALTER TABLE `group7_a_appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3093;

--
-- AUTO_INCREMENT for table `group7_a_booking`
--
ALTER TABLE `group7_a_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `group7_a_certifications`
--
ALTER TABLE `group7_a_certifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `group7_a_clinic_schedule`
--
ALTER TABLE `group7_a_clinic_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `group7_a_doctor_specialty`
--
ALTER TABLE `group7_a_doctor_specialty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `group7_a_experience`
--
ALTER TABLE `group7_a_experience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `group7_a_faqs`
--
ALTER TABLE `group7_a_faqs`
  MODIFY `faq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `group7_a_finished_appointments`
--
ALTER TABLE `group7_a_finished_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `group7_a_medical_history`
--
ALTER TABLE `group7_a_medical_history`
  MODIFY `medical_history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `group7_a_medical_history_prescription`
--
ALTER TABLE `group7_a_medical_history_prescription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `group7_a_payment_logs`
--
ALTER TABLE `group7_a_payment_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `group7_a_visit_history`
--
ALTER TABLE `group7_a_visit_history`
  MODIFY `visit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sampleusers`
--
ALTER TABLE `sampleusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `group7_a_affiliations`
--
ALTER TABLE `group7_a_affiliations`
  ADD CONSTRAINT `group7_a_affiliations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_booking`
--
ALTER TABLE `group7_a_booking`
  ADD CONSTRAINT `group7_a_booking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_certifications`
--
ALTER TABLE `group7_a_certifications`
  ADD CONSTRAINT `group7_a_certifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_clinic_info`
--
ALTER TABLE `group7_a_clinic_info`
  ADD CONSTRAINT `group7_a_clinic_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_clinic_schedule`
--
ALTER TABLE `group7_a_clinic_schedule`
  ADD CONSTRAINT `group7_a_clinic_schedule_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_consultation_accessibility`
--
ALTER TABLE `group7_a_consultation_accessibility`
  ADD CONSTRAINT `group7_a_consultation_accessibility_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_doctor_specialty`
--
ALTER TABLE `group7_a_doctor_specialty`
  ADD CONSTRAINT `group7_a_doctor_specialty_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_experience`
--
ALTER TABLE `group7_a_experience`
  ADD CONSTRAINT `group7_a_experience_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_faqs`
--
ALTER TABLE `group7_a_faqs`
  ADD CONSTRAINT `group7_a_faqs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_medical_history`
--
ALTER TABLE `group7_a_medical_history`
  ADD CONSTRAINT `group7_a_medical_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);

--
-- Constraints for table `group7_a_medical_history_prescription`
--
ALTER TABLE `group7_a_medical_history_prescription`
  ADD CONSTRAINT `group7_a_medical_history_prescription_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`),
  ADD CONSTRAINT `group7_a_medical_history_prescription_ibfk_2` FOREIGN KEY (`medical_history_id`) REFERENCES `group7_a_medical_history` (`medical_history_id`);

--
-- Constraints for table `group7_a_visit_history`
--
ALTER TABLE `group7_a_visit_history`
  ADD CONSTRAINT `group7_a_visit_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `group7_a_accounts` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
