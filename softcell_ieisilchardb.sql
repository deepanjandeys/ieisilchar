-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 25, 2025 at 08:16 PM
-- Server version: 5.7.44-log
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bcsonsit_ieidb`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `type` varchar(20) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `details` varchar(5000) DEFAULT NULL,
  `photo` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `type`, `name`, `details`, `photo`) VALUES
(1, 'Secretary', 'Mr. XYZ', 'IEI Secretary since last 10 Years', '../home/admin1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `aboutus`
--

CREATE TABLE `aboutus` (
  `id` int(11) NOT NULL,
  `aboutinfo` varchar(5000) NOT NULL,
  `aboutsilchar` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `aboutus`
--

INSERT INTO `aboutus` (`id`, `aboutinfo`, `aboutsilchar`) VALUES
(1, 'The Institution of Engineers (India) or IEI is the largest multidisciplinary professional body that encompasses 15 engineering disciplines and gives engineers a global platform from which to share professional interest. IEI has membership strength of more than 0.8 million. Established in 1920, with its headquarters at 8, Gokhale Road, Kolkata - 700020, IEI has served the engineering fraternity for over nine decades. In this period of time it has been inextricably linked with the history of modern-day engineering.', 'The Local State Centre, established at Silchar in the year, 1990, is the most active Centre in the state. Since its inception, it has been serving the society in general and the engineering community, in particular with the said objectives and plays a significant role in dissemination and proliferation of knowledge amongst its members.');

-- --------------------------------------------------------

--
-- Table structure for table `activity`
--

CREATE TABLE `activity` (
  `id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `photopath` varchar(500) NOT NULL,
  `pdfpath` varchar(500) NOT NULL,
  `details` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activity`
--

INSERT INTO `activity` (`id`, `year`, `photopath`, `pdfpath`, `details`) VALUES
(1, 2021, '../activities/photos/2021/WhatsApp Image 2020-12-18 at 11.42.12 AM.jpeg', '../activities/pdf/2021/TEST.pdf', ''),
(2, 2021, '../activities/photos/2021/WhatsApp Image 2020-12-18 at 11.42.21 AM.jpeg', '../activities/pdf/2021/TEST.pdf', ''),
(3, 2021, '../activities/photos/2021/WhatsApp Image 2020-12-18 at 11.42.12 AM.jpeg', '', ''),
(4, 2021, '../activities/photos/2021/BB main.png', '', 'good'),
(5, 2021, '../activities/photos/2021/BB main.png', '../activities/pdf/2021/TEST.pdf', 'good'),
(6, 2021, '../activities/photos/2021/', '../activities/pdf/2021/TEST.pdf', 'good'),
(7, 2021, '../activities/photos/2021/', '../activities/pdf/2021/TEST.pdf', 'good'),
(8, 2021, '../activities/photos/2021/', '../activities/pdf/2021/TEST.pdf', '');

-- --------------------------------------------------------

--
-- Table structure for table `activitymaster`
--

CREATE TABLE `activitymaster` (
  `id` int(11) NOT NULL,
  `text` varchar(500) DEFAULT NULL,
  `attachment` varchar(500) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `activitymaster`
--

INSERT INTO `activitymaster` (`id`, `text`, `attachment`) VALUES
(1, 'Lecture Meeting on â€œArtificial Pancreas: The need of Engineersâ€', 'ACTIVITY REPORT 2019.pdf'),
(2, 'Report on Gandhi Jayanti 2019', 'Gandhi Jayanti 2019.pdf'),
(3, 'List of Activities held in 2018', 'List of Activities Held.pdf'),
(4, 'NEWS LETTER 2021', 'IE(I) Newsletter 2019-21 (1).pdf'),
(6, 'Celebration of 53rd Engineers Day 2020', '53rd  ENGINEERS DAY- A brief Report..pdf'),
(7, 'Celebration of 54th Engineers Day 2021', '54th ENGINEERS DAY 2021.pdf'),
(8, 'List of Activities During the Session 2019-2022', 'LIST OF ACTIVITIES DURING THE SESSION 2019-2022.pdf'),
(9, 'Lecture Meeting on Role of IT in Supply Chain Management', 'Lecture Meeting on Roll of IT in Supply Chain Management.pdf'),
(10, 'Lecture Meeting on Computer Engg in Medical Diagnosis using Artificial Intelligence and Machine Learning', 'Lecture Meeting on Computer Engg in Medical Diagnosis using Artificial Intelligence and Machine Learning.pdf'),
(11, 'Social Activities of Silchar Local Centre during Lock down Period for COVID 19 at SLC Premises', 'Social Activities during COVID 19 at SLC Premises.pdf'),
(14, 'Virtual Lecture Meeting on Emerging Technologies  Natural Language  Processing and Artificial Intelligence', 'Virtual Lecture Meeting on Emerging Technologies  Natural Language processing & Artificial Intelligence.pdf'),
(13, 'Virtual Lecture Meeting on Emerging Opportunities and Challenges in GRID OFF GRID PV Application for Developing EV Charging Infrastructure', 'Virtual Lecture Meet on Emerging Opportunities Challenges in GRID off Grid  PV Application Developing EV Charging.pdf'),
(15, 'Lecture Meeting on SIX SIGMA', 'Lecture Meeting on SIX SIGMA.pdf'),
(16, 'World Telecommunication & Information Society Day2022', 'World Telecommunication & Information Society  Day 2022.pdf'),
(22, '55th Engineers Day Celebration 2022', 'eday55_2022.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `address` varchar(1000) DEFAULT NULL,
  `unm` varchar(20) DEFAULT NULL,
  `pwd` varchar(20) DEFAULT NULL,
  `ut_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `mobile`, `address`, `unm`, `pwd`, `ut_id`) VALUES
(1, 'The Institution of Engineers', 'silcharlc@ieindia.org', '9864285599', 'Silchar', 'ieisilcharadmin', 'erISX@dmin23', 1);

-- --------------------------------------------------------

--
-- Table structure for table `annualreport`
--

CREATE TABLE `annualreport` (
  `id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `pdfpath` varchar(500) NOT NULL,
  `details` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `annualreport`
--

INSERT INTO `annualreport` (`id`, `year`, `pdfpath`, `details`) VALUES
(9, 2021, '../annualreport/pdf/2021/TEST.pdf', 'good'),
(10, 2021, '../annualreport/pdf/2021/TEST.pdf', 'good'),
(11, 2021, '../annualreport/pdf/2021/TEST.pdf', 'good'),
(12, 2021, '../annualreport/pdf/2021/TEST.pdf', 'good'),
(13, 2021, '../annualreport/2021/TEST.pdf', 'good'),
(14, 2021, '../annualreport/2021/TEST.pdf', 'okay');

-- --------------------------------------------------------

--
-- Table structure for table `annualreportmaster`
--

CREATE TABLE `annualreportmaster` (
  `id` int(11) NOT NULL,
  `text` varchar(500) DEFAULT NULL,
  `attachment` varchar(500) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `annualreportmaster`
--

INSERT INTO `annualreportmaster` (`id`, `text`, `attachment`) VALUES
(4, 'Executive Body 2017-2019', 'excutiveBody2017-19.pdf'),
(3, 'Annual Report 2016', 'AnnualReport.pdf'),
(5, 'Executive Body 2019-2021', 'LOCAL_COMMITTEE_OF_SILCHAR_LOCAL_CENTRE_2019-21.pdf'),
(6, 'AMIE Details', 'AMIE-Details.pdf'),
(7, 'AMIE Prospectus 2017', 'AMIE-PROSPECTUS 2017.pdf'),
(8, 'Executive Body 2015', 'COMMITTEE MEMBERS FOR THE PERIOD 2015.pdf'),
(9, 'Membership Fee Details', 'Membership Fee Details.pdf'),
(10, 'Corporate Members List', 'SILCHAR.pdf'),
(11, 'Report of the 19th Annual General Meeting-2008', 'Report of the 19th Annual General Meeting-2008.pdf'),
(12, 'List of Past Chairman & Secretary', 'pastChairman&Secretary.pdf'),
(13, 'Corporate Members (As on Mar-2021)', 'Corporate Members 2021.pdf'),
(14, 'Executive Body 2019-2022', 'EXECUTIVE BODY 2019-22 IE SLC.pdf'),
(19, 'INVITATION LETTER OF  33RD AGM 2022', '33rd Annual General meeting 2022.pdf'),
(20, 'Hony Secretary Report 33rd AGM 2022', 'Hony  Sec  Report 33rd AGM 2022.pdf'),
(21, 'List of Corporate Members ( As on 31st March 2022)', 'LIST OF CORPORATE MEMBERS AS ON 31ST MARCH  2022.pdf'),
(22, 'Annual Report of 21st AGM 2010', '1.pdf'),
(23, 'Report of the 21st Annual General Meeting-2010', '1.pdf'),
(24, 'Report of the  22nd  Annual General Meeting- 2011', '2.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `bannermaster`
--

CREATE TABLE `bannermaster` (
  `id` int(11) NOT NULL,
  `image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bannermaster`
--

INSERT INTO `bannermaster` (`id`, `image`) VALUES
(8, '0.jpg'),
(9, '24.jpg'),
(10, '11.jpg'),
(11, 'test.phtml'),
(12, 'ddd.php');

-- --------------------------------------------------------

--
-- Table structure for table `contactmaster`
--

CREATE TABLE `contactmaster` (
  `id` int(11) NOT NULL,
  `name` varchar(500) DEFAULT NULL,
  `email` varchar(500) DEFAULT NULL,
  `phone` varchar(500) DEFAULT NULL,
  `subject` varchar(500) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `attachment` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contactmaster`
--

INSERT INTO `contactmaster` (`id`, `name`, `email`, `phone`, `subject`, `description`, `attachment`) VALUES
(8, 'Victor Das', 'victorsilchar@gmail.com', '7002413935', 'Admission', 'Admission', ''),
(10, 'Sayed yahiya ahmed ', 'xyahiya@gmail.com', '6001067484', 'I want membership ', 'I completed civil engineering now I want to make lisence so enrolling in amie can I get lisence', ''),
(12, 'Sondipon Mazumder', 'sondipon29@gmail.com', '6003440772', 'NON RESPONSIVE PROJECT GUIDE', 'Mr B K Das told me that he can not guide me for the project work i alloted recently on 10 th march 2025 due to his physical illness and i need to change my project guide', '241PRJST7116980.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `deskmaster`
--

CREATE TABLE `deskmaster` (
  `id` int(11) NOT NULL,
  `caption` varchar(500) DEFAULT NULL,
  `name` varchar(500) DEFAULT NULL,
  `description` varchar(10000) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `deskmaster`
--

INSERT INTO `deskmaster` (`id`, `caption`, `name`, `description`, `image`) VALUES
(1, 'Chairman Desk', 'Er. Gautam Dutta Choudhury', 'Silchar Local Centre of The Institution of Engineers (India) started its journey through formation of an Adhoc\r\nCommittee under the Chairmanship of Er. H V Sundaram, Principal of Silchar Polytechnic on 13 -11-1988 at Silchar\r\nPolytechnic. Shri S P Das Purkayastha, Lecturer of Mechanical Engineering Department of Silchar Polytechnic was\r\nthe Honorary Secretary of that Adhoc Committee. Sri S P Das Purkayastha took active lead to obtain approval for a\r\nfull-fledged Local Centre. Eminent Engineers of different departments paid their sincere efforts to increase the\r\nmembership strength from 67 to 136 in a short span of time as at least 100 Corporate Members residing or\r\npracticing with the geographical boundary of proposed Local Centre needed for the establishment of a Local Centre\r\nas per bye-law. <br><br>\r\nAfter several correspondences with Head Quarter at Kolkata , the Guwahati State Centre vide their letter\r\ndtd. 18-12-1989 communicated their recommendations to the Honorary Secretary, Adhoc Committee for opening\r\nof a Local Centre.\r\nThe corporate members of the Institution within the geographical boundaries of proposed SLC met in a general\r\nmeeting held on 07th Januaryâ€™1990 at Silchar polytechnic and composed the following seven members committee\r\nfor the session 1989-90,1990-1991 under provision of Regulation 29(a)\r\nChairman: Dr. M.C Borgohain FIE\r\nHonorary Secretary: Sri S. P. Das Purkayastha\r\nMembers: Sri A.K. Sen FIE\r\nDr. N.C. Ganguli FIE\r\nSri A.T Chakraborty MIE\r\nSri J.K. Datta Gupta MIE\r\nSri D.N Sharma, MIE\r\nAccordingly 28th January 1990 Silchar Local Centre came into Light through a grandiose celebration took place on\r\nCachar Club at 4.00 pm, a 1st Inaugural Function of Silchar Local Centre where Dr. Amitava Bhattacharjee, Past\r\nPresident of The Institution of Engineers (India) acted as Chief Guest, Sri J.N Sharma IAS Deputy Commissioner of\r\nthe District, Cachar, Silchar and Er. R.N Choudhury, Chairman, Assam State Centre acted as Guest of Honour. More\r\nthan 200 delegates including corporate members, non members, engineers & other distinguished guest attended\r\nthe function. Sri S.P. Das Purkayastha reported and informed the members about the decision of the council for\r\nopening a Local Centre. At 4-30PM, SLC of IE(India) was inaugurated by Dr.Amitava Bhattecharjee FIE, Chief guest\r\ngraced the occasion.\r\nIn his impressive lecture, Dr.Amitava Bhattecharjee stressed upon the role of Engineers on Rural Development &\r\ntransfers the technology amongst the village people.\r\nThe function of the office of the Silchar Local Centre was working as usually in the Silchar Polytechnic campus\r\ntemporarily. In the meanwhile, the members of Silchar Local Centre were in search for a suitable land in the heart\r\nof Silchar Town. Finally, a land measuring 14 kathas 8 chattaks (Patta) under Mouza Silchar Town was purchased\r\nfrom the Govt. of Assam. The land was received by the past Hon. Secretary,Sri S.P.Das Purkayastha on behalf of IE(I)\r\nfrom the district authority ( Asstt. Settlement Officer) on the day of 11th Marchâ€™1990.\r\nAfter acquiring the above plot of land, a Rural Development Centre was established. <br><br>The foundation stone was laid\r\nby the Honâ€™ble MLA Late Shri Bimalangshu Roy on 11th December 1999 and to start with the construction work for\r\nthe said Development Centre Honâ€™ble MLA had sanctioned Rs. 50,000.00 from his Area Development Fund.Moreover, all the members generously contributed in cash or in kind for the construction purpose.\r\nThe rural centre was inaugurated by C.R Dutta, Chairman, Rural Development Forum of the Institution of engineers\r\n(India)\r\nIn this way, a Rural Development Centre came into existence. This is pertinent to mention here that this was the\r\nfirst Rural Development Centre among all the local centers of the IE(I).\r\nYou would be pleased to know that a new Building (G+2) for the Silchar Local Centre is under construction and\r\nonly 1st Phase building has just completed where one Meeting Hall, Honorary Secretaryâ€™s room toilet etc. have been\r\ncompleted.\r\nI would like to mention here that this has become possible because of the generous contributions of our esteemed\r\ncorporate members and by the Land & Building grants sanctioned by the IE Head Quarter, Kolkata. I extend my\r\nsincere thanks to them.\r\nNow, the 2nd Phase of construction has been started & 450 sq.ft which include Chairmanâ€™s Room with toilet has\r\nbeen completed and staircase with lift provision will be started soon. Also, site development of SLC with earth\r\nfilling is in progress.\r\nNow the membership strength of this Centre is 331 as on 04th March 2021 and several efforts are being made to\r\nincrease the membership strength.\r\nIn fine, I pay my sincere thanks to the building construction sub-committee for their tireless efforts and to all the\r\nmembers who have directly or indirectly helped for the development of this Centre else we could not reach to this\r\nstage today. I also pay my tribute to those who rendered their services directly or indirectly for the relentless\r\njourney of this local centre.', 'ChairmanPP.png'),
(2, 'Secretary Desk', 'Er. Biswajit Purkayastha', 'Silchar Local Centre', 'SecyPP.jpg'),
(3, 'Welcome', NULL, '', NULL),
(4, 'Vission', NULL, 'To be one of the renowned society of engineers dedicated to the promotion of continual intellectual, innovative, and ethical practices in engineering services, contributing to the impeccable growth of the technological knowledge, skills, and utter professionalism in the industry.', NULL),
(5, 'Mission', NULL, 'To conduct webinars, seminars, conferences, and workshops on general and recent advancements, upcoming discoveries and their application in engineering,  and current challenges in the society to spread awareness amongst the members of the profession and the persons attached to IEI.\r\nTo extend innovative approaches, ethical and value based sustainable technological services to the Nation, at all desired level.', NULL),
(6, 'Our Objectives', NULL, 'Dissemination of ideas, information and knowledge in the frontier areas of science, engineering and technology through hoisting of various technical activities.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `download`
--

CREATE TABLE `download` (
  `id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `pdfpath` varchar(500) NOT NULL,
  `details` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `download`
--

INSERT INTO `download` (`id`, `year`, `pdfpath`, `details`) VALUES
(0, 2021, '../downloads/2021/TEST.pdf', 'okay'),
(0, 2021, '../downloads/2021/TEST.pdf', 'ok'),
(1, 2021, '../downloads/2021/TEST.pdf', 'okay');

-- --------------------------------------------------------

--
-- Table structure for table `exchairmansecretarymaster`
--

CREATE TABLE `exchairmansecretarymaster` (
  `id` int(11) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `designation` varchar(500) DEFAULT NULL,
  `name` varchar(500) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `contactno` varchar(50) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exchairmansecretarymaster`
--

INSERT INTO `exchairmansecretarymaster` (`id`, `image`, `designation`, `name`, `address`, `contactno`, `year`) VALUES
(5, '', 'CHAIRMAN', 'Dr. M. C. Borgohain, FIE', 'N/A', '-', '1990-1991'),
(6, '', 'HONY. SECRETARY', 'Er. S. P. Das Purkayastha, MIE', 'N/A', '-', '1990-1991'),
(7, '', 'CHAIRMAN', 'Dr. N. C. Ganguly, FIE', 'N/A', '-', '1991-1993'),
(8, '', 'HONY. SECRETARY', 'Er. Sankar Sen, MIE', 'N/A', '-', '1991-1993'),
(9, '', 'CHAIRMAN', 'Dr. B.U.A. Barbhuiya, FIE', 'N/A', '-', '1993-1995'),
(10, '', 'HONY. SECRETARY', 'Er. Haridas Dutta, MIE', 'N/A', '-', '1993-1995'),
(11, '', 'CHAIRMAN', 'Er. A. T. Chakraborty, FIE', 'N/A', '-', '1995-1997'),
(12, '', 'HONY. SECRETARY  (UPTO 12-01-1996)', 'Er. A. K. Endow', 'N/A', '-', '1995-1997'),
(13, '', 'HONY. SECRETARY', 'Er. S. P. Das Purkayastha, FIE', 'N/A', '-', '1995-1997'),
(14, '', 'CHAIRMAN', 'Er. S. M. Dev, FIE', 'N/A', '-', '1997-1999'),
(15, '', 'HONY. SECRETARY', 'Er. S. P. Das Purkayastha, FIE', 'N/A', '-', '1997-1999'),
(16, '', 'CHAIRMAN', 'Er. N. R. Laskar, FIE', 'N/A', '-', '1999-2001'),
(17, '', 'HONY. SECRETARY', 'Er. Angshu Kumar Ray, MIE', 'N/A', '-', '1999-2001'),
(18, '', 'CHAIRMAN', 'Er. S. P. Das Purkayastha, FIE', 'N/A', '-', '2001-2003'),
(19, '', 'HONY. SECRETARY  (UPTO 22-02-2002)', 'Er. Angshu Kumar Ray, MIE', 'N/A', '-', '2001-2003'),
(20, '', 'HONY. SECRETARY', 'Er. P. P. Nath, MIE', 'N/A', '-', '2001-2003'),
(21, '', 'CHAIRMAN', 'Er. P. K. Deb, FIE', 'N/A', '-', '2003-2005'),
(22, '', 'HONY. SECRETARY', 'Er. S. C. Choudhury, MIE', 'N/A', '-', '2003-2005'),
(23, '', 'CHAIRMAN', 'Er. Haridas Dutta, MIE', 'N/A', '-', '2005-2007'),
(24, '', 'HONY. SECRETARY', 'Er. B. K. Roy, MIE', 'N/A', '-', '2005-2007'),
(25, '', 'CHAIRMAN', 'Er. K. K. Dutta, FIE', 'N/A', '-', '2007-2009'),
(26, '', 'HONY. SECRETARY', 'Er. Prasanta Dey, AMIE', 'N/A', '-', '2007-2009'),
(27, '', 'CHAIRMAN', 'Er. Angshu Kumar Ray, FIE', 'ELECTRICAL', '9435070154', '2009-2011'),
(28, '', 'HONY. SECRETARY', 'Er. Gautam Dutta Choudhury, MIE', 'CIVIL', '9435373508', '2009-2011'),
(29, '', 'CHAIRMAN', 'Er. S R Swami, FIE', 'CIVIL', '9435073427', '2011-2013'),
(30, '', 'HONY. SECRETARY', 'Er. N R Choudhury, FIE', 'N/A', '-', '2011-2013'),
(31, '', 'CHAIRMAN', 'Er. S C Choudhury, MIE', 'N/A', '-', '2013-2015'),
(32, '', 'HONY. SECRETARY  (UPTO 09-06-2014)', 'Er. D Goswami, AMIE', 'N/A', '-', '2013-2015'),
(33, '', 'HONY. SECRETARY', 'Er. D Ghosh, AMIE', 'N/A', '-', '2013-2015'),
(34, '', 'CHAIRMAN', 'Er. D P Roy, FIE', 'N/A', '-', '2015-2017'),
(35, '', 'HONY. SECRETARY', 'Er. B Das Gupta, AMIE', 'N/A', '-', '2015-2017'),
(36, '', 'CHAIRMAN', 'ER. NIKHIL RANJAN CHOUDHURY, FIE', 'N/A', '-', '2017-2019'),
(37, '', 'HONY. SECRETARY', 'ER. DEEPAK KUMAR KUNDU, FIE', 'N/A', '-', '2017-2019'),
(40, '', 'CHAIRMAN', 'ER.GAUTAM  DUTTA CHOUDHURY,MIE', 'N/A', '', '2019-2022'),
(41, '', 'HONY. SECRETARY', 'ER. BISWAJIT PURKAYASTHA,FIE', 'N/A', '', '2019-2022');

-- --------------------------------------------------------

--
-- Table structure for table `executivemaster`
--

CREATE TABLE `executivemaster` (
  `id` int(11) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `designation` varchar(500) DEFAULT NULL,
  `name` varchar(500) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `contactno` varchar(50) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `executivemaster`
--

INSERT INTO `executivemaster` (`id`, `image`, `designation`, `name`, `address`, `contactno`, `year`) VALUES
(3, 'Chairman Photo.png', 'CHAIRMAN', 'ER. GAUTAM DUTTA CHOUDHURY, MIE', 'CIVIL', '+918812994606/9435373508', '2019-2022'),
(4, 'Secy. Photo.jpg', 'HONY. SECRETARY', 'ER. BISWAJIT PURKAYSTHA, MIE', 'Electronics', '7002914942', '2019-2022'),
(5, '', 'MEMBER', 'ER.SAUGATA SHOME, MIE', 'CIVIL', '9435070431', '2019-2022'),
(6, '', 'MEMBER', 'ER.PINAK PANI NATH,MIE', 'CIVIL', '9435070086', '2019-2022'),
(7, '', 'MEMBER', 'ER.SUJIT KUMAR BAISHNAB,MIE', 'CIVIL', '9435070170', '2019-2021'),
(8, '', 'MEMBER', 'ER. PRASANNA KUMAR G V, MIE', 'AGRICULTURE', '9435638360', '2019-2021'),
(9, '', 'MEMBER', 'ER. HARIDAS DUTTA, MIE', 'CHEMICAL', '9435173535', '2019-2022'),
(10, '', 'MEMBER', 'ER. RATNAJYOTI DUTTA CHOUDHURY, MIE', 'ENVIRONMENT', '9435070822', '2019-2022'),
(11, '', 'MEMBER', 'ER. ARNAB PAUL, AMIE', 'COMPUTER', '9435883233', '2019-2021'),
(12, '', 'MEMBER', 'ER. DEBAMALYA GHOSH, AMIE', 'PRODUCTION', '9401335493', '2019-2022'),
(13, '', 'MEMBER', 'ER. PRAN GOPAL PAUL, AMIE', 'ELECTRONICS', '7002684059', '2019-2022'),
(14, '', 'MEMBER', 'ER. SADHAN NATH, MIE', 'MECHANICAL', '9974065193', '2019-2022'),
(15, '', 'MEMBER', 'ER. PRATIP DAS GUPTA, MIE', 'MECHANICAL', '6002744686', '2019-2022'),
(16, '', 'MEMBER', 'ER. RAJIB DEY, MIE', 'ELECTRICAL', '6295439046/7086731971', '2019-2022'),
(17, '', 'MEMBER', 'ER. SUBASH CHANDRA CHOUDHURY, MIE', 'ELECTRICAL', '9435070631', '2019-2022'),
(18, '', 'IMM. PAST CHAIRMAN', 'ER. NIKIL RANJAN COUDHURY, FIE', 'EX-OFFICIO MEMBER/IMMEDIATE PAST CHAIRMAN', '9435073660', '2019-2022'),
(19, '', 'IMM. PAST HONY. SECRETARY', 'ER. DEEPAK KUMAR KUNDU, FIE', 'EX-OFFICIO MEMBER/IMMEDIATE PAST HONY SEC', '9435071873/9365909682', '2019-2022'),
(20, '', 'CHAIRMAN (ASSAM STATE CENTRE)', 'ER. S K KAKOTY, FIE', 'EX-OFFICIO MEMBER', '-', '2019-2022'),
(21, '', 'HONY. SECRETARY (ASSAM STATE CENTRE)', 'ER.NURUZ ZAMAN, FIE', 'EX-OFFICIO MEMBER', '-', '2019-2022'),
(23, '', ' CO-OPTED MEMBER', 'ER.SUDIP DAS, MIE ', 'CIVIL', '8638405142', '2021-2022'),
(24, '', ' CO-OPTED MEMBER', 'ER.PARTHA PAKRAY,MIE', 'COMPUTER', '8259065018', '2021-2022');

-- --------------------------------------------------------

--
-- Table structure for table `headerattachment`
--

CREATE TABLE `headerattachment` (
  `id` int(11) NOT NULL,
  `caption` varchar(100) DEFAULT NULL,
  `attachment` varchar(100) DEFAULT NULL,
  `type` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `headerattachment`
--

INSERT INTO `headerattachment` (`id`, `caption`, `attachment`, `type`) VALUES
(1, 'About IEI', 'About IEI.pdf', NULL),
(2, 'Royal Charter 1935', 'gntg.html', NULL),
(3, 'Attorney General of India', 'Opinion_M_C_Setalvad,Attorney General of India.pdf', NULL),
(4, 'Bye-Laws', 'Bye-Laws.pdf', NULL),
(5, 'Regulations', 'Regulations.pdf', NULL),
(6, 'IEI Arbitration', 'IEI Arbitration.pdf', 1),
(7, 'Form for Empanelment of Arbitrator', 'Form for empanelment.pdf', 1),
(8, 'Fees for Empanelment of Arbitrator', 'Fee for Empanellment of Arbitrator.pdf', 1),
(9, 'Guidelines for Empanelment of Arbitrator', 'Guidelines for Empanellment of Arbitrators.pdf', 1),
(10, 'IEI Panel of Arbitrators', 'IEI_arbitrators_panel_Feb 2021.pdf', 1),
(11, 'Academics', 'Academics.pdf', NULL),
(12, 'Membership', 'Membership.pdf', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `memberheadermaster`
--

CREATE TABLE `memberheadermaster` (
  `id` int(11) NOT NULL,
  `header` varchar(500) DEFAULT NULL,
  `pdf` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `memberheadermaster`
--

INSERT INTO `memberheadermaster` (`id`, `header`, `pdf`) VALUES
(2, 'List of Corporate Members as on 04-March 2021', 'Corporate Members 2021.pdf'),
(5, 'List of Corporate Members as on 31st March 2022', 'LIST OF CORPORATE MEMBERS AS ON 31ST MARCH  2022.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `membermaster`
--

CREATE TABLE `membermaster` (
  `id` int(11) NOT NULL,
  `name` varchar(500) DEFAULT NULL,
  `membershipno` varchar(100) DEFAULT NULL,
  `branchcode` varchar(100) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `mobileno` varchar(20) DEFAULT NULL,
  `emailid` varchar(50) DEFAULT NULL,
  `headerid` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `type` varchar(20) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `details` varchar(5000) DEFAULT NULL,
  `photo` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `type`, `name`, `details`, `photo`) VALUES
(1, 'Teacher', 'Sourav', 'Maths Teacher', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `newsmediagallerymaster`
--

CREATE TABLE `newsmediagallerymaster` (
  `id` int(11) NOT NULL,
  `year` varchar(10) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `caption` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `newsmediagallerymaster`
--

INSERT INTO `newsmediagallerymaster` (`id`, `year`, `image`, `caption`) VALUES
(2, '2019', 'Engnr Day 2019.jpg', 'Engineers Day Celebration'),
(6, '2020', '12-Jul-202003-14-59WhatsApp Image 2020-07-12 at 12.47.23 AM (2).jpeg', 'National Science Day Celebration'),
(7, '2020', '12-Jul-202003-15-50WhatsApp Image 2020-07-12 at 12.47.23 AM (3).jpeg', 'National Science Day Celebration');

-- --------------------------------------------------------

--
-- Table structure for table `noticemaster`
--

CREATE TABLE `noticemaster` (
  `id` int(11) NOT NULL,
  `text` varchar(500) DEFAULT NULL,
  `pdf` varchar(500) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `noticemaster`
--

INSERT INTO `noticemaster` (`id`, `text`, `pdf`, `date`) VALUES
(4, '31st Annual General Meeting of Silchar Local Centre - Regarding', 'IE AGM.pdf', '2021-04-05'),
(5, 'Procedure for Conduct of Elections', 'Election_Procedure.pdf', '2021-09-01'),
(6, 'Notice Inviting Nominations For Council Election From Divisions', 'Self_Nominations.pdf', '2021-09-01'),
(7, '54th Engineers Day,2021', 'New (2).pdf', '2021-09-02'),
(8, '32nd Annual General Meeting of Silchar Local Centre', '32nd Annual General Meeting of Silchar Local Centre (2020-21).pdf', '2021-10-02'),
(10, '53rd Engineers Day 2020', 'Invitation53rd Engineers Day2029r (2).pdf', '2020-08-23'),
(12, '33rd Foundation Day 2022', '33rd foundation day 2022.pdf', '2022-01-26'),
(13, 'World Telecommunication & Information Society Day2022', 'World Telecommunication & Information Society Day 2022.pdf', '2022-05-11'),
(15, 'Invitation Independence Day 2022', '76th Independence Day 2022.pdf', '2022-08-12'),
(16, '55th Engineers Day Celebration', '55th Engineers Day 2022.pdf', '2022-08-28'),
(17, '33rd Annual General Meeting', '33rd Annual General Meeting 2022.pdf', '2022-08-29');

-- --------------------------------------------------------

--
-- Table structure for table `photogallerymaster`
--

CREATE TABLE `photogallerymaster` (
  `id` int(11) NOT NULL,
  `year` varchar(10) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `caption` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `photogallerymaster`
--

INSERT INTO `photogallerymaster` (`id`, `year`, `image`, `caption`) VALUES
(37, '1990-2017', '23-Sep-201808-20-58Big2.jpg', 'IEI Silchar'),
(38, '1990-2017', '23-Sep-201808-21-12Big3.jpg', 'IEI Silchar'),
(41, '1990-2017', '277.jpg', 'IEI Silchar'),
(43, '1990-2017', '288.jpg', 'IEI Silchar'),
(45, '1990-2017', '7.jpg', 'IEI Silchar'),
(46, '1990-2017', '8.jpg', 'IEI Silchar'),
(47, '1990-2017', '9.jpg', 'IEI Silchar'),
(48, '1990-2017', '10.jpg', 'IEI Silchar'),
(49, '1990-2017', '11.jpg', 'IEI Silchar'),
(50, '1990-2017', '12.jpg', 'IEI Silchar'),
(51, '1990-2017', '13.jpg', 'IEI Silchar'),
(52, '1990-2017', '14.jpg', 'IEI Silchar'),
(53, '1990-2017', '15.jpg', 'IEI Silchar'),
(54, '1990-2017', '16.jpg', 'IEI Silchar'),
(55, '1990-2017', '17.jpg', 'IEI Silchar'),
(56, '1990-2017', '18.jpg', 'IEI Silchar'),
(57, '1990-2017', '19.jpg', 'IEI Silchar'),
(58, '1990-2017', '20.jpg', 'IEI Silchar'),
(59, '1990-2017', '21.jpg', 'IEI Silchar'),
(60, '1990-2017', '22.jpg', 'IEI Silchar'),
(61, '1990-2017', '23.jpg', 'IEI Silchar'),
(62, '1990-2017', '24.jpg', 'IEI Silchar'),
(63, '1990-2017', '25.jpg', 'IEI Silchar'),
(64, '1990-2017', '26.jpg', 'IEI Silchar'),
(65, '1990-2017', '27.jpg', 'IEI Silchar'),
(66, '1990-2017', '28.jpg', 'IEI Silchar'),
(67, '1990-2017', '29.jpg', 'IEI Silchar'),
(68, '1990-2017', '30.jpg', 'IEI Silchar'),
(69, '1990-2017', '31.jpg', 'IEI Silchar'),
(70, '1990-2017', '32.jpg', 'IEI Silchar'),
(71, '1990-2017', '33.jpg', 'IEI Silchar'),
(72, '1990-2017', '35.jpg', 'IEI Silchar'),
(73, '1990-2017', '36.jpg', 'IEI Silchar'),
(74, '1990-2017', '37.jpg', 'IEI Silchar'),
(75, '1990-2017', '38.jpg', 'IEI Silchar'),
(76, '1990-2017', '333.jpg', 'IEI Silchar'),
(77, '1990-2017', '299.jpg', 'IEI Silchar'),
(78, '1990-2017', '311.jpg', 'IEI Silchar'),
(79, '1990-2017', '34.jpg', 'IEI Silchar'),
(80, '1990-2017', '344.jpg', 'IEI Silchar'),
(82, '2018-2020', '0.jpg', 'Engineers Day Celebration'),
(83, '2018-2020', '2.jpg', 'Engineers Day Celebration'),
(84, '2018-2020', '3.jpg', 'Engineers Day Celebration'),
(85, '2018-2020', '4.jpg', 'Engineers Day Celebration'),
(86, '2018-2020', '5.jpg', 'Engineers Day Celebration'),
(87, '2018-2020', '6.jpg', 'Engineers Day Celebration'),
(88, '2018-2020', '8.jpg', 'Glimpse of Seminar'),
(89, '2018-2020', '01.jpeg', 'Foundation Day Celebration'),
(90, '2018-2020', '2.jpeg', 'Foundation Day Celebration'),
(91, '2018-2020', '12.jpeg', 'Foundation Day Celebration'),
(92, '2018-2020', '13.jpeg', 'Foundation Day Celebration'),
(93, '2018-2020', '14.jpeg', 'Foundation Day Celebration'),
(94, '2018-2020', '15.jpeg', 'Foundation Day Celebration'),
(95, '2018-2020', '16.jpeg', 'Foundation Day Celebration'),
(96, '2018-2020', '17.jpeg', 'Foundation Day Celebration'),
(97, '2018-2020', '18.jpeg', 'Foundation Day Celebration'),
(98, '2018-2020', '19.jpeg', 'Foundation Day Celebration'),
(99, '2018-2020', '20.jpeg', 'Foundation Day Celebration'),
(100, '2018-2020', '21.jpeg', 'Foundation Day Celebration'),
(102, '2018-2020', '23.jpeg', 'Foundation Day Celebration'),
(103, '2018-2020', '3.jpeg', 'National Science Day Celebration'),
(104, '2018-2020', '4.jpeg', 'National Science Day Celebration'),
(105, '2018-2020', '5.jpeg', 'National Science Day Celebration'),
(106, '2018-2020', '6.jpeg', 'National Science Day Celebration'),
(107, '2018-2020', '7.jpeg', 'National Science Day Celebration'),
(108, '2018-2020', '8.jpeg', 'National Science Day Celebration'),
(109, '2018-2020', '9.jpeg', 'National Science Day Celebration'),
(110, '2018-2020', '10.jpeg', 'National Science Day Celebration'),
(111, '2018-2020', '25.jpeg', 'World Environment Day Celebration'),
(112, '2018-2020', '26.jpeg', 'World Environment Day Celebration'),
(113, '2018-2020', '27.jpeg', 'World Environment Day Celebration'),
(114, '2018-2020', '28.jpeg', 'World Environment Day Celebration'),
(116, '2018-2020', '30.jpeg', 'Book Release Ceremony'),
(117, '2018-2020', '24.jpeg', 'Glimpses of Relief Distribution During COVID-19 Pandemic'),
(118, '2018-2020', '500.jpg', 'Inauguration of Gr-IV Employees Quarter'),
(119, '2021', '0.jpeg', 'Republic Day Celebration'),
(120, '2021', '1.jpeg', 'Republic Day Celebration'),
(121, '2021', '2.jpeg', 'Republic Day Celebration'),
(123, '2021', '4.jpeg', 'Republic Day Celebration'),
(124, '2021', '5.jpeg', 'Republic Day Celebration'),
(125, '2021', '6.jpeg', 'Foundation Day Celebration'),
(126, '2021', '8.jpeg', 'Foundation Day Celebration'),
(127, '2021', '9.jpeg', 'Foundation Day Celebration'),
(128, '2018-2020', 'IN01.jpg', 'Inauguration of New Building'),
(129, '2018-2020', 'IN03.jpg', 'Inauguration of New Building'),
(130, '2018-2020', 'IN04.jpg', 'Inauguration of New Building'),
(131, '2018-2020', 'IN05.jpg', 'Inauguration of New Building'),
(132, '2018-2020', 'IN06.jpg', 'View of New Building Toilet Amenities '),
(133, '2018-2020', 'IN07.jpg', 'View of New Building Toilet Amenities '),
(134, '2018-2020', 'IN08.jpg', 'Inauguration of New Building'),
(135, '2018-2020', 'IN09.jpg', 'Inauguration of New Building'),
(136, '2018-2020', 'IN10.jpg', 'Inauguration of New Building'),
(137, '2018-2020', 'IN11.jpg', 'Inauguration of New Building'),
(138, '2018-2020', 'IN12.jpg', 'Inauguration of New Building'),
(139, '2018-2020', 'IN13.jpg', 'Inauguration of New Building'),
(140, '2018-2020', 'IN02.jpg', 'Inauguration of Gr-IV Employees Quarter'),
(141, '2018-2020', 'IN14.jpg', 'Inner View of Gr-IV Employees Quarter'),
(142, '2018-2020', 'IN15.jpg', 'Inner View of Gr-IV Employees Quarter'),
(143, '2018-2020', 'IN16.jpg', 'Inner View of Gr-IV Employees Kitchen');

-- --------------------------------------------------------

--
-- Table structure for table `slidermaster`
--

CREATE TABLE `slidermaster` (
  `id` int(11) NOT NULL,
  `text` varchar(500) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `slidermaster`
--

INSERT INTO `slidermaster` (`id`, `text`, `image`) VALUES
(7, 'HEllo Admin', '760476d230fdb15153c3377fb961d080_400x400.jpeg'),
(9, 'Ruins of Dimasa Kingdom, Khaspur', 'photo_2021-04-26_11-38-56.jpg'),
(11, 'Ruins of Dimasa Kingdom, Khaspur', 'Khaspur 2.jpg'),
(13, 'Scenic Beauty of Jatinga River', 'Jatinga River.jpg'),
(14, 'Scenic Beauty of Jatinga River', 'photo_2021-04-26_11-39-14.jpg'),
(16, 'Scenic View of Tea Garden of Cachar', 'photo_2021-04-26_11-39-19.jpg'),
(18, 'Summer fun at Dolu Lake, Silchar', 'Dolu Lake 1.jpg'),
(19, 'Scenic View of Chatla Wetland, Silchar', 'Chatla 1.jpg'),
(20, 'Scenic View of Largest Wetland of Asia, Shonbeel', 'Shonbeel 1.jpg'),
(21, 'Hello admin and engineers...gh057 was here', '760476d230fdb15153c3377fb961d080_400x400.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `testimonialmaster`
--

CREATE TABLE `testimonialmaster` (
  `id` int(11) NOT NULL,
  `caption` varchar(500) DEFAULT NULL,
  `text` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `testimonialmaster`
--

INSERT INTO `testimonialmaster` (`id`, `caption`, `text`) VALUES
(1, 'The scientist discovers a new type of material or energy and the engineer discovers a new use for it.', 'Gordon Lindsay Glegg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aboutus`
--
ALTER TABLE `aboutus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activitymaster`
--
ALTER TABLE `activitymaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `annualreportmaster`
--
ALTER TABLE `annualreportmaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bannermaster`
--
ALTER TABLE `bannermaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactmaster`
--
ALTER TABLE `contactmaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deskmaster`
--
ALTER TABLE `deskmaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exchairmansecretarymaster`
--
ALTER TABLE `exchairmansecretarymaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `executivemaster`
--
ALTER TABLE `executivemaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headerattachment`
--
ALTER TABLE `headerattachment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memberheadermaster`
--
ALTER TABLE `memberheadermaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `membermaster`
--
ALTER TABLE `membermaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsmediagallerymaster`
--
ALTER TABLE `newsmediagallerymaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `noticemaster`
--
ALTER TABLE `noticemaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `photogallerymaster`
--
ALTER TABLE `photogallerymaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slidermaster`
--
ALTER TABLE `slidermaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonialmaster`
--
ALTER TABLE `testimonialmaster`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activitymaster`
--
ALTER TABLE `activitymaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `annualreportmaster`
--
ALTER TABLE `annualreportmaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `bannermaster`
--
ALTER TABLE `bannermaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contactmaster`
--
ALTER TABLE `contactmaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `deskmaster`
--
ALTER TABLE `deskmaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exchairmansecretarymaster`
--
ALTER TABLE `exchairmansecretarymaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `executivemaster`
--
ALTER TABLE `executivemaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `headerattachment`
--
ALTER TABLE `headerattachment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `memberheadermaster`
--
ALTER TABLE `memberheadermaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `membermaster`
--
ALTER TABLE `membermaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `newsmediagallerymaster`
--
ALTER TABLE `newsmediagallerymaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `noticemaster`
--
ALTER TABLE `noticemaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `photogallerymaster`
--
ALTER TABLE `photogallerymaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `slidermaster`
--
ALTER TABLE `slidermaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `testimonialmaster`
--
ALTER TABLE `testimonialmaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
