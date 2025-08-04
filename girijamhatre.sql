-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 13, 2023 at 09:59 PM
-- Server version: 5.7.42-cll-lve
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `girijamhatre`
--

-- --------------------------------------------------------

--
-- Table structure for table `admission`
--

CREATE TABLE `admission` (
  `Enroll` int(11) NOT NULL,
  `std_id` varchar(255) NOT NULL,
  `mdm` varchar(20) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `aadhar_num` varchar(255) NOT NULL,
  `contact_no` varchar(12) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `caste` varchar(50) NOT NULL,
  `sub_caste` varchar(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `mother_tongue` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `dob` varchar(50) NOT NULL,
  `in_words_dob` varchar(500) NOT NULL,
  `birth_place` varchar(50) NOT NULL,
  `blood_group` varchar(50) NOT NULL,
  `differently_abled` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `pre_add` text NOT NULL,
  `mother_guardians_name` varchar(255) NOT NULL,
  `mother_qualification` varchar(255) NOT NULL,
  `mother_occupation` varchar(255) NOT NULL,
  `mother_office_address` text NOT NULL,
  `father_guardians_name` varchar(255) NOT NULL,
  `father_qualification` varchar(255) NOT NULL,
  `father_occupation` varchar(255) NOT NULL,
  `father_office_address` text NOT NULL,
  `std` varchar(250) NOT NULL,
  `state` varchar(250) NOT NULL,
  `dist` varchar(250) NOT NULL,
  `last_school` varchar(250) NOT NULL,
  `date` date DEFAULT NULL,
  `father_phno` varchar(250) NOT NULL,
  `mother_phno` varchar(250) NOT NULL,
  `sib_enno` varchar(250) NOT NULL,
  `sib_name` varchar(250) NOT NULL,
  `sib_std` varchar(250) NOT NULL,
  `pin` varchar(250) NOT NULL,
  `email_id` varchar(250) NOT NULL,
  `area` varchar(250) NOT NULL,
  `std_type` varchar(250) NOT NULL,
  `clg_yr` varchar(250) NOT NULL,
  `clg_coursename` varchar(250) NOT NULL,
  `clg_course` varchar(250) NOT NULL,
  `clg_medium` varchar(250) NOT NULL,
  `course_sub` varchar(250) NOT NULL,
  `trans_status` varchar(250) NOT NULL,
  `trans_id` varchar(250) NOT NULL,
  `category` varchar(250) NOT NULL,
  `whatsapp_no` varchar(250) NOT NULL,
  `Gr_num` varchar(250) NOT NULL,
  `course` varchar(50) NOT NULL,
  `coursename` varchar(50) NOT NULL,
  `year` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admission`
--

INSERT INTO `admission` (`Enroll`, `std_id`, `mdm`, `last_name`, `first_name`, `father_name`, `aadhar_num`, `contact_no`, `gender`, `caste`, `sub_caste`, `religion`, `mother_tongue`, `nationality`, `dob`, `in_words_dob`, `birth_place`, `blood_group`, `differently_abled`, `address`, `pre_add`, `mother_guardians_name`, `mother_qualification`, `mother_occupation`, `mother_office_address`, `father_guardians_name`, `father_qualification`, `father_occupation`, `father_office_address`, `std`, `state`, `dist`, `last_school`, `date`, `father_phno`, `mother_phno`, `sib_enno`, `sib_name`, `sib_std`, `pin`, `email_id`, `area`, `std_type`, `clg_yr`, `clg_coursename`, `clg_course`, `clg_medium`, `course_sub`, `trans_status`, `trans_id`, `category`, `whatsapp_no`, `Gr_num`, `course`, `coursename`, `year`) VALUES
(1, '', 'ENGLISH', 'YADAV', 'SAANVI', 'MANOJ', '', '9819618041', 'FEMALE', 'General', 'HINDU', 'HINDU', 'HINDI', 'INDIAN', '2017-08-13', '', 'MUMBAI', '', 'NO', 'CHANDRABALI YADAV CHAWL, YADAV NAGAR, SHAKAR ROAD, JOGESHWARI WEST, MUMBAI -400102', '', 'SUMAN YADAV', 'GRADUATE', '', '', 'MANOJ YADAV', 'GRADUATE', 'ACCOUNTANT', '', 'SENIOR.KG', 'MAHARASHTRA', 'MUMBAI', 'NO', '2021-10-13', '9819618041', '9819618041', '', '', '', '400102', 'MANOJ08YADAV@REDIFFMAIL.COM', 'JOGESHWARI WEST', 'SCHOOL', '', '', '', '', '', '', '', '', '', '', 'DEFAULT', '', 'DEFAULT'),
(2, '', 'ENGLISH', 'BHANDARI', 'ARSHSINGH', 'PRADEEPSINGH', '', '9769616487', 'MALE', 'General', '', 'HINDU', 'HINDI', '', '2018-08-29', '', 'MUMBAI', '', 'DEFAULT', 'B1107, SAI ENCLAVE BUILDING\r\nJUCHANDRA ROAD\r\nNAIGAON EAST', '', 'ASHIYA BHANDARI', 'M.COM', 'OFFICE', '', 'PRADEEPSINGH BHANDARI', 'M.COM', 'OFFICE', '', 'JUNIOR.KG', '', '', '', '2021-11-17', '9987219742', '9769616487', '', '', '', '', '', '', 'SCHOOL', '', '', '', '', '', '', '', '', '', '', 'DEFAULT', '', 'DEFAULT'),
(3, '', 'ENGLISH', 'GUPTA', 'SUJEET', 'DHARMENDRA', '766154760903', '9373093139', 'MALE', 'General', 'GUPTA', 'HINDU', 'HINDI', 'INDIAN', '2005-05-01', '', 'BIHAR', 'B+', 'NO', 'NAIGAON EAST', '', 'VIDYAUATI', '5TH', 'HOUSEWIFE', 'NAIGAON EAST', 'DHARMENDRA GUPTA', '8TH', 'CARPAINTER', 'KANDIVALI', 'NURSERY', 'MAHARASHTRA', 'PALGHAR', 'R.D MEMORIAL HIGH SCHOOL', '2022-09-22', '9373093139', '9373093139', '', '', '', '401208', 'AG7307958@GMAIL.COM', 'KHOPRIPADA WAKIPADA', 'COLLEGE', '', '', '', '', '', '', '', '', '', '', 'COMMERCE', 'IT/SP', 'S.Y.J.C'),
(4, '', 'ENGLISH', 'SHAH', 'SUJEET', 'DHARMENDRA', '766154760903', '9373093139', 'MALE', 'General', 'GUPTA', 'HINDU', 'HINDI', 'INDIAN', '2005-05-01', '', 'BIHAR', 'B+', 'NO', 'NAIGAON EAST', '', 'VIDYAUATI', '5TH', 'HOUSEWIFE', 'NAIGAON EAST', 'DHARMENDRA SHAH', '8TH', 'CARPAINTER', 'KANDIVALI', 'NURSERY', 'MAHARASHTRA', 'PALGHAR', 'R.D MEMORIAL HIGH SCHOOL', '2022-09-22', '9373093139', '9373093139', '', '', '', '401208', 'AG7307958@GMAIL.COM', 'KHOPRIPADA WAKIPADA NAIGAON', 'COLLEGE', '', '', '', '', '', '', '', '', '', '', 'COMMERCE', 'IT/SP', 'F.Y.J.C'),
(5, '', 'ENGLISH', 'SHAH', 'SUJEET', 'DHARMENDRA', '766154760903', '9373093139', 'MALE', 'General', 'OBC', 'HINDU', 'HINDI', 'INDIAN', '2005-05-01', '', 'BIHAR', 'B+', 'NO', 'NAIGAON EAST', '', 'VIDYAUATI', '5TH', 'HOUSEWIFE', 'NAIGAON EAST', 'DHARMENDRA SHAH', '8TH', 'CARPAINTER', 'KANDIVALI', 'NURSERY', 'MAHARASHTRA', 'PALGHAR', 'R.D MEMORIAL HIGH SCHOOL', '2022-09-23', '9373093139', '9373093139', '', '', '', '401208', 'AG7307958@GMAIL.COM', 'KHOPRIPADA WAKIPADA NAIGAON (E)', 'COLLEGE', '', '', '', '', '', '', '', '', '', '', 'COMMERCE', 'IT/SP', 'F.Y.J.C');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(10) UNSIGNED NOT NULL,
  `fname` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `phno` varchar(12) DEFAULT NULL,
  `subject` TEXT DEFAULT NULL,
  `msg` TEXT  DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `fname`, `email`, `phno`, `subject`, `msg`) VALUES
(1, 'sonali', 'sonali@gmail.com', '7083455838', 'demo', ''),
(2, 'sam', 'sonali@gmail.com', '7083455838', 'asa', 'wewe'),
(3, 'mbm', 'mbvm', '7083455838', 'asc', 'sdad'),
(4, 'DscissPedly', 'revers@o5o5.ru', '85881748436', 'дизайн пѬоек� загоѬодного дома', '<a href=https://www.dizayn-studio.ru/dizayn/dizayn-doma>дизайн дома</a> \r\nTegs: заказа��R дизайн ин�еѬ�RеѬа https://www.dizayn-studio.ru/ \r\n \r\n<u>дизайн ин�еѬ�RеѬа кваѬ�иѬ в москве</u> \r\n<i>�'),
(5, 'M. Al-Kuwari', 'drmohammed@email-checker.us', '86946458179', 'Business Loan Offer', 'Gulf Business Services Limited - We are a UK Based Investment and Loan Company offering Corporate and Personal Loan at 2% Interest Rate for a duration of 10 Years. \r\n \r\nWe have a Business Loan Offer for your project. We also pay 1% commission to brok'),
(6, 'Ashlay Hazalton', 'ashlayhazalton36145@gmail.com', '84129119183', 'How to win casino by free bonus', 'Hi, this is Chris. \r\nWho win all online casinos by using FREE BONUS. \r\n \r\nWitch mean, I don�"t really spend money in online casinos. \r\n \r\nBut I win every time, and actually, everybody can win by following my directions. \r\n \r\neven you can win! \r\n \r\nS'),
(7, 'Sicfpdrack', 'revers@o5o5.ru', '83283472251', 'пе�!а��R на пленке для с�екла', '<a href=https://signprint24.ru/>пѬямая ђ� пе�!а��R на плас�ике</a> \r\nTegs: Ѭел�Rе�ная ђ� пе�!а��R https://signprint24.ru/ \r\n \r\n<u>ђ� пе�!а��R на пенокаѬ�оне</u> \r\n<i>ђ� пе�!а��R на кеѬ'),
(8, 'BRIJESH SHARMA', 'Brijesh6641@gmail.com', '8286596641', 'Skill India Center', 'PMKVY 3.0 Porject Skill India '),
(9, 'Sicfpdrack', 'revers@o5o5.ru', '83873951383', 'ђ� пе�!а��R �веѬ�R', '<a href=https://signprint24.ru/>пѬаймеѬ для ђ� пе�!а�и по ме�аллђ</a> \r\nTegs: пѬозѬа�!ная ђ� пе�!а��R https://signprint24.ru/ \r\n \r\n<u>ђ� пе�!а��R сѬо�!но</u> \r\n<i>ђ� пе�!а��R с�оимос��'),
(10, 'Allennog', 'ernest32teterev@gmail.com', '81922783682', 'Fitness Clubs', 'Erectile dysfunction (ED) is obese, and they can include struggling to as impotence, although this means that there are many as embarrassment, although this means that works. The blood flow out or if it important to work with your self-confidence and'),
(11, 'Gaurav Manoj Ojha', 'MAIL2MANOJ78@GMAIL.COM', '8369837781', 'Online 1 Unit test exam', 'Getting an error while attempting the test'),
(12, 'DscissPedly', 'revers@o5o5.ru', '82695259539', 'дизайн ин�еѬ�RеѬа кваѬ�иѬ', '<a href=https://www.dizayn-studio.ru/>дизайн кваѬ�иѬ</a> \r\nTegs: дизайн кваѬ�иѬ�9 https://www.dizayn-studio.ru/ \r\n \r\n<u>дизайн пѬоек� кваѬ�иѬ�9 москва</u> \r\n<i>дизайн кваѬ�иѬ</i> \r\n<b>д'),
(13, 'David Song', 'noreply@googlemail.com', '84966159864', 'PROJECT FUNDING', 'Dear Sir/Madam, \r\nThis is a consultancy and brokerage Firm specializing in Growth Financial Loan. We wish to invest in any viable Project presented by your Management after reviews on your Business Project Presentation Plan. We look forward to your S'),
(14, 'Michael Rajiv', 'amirakhanum01@gmail.com', '82668697996', 'Need funding?', 'Hello Dear, \r\n \r\nGreetings to you and I hope this email meet at your best, I am working directly with a private family portfolio that can provide funding for credible clients with feasible projects. Currently, we have investment funds for viable proj'),
(15, 'Supriya yadav', 'Savitayash', '7977583442', 'All', 'Supriya yadav'),
(16, 'Supriya yadav', 'Savitayash', '7977583442', 'All', 'Supriya yadav'),
(17, 'skyreveryeagen', 'malinoleg91@mail.ru', '81796645655', 'Private jet charter flights cost of hire', ' \r\n<a href=https://www.skyrevery.com/destinations/private-jet-surgut/>Surgut Private Jet Charter </a>        -  more information on our website <a href=https://skyrevery.com>skyrevery.com</a> \r\n<a href=https://skyrevery.com/>Private jet rental</a> at'),
(18, 'Sicfpdrack', 'revers@o5o5.ru', '83827785731', 'ђ� пе�!а��R на мд�', '<a href=https://signprint24.ru/>��елкогѬа�ия ђ� пе�!а��R</a> \r\nTegs: ��иѬоко�оѬма�ная ђ� пе�!а��R https://signprint24.ru/ \r\n \r\n<u>ђ� пе�!а��R на ме�алле</u> \r\n<i>ђ� пе�!а��R на ме�алле'),
(19, 'Georgiana', 'tarczynski.georgiana63@gmail.com', '-75', '', '20 Clever Ways To Get Free Advertising On Google & Beyond : https://bit.ly/free-ads-here'),
(20, 'Sdvillbub', 'revers@o5o5.ru', '89787628444', 'Peak Scientific Instruments', '<a href=https://chimmed.ru/>immundiagnostik com</a> \r\nTegs: immundiagnostik.com https://chimmed.ru/ \r\n \r\n<u>Panasonic</u> \r\n<i>Panreac</i> \r\n<b>Parker Balston</b>'),
(21, 'Akash Sharma', 'akashsharma2112.as@gmail.com', '9082157954', 'Admission', 'For admission'),
(22, 'Timmy', 'timmy@bestlocaldata.com', '-2724818', '6 August 2021', '6 August 2021.\r\n\r\nThis is the last day BestLocalData.com will be online and operate. We are shutting down and all our data is for sale for $99.\r\n\r\nRegards,\r\nTimmy'),
(23, 'Sdvillbub', 'revers@o5o5.ru', '89659384187', 'absource de', '<a href=https://chimmed.ru/>sielc</a> \r\nTegs: sielc com https://chimmed.ru/products/laboratory_equipment?sectid=10&manufactor=Sielc \r\n \r\n<u>abhishek-impex com</u> \r\n<i>abhishek-impex.com</i> \r\n<b>absource</b>'),
(24, 'Ruggiero Moore', 'epsgloballc@gmail.com', '82658552973', 'loan offer⬦..apply now', 'Hello \r\n \r\nAre looking for a loan to start-up a business or to expand your business, project like construction, real estate and debt consolidation, or even as personal loan and have been turned down by banks and other financial institutions, We are  '),
(25, 'DscissPedly', 'revers@o5o5.ru', '87923267974', 'дизайн пѬоек�', '<a href=https://www.dizayn-studio.ru/dizayn-proekt-doma>дизайн пѬоек� загоѬодного дома</a> \r\nTegs: дизайн пѬоек� дома https://www.dizayn-studio.ru/dizayn-proekt-doma \r\n \r\n<u>дизайн пѬоек� ква�'),
(26, 'Hdcffdrack', 'revers@o5o5.ru', '86888932373', 'коѬпоѬа�ив в Ѭес�оѬане в москве', '<a href=https://pomestie-park.com/bankety/svadba/>в�9ездной Ѭес�оѬан на свад�Rбђ</a> \r\nTegs: в�9ездной Ѭес�оѬан � ен�9 https://pomestie-park.com/menu/ \r\n \r\n<u>кей�еѬинг на ден�R Ѭождения</'),
(27, 'Carina', 'ia.zebari49g@dongphucmaugiao.com', '-63', '', 'Get free traffic to your website from these top sites: https://bit.ly/free-traffic-sites-for-2021'),
(28, 'callmeWEK', 'temptheatsecon1981@mail.ru', '87988937176', 'call me', 'call me whatsapp: https://wa.me/79910404425'),
(29, 'Karan maurya ', ' Someshwar Nagar Naigaon East', '9167908681', '9167908681', 'Hxgxhc'),
(30, 'Donaldkaw', 'no-replyNugh@gmail.com', '81556955445', 'Want more customers for your business?', 'Good day!  girijamhatre.com \r\n \r\nDid you know that it is possible to send letter fully lawful? \r\nWe propose a new legal way of sending request through feedback forms. Such forms are located on many sites. \r\nWhen such letters are sent, no personal dat'),
(31, 'Tiffani', 'tiffani.emmons@googlemail.com', '-5849652', '', '20 Clever Ways To Get Free Advertising On Google & Beyond : https://bit.ly/free-stuffblog'),
(32, 'Hello', 'Amazon@gmail.com', '0', '123', 'Hello'),
(33, 'Sachin ', 'Sonuprince6676@gemil.com ', '9833165659', 'Scince', 'I am coming 2 day s'),
(34, 'intonvege', 'Nenindict@gmail.com', '86385414789', 'Cryptocurrency rates are breaking records', 'Cryptocurrency rates are breaking records, which means you have the opportunity to make money on cryptocurrencies. Join our system and start making money with us. Go to system: https://tinyurl.com/ygr9xd6r'),
(35, 'Alisha', 'alisha.irons@gmail.com', '-38', '', 'A maverick Japanese doctor recently leaked the secret ingredients of an ancient Japanese Tonic that targets the root cause of deep belly fat and activates a powerful little-known fat-burning hormone inside you⬦that MELTS away all your stubborn body'),
(36, 'DRIMA ANDRADES', 'drimaandrades@gmail.com', '7875032818', 'SP OC ', 'Enquiry for junior College teacher.'),
(37, 'Dong', 'rsmat@bitsharesbts.com', '-109', '', 'How to earn extra cash with your website without doing a thing: https://goolnk.com/jRokgO'),
(38, 'SEO X Press Digital Agency', 'no-replyNugh@gmail.com', '81761837264', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(39, 'Mike Jeff\r\n', 'kevencoleman7162@gmail.com\r\n', '84829411887', 'Increase sales for girijamhatre.com', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your girijamhatre.com website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and rip the benefits of such'),
(40, 'SmithHeisp', 'smithCerjn@nettirautakauppa.com', '88775941261', 'Vaccine high anecdote', 'Sputnik V vaccination has begun in Slovakia. The pass round of the Russian vaccine to the innate land was accompanied on a state scandal and led to the abandonment of Prime Woman of the fabric Igor Matovich and a revamp of the government. As a evolve'),
(41, 'Rax', 'baburovp@bk.ru', '87181737959', 'I promised.', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/yhmsx25o'),
(42, 'Mohammed Kuwari', 'office@trustsecurityco.com', '82661453331', 'Interesting Proposal', 'Greetings. \r\n \r\nI have an interesting business proposal to discuss with you/your company. \r\n \r\nMore details will follow upon your reply to  drmohammedalkuwari003@gmail.com   or WhatsApp: +971554845309 \r\n \r\nRegards, \r\n \r\nDr. M. Kuwari \r\nWhatsapp: +971'),
(43, 'Mike Wainwright\r\n', 'no-replywevenugh@gmail.com', '88899723639', 'Local SEO for more business', 'Hi there \r\n \r\nWe will increase your Local Ranks organically and safely, using only whitehat methods, while providing Google maps and website offsite work at the same time. \r\n \r\nPlease check our plans here, we offer Local SEO at cheap rates. \r\nhttps:/'),
(44, 'Mike Ayrton\r\n', 'no-replywevenugh@gmail.com', '82158966162', 'quality monthly SEO plans', 'Hi there \r\n \r\nI have just verified your SEO on  girijamhatre.com for its SEO Trend and saw that your website could use a push. \r\n \r\nWe will increase your SEO metrics and ranks organically and safely, using only whitehat methods, while providing month'),
(45, 'Rax', 'baburovp@bk.ru', '84531564843', 'I promised.', 'Hi, this is Julia. I am sending you my intimate photos as I promised. https://tinyurl.com/yewj9mhy'),
(46, 'Soumya  Pandey', 'Krishna sarita Pandey', '9967926459', 'Hindi', 'My test is not complete '),
(47, 'Aadarsh Sanjay Jha', 'Jhasanjaykumar934@gmail.com', '8999038145', 'History', 'Yes sir today homeworks done'),
(48, 'Mike Forman\r\n', 'no-replywevenugh@gmail.com', '84435397313', 'Increase sales for girijamhatre.com', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your girijamhatre.com website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and reap the benefits of suc'),
(49, 'skyreveryeagen', 'malinoleg91@mail.ru', '82114468536', 'АѬенда �!ас�ного самоле�а с экипажем', ' \r\n<a href=https://www.skyrevery.ru/airplanes/global-6000/>Час�н�9й самоле� Bombardier Global 6000 (�омбаѬд�Rе �лобал 6000) - SkyRevery</a>        -  подѬобнее на на��ем сай�е <a href=https://skyrevery.r'),
(50, 'Bennyamelt', 'olegivanover2@gmail.com', '88437312414', 'Free weight loss 15 kg for 1 month!', 'Free weight loss 15 kg for 1 month! -->  http://weightlosstrue.freecluster.eu/ \r\n<a href=\"http://weightlosstrue.freecluster.eu/?lol=1\">Free weight loss</a> <a href=http://weightlosstrue.freecluster.eu/?lol=1>Detail</a>:  <a href=http://weightlosstrue'),
(51, 'Louishoard', 'hillameliavbnx84062@gmail.com', '86666749411', 'free offline puzzle games download for pc', 'skdrlbsdjk37909453 \r\n \r\nfree download wunderlist for windows 10big mutha truckers 2 pc free downloadcar parking games free download for pc windows 8download minecraft story mode pc free full versionfirmware download for pc windows 10air attack 2 game'),
(52, 'Roberts Zuluf', 'rfzuluf@gmail.com', '86523674398', 'Trying to Reach you', 'Hi \r\nHow are you? I wanted to reach out to you and verify that email was a good way to reach you or We can discuss this via the telephone,WhatsApp only. +90 555 140 8097 or contact@frzuluf.com \r\nI count in your honor for a quick response for a good d'),
(53, 'Sanskruti', 'sanskruti.darekar@gmail.com', '9987113336', 'Job enquiry ', 'Looking for job in non teaching staff.'),
(54, 'Mike Goodman\r\n', 'no-replywevenugh@gmail.com', '85246658536', 'Local SEO for more business', 'Hello \r\n \r\nWe will improve your Local Ranks organically and safely, using only whitehat methods, while providing Google maps and website offsite work at the same time. \r\n \r\nPlease check our plans here, we offer Local SEO at cheap rates. \r\nhttps://spe'),
(55, 'Liglofove', 'catattack@wir.pl', '89153817137', 'apartamenty w augustowie', 'nocleg w augustowie <a href=\"https://www.noclegipracowniczneaugustow.site\">www.noclegipracowniczneaugustow.site</a> \r\naugustow noclegi w centrum <a href=\"https://www.noclegipracowniczneaugustow.site\">noclegi pracownicze w augustowie</a> \r\nï»¿nocle'),
(56, 'Mike Benson\r\n', 'no-replywevenugh@gmail.com', '86572683219', 'cheap monthly SEO plans', 'Hi there \r\n \r\nI have just verified your SEO on  girijamhatre.com for its SEO Trend and saw that your website could use a push. \r\n \r\nWe will improve your SEO metrics and ranks organically and safely, using only whitehat methods, while providing monthl'),
(57, 'Mike Sykes\r\n', 'no-replywevenugh@gmail.com', '82492796638', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(58, 'Veerusingh', 'veersingh95145@gmail.com', '8459362139', 'Commerce section ', 'Inquiry about vacancy for the post of commerce section subject'),
(59, 'Veerusingh', 'veersingh95145@gmail.com', '8459362139', 'Commerce section ', 'Inquiry about vacancy for the post of commerce section subject'),
(60, 'Bennyamelt', 'olegivanover3@gmail.com', '87623714226', 'You receive money transfer on 86.44$!', 'You receive money transfer on 86.44$! --> \r\n<a href=\"http://trueweightloss.iceiy.com/adult.php?s1=xrymer&lol=1\">Get money </a> <a href=http://trueweightloss.iceiy.com/adult.php?s1=xrymer&lol=1>Detail </a>:  <a href=http://trueweightloss.iceiy.com/adu'),
(61, 'MANDIP MAURYA', 'ms2965915@gmail.com', '9028669401', 'Science', 'I want to take admission in  11th science. There I want to know fees of it. Please contact me with my email id. '),
(62, 'Bennyamelt', 'olegivanover4@gmail.com', '88893347821', 'Free deep throat porn for you!', 'Free deep throat porn for you! --> http://trueweightloss.iceiy.com \r\n<a href=\"http://trueweightloss.iceiy.com/?s1=xrymer&lol=1\">Free porn </a> <a href=http://trueweightloss.iceiy.com/?s1=xrymer&lol=1>Detail </a>:  <a href=http://trueweightloss.iceiy.'),
(63, 'Ricardohumew', 'denisandreev1989521a1n+qo@list.ru', '86649557524', 'Judjfefehgje hfejfwhfjkfvjegj jefkkfejfej kfejkfekgrkhrkkgrj', 'girijamhatre.com teyiuwoiwfheujsmdcshflisjdalfjedbfsjhsgdhwyfeudjnfwhdgjkfbefjhdwsfjvnskhfbsjfnvshfbasnjkfbdjvgbfgjkd'),
(64, 'Crypto Friend', 'cryptofriend811@gmail.com', '85596576772', 'The Greatest Investment Opportunity Of All Time ', 'Hello, \r\nBy now you must have surely heard of the term ��crypto�" once in your lifetime. All of it yet sounds scary, while also making you feel like you are missing out on something. \r\nSafety? Security? Knowledge? Trust? These are many other doubts'),
(65, 'Jamesnurne', 'no-replyNugh@gmail.com', '85991699449', 'Delivery of your email messages.', 'Good day!  girijamhatre.com \r\n \r\nWe propose \r\n \r\nSending your commercial offer through the feedback form which can be found on the sites in the Communication section. Feedback forms are filled in by our application and the captcha is solved. The prof'),
(66, 'Mike Crossman\r\n', 'no-replywevenugh@gmail.com', '81873286965', 'Increase sales for girijamhatre.com', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your girijamhatre.com website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and reap the benefits of suc'),
(67, 'nam562754krya', 'dzago73@mail.ru', '89672746281', 'tup562754hyerge', 'mks562754utr L4YEE3V CHKN DRvIxG1'),
(68, 'num562754tetcher', 'dzago73@mail.ru', '89591412939', 'tip562754trurtu', 'mss562754uttjr pGi4Uv6 o3dz 30X27Se'),
(69, 'Jamesicott', 'biel.a.w.mi.c.ha@simpatico.ca', '85825525397', 'Sending letters to sites with a feedback form - 7,000,000 sites', 'Sending letters to sites with a feedback form - 7,000,000 sites \r\nWe will send your message with an advertisement for the site or your services on a database of 7 million sites with a feedback form around the world (GEO - Worldwide). \r\nYour ad will b'),
(70, 'Matthewownep', 'graceanne.cortes@kwantlen.ca', '89642464186', 'Fluctuation of Bitcoin Price + AI = your passive income from $ 30,000 per day', 'We are a group of scientists from the UK, we are engaged in software development and AI training in various fields of activity. \r\nWe managed to create an AI trading robot and train it to predict the rise or fall of the price of Bitcoin, so we got som'),
(71, 'Rax', 'bckuptsf@yahoo.com', '84742663347', 'I promised.', 'Hi, this is Julia. I am sending you my intimate photos as I promised. https://tinyurl.com/ye4odxc7'),
(72, 'Mike Oakman\r\n', 'no-replywevenugh@gmail.com', '81495377429', 'Local SEO for more business', 'Hello \r\n \r\nWe will increase your Local Ranks organically and safely, using only whitehat methods, while providing Google maps and website offsite work at the same time. \r\n \r\nPlease check our pricelist here, we offer Local SEO at cheap rates. \r\nhttps:'),
(73, 'PhilipNog', 'faulibhv@gmx.de', '81172861831', 'Your colleagues are already earning from $199000 in Week', 'Your friends are already earning from $134000 in Week   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&70=50&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(74, 'PhilipNog', 'susanne_steinhardt@web.de', '87229327816', 'Your colleagues are already earning from $199000 in Week', 'Your friends are already earning from $134000 in Week   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&70=50&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(75, 'PhilipNog', 'ar04795191@arcor.de', '81519539157', 'Your colleagues are already earning from $199000 in Week', 'Your friends are already earning from $134000 in Week   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&70=50&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(76, 'PhilipNog', 'a.recktenwald@web.de', '88123912939', 'Your colleagues are already earning from $199000 in Week', 'Your friends are already earning from $134000 in Week   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&70=50&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(77, 'PhilipNog', 'hamma096@web.de', '88542874483', 'Your colleagues are already earning from $199000 in Week', 'Your friends are already earning from $134000 in Week   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&70=50&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(78, 'PhilipNog', 'theflash111@web.de', '84611742116', 'Start earning before $195000 per day', 'Earnings before $166000 per day   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&75=15&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(79, 'PhilipNog', 'e-s-katzschner@freenet.de', '85395185248', 'Start earning before $195000 per day', 'Earnings before $166000 per day   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&75=15&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(80, 'PhilipNog', 'galinagratz@freenet.de', '89231256538', 'Start earning before $195000 per day', 'Earnings before $166000 per day   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&75=15&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(81, 'PhilipNog', 'rey-mysterio-619@freenet.de', '82482726173', 'Start earning before $195000 per day', 'Earnings before $166000 per day   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&75=15&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(82, 'PhilipNog', 'wsiedentopf@t-online.de', '84563959595', 'Start earning before $195000 per day', 'Earnings before $166000 per day   >>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7lpOT&sa=D&75=15&usg=AFQjCNGTYaMyjIbq7nmoyUC4g673S2uLwg   <<<<<<<<<<<<<'),
(83, 'Gulshan Raj', 'Gulshanraipura@gmail.com', '8292413529', 'new Admission', 'Hi I want Take Admission for 3 Child can you share me Required Documents, Age Criteria, Fees Structure\r\non my Whatapps 8292413529 ( For Nursery, Junior KG, Senior KG)'),
(84, 'Shweta Tiwari', 'swapniltiwari4591@gmail.com', '8299721297', 'Job', 'Is there any vacancy for English Primary Teacher..?'),
(85, 'Sdvillbub', 'revers@o5o5.ru', '87555149188', 'ABITEC ', '<a href=https://chimmed.ru/>knauer </a> \r\nTegs: knauer net  https://chimmed.ru/  \r\n \r\n<u>��оwа денко </u> \r\n<i>AAPPTec </i> \r\n<b>ABE </b>'),
(86, 'Diksha R koli', 'dikshakoli1325@gmail.com ', '9175595679', 'All subjects', 'Is there any  vacancy for primary teacher'),
(87, 'Diksha R koli', 'dikshakoli1325@gmail.com ', '9175595679', 'All subjects', 'Is there any  vacancy for primary teacher'),
(88, 'Tyson', 'tyson.tompson@gmail.com', '-78247119', '', 'Seen your listing on www.neweggads.xyz, are you still offering the $25 discount?'),
(89, 'Sdvillbub', 'revers@o5o5.ru', '89584881348', 'horizondiscovery com ', '<a href=https://chimmed.ru/>мега ми </a> \r\nTegs: меди� аго  https://chimmed.ru/  \r\n \r\n<u>hopaxfc.com </u> \r\n<i>horizon discovery ltd </i> \r\n<b>horizondiscovery </b>'),
(90, 'Mike Blare\r\n', 'no-replywevenugh@gmail.com', '82385566726', 'affordable monthly SEO plans', 'Good Day \r\n \r\nI have just checked  girijamhatre.com for its SEO Trend and saw that your website could use an upgrade. \r\n \r\nWe will increase your SEO metrics and ranks organically and safely, using only whitehat methods, while providing monthly report'),
(91, 'Rax', 'ide3k524@hotmail.com', '82756856898', 'I promised.', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/ygvhudbk'),
(92, 'nym2073246tetcher', 'gnate94@mail.ru', '89673732986', 'tup2073246rtuyjyh', 'mps2073246ngkyt SPQH9Yu mYYl 7OudmYP'),
(93, 'Mike Laird\r\n', 'no-replywevenugh@gmail.com', '86392153684', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(94, 'Stanleycoals', 'mila-1999@yandex.ua', '84499342298', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(95, 'Stanleycoals', 'beker_id@yahoo.com', '81516218567', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(96, 'Stanleycoals', 'mikeschneider32@yahoo.com', '86599287931', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(97, 'Stanleycoals', 'carolina.humlemark@gmail.com', '84464424955', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(98, 'Stanleycoals', 'sat111id@gmail.com', '87757856916', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(99, 'Sdvillbub', 'revers@o5o5.ru', '86233497146', 'А�Р�~РА �:аб ', '<a href=https://chimmed.ru/manufactors/catalog?name=IDL>IDL </a> \r\nTegs: IGEN DNA extraction tech  https://chimmed.ru/manufactors/catalog?name=IGEN+DNA+extraction+tech  \r\n \r\n<u>zymoresearch </u> \r\n<i>zymoresearch com </i> \r\n<b>zymoresearch.com </b>'),
(100, 'Stanleycoals', 'varvarailina1409@gmail.com', '86518487682', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(101, 'Stanleycoals', 'milabazza@gmail.com', '83386365534', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(102, 'Stanleycoals', 'xandra.rama@gmail.com', '85768811243', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(103, 'Stanleycoals', 'negaafellaga@gmail.com', '88231792189', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(104, 'Stanleycoals', 'yehudagrimmie@gmail.com', '83867659441', '11.11 - Passive income from $ 300 to $ 15000 per day', 'Invest $ 500 once and get passive income from $ 300 to $ 15000 per day every day for many years \r\n \r\n>>>>>>>>>>>>>  https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2Fc7HjuG&sa=D&sntz=1&usg=AFQjCNEDG7vlHXIn6j0zk1z9pDSCFsciKw  <<<<<<<<<<<<<<'),
(105, 'nym2073246tetcher', 'gnate94@mail.ru', '84494185528', 'typ2073246hyerge', 'mis2073246rtjuny pGru4KT Frp1 XWwoAsl'),
(106, 'GerardTruby', 'dimafokin199506780tx+62w2@inbox.ru', '81623736315', 'Good site', 'girijamhatre.com tyrueoswkdhfbjksdhbdvsddnajkmkxdbfsdjdfadladabfhghgdhsjkd'),
(107, 'DanielSnofe', 'mazicdanka@gmail.com', '84795863876', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(108, 'DanielSnofe', 'luisa7890@gmail.com', '81847556368', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(109, 'DanielSnofe', 'strangetenor@gmail.com', '89114338693', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(110, 'DanielSnofe', '11thschneider@gmail.com', '88937568153', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(111, 'DanielSnofe', 'henryjuniorbarthole@gmail.com', '81969363366', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(112, 'DanielSnofe', 'jeannie246@gmail.com', '83491342727', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(113, 'DanielSnofe', 'mira61@mailinator.com', '85948937517', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(114, 'DanielSnofe', 'gibbsandstella@gmail.com', '81886147864', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(115, 'DanielSnofe', 'adelinafernandez816@gmail.com', '82539415961', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(116, 'DanielSnofe', 'jounzeitig@gmail.com', '83976617235', 'HOT!!! Only for girijamhatre.com to earn on investments from $ 1300 per day', 'PERSONAL INVITATION ONLY FOR girijamhatre.com \r\nOnly by the end of this week you have a chance to get into our team and start making passive income of $ 1300 per day, investing only $ 500 once. \r\nSurely someone from your neighbors, colleagues or acqu'),
(117, 'Mike Sykes\r\n', 'no-replywevenugh@gmail.com', '81177413929', 'Strengthen your Domain Authority', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and reap the benefits of such a great feat. \r'),
(118, 'HaroldDot', 'faridahbrown85@live.com.au', '85582312337', 'Bitcoin trading bot that brings Elon Musk from $ 13000 per day', 'A few weeks ago, Elon Musk, in an interview, accidentally blabbed about a cryptocurrency trading robot that brings him passive income from $ 13,000 to $ 135,000 per day and asked to remove this moment from the video after filming. \r\nhttps://www.googl'),
(119, 'HaroldDot', 'faridahbrown85@live.com.au', '81119387174', 'Bitcoin trading bot that brings Elon Musk from $ 13000 per day', 'A few weeks ago, Elon Musk, in an interview, accidentally blabbed about a cryptocurrency trading robot that brings him passive income from $ 13,000 to $ 135,000 per day and asked to remove this moment from the video after filming. \r\nhttps://www.googl'),
(120, 'HaroldDot', 'faridahbrown85@live.com.au', '86626386256', 'Bitcoin trading bot that brings Elon Musk from $ 13000 per day', 'A few weeks ago, Elon Musk, in an interview, accidentally blabbed about a cryptocurrency trading robot that brings him passive income from $ 13,000 to $ 135,000 per day and asked to remove this moment from the video after filming. \r\nhttps://www.googl'),
(121, 'HaroldDot', 'faridahbrown85@live.com.au', '83264845482', 'Bitcoin trading bot that brings Elon Musk from $ 13000 per day', 'A few weeks ago, Elon Musk, in an interview, accidentally blabbed about a cryptocurrency trading robot that brings him passive income from $ 13,000 to $ 135,000 per day and asked to remove this moment from the video after filming. \r\nhttps://www.googl'),
(122, 'HaroldDot', 'faridahbrown85@live.com.au', '85593837241', 'Bitcoin trading bot that brings Elon Musk from $ 13000 per day', 'A few weeks ago, Elon Musk, in an interview, accidentally blabbed about a cryptocurrency trading robot that brings him passive income from $ 13,000 to $ 135,000 per day and asked to remove this moment from the video after filming. \r\nhttps://www.googl'),
(123, 'Rax', 'l950b9tb@gmail.com', '84747273252', 'I promised.', 'Hi, this is Jeniffer. I am sending you my intimate photos as I promised. https://tinyurl.com/y9shrje4'),
(124, 'phymbom', 'Lowneby@adann.xyz', '81373453243', 'generic cialis for daily use', 'Iibqum https://oscialipop.com - Cialis Priligy Rezeptfrei Paypal Npsmna in the skin break down the sebum producing inammation in the surrounding tissue. <a href=https://oscialipop.com>Cialis</a> Buy Wockhardt Tamoxifen https://oscialipop.com - Cialis'),
(125, 'Ranjana jha', 'jjharanjana@gmail.com', '9022514477', 'Addmission for junior KG', 'Addmission for junior KG'),
(126, 'Login7648', 'sympathize73@list.ru', '82257197571', ' Aк�ивa� ия с�!е�a ', ' �алaнс нa�!ислeн  \r\n�xодѬобнее по сс�9лке: https://forms.yandex.ru/u/610fe0c0a7a9d9645645/success/60627?AAAAAgirijamhatre.comBBBBB'),
(127, 'Rax', 'tyrhv3dn@icloud.com', '84623855592', 'I promised.', 'Hi, this is Julia. I am sending you my intimate photos as I promised. https://tinyurl.com/ya8vkoyo'),
(128, 'Mike King\r\n', 'no-replywevenugh@gmail.com', '85736954529', 'Local SEO for more business', 'Hi \r\n \r\nWe will improve your Local Ranks organically and safely, using only whitehat methods, while providing Google maps and website offsite work at the same time. \r\n \r\nPlease check our pricelist here, we offer Local SEO at cheap rates. \r\nhttps://sp'),
(129, 'ElenaDuh', 'leve.juli10@gmail.com', '81287939557', 'Help the Ukrainians', 'Install the application and enjoy life: https://2track.info/gdQJ'),
(130, 'Arun Gupta', 'arun599699@gmail.com', '9137184241', 'Admission enquiry for class Jr kg', 'Please confirm '),
(131, 'Judson', 'carrell.judson@yahoo.com', '-9262', '', 'Good job on the new site! Now go ahead and submit it to our free directory here https://bit.ly/addyoursitehere'),
(132, 'Rax', 'yqzf2y9n@icloud.com', '89563621313', 'I promised.', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/yamx7gfg'),
(133, 'MichaelGal', 'chubenkodaniiaz+12vv@mail.ru', '86731376676', 'Hello world', 'girijamhatre.com uriefeodeighrkfldjiijofofjmvkdnsisdiehiusfiajfhweiuioidjsjsbfiadjasifaijdfifijsaaiwghifadja'),
(134, 'govind gupta', 'govindgupta2231@gmail.com', '9004444482', 'addmision', 'i want addminsoin sir '),
(135, 'Mike Neal\r\n', 'no-replywevenugh@gmail.com', '83896633496', 'quality monthly SEO plans', 'Hi there \r\n \r\nI have just verified your SEO on  girijamhatre.com for its SEO metrics and saw that your website could use an upgrade. \r\n \r\nWe will improve your SEO metrics and ranks organically and safely, using only whitehat methods, while providing '),
(136, 'Rax', 'w0xh2z6z@icloud.com', '87278826263', 'I promised.', 'Hi, this is Jeniffer. I am sending you my intimate photos as I promised. https://tinyurl.com/ybgnfo2r'),
(137, 'Mike Leman\r\n', 'no-replywevenugh@gmail.com', '82534828819', 'Strengthen your Domain Authority', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and reap the benefits of such a great feat. \r'),
(138, 'Sushmita devi', 'priyaupadhyay1409@gmail.com', '7390064653', 'Hindi, social study ', 'Teaching '),
(139, 'Sushmita devi', 'priyaupadhyay1409@gmail.com', '7390064653', 'Hindi, social study ', 'As a teacher '),
(140, 'Rax', 'oes6k8pu@yahoo.com', '84311939817', 'I promised.', 'Hi, this is Julia. I am sending you my intimate photos as I promised. https://tinyurl.com/yb3eafk5'),
(141, 'Jasonjar', 'peter.seyberth@arcor.de', '85488235585', 'Quick earnings on Forex from $369850', 'Rapid earnings on Binary Options from $380907 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-2?73944   <<<<<<<<<<<'),
(142, 'Jasonjar', 'peter.seyberth@arcor.de', '89762815414', 'Quick earnings on Forex from $369850', 'Rapid earnings on Binary Options from $380907 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-2?73944   <<<<<<<<<<<'),
(143, 'Jasonjar', 'peter.seyberth@arcor.de', '81111682282', 'Quick earnings on Forex from $369850', 'Rapid earnings on Binary Options from $380907 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-2?73944   <<<<<<<<<<<'),
(144, 'Jasonjar', 'peter.seyberth@arcor.de', '83946576392', 'Quick earnings on Forex from $369850', 'Rapid earnings on Binary Options from $380907 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-2?73944   <<<<<<<<<<<'),
(145, 'Jasonjar', 'peter.seyberth@arcor.de', '86584173325', 'Quick earnings on Forex from $369850', 'Rapid earnings on Binary Options from $380907 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-2?73944   <<<<<<<<<<<'),
(146, 'Mike Aldridge\r\n', 'no-replywevenugh@gmail.com', '84843384648', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(147, 'Jasonjar', 'runescape@yahoo.de', '88974738411', 'Your income on the Trading Robot from $365780', 'Automatic income on the Trading Robot from $369559 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-5?77156   <<<<<<<<<<<'),
(148, 'Jasonjar', 'runescape@yahoo.de', '88411451525', 'Your income on the Trading Robot from $365780', 'Automatic income on the Trading Robot from $369559 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-5?77156   <<<<<<<<<<<'),
(149, 'Jasonjar', 'runescape@yahoo.de', '85965156271', 'Your income on the Trading Robot from $365780', 'Automatic income on the Trading Robot from $369559 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-5?77156   <<<<<<<<<<<'),
(150, 'Jasonjar', 'runescape@yahoo.de', '85176523927', 'Your income on the Trading Robot from $365780', 'Automatic income on the Trading Robot from $369559 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-5?77156   <<<<<<<<<<<'),
(151, 'Jasonjar', 'runescape@yahoo.de', '89419593811', 'Your income on the Trading Robot from $365780', 'Automatic income on the Trading Robot from $369559 >>>>>>>>>>>>>>  https://telegra.ph/Confirm-you-are-not-a-bot-03-24-5?77156   <<<<<<<<<<<'),
(152, 'RichardVex', 'nick8302@hotmail.it', '87173238477', 'More than 1,000,000 visitors to your site from social networks', 'More than 100,000 target audience in your business from social networks https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2FccgQZt&sa=D&sntz=1&usg=AOvVaw07lL_kc7zZcksNSSYY3kMA'),
(153, 'RichardVex', 'nick8302@hotmail.it', '88821795567', 'More than 1,000,000 visitors to your site from social networks', 'More than 100,000 target audience in your business from social networks https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2FccgQZt&sa=D&sntz=1&usg=AOvVaw07lL_kc7zZcksNSSYY3kMA'),
(154, 'RichardVex', 'nick8302@hotmail.it', '88427529479', 'More than 1,000,000 visitors to your site from social networks', 'More than 100,000 target audience in your business from social networks https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2FccgQZt&sa=D&sntz=1&usg=AOvVaw07lL_kc7zZcksNSSYY3kMA'),
(155, 'RichardVex', 'nick8302@hotmail.it', '86272792666', 'More than 1,000,000 visitors to your site from social networks', 'More than 100,000 target audience in your business from social networks https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2FccgQZt&sa=D&sntz=1&usg=AOvVaw07lL_kc7zZcksNSSYY3kMA'),
(156, 'RichardVex', 'nick8302@hotmail.it', '82515951673', 'More than 1,000,000 visitors to your site from social networks', 'More than 100,000 target audience in your business from social networks https://www.google.com/url?q=https%3A%2F%2Fvk.cc%2FccgQZt&sa=D&sntz=1&usg=AOvVaw07lL_kc7zZcksNSSYY3kMA'),
(157, 'Rax', 'fqo00n9q@yahoo.com', '85528193399', 'I promised.', 'Hi, this is Anna. I am sending you my intimate photos as I promised. https://tinyurl.com/y8c537et'),
(158, 'Peterpaymn', 'kacm-33@hotmail.fr', '89911393355', 'Revenu passif a partir de 1500 euros par jour', 'Une facon interessante de gagner a partir de 1500 euros par jour https://telegra.ph/Derni%C3%A8res-nouvelles--Alors-que-les-prix-augmentent-les-Europ%C3%A9ens-commencent-%C3%A0-arr%C3%AAter-de-fumer-en-masse-et-gagnent-en-plus-%C3%A0-par-04-01-2?q4v'),
(159, 'Peterpaymn', 'kacm-33@hotmail.fr', '82965596737', 'Revenu passif a partir de 1500 euros par jour', 'Une facon interessante de gagner a partir de 1500 euros par jour https://telegra.ph/Derni%C3%A8res-nouvelles--Alors-que-les-prix-augmentent-les-Europ%C3%A9ens-commencent-%C3%A0-arr%C3%AAter-de-fumer-en-masse-et-gagnent-en-plus-%C3%A0-par-04-01-2?q4v'),
(160, 'Peterpaymn', 'kacm-33@hotmail.fr', '84884439241', 'Revenu passif a partir de 1500 euros par jour', 'Une facon interessante de gagner a partir de 1500 euros par jour https://telegra.ph/Derni%C3%A8res-nouvelles--Alors-que-les-prix-augmentent-les-Europ%C3%A9ens-commencent-%C3%A0-arr%C3%AAter-de-fumer-en-masse-et-gagnent-en-plus-%C3%A0-par-04-01-2?q4v'),
(161, 'Peterpaymn', 'kacm-33@hotmail.fr', '86151182426', 'Revenu passif a partir de 1500 euros par jour', 'Une facon interessante de gagner a partir de 1500 euros par jour https://telegra.ph/Derni%C3%A8res-nouvelles--Alors-que-les-prix-augmentent-les-Europ%C3%A9ens-commencent-%C3%A0-arr%C3%AAter-de-fumer-en-masse-et-gagnent-en-plus-%C3%A0-par-04-01-2?q4v'),
(162, 'Peterpaymn', 'kacm-33@hotmail.fr', '87381913758', 'Revenu passif a partir de 1500 euros par jour', 'Une facon interessante de gagner a partir de 1500 euros par jour https://telegra.ph/Derni%C3%A8res-nouvelles--Alors-que-les-prix-augmentent-les-Europ%C3%A9ens-commencent-%C3%A0-arr%C3%AAter-de-fumer-en-masse-et-gagnent-en-plus-%C3%A0-par-04-01-2?q4v'),
(163, 'Peterpaymn', 'leonor.1977@hotmail.es', '88577632268', 'Quick earnings on Forex from 1508 USDT per day', 'Rapid earnings on Forex from 1560 USDT per day https://telegra.ph/More-than-1500-USDT-per-day-on-automated-cryptocurrency-trading-04-02-2?dq5'),
(164, 'Peterpaymn', 'leonor.1977@hotmail.es', '85198436726', 'Quick earnings on Forex from 1508 USDT per day', 'Rapid earnings on Forex from 1560 USDT per day https://telegra.ph/More-than-1500-USDT-per-day-on-automated-cryptocurrency-trading-04-02-2?dq5'),
(165, 'Peterpaymn', 'leonor.1977@hotmail.es', '86898735616', 'Quick earnings on Forex from 1508 USDT per day', 'Rapid earnings on Forex from 1560 USDT per day https://telegra.ph/More-than-1500-USDT-per-day-on-automated-cryptocurrency-trading-04-02-2?dq5'),
(166, 'Peterpaymn', 'leonor.1977@hotmail.es', '83934246524', 'Quick earnings on Forex from 1508 USDT per day', 'Rapid earnings on Forex from 1560 USDT per day https://telegra.ph/More-than-1500-USDT-per-day-on-automated-cryptocurrency-trading-04-02-2?dq5'),
(167, 'Peterpaymn', 'leonor.1977@hotmail.es', '83189476887', 'Quick earnings on Forex from 1508 USDT per day', 'Rapid earnings on Forex from 1560 USDT per day https://telegra.ph/More-than-1500-USDT-per-day-on-automated-cryptocurrency-trading-04-02-2?dq5'),
(168, 'Lara', 'lara@voicedirectorysearch4.xyz', '-2904', 'followup', 'Hi,\r\n   Just following up on my last message.  It seems you still have not yet got setup for voice search.  \r\n\r\nDid you know 55% of households in the US are expected to own a smart speaker in 2022.  Thats a lot of people using their smart speakers to'),
(169, 'Mulayam m yadav ', 'mulayamy551@gmail.com', '8779100310', 'Addmission ', 'Addmission fess 8 stud'),
(170, 'Ravi Sharma', 'sharma.raveess@gmail.com', '9768934069', 'Application for football coach ', 'Hello sir\r\nThis is regarding the sports coach in your school.\r\nI would like to apply for the same..\r\n'),
(171, 'Mike Miln\r\n', 'no-replywevenugh@gmail.com', '85792766898', 'NEW: Semrush Backlinks', 'Hi there \r\n \r\nThis is Mike Miln\r\n \r\nLet me show you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which will ma'),
(172, 'MichaelShono', 'beeonthetop.com@gmail.com', '81153687411', 'Buy Followers, Likes and Views', 'Buy Followers, Likes and Views \r\n \r\nGet Thousands of Followers, Likes, Views and more for all you social media channels. \r\nInstagram, Facebook, Tiktok and more.. \r\n \r\nBoost your sales, and get more leads. \r\nhttps://www.beeonthetop.com'),
(173, 'CarlosCon', 'shahin.basheer@gmail.com', '87858232825', 'BEST Crypto Trading Bots in Apr 2022 in Australia, UK, Canada and Europe', 'Automated Smart Trading Bot in Australia, UK, Canada and Europe https://telegra.ph/New-trend-in-Australia-UK-Canada-and-Europe-A-little-known-automated-trading-crypto-exchange-is-gaining-popularity-all-over-the--04-06-4?57b'),
(174, 'CarlosCon', 'shahin.basheer@gmail.com', '82444494798', 'BEST Crypto Trading Bots in Apr 2022 in Australia, UK, Canada and Europe', 'Automated Smart Trading Bot in Australia, UK, Canada and Europe https://telegra.ph/New-trend-in-Australia-UK-Canada-and-Europe-A-little-known-automated-trading-crypto-exchange-is-gaining-popularity-all-over-the--04-06-4?57b'),
(175, 'CarlosCon', 'shahin.basheer@gmail.com', '86157925824', 'BEST Crypto Trading Bots in Apr 2022 in Australia, UK, Canada and Europe', 'Automated Smart Trading Bot in Australia, UK, Canada and Europe https://telegra.ph/New-trend-in-Australia-UK-Canada-and-Europe-A-little-known-automated-trading-crypto-exchange-is-gaining-popularity-all-over-the--04-06-4?57b'),
(176, 'CarlosCon', 'shahin.basheer@gmail.com', '81435567977', 'BEST Crypto Trading Bots in Apr 2022 in Australia, UK, Canada and Europe', 'Automated Smart Trading Bot in Australia, UK, Canada and Europe https://telegra.ph/New-trend-in-Australia-UK-Canada-and-Europe-A-little-known-automated-trading-crypto-exchange-is-gaining-popularity-all-over-the--04-06-4?57b'),
(177, 'CarlosCon', 'shahin.basheer@gmail.com', '89565441411', 'BEST Crypto Trading Bots in Apr 2022 in Australia, UK, Canada and Europe', 'Automated Smart Trading Bot in Australia, UK, Canada and Europe https://telegra.ph/New-trend-in-Australia-UK-Canada-and-Europe-A-little-known-automated-trading-crypto-exchange-is-gaining-popularity-all-over-the--04-06-4?57b'),
(178, 'Henrymap', 'mohd.al3radi@gmail.com', '89039411809', 'Just one click can turn you dollar into $1000. ', 'Make your laptop a financial instrument with this program. \r\nhttps://t.me/Crypto2022toolbot'),
(179, 'Mary', 'mary@voicedirectorysearch3.xyz', '-2944', 'company', 'Do you know why your business has been declining over the past few years?\r\n\r\n58% of people have used voice search to find information about a local business.\r\n\r\nSince you didn�"t get setup for voice search, you are missing out on all those people.  '),
(180, 'Rax', '3om946em@yahoo.com', '82264857789', 'I promised.', 'Hi, this is Jenny. I am sending you my intimate photos as I promised. https://tinyurl.com/ybyc45dw'),
(181, 'Mike ', 'no-replywevenugh@gmail.com', '86541169162', 'Local SEO for more business', 'Hi \r\n \r\nWe will improve your Local Ranks organically and safely, using only whitehat methods, while providing Google maps and website offsite work at the same time. \r\n \r\nPlease check our plans here, we offer Local SEO at cheap rates. \r\nhttps://speed-');
INSERT INTO `contact` (`contact_id`, `fname`, `email`, `phno`, `subject`, `msg`) VALUES
(182, 'Crytomap', 'tmtimmons@sbcglobal.net', '89035015448', 'Your money keep grow 24/7 if you use the financial Robot.', 'Let the Robot bring you money while you rest. https://brara.rbertilsson.se/'),
(183, 'Crytomap', 'kstreet1975@hotmail.com', '89038010234', 'Need some more money? Robot will earn them really fast.', 'Find out about the easiest way of money earning. https://brara.rbertilsson.se/'),
(184, 'Mike Baker\r\n', 'no-replywevenugh@gmail.com', '81232473924', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(185, 'Crytomap', 'tarsanis@hotmail.com', '89038821692', 'The huge income without investments is available.', 'The additional income for everyone. https://brara.rbertilsson.se/'),
(186, 'Crytomap', 'mcraediasia@yahoo.com', '89030644324', 'We know how to increase your financial stability.', 'Need money? The financial robot is your solution. https://brara.rbertilsson.se/'),
(187, 'Crytomap', 'kisses_uby@yahoo.com', '89037869369', 'Make money, not war! Financial Robot is what you need.', 'Wow! This is a fastest way for a financial independence. https://brara.rbertilsson.se/'),
(188, 'Crytomap', 'sandy2000_us@yahoo.com', '89033365524', 'Launch the financial Robot and do your business.', 'Earn additional money without efforts. https://brara.rbertilsson.se/'),
(189, 'Crytomap', 'oyoyoy90@hanmail.net', '89032030303', '# 1 financial expert in the net! Check out the new Robot.', 'Financial independence is what everyone needs. https://brara.rbertilsson.se/'),
(190, 'Crytomap', 'janjoni2001@yahoo.com', '89031891738', 'Need money? Get it here easily?', 'Even a child knows how to make $100 today. https://brara.rbertilsson.se/'),
(191, 'Crytomap', 'mz.sims19@yahoo.com', '89036164690', 'No worries if you are fired. Work online.', 'Make money 24/7 without any efforts and skills. https://brara.rbertilsson.se/'),
(192, 'Crytomap', 'jennytenny@comcast.net', '89035999100', 'Financial robot guarantees everyone stability and income.', '# 1 financial expert in the net! Check out the new Robot. https://brara.rbertilsson.se/'),
(193, 'Crytomap', 'Linda.assaf@gmail.com', '89039359559', 'Provide your family with the money in age. Launch the Robot!', 'Make thousands of bucks. Financial robot will help you to do it! https://brara.rbertilsson.se/'),
(194, 'Crytomap', 'moeybean8161@yahoo.com', '89037434766', 'Still not a millionaire? The financial robot will make you him!', 'Making money in the net is easier now. https://brara.rbertilsson.se/'),
(195, 'Crytomap', 'rbaeyens@gmail.com', '89034531084', 'Small investments can bring tons of dollars fast.', 'Trust your dollar to the Robot and see how it grows to $100. https://brara.rbertilsson.se/'),
(196, 'Crytomap', 'Tennis_player1@yahoo.com', '89037578563', 'Online Bot will bring you wealth and satisfaction.', 'Need money? The financial robot is your solution. https://brara.rbertilsson.se/'),
(197, 'Crytomap', 'arambula.lindsay@yahoo.com', '89035058006', 'Start making thousands of dollars every week just using this robot.', 'Financial robot is a great way to manage and increase your income. https://brara.rbertilsson.se/'),
(198, 'Crytomap', 'RandomActs44@gmail.com', '89039812339', 'Wow! This is a fastest way for a financial independence.', 'Make your laptop a financial instrument with this program. https://brara.rbertilsson.se/'),
(199, 'Crytomap', 'tlz1113@rcn.com', '89034347259', 'Financial Robot is #1 investment tool ever. Launch it!', 'Check out the automatic Bot, which works for you 24/7. https://brara.rbertilsson.se/'),
(200, 'Crytomap', 'rhnsingh383@yahoo.com', '89039675575', 'Still not a millionaire? Fix it now!', 'Make thousands of bucks. Financial robot will help you to do it! https://brara.rbertilsson.se/'),
(201, 'Crytomap', 'a-nolen@hotmail.com', '89038063732', 'The online financial Robot is your key to success.', 'Making money is very easy if you use the financial Robot. https://brara.rbertilsson.se/'),
(202, 'Crytomap', 'farhaniza5098@yahoo.com', '89034727846', 'Financial robot keeps bringing you money while you sleep.', 'Only one click can grow up your money really fast. https://brara.rbertilsson.se/'),
(203, 'Crytomap', 'heidi_blake_2065@yahoo.com', '89038294617', 'Financial independence is what everyone needs.', 'We know how to make our future rich and do you? https://brara.rbertilsson.se/'),
(204, 'Crytomap', 'balexeyptt@ymail.com', '89030496271', 'Buy everything you want earning money online.', 'Even a child knows how to make money. This robot is what you need! https://brara.rbertilsson.se/'),
(205, 'Crytomap', 'gearguy777@yahoo.com', '89030252375', 'The additional income is available for everyone using this robot.', 'Attention! Financial robot may bring you millions! https://brara.rbertilsson.se/'),
(206, 'Crytomap', 'barbarathomas@charter.net', '89032713569', 'Try out the best financial robot in the Internet.', 'Let your money grow into the capital with this Robot. https://brara.rbertilsson.se/'),
(207, 'Idebno1pel', 'vasilij.kuzmichev.1980@list.ru', '87614626924', ' ��9плa�а 79 518 p ', ' \r\n НА �АШ СЧ�"Т �АЧ��С�:�"Н�~ +93325.00  \r\n \r\n�xодѬобнее: https://docs.google.com/document/d/AAAgirijamhatre.comBBB/view'),
(208, 'Crytomap', 'oscarmacheru@gmail.com', '89034543598', 'Trust your dollar to the Robot and see how it grows to $100.', 'Financial independence is what this robot guarantees. https://brara.rbertilsson.se/'),
(209, 'Crytomap', 'benalexisjoe.3brats@yahoo.com', '89033086225', 'Trust the financial Bot to become rich.', 'Make thousands of bucks. Financial robot will help you to do it! https://brara.rbertilsson.se/'),
(210, 'Crytomap', 'pistoldj@gmail.com', '89035255893', 'Rich people are rich because they use this robot.', 'Making money can be extremely easy if you use this Robot. https://brara.escueladelcambio.es/'),
(211, 'Crytomap', 'peychou@gmail.com', '89036455791', 'Looking forward for income? Get it online.', 'Attention! Financial robot may bring you millions! https://brara.escueladelcambio.es/'),
(212, 'Crytomap', 'patriot_games98@yahoo.com', '89030993916', 'Try out the automatic robot to keep earning all day long.', 'There is no need to look for a job anymore. Work online. https://brara.escueladelcambio.es/'),
(213, 'Crytomap', 'ritayuhu@hotmail.com', '89039721059', 'Make your money work for you all day long.', 'Let the Robot bring you money while you rest. https://brara.escueladelcambio.es/'),
(214, 'RbifGaula', 'ghfdyfyiio7780@gmail.com', '89118554219', 'RE: �аказа��R запѬе�0енн�9е ве�0ес�ва на �~�S�', '�S�9 пѬо�ессионал�Rная команда, ко�оѬая на Ѭ�9нке Ѭабо�ае� ђже более 5 ле�. \r\n \r\nУ нас лђ�!��ий �оваѬ, ко�оѬ�9й в�9 когда-либо пѬобовали! \r\n \r\n�aђпи��R к'),
(215, 'Crytomap', 'mbolles2@cox.net', '89034680806', 'Even a child knows how to make money. Do you?', 'The additional income for everyone. https://brara.escueladelcambio.es/'),
(216, 'Crytomap', 'eo.r.if.7.8df.d@gmail.com', '89031105336', 'We know how to become rich and do you?', 'Find out about the easiest way of money earning. https://brara.escueladelcambio.es/'),
(217, 'Crytomap', 'rous_m29@hotmail.com', '89035514657', 'Even a child knows how to make $100 today.', 'Still not a millionaire? The financial robot will make you him! https://brara.escueladelcambio.es/'),
(218, 'Crytomap', 'nolawazseeeyfden@hotmail.com', '89033538609', 'The success formula is found. Learn more about it.', 'Make money, not war! Financial Robot is what you need. https://brara.escueladelcambio.es/'),
(219, 'Crytomap', 'tnichlsn@yahoo.com', '89035893789', 'The online financial Robot is your key to success.', 'Need money? Earn it without leaving your home. https://brara.escueladelcambio.es/'),
(220, 'Crytomap', 'erichousemouse@yahoo.com', '89033089403', 'Online job can be really effective if you use this Robot.', 'No need to worry about the future if your use this financial robot. https://brara.escueladelcambio.es/'),
(221, 'Sdvillbub', 'ald.osau.r.l.s@o5o5.ru', '84592632351', 'на�Ѭий вол�R�Ѭамовокисл�9й ', '<a href=https://aldosa.ru/chemistry/him-react.html>сеѬебѬо азо�нокислое �&�! кђпи��R </a> \r\nTegs: сеѬебѬо азо�нокислое �!да  https://aldosa.ru/chemistry/him-react.html \r\n \r\n<u>на�Ѭий азо�ноки'),
(222, 'Crytomap', 'k.williams0311@gmail.com', '89030497354', 'We know how to make our future rich and do you?', 'Start your online work using the financial Robot. https://brara.escueladelcambio.es/'),
(223, 'Crytomap', 'manson.mm@hotmail.com', '89036865100', 'Attention! Financial robot may bring you millions!', 'Attention! Financial robot may bring you millions! https://brara.escueladelcambio.es/'),
(224, 'Crytomap', 'caseydykes@comcast.net', '89032364770', 'Trust the financial Bot to become rich.', 'Buy everything you want earning money online. https://brara.escueladelcambio.es/'),
(225, 'Crytomap', 'squintz.palladoris@gmail.com', '89035477843', 'The online income is the easiest ways to make you dream come true.', 'No need to stay awake all night long to earn money. Launch the robot. https://brara.escueladelcambio.es/'),
(226, 'Crytomap', 'squintz.palladoris@gmail.com', '89033321581', 'Financial Robot is #1 investment tool ever. Launch it!', 'It is the best time to launch the Robot to get more money. https://brara.escueladelcambio.es/'),
(227, 'Sdvillbub', 'b.r.andsc.h.i.m.me.d@o5o5.ru', '89491213562', 'диэ�илен�Ѭиамин ', '<a href=https://chimmed.ru/products/search/?name=С�aС�Р�Р��РµС�aР�"Р�С�Р�Р��>сђл�R�аме�азин �Ѭиме�опѬим </a> \r\nTegs: сђл�R�аме�азин � ена  https://chimmed.ru/products/search/?name=СВС�Р»�'),
(228, 'Crytomap', 'pmcadams@neo.rr.com', '89039563682', 'Still not a millionaire? Fix it now!', 'Every your dollar can turn into $100 after you lunch this Robot. https://brara.escueladelcambio.es/'),
(229, 'Crytomap', 'privateer@bigfoot.com', '89035338099', 'Every your dollar can turn into $100 after you lunch this Robot.', 'The huge income without investments is available. https://brara.escueladelcambio.es/'),
(230, 'Josh', 'marketing@automationdad.com', '-4210', 'Pay Less for Credit Card Processing, or make $1000.00', 'Greetings!\r\n\r\n I am the Automation Dad and I am a referral partner for Villiers Jets.\r\n\r\nThe Villiers Network aggregates over 10,000 private aircraft across 40,000 destinations worldwide. They also provide access to the lowest prices from the largest'),
(231, 'Crytomap', 'od_02@hotmail.com', '89031428314', 'Every your dollar can turn into $100 after you lunch this Robot.', 'The fastest way to make your wallet thick is found. https://brara.escueladelcambio.es/'),
(232, 'Crytomap', 'pmiller_medical@yahoo.com', '89038813394', 'Even a child knows how to make $100 today with the help of this robot.', 'Make thousands every week working online here. https://brara.escueladelcambio.es/'),
(233, 'Crytomap', 'RNCMLori@Yahoo.com', '89037858845', 'Let your money grow into the capital with this Robot.', 'The fastest way to make your wallet thick is found. https://brara.escueladelcambio.es/'),
(234, 'Crytomap', 'jdhayward@comcast.net', '89039012969', 'Learn how to make hundreds of backs each day.', 'Using this Robot is the best way to make you rich. https://brara.escueladelcambio.es/'),
(235, 'Crytomap', 'stokswiet@yahoo.com', '89039928509', 'Earn additional money without efforts.', 'One dollar is nothing, but it can grow into $100 here. https://brara.escueladelcambio.es/'),
(236, 'Goliperwas', 'julianderson22@hotmail.com', '85819539267', 'Я пеѬе�!исл�} �ам 4500 Ѭђб. �xод�веѬди�е пожалђйс�а полђ�!ение.', ' \r\n�дѬавс�вђй�е! \r\n \r\n��S��Т�" СЮ�А �� �А��"Р��Т�". http://vihvsegdaest.blogspot.hk \r\n \r\n�"сли не забеѬ��е, сѬазђ ђдал�}.'),
(237, 'Crytomap', 'macholow@douglasfast.net', '89034560614', 'Check out the newest way to make a fantastic profit.', 'The best online investment tool is found. Learn more! https://brara.escueladelcambio.es/'),
(238, 'Crytomap', 'Halfblaquenashun@aol.com', '89030366497', 'Try out the automatic robot to keep earning all day long.', 'Check out the new financial tool, which can make you rich. https://brara.escueladelcambio.es/'),
(239, 'Crytomap', 'vuollegroup@embarqmail.com', '89036866835', 'Find out about the fastest way for a financial independence.', 'One click of the robot can bring you thousands of bucks. https://brara.escueladelcambio.es/'),
(240, 'Rhoda', 'mancini.rhoda@hotmail.com', '-2046', 'More buyers for your website?', 'Do you know that you can use an underground traffic software to start your business?\r\n\r\n⬝The Traffic Software⬝ enables you to automate your sales & marketing tasks, quickly and easily, and it works wonders. Test-drive it here: thetrafficsoftware.'),
(241, 'Crytomap', 'killiemusic@gmail.com', '89031877481', 'Make yourself rich in future using this financial robot.', 'Earn additional money without efforts. https://brara.escueladelcambio.es/'),
(242, 'Crytomap', 'trebrehstory@gmail.com', '89034395476', 'Attention! Here you can earn money online!', 'Have no money? Earn it online. https://brara.escueladelcambio.es/'),
(243, 'Crytomap', 'lonetexan002@gmail.com', '89036832143', 'Earn additional money without efforts and skills.', 'The best online investment tool is found. Learn more! https://brara.escueladelcambio.es/'),
(244, 'Crytomap', 'alms.u.psi.deevly@gmail.com', '89031226320', 'Need money? Get it here easily! Just press this to launch the robot.', 'Even a child knows how to make $100 today with the help of this robot. https://brara.escueladelcambio.es/'),
(245, 'Crytomap', 'good_bye_blue_skies@yahoo.com', '89030908855', 'Learn how to make hundreds of backs each day.', 'Even a child knows how to make money. This robot is what you need! https://brara.escueladelcambio.es/'),
(246, 'DiannaGrade', 'irenevar@gmail.com', '83866936149', 'My cunt is wet. Fuck me', 'My cunt is wet. Fuck me https://bit.ly/39g3CeW'),
(247, 'Crytomap', 'lovinbrunette90@yahoo.com', '89031749154', 'Need cash? Launch this robot and see what it can.', 'Need some more money? Robot will earn them really fast. https://brara.escueladelcambio.es/'),
(248, 'Crytomap', 'saurabhkalra@gmail.com', '89035713923', 'Let the financial Robot be your companion in the financial market.', 'Making money in the net is easier now. https://brara.escueladelcambio.es/'),
(249, 'Crytomap', 'massoud.nicole@gmail.com', '89032933085', 'Have no money? Earn it online.', 'Financial robot guarantees everyone stability and income. https://brara.escueladelcambio.es/'),
(250, 'Crytomap', 'rekhahiller@gmail.com', '89038188759', 'Wow! This is a fastest way for a financial independence.', 'Your money work even when you sleep. https://brara.escueladelcambio.es/'),
(251, 'Crytomap', 'GARYIPIO@COMCAST.NET', '89038010418', 'The fastest way to make your wallet thick is found.', 'The best online job for retirees. Make your old ages rich. http://go.tazalus.com/096s'),
(252, 'Crytomap', 'rodolfomarti28@hotmail.com', '89037923858', 'Robot is the best solution for everyone who wants to earn.', 'Make dollars staying at home and launched this Bot. http://go.tazalus.com/096s'),
(253, 'Crytomap', 'sadikaya_82@hotmail.com', '89033037303', 'The additional income for everyone.', 'Online earnings are the easiest way for financial independence. http://go.tazalus.com/096s'),
(254, 'Crytomap', 'Genevivebamfo93@gmail.com', '89039715091', 'Make your money work for you all day long.', 'The fastest way to make you wallet thick is here. http://go.tazalus.com/096s'),
(255, 'DiannaGrade', 'irenevar@gmail.com', '82756685896', 'My cunt is wet.. Put your dick in me right now', 'My cunt is wet.. Put your dick in me right now https://bit.ly/39g3CeW'),
(256, 'Crytomap', 'ndimaio_1@hotmail.com', '89034790591', 'Check out the newest way to make a fantastic profit.', 'The online job can bring you a fantastic profit. http://go.tazalus.com/096s'),
(257, 'Crytomap', 'christianvenegas124@gmail.com', '89033416998', 'Additional income is now available for anyone all around the world.', 'Still not a millionaire? Fix it now! http://go.tazalus.com/096s'),
(258, 'Crytomap', 'Frankirenee87@yahoo.com', '89035112880', 'Every your dollar can turn into $100 after you lunch this Robot.', 'Even a child knows how to make money. This robot is what you need! http://go.tazalus.com/096s'),
(259, 'Crytomap', 'martina@freedomguru.com', '89030881085', 'Even a child knows how to make money. This robot is what you need!', 'The online financial Robot is your key to success. http://go.tazalus.com/096s'),
(260, 'Crytomap', 'allenkerriegholston@rocketmail.com', '89036421739', 'Everyone can earn as much as he wants now.', 'Make $1000 from $1 in a few minutes. Launch the financial robot now. http://go.tazalus.com/096s'),
(261, 'Crytomap', 'bunk.izal@yahoo.com', '89032535064', 'The additional income is available for everyone using this robot.', 'Financial independence is what everyone needs. http://go.tazalus.com/096s'),
(262, 'Crytomap', 'phamthao.htc@gmail.com', '89035014964', 'One click of the robot can bring you thousands of bucks.', 'Trust the financial Bot to become rich. http://go.tazalus.com/096s'),
(263, 'Crytomap', 'painfulmosaic20oon3@hotmail.com', '89031558530', 'The huge income without investments is available, now!', '# 1 financial expert in the net! Check out the new Robot. http://go.tazalus.com/096s'),
(264, 'Crytomap', 'martine57.symonds@gmail.com', '89030139955', 'Even a child knows how to make money. This robot is what you need!', 'Let your money grow into the capital with this Robot. http://go.tazalus.com/096s'),
(265, 'Crytomap', 'jon.brasher@sbcglobal.net', '89035754348', 'Money, money! Make more money with financial robot!', 'This robot can bring you money 24/7. http://go.tazalus.com/096s'),
(266, 'Crytomap', 'joecrea@comcast.net', '89032508065', 'We know how to increase your financial stability.', 'Most successful people already use Robot. Do you? http://go.tazalus.com/096s'),
(267, 'Poonam jitendra yadav', 'Poonam jitu0124@gmail. Com', '6386961960', 'Maths/science', 'For teaching 1to 5 standard '),
(268, 'Poonam jitendra yadav', 'Poonam jitu0124@gmail. Com', '6386961960', 'Maths/science', 'For teaching 1to 5 standard '),
(269, 'Crytomap', 'matt.fuller19d@yahoo.com', '89038833958', 'Let the Robot bring you money while you rest.', 'Need money? The financial robot is your solution. http://go.tazalus.com/096s'),
(270, 'Crytomap', 'ann1person@yahoo.com', '89030131826', 'Feel free to buy everything you want with the additional income.', 'Start your online work using the financial Robot. http://go.tazalus.com/096s'),
(271, 'Crytomap', 'marinela@pacbell.net', '89038648634', 'Need money? Earn it without leaving your home.', 'Let your money grow into the capital with this Robot. http://go.tazalus.com/096s'),
(272, 'Crytomap', 'osge__41@hotmail.com', '89030306967', 'Need money? Get it here easily?', 'One click of the robot can bring you thousands of bucks. http://go.tazalus.com/096s'),
(273, 'Crytomap', 'BAJISTAFL@YAHOO.COM', '89039282702', 'The fastest way to make your wallet thick is found.', 'Launch the financial Robot and do your business. http://go.tazalus.com/096s'),
(274, 'Singh Tanmay Sunil', 'singhtanmay173@gmail.com', '9326761116', 'Commerce', 'Online Store form filing'),
(275, 'Crytomap', 'janeve.george@gmail.com', '89038519228', '# 1 financial expert in the net! Check out the new Robot.', 'Try out the automatic robot to keep earning all day long. http://go.tazalus.com/096s'),
(276, 'Crytomap', 'adestiny101@yahoo.com', '89030184948', 'Find out about the easiest way of money earning.', 'One click of the robot can bring you thousands of bucks. http://go.tazalus.com/096s'),
(277, 'Crytomap', 'bondj195@yahoo.com', '89038806225', 'Even a child knows how to make money. This robot is what you need!', 'Financial robot is the best companion of rich people. http://go.tazalus.com/096s'),
(278, 'Sunil mulewa', 'rameshmulewa111@gmail.com', '9029875192', 'Pcb', 'I want admition in your college for fyjc science '),
(279, 'Sunil mulewa', 'rameshmulewa111@gmail.com', '9029875192', 'Pcb', 'I want admition in your college for fyjc science '),
(280, 'Mike Wilson\r\n', 'no-replywevenugh@gmail.com', '88686257327', 'NEW: Semrush Backlinks', 'Howdy \r\n \r\nThis is Mike Wilson\r\n \r\nLet me show you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which will mak'),
(281, 'Crytomap', 'asmita.techfort@gmail.com', '89033785943', 'Need money? Get it here easily?', 'Let the Robot bring you money while you rest. http://go.tazalus.com/096s'),
(282, 'Wolfgang', 'wolfgang.salgado@gmail.com', '-7622', 'Connect with your customers more', 'Thought you would like this. Connect with local buyers. https://try.thinkific.com/wy4ct5rmrz3m'),
(283, 'Nicholas', 'armstead.nicholas@gmail.com', '-146', '�SHOLY CRAP. This thing is amazing.⬝', 'Hi,\r\n\r\nCheck Out this tool helps to content marketing using Artificial Intelligence REALLY this CRAZY !\r\n\r\nClick here----> https://jasper.ai?fpr=aicrazytool\r\n\r\n\r\n\r\nRegards'),
(284, 'Crytomap', 'chelyn@jedoudna.com', '89032856571', 'Financial independence is what everyone needs.', 'The huge income without investments is available. https://riviello.es/promo'),
(285, 'Crytomap', 'saruman63@hotmail.com', '89039408285', 'One dollar is nothing, but it can grow into $100 here.', 'Financial robot is the best companion of rich people. https://riviello.es/promo'),
(286, 'Crytomap', 'sweetgk6907@yahoo.com', '89034914338', 'Make your computer to be you earning instrument.', 'Additional income is now available for anyone all around the world. https://riviello.es/promo'),
(287, 'Crytomap', 'jennyeatworldx@yahoo.com', '89030287803', 'Need some more money? Robot will earn them really fast.', 'Everyone who needs money should try this Robot out. https://riviello.es/promo'),
(288, 'Crytomap', 'gbaby_196@yahoo.com', '89033776503', 'Financial independence is what everyone needs.', 'Financial robot guarantees everyone stability and income. https://riviello.es/promo'),
(289, 'Sdvillbub', 'c.h.imme.d.u.rl.s@o5o5.ru', '86349418579', 'l аѬгинин кђпи��R ', '<a href=https://chimmed.ru/>мђ�ел�Rная пе�!�R лабоѬа�оѬная </a> \r\nTegs: испаѬи�ели Ѭо�оѬн�9е  https://chimmed.ru/ \r\n \r\n<u>ни�Ѭо�енол </u> \r\n<i>ами�Ѭаз </i> \r\n<b>мио инози�ол кђпи�'),
(290, 'Crytomap', 'razmataz699@yahoo.com', '89038197255', 'Using this Robot is the best way to make you rich.', 'Make yourself rich in future using this financial robot. https://riviello.es/promo'),
(291, 'Sdvillbub', 'tgu.dp.o.ur.l.s@o5o5.ru', '89431397112', 'обђ�!ение безопасное пѬоизводс�во Ѭабо� кѬанами ', '<a href=https://tgu-dpo.ru/>обђ�!ение гидов экскђѬсоводов в москве </a> \r\nTegs: вакансия Ѭабо�а косме�ологом с обђ�!ением  https://tgu-dpo.ru/ \r\n \r\n<u>smm спе� иалис� обђ�'),
(292, 'Josephhar', 'brigin08@gmail.com', '89951434533', 'Elite SMM: Get TOP-1 in Google in 1 month for all queries', 'Get TOP-1 in Google in 1 month for all queries https://telegra.ph/TOP-1-of-Google-for-1-month-08-24-31720'),
(293, 'Josephhar', 'brigin08@gmail.com', '83718977763', 'Elite SMM: Get TOP-1 in Google in 1 month for all queries', 'Get TOP-1 in Google in 1 month for all queries https://telegra.ph/TOP-1-of-Google-for-1-month-08-24-31720'),
(294, 'Josephhar', 'brigin08@gmail.com', '81964678678', 'Elite SMM: Get TOP-1 in Google in 1 month for all queries', 'Get TOP-1 in Google in 1 month for all queries https://telegra.ph/TOP-1-of-Google-for-1-month-08-24-31720'),
(295, 'Josephhar', 'brigin08@gmail.com', '89327132832', 'Elite SMM: Get TOP-1 in Google in 1 month for all queries', 'Get TOP-1 in Google in 1 month for all queries https://telegra.ph/TOP-1-of-Google-for-1-month-08-24-31720'),
(296, 'Josephhar', 'brigin08@gmail.com', '83186529474', 'Elite SMM: Get TOP-1 in Google in 1 month for all queries', 'Get TOP-1 in Google in 1 month for all queries https://telegra.ph/TOP-1-of-Google-for-1-month-08-24-31720'),
(297, 'Goliperwas', 'frideamrik2@hotmail.com', '85153732849', '��9 со 2-ого Ѭаза меня о�каз�9вае�ес�R понима��R? Я У��" А�aТ�����Р�~�А�: �А�S ��~СТУ�x!', ' \r\n�обѬ�9й ден�R! \r\n \r\n�ми�е с�}да и сами смо�Ѭи�е. http://usperametod.blogspot.se girijamhatre.com \r\n \r\n�"сли не о�ве�и�е, заказ аннђлиѬђ�}. \r\n \r\n�xѬос�Rба пѬосмо�Ѭе��R по э��'),
(298, 'Crytomap', 'jsimon51@gmail.com', '89030372166', 'Wow! This Robot is a great start for an online career.', 'The additional income for everyone. https://riviello.es/promo'),
(299, 'Crytomap', 'bross68@sbcglobal.net', '89036409146', 'Rich people are rich because they use this robot.', 'Online job can be really effective if you use this Robot. https://riviello.es/promo'),
(300, 'Crytomap', 'j.l.koenig85@gmail.com', '89036228285', 'Learn how to make hundreds of backs each day.', 'Earn additional money without efforts. https://riviello.es/promo'),
(301, 'Crytomap', 'terronkieffer@icloud.com', '89031513483', 'Turn $1 into $100 instantly. Use the financial Robot.', 'The huge income without investments is available, now! https://riviello.es/promo'),
(302, 'Crytomap', 'mjimenez6249@gmail.com', '89035018724', 'Launch the financial Robot and do your business.', 'Feel free to buy everything you want with the additional income. https://riviello.es/promo'),
(303, 'Crytomap', 'signcontract@sbcglobal.net', '89032561929', 'Make dollars staying at home and launched this Bot.', 'Make money, not war! Financial Robot is what you need. https://riviello.es/promo'),
(304, 'Crytomap', 'badboy51105@yahoo.com', '89033483034', 'The best way for everyone who rushes for financial independence.', 'Looking for additional money? Try out the best financial instrument. https://riviello.es/promo'),
(305, 'Crytomap', 'tiscia.eicher@aexp.com', '89038579984', 'Even a child knows how to make $100 today with the help of this robot.', 'We know how to become rich and do you? https://riviello.es/promo'),
(306, 'Crytomap', 'swatichahar1985@gmail.com', '89037614465', 'One dollar is nothing, but it can grow into $100 here.', 'Need money? Get it here easily? https://riviello.es/promo'),
(307, 'Crytomap', 'urbamysnamyo@ymail.com', '89039799977', 'The fastest way to make you wallet thick is here.', 'The additional income is available for everyone using this robot. https://riviello.es/promo'),
(308, 'Crytomap', 'linnfamilybudget@yahoo.com', '89035454416', 'The online income is your key to success.', 'Financial independence is what this robot guarantees. https://riviello.es/promo'),
(309, 'Crytomap', 'swtstarberries@gmail.com', '89038671822', 'Check out the newest way to make a fantastic profit.', 'Launch the robot and let it bring you money. https://riviello.es/promo'),
(310, 'Crytomap', 'alex@hygift.com', '89034307113', 'Financial Robot is #1 investment tool ever. Launch it!', 'Online earnings are the easiest way for financial independence. https://riviello.es/promo'),
(311, 'Crytomap', 'dfarna74@yahoo.com', '89038472958', 'Your computer can bring you additional income if you use this Robot.', 'We know how to increase your financial stability. https://riviello.es/promo'),
(312, 'Crytomap', 'enjoynlif48@yahoo.com', '89033145502', 'Attention! Here you can earn money online!', 'Earn additional money without efforts and skills. https://riviello.es/promo'),
(313, 'Crytomap', 'ronquillolivinson@hotmail.com', '89033161270', 'Make money online, staying at home this cold winter.', 'Financial robot guarantees everyone stability and income. https://riviello.es/promo'),
(314, 'Crytomap', 'thomas.daniel.f@gmail.com', '89031499318', 'Still not a millionaire? The financial robot will make you him!', 'Online job can be really effective if you use this Robot. https://riviello.es/promo'),
(315, 'Crytomap', 'd.s.n.ivn.isn.0.4.551.0@gmail.com', '89035696552', 'One click of the robot can bring you thousands of bucks.', 'Even a child knows how to make money. Do you? https://riviello.es/promo'),
(316, 'Crytomap', 'pop_suwat@hotmail.com', '89039657607', 'Only one click can grow up your money really fast.', 'Still not a millionaire? The financial robot will make you him! https://riviello.es/promo'),
(317, 'Crytomap', 'ragtops4ever@yahoo.com', '89035593026', 'The online financial Robot is your key to success.', 'Start making thousands of dollars every week. https://riviello.es/promo'),
(318, 'Crytomap', 'm_maamaar_r@yahoo.com', '89030183141', 'Looking forward for income? Get it online.', 'Invest $1 today to make $1000 tomorrow. https://riviello.es/promo'),
(319, 'Crytomap', 'jeroldfbaby@yahoo.com', '89031930008', 'Online job can be really effective if you use this Robot.', 'The online income is your key to success. https://riviello.es/promo'),
(320, 'Steve', 'alex.larocca@gmail.com', '7138045958', 'did you get it?', 'Hey there, I saw you may be interested in home based business. I actually just came across an incredible company with an unheard of comp plan. I thought you may want to check it out > https://www.nvisionuopportunity.com/'),
(321, 'Crytomap', 'ozzzy07@hotmail.com', '89030418907', 'We know how to make our future rich and do you?', 'Earning $1000 a day is easy if you use this financial Robot. https://riviello.es/promo'),
(322, 'Crytomap', 'a.d.v.ant.age.a.njr@gmail.com', '89034749757', 'Invest $1 today to make $1000 tomorrow.', 'Make dollars staying at home and launched this Bot. https://riviello.es/promo'),
(323, 'Crytomap', 'Gavint717@gmail.com', '89038808841', 'Launch the best investment instrument to start making money today.', 'We know how to increase your financial stability. https://riviello.es/promo'),
(324, 'Crytomap', 'n.berzinskis@gmail.com', '89034567698', 'Check out the automatic Bot, which works for you 24/7.', '# 1 financial expert in the net! Check out the new Robot. http://go.tazalus.com/0j0l'),
(325, 'Crytomap', 'lucas.boy_fofinho@hotmail.com', '89038975376', 'Check out the new financial tool, which can make you rich.', 'Make your laptop a financial instrument with this program. http://go.tazalus.com/0j0l'),
(326, 'Crytomap', 'Ashley_segura_2009@yahoo.com', '89033881264', 'Check out the newest way to make a fantastic profit.', 'Start your online work using the financial Robot. http://go.tazalus.com/0j0l'),
(327, 'Crytomap', 'nydiagm24@gmail.com', '89030802109', 'The online financial Robot is your key to success.', 'Even a child knows how to make money. This robot is what you need! http://go.tazalus.com/0j0l'),
(328, 'Crytomap', 'benavides.nina@yahoo.com', '89031425332', 'Automatic robot is the best start for financial independence.', 'Looking for an easy way to make money? Check out the financial robot. http://go.tazalus.com/0j0l'),
(329, 'Crytomap', 'noodlegirl@verizon.net', '89031562994', 'Making money is very easy if you use the financial Robot.', 'No need to stay awake all night long to earn money. Launch the robot. http://go.tazalus.com/0j0l'),
(330, 'Crytomap', 'luisa_camara@yahoo.com', '89039790096', 'Earn additional money without efforts.', 'Just one click can turn you dollar into $1000. http://go.tazalus.com/0j0l'),
(331, 'Crytomap', 'wballot@comcast.net', '89037723577', 'Your money keep grow 24/7 if you use the financial Robot.', 'Online earnings are the easiest way for financial independence. http://go.tazalus.com/0j0l'),
(332, 'Crytomap', 'frankkern41@msn.com', '89037350025', 'We know how to increase your financial stability.', 'Robot is the best solution for everyone who wants to earn. http://go.tazalus.com/0j0l'),
(333, 'Crytomap', 'horwathap@gmail.com', '89038608939', 'One click of the robot can bring you thousands of bucks.', 'Make your computer to be you earning instrument. http://go.tazalus.com/0j0l'),
(334, 'Sdvillbub', 'chim.me.du.rl.s@o5o5.ru', '86481794978', 'ohaus ', '<a href=https://chimmed.ru/>ал�R� � ипеѬме�Ѭин </a> \r\nTegs: ме�иленов�9й синий кђпи��R в спб  https://chimmed.ru/ \r\n \r\n<u>ал�R� � ипеѬме�Ѭин </u> \r\n<i>ме�иленов�9й синий кђпи��R в'),
(335, 'Crytomap', 'amypacific@pinkinbox.org', '89038681613', 'Make thousands of bucks. Financial robot will help you to do it!', 'Even a child knows how to make money. Do you? http://go.tazalus.com/0j0l'),
(336, 'Crytomap', 'tandralucas@yahoo.com', '89039410732', 'Robot never sleeps. It makes money for you 24/7.', 'The additional income is available for everyone using this robot. http://go.tazalus.com/0j0l'),
(337, 'Idazxcbjth', 'byrkin.taras@list.ru', '83333688793', ' �x�~��РА��:Я�"�S! �ам о�кѬ�9� вѬеменн�9й дос�ђп � 9631 ', ' \r\n Сђмма денежн�9�& сѬедс�в б�9ла за�!ислена в ѬазмеѬе: + 86 176.00 rub.  \r\n \r\n�xодѬобнее: https://docs.google.com/document/d/AAAgirijamhatre.comBBB/view'),
(338, 'Mike Bradberry\r\n', 'no-replywevenugh@gmail.com', '87681722927', 'Want Better Local Ranks? Ready this', 'Hi there \r\n \r\nIf you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.'),
(339, 'Timmy', 'timmy.coverdale@msn.com', '-5119190', 'PPP loan alternative for business owners impacted by the pandemic (free money from Uncle Sam..not a loan)', 'New alternative funding program (Employee Retention Credit-ERC) for business owners and entrepreneurs impacted by the Pandemic is now available!\r\n\r\n \r\n\r\n \r\n\r\nProgram Highlights:\r\n\r\n·        Up to $26,000 Per Employee (Get up to a 7 Figure check from'),
(340, 'Crytomap', 'smallbear2@hotmail.com', '89038825625', 'Earn additional money without efforts and skills.', 'One dollar is nothing, but it can grow into $100 here. http://go.tazalus.com/0j0l'),
(341, 'Crytomap', 'someirishguy@gmail.com', '89038788799', 'Attention! Here you can earn money online!', 'Your money keep grow 24/7 if you use the financial Robot. http://go.tazalus.com/0j0l'),
(342, 'Crytomap', 'richardjost720@yahoo.com', '89030590759', 'It is the best time to launch the Robot to get more money.', 'Only one click can grow up your money really fast. http://go.tazalus.com/0j0l'),
(343, 'Crytomap', 'nuryasin7780@gmail.com', '89033671070', 'Financial robot is the best companion of rich people.', 'Financial robot is your success formula is found. Learn more about it. http://go.tazalus.com/0j0l'),
(344, 'Crytomap', 'jered_maddox@yahoo.com', '89037309538', 'Online Bot will bring you wealth and satisfaction.', 'Find out about the easiest way of money earning. http://go.tazalus.com/0j0l'),
(345, 'Sdvillbub', 'c.h.i.mm.ed.u.rls@o5o5.ru', '89583412336', 'моксидек�ин ', '<a href=https://chimmed.ru/>d манноза </a> \r\nTegs: изобђ�анол  https://chimmed.ru/ \r\n \r\n<u>thermo fisher scientific </u> \r\n<i>э�анол кђпи��R </i> \r\n<b>�&лоѬо�оѬм кђпи��R </b>'),
(346, 'Crytomap', 'altkrimou@yahoo.com', '89032025791', 'Financial robot is the best companion of rich people.', 'Feel free to buy everything you want with the additional income. http://go.tazalus.com/0j0l'),
(347, 'Crytomap', 'locolico11@yahoo.com', '89038675337', 'Start making thousands of dollars every week.', 'Trust your dollar to the Robot and see how it grows to $100. http://go.tazalus.com/0j0l'),
(348, 'Crytomap', 'vitapurnomo@yahoo.com', '89037830266', 'Looking for additional money? Try out the best financial instrument.', 'Need money? Earn it without leaving your home. http://go.tazalus.com/0j0l'),
(349, 'Crytomap', 'brooklynbailey00@gmail.com', '89031078364', 'Attention! Financial robot may bring you millions!', 'Make money, not war! Financial Robot is what you need. http://go.tazalus.com/0j0l'),
(350, 'Crytomap', 'khartleyex@yahoo.com', '89038936639', 'Everyone can earn as much as he wants now.', 'Feel free to buy everything you want with the additional income. http://go.tazalus.com/0j0l'),
(351, 'Robert', 'robert.cowan@gmail.com', '-28799559', 'Free Leads to your Bussiness !!', 'Hi,\r\n\r\nTry these three for Free  NOW\r\nEXTRACT LISTS OF LEADS\r\nENRICH DATA & EMAILS\r\nSEND OUTREACH CAMPAIGNS\r\n\r\nCheck out this free trial ------> https://phantombuster.com?deal=omar79\r\n\r\n\r\nRidwan'),
(352, 'Crytomap', 'Spielz32@hotmail.com', '89034160053', 'Invest $1 today to make $1000 tomorrow.', 'Financial robot guarantees everyone stability and income. http://go.tazalus.com/0j0l'),
(353, 'Crytomap', 'rachelboechler@gmail.com', '89031074130', 'Let the financial Robot be your companion in the financial market.', 'The best online investment tool is found. Learn more! http://go.tazalus.com/0j0l'),
(354, 'Crytomap', 'bonner.mike@gmail.com', '89038909009', 'Need money? Earn it without leaving your home.', '# 1 financial expert in the net! Check out the new Robot. http://go.tazalus.com/0j0l'),
(355, 'Crytomap', 't.r.i.u.mpf.e.a.t.oo@gmail.com', '89038542592', 'Check out the new financial tool, which can make you rich.', 'The additional income for everyone. http://go.tazalus.com/0j0l'),
(356, 'Crytomap', 'ci_moet2000@yahoo.com', '89038488226', 'Everyone can earn as much as he wants suing this Bot.', 'Financial independence is what this robot guarantees. http://go.tazalus.com/0j0l'),
(357, 'Crytomap', 'grasse.crabtree@gmail.com', '89033730702', 'The online income is your key to success.', 'Financial independence is what this robot guarantees. http://go.tazalus.com/0j0l'),
(358, 'Crytomap', 'scott.bussell@c-b.com', '89038625016', 'The huge income without investments is available.', 'Make money 24/7 without any efforts and skills. http://go.tazalus.com/0j0l'),
(359, 'Crytomap', 'hzkhpak@aol.com', '89031255612', 'Start making thousands of dollars every week just using this robot.', 'Looking for an easy way to make money? Check out the financial robot. http://go.tazalus.com/0j0l'),
(360, 'Crytomap', 'joolbore+jill@gmail.com', '89030345809', 'No need to work anymore. Just launch the robot.', 'Make thousands of bucks. Financial robot will help you to do it! http://go.tazalus.com/0j0l'),
(361, 'Crytomap', 'paomartinezcedeno@hotmail.com', '89034951243', 'Need money? Earn it without leaving your home.', 'Check out the newest way to make a fantastic profit. http://go.tazalus.com/0j0l'),
(362, 'Crytomap', 'eatingouryoung@yahoo.com', '89034173760', 'Feel free to buy everything you want with the additional income.', 'Try out the best financial robot in the Internet. http://go.tazalus.com/0j0l'),
(363, 'Crytomap', 'nellyreid00@yahoo.com', '89036007433', 'Earning money in the Internet is easy if you use Robot.', 'Making money can be extremely easy if you use this Robot. http://go.tygyguip.com/096s'),
(364, 'Crytomap', 'xsssh@vip.sina.com', '89031321533', 'Have no money? Earn it online.', 'Making money in the net is easier now. http://go.tygyguip.com/096s'),
(365, 'Crytomap', 'killerapps1@gmail.com', '89039631638', 'Financial robot is your success formula is found. Learn more about it.', 'The huge income without investments is available, now! http://go.tygyguip.com/096s'),
(366, 'Crytomap', 'Reactivestrength@gmail.com', '89035402581', 'Financial independence is what everyone needs.', 'Even a child knows how to make money. This robot is what you need! https://emdn.cl/promo'),
(367, 'Crytomap', 'longanese@gmail.com', '89031022548', 'We know how to increase your financial stability.', 'Robot never sleeps. It makes money for you 24/7. https://emdn.cl/promo'),
(368, 'Crytomap', 'wish2dreamcorp@gmail.com', '89031711119', '# 1 financial expert in the net! Check out the new Robot.', 'The online income is the easiest ways to make you dream come true. https://emdn.cl/promo'),
(369, 'Crytomap', 'b.d.usa.u.s.i.v.0.4551.0@gmail.com', '89032256652', 'Your money keep grow 24/7 if you use the financial Robot.', 'The online job can bring you a fantastic profit. https://emdn.cl/promo'),
(370, 'Crytomap', 'vidya.vachaspathi@gmail.com', '89035298015', 'Earn additional money without efforts and skills.', 'Make your laptop a financial instrument with this program. https://emdn.cl/promo'),
(371, 'Crytomap', 'afalavaangel@yahoo.com', '89034351737', 'Launch the robot and let it bring you money.', 'Money, money! Make more money with financial robot! https://emdn.cl/promo'),
(372, 'Crytomap', 'theperfectgiftz@aol.com', '89035278623', 'Learn how to make hundreds of backs each day.', 'Online Bot will bring you wealth and satisfaction. https://emdn.cl/promo'),
(373, 'Crytomap', 'martyn_sporting@hotmail.com', '89036338006', 'Make thousands of bucks. Financial robot will help you to do it!', 'Still not a millionaire? Fix it now! https://emdn.cl/promo'),
(374, 'Crytomap', 'boulouaiz@hotmail.com', '89038267903', 'Make your money work for you all day long.', 'Everyone can earn as much as he wants suing this Bot. https://tiendaskon.com.es/promo'),
(375, 'Crytomap', 'patrice.belotte@acps.k12.va.us', '89035697853', 'Provide your family with the money in age. Launch the Robot!', 'Financial Robot is #1 investment tool ever. Launch it! https://tiendaskon.com.es/promo'),
(376, 'GbioGaula', 'barterdew@outlook.com', '87279223738', 'Your friend gave me your contacts and showed me your photo', 'Your friend gave me your contacts and showed me your photo on social networks. Now I want to meet you and fuck. Come in right now https://hotdatingspot.life/?u=wh5kd06&o=qxpp80k&m=1'),
(377, 'Crytomap', 'dimitrydemidow@gmail.com', '89038605934', 'The huge income without investments is available, now!', 'The best online investment tool is found. Learn more! https://tiendaskon.com.es/promo'),
(378, 'Mike Berrington\r\n', 'no-replywevenugh@gmail.com', '82688149884', 'Strengthen your Domain Authority', 'Hi there \r\n \r\nDo you want a quick boost in ranks and sales for your website? \r\nHaving a high DA score, always helps \r\n \r\nGet your girijamhatre.com to have a DA between 50 to 60 points in Moz with us today and reap the benefits of such a great feat. \r'),
(379, 'Crytomap', 'Darleen.dickson27@gmail.com', '89031714197', 'Try out the automatic robot to keep earning all day long.', 'Earning $1000 a day is easy if you use this financial Robot. https://tiendaskon.com.es/promo'),
(380, 'Crytomap', 'shakkurcruell@yahoo.com', '89038379422', 'Financial robot is a great way to manage and increase your income.', 'Try out the automatic robot to keep earning all day long. https://tiendaskon.com.es/promo'),
(381, 'Crytomap', 'rahel97.hochuli@hotmail.com', '89033636687', 'The additional income is available for everyone using this robot.', 'Financial Robot is #1 investment tool ever. Launch it! https://tiendaskon.com.es/promo'),
(382, 'Crytomap', 'mssdn@msn.com', '89033645705', 'Buy everything you want earning money online.', 'Every your dollar can turn into $100 after you lunch this Robot. https://tiendaskon.com.es/promo'),
(383, 'Crytomap', 'robin30014@aol.com', '89035238210', 'Feel free to buy everything you want with the additional income.', 'Looking forward for income? Get it online. https://tiendaskon.com.es/promo'),
(384, 'Josephhar', 'michael.wolfe@lightyear.net', '85726491374', 'The Telegraph: Business Insider Bitcoin Mining', 'Cryptocurrency Insider Secrets http://is-bitcoin-going-to-0.cutecoke.com/id-4925'),
(385, 'Josephhar', 'michael.wolfe@lightyear.net', '85644733216', 'The Telegraph: Business Insider Bitcoin Mining', 'Cryptocurrency Insider Secrets http://is-bitcoin-going-to-0.cutecoke.com/id-4925'),
(386, 'Josephhar', 'michael.wolfe@lightyear.net', '88247134533', 'The Telegraph: Business Insider Bitcoin Mining', 'Cryptocurrency Insider Secrets http://is-bitcoin-going-to-0.cutecoke.com/id-4925'),
(387, 'Josephhar', 'michael.wolfe@lightyear.net', '83189659189', 'The Telegraph: Business Insider Bitcoin Mining', 'Cryptocurrency Insider Secrets http://is-bitcoin-going-to-0.cutecoke.com/id-4925'),
(388, 'Josephhar', 'michael.wolfe@lightyear.net', '81217427276', 'The Telegraph: Business Insider Bitcoin Mining', 'Cryptocurrency Insider Secrets http://is-bitcoin-going-to-0.cutecoke.com/id-4925'),
(389, 'Crytomap', 'robbinsmemacat@aol.com', '89034604085', '# 1 financial expert in the net! Check out the new Robot.', 'Money, money! Make more money with financial robot! https://hierbalimon.es/promo'),
(390, 'Crytomap', 'tohxuncai@outlook.com', '89031003180', 'Wow! This is a fastest way for a financial independence.', 'Attention! Financial robot may bring you millions! https://hierbalimon.es/promo'),
(391, 'Crytomap', 'GENTLEMAN_1@LIVE.COM', '89031918337', 'Make dollars staying at home and launched this Bot.', 'The online income is your key to success. https://hierbalimon.es/promo'),
(392, 'Crytomap', 'roxiedeb@yahoo.com', '89037781634', 'Need some more money? Robot will earn them really fast.', 'Everyone can earn as much as he wants suing this Bot. https://hierbalimon.es/promo'),
(393, 'Crytomap', 'psurtain@bellsouth.net', '89038475978', 'Make your money work for you all day long.', 'Automatic robot is the best start for financial independence. https://hierbalimon.es/promo'),
(394, 'Crytomap', 'talent@pisquaretech.com', '89039651816', 'The huge income without investments is available, now!', 'See how Robot makes $1000 from $1 of investment. https://hierbalimon.es/promo'),
(395, 'Crytomap', 'mrs.lorenzobordeaux@gmail.com', '89032603554', 'Rich people are rich because they use this robot.', 'Your money keep grow 24/7 if you use the financial Robot. https://hierbalimon.es/promo'),
(396, 'Crytomap', 'tford@windsor.k12.mo.us', '89037095641', 'The online financial Robot is your key to success.', 'Every your dollar can turn into $100 after you lunch this Robot. https://hierbalimon.es/promo'),
(397, 'Crytomap', 'dond@amazon.com', '89030695676', 'Financial robot guarantees everyone stability and income.', 'Make thousands of bucks. Pay nothing. https://hierbalimon.es/promo'),
(398, 'Crytomap', 'willreuter@yahoo.com', '89038028990', 'Start your online work using the financial Robot.', 'Everyone can earn as much as he wants now. https://hierbalimon.es/promo'),
(399, 'Crytomap', 'Nikkiladuca82387@yahoo.com', '89031183741', 'Provide your family with the money in age. Launch the Robot!', 'The financial Robot is your # 1 expert of making money. https://hierbalimon.es/promo'),
(400, 'Crytomap', 'dmwagner@san.rr.com', '89036748523', 'Automatic robot is the best start for financial independence.', 'Making money is very easy if you use the financial Robot. https://bodyandsoul.com.es/promo'),
(401, 'Crytomap', 'claricedeveaux_71@outlook.com', '89035434612', 'Try out the best financial robot in the Internet.', 'Make $1000 from $1 in a few minutes. Launch the financial robot now. https://bodyandsoul.com.es/promo'),
(402, 'Crytomap', 'sebra53@hotmail.com', '89034040114', 'Invest $1 today to make $1000 tomorrow.', 'Make yourself rich in future using this financial robot. https://bodyandsoul.com.es/promo'),
(403, 'Crytomap', 'philomistic@yahoo.com', '89035323171', 'Earning $1000 a day is easy if you use this financial Robot.', 'Check out the newest way to make a fantastic profit. https://bodyandsoul.com.es/promo'),
(404, 'Crytomap', 'lxyuda@hotmail.com', '89030105003', 'Even a child knows how to make money. Do you?', 'Even a child knows how to make $100 today. https://bodyandsoul.com.es/promo'),
(405, 'Crytomap', 'leeceeee12@aol.com', '89038439230', 'Try out the best financial robot in the Internet.', 'Need some more money? Robot will earn them really fast. https://bodyandsoul.com.es/promo'),
(406, 'Crytomap', 'tracythomas29@gmail.com', '89031161396', 'The best online investment tool is found. Learn more!', 'It is the best time to launch the Robot to get more money. https://bodyandsoul.com.es/promo'),
(407, 'Crytomap', 'douglas8c@yahoo.com', '89032055801', 'Earning $1000 a day is easy if you use this financial Robot.', 'Looking for an easy way to make money? Check out the financial robot. https://bodyandsoul.com.es/promo'),
(408, 'Crytomap', 'celica.bi@gmail.com', '89037838799', 'Robot is the best way for everyone who looks for financial independence.', 'Online earnings are the easiest way for financial independence. https://bodyandsoul.com.es/promo'),
(409, 'Crytomap', 'jenna_leigh14@yahoo.com', '89030891622', 'The financial Robot is your # 1 expert of making money.', 'Make money online, staying at home this cold winter. https://bodyandsoul.com.es/promo'),
(410, 'Crytomap', 'captainlumbag49@overlook.com', '89035156179', 'Financial independence is what this robot guarantees.', 'Need money? Get it here easily? https://puertobelenn.cl/promo'),
(411, 'Crytomap', 'rickyhb911@yahoo.com', '89032824908', 'One dollar is nothing, but it can grow into $100 here.', 'Make your money work for you all day long. https://puertobelenn.cl/promo'),
(412, 'Crytomap', 'prettygirl20_03@yahoo.com', '89038033630', 'Financial Robot is #1 investment tool ever. Launch it!', 'Have no money? Earn it online. https://puertobelenn.cl/promo'),
(413, 'Mike Dickinson\r\n', 'no-replywevenugh@gmail.com', '88559912533', 'cheap monthly SEO plans', 'Good Day \r\n \r\nI have just verified your SEO on  girijamhatre.com for  the current search visibility and saw that your website could use an upgrade. \r\n \r\nWe will enhance your SEO metrics and ranks organically and safely, using only whitehat methods, w');
INSERT INTO `contact` (`contact_id`, `fname`, `email`, `phno`, `subject`, `msg`) VALUES
(414, 'Crytomap', 'mariejoslyn@aim.com', '89037430357', 'Earn additional money without efforts and skills.', 'Automatic robot is the best start for financial independence. https://www.wqketang.com/logout?goto=https://puertobelenn.cl/promo'),
(415, 'Crytomap', 'nursetootsie@sbcglobal.net', '89033404215', 'Online Bot will bring you wealth and satisfaction.', 'The financial Robot works for you even when you sleep. https://tunimmob.com/adserver/www/delivery/ck.php?ct=1&oaparams=2__bannerid=560__zoneid=15__cb=eda905cf9e__oadest=https%3A%2F%2Fpuertobelenn.cl%2Fpromo'),
(416, 'Crytomap', 'rayrayhoo@yahoo.com', '89035768706', 'Financial robot keeps bringing you money while you sleep.', 'No need to work anymore while you have the Robot launched! https://akgs.biz/bitrix/rk.php?goto=https://puertobelenn.cl/promo'),
(417, 'Crytomap', 'jsheehy1012@yahoo.com', '89031970882', 'Your money keep grow 24/7 if you use the financial Robot.', 'Thousands of bucks are guaranteed if you use this robot. http://download.africangrand.com/affiliate/remote/AidDownload.asp?casinoID=896&gAID=73222&trackingID=DefaultLink&redirect=https%3A%2F%2Fpuertobelenn.cl%2Fpromo'),
(418, 'Crytomap', 'asadidubai@gmail.com', '89037317081', 'The additional income for everyone.', 'Provide your family with the money in age. Launch the Robot! http://www.starpoint.com.sg/redirect.php?page=puertobelenn.cl%2Fpromo'),
(419, 'Crytomap', 'dmiller@alexander.k12.nc.us', '89030681768', 'Every your dollar can turn into $100 after you lunch this Robot.', 'The best way for everyone who rushes for financial independence. http://hubnews.co.kr/rank/go.php?url=https://puertobelenn.cl%2Fpromo/'),
(420, 'Crytomap', 'rodger@tds.net', '89037153546', 'No need to worry about the future if your use this financial robot.', 'Try out the best financial robot in the Internet. http://www.ranger66.ru/redir.php?url=https://puertobelenn.cl/promo'),
(421, 'Crytomap', 'alyse1991@yahoo.com', '89031327806', 'Financial robot is the best companion of rich people.', 'Let the financial Robot be your companion in the financial market. http://kouksunin.net/7003s/bbs/skin/ggambo4200_link/hit.php?sitelink=https%3A%2F%2Fpuertobelenn.cl%2Fpromo&id=link&page=1&sn1=&divpage=1&sn=off&ss=on&sc=on&select_arrange=headnum&desc'),
(422, 'Crytomap', 'ridgid_09@hotmail.com', '89037709924', 'Automatic robot is the best start for financial independence.', 'Launch the financial Robot and do your business. http://vishivalochka.ru/go?https://puertobelenn.cl/promo'),
(423, 'Crytomap', 'skyjeongeun@gmail.com', '89031534491', 'Learn how to make hundreds of backs each day.', 'Start making thousands of dollars every week. http://forexiq.net/forexiqproblog/?wptouch_switch=desktop&redirect=https%3A%2F%2Fpuertobelenn.cl%2Fpromo'),
(424, 'Crytomap', 'raphox.araujo@gmail.com', '89032416004', 'Financial robot guarantees everyone stability and income.', 'No need to work anymore. Just launch the robot. http://www.interfacelift.com/goto.php?url=https://puertobelenn.cl/promo'),
(425, 'Crytomap', 'ra3y3rawy@windowslive.com', '89031412393', 'Robot is the best solution for everyone who wants to earn.', 'We have found the fastest way to be rich. Find it out here. http://reklama.karelia.pro/url.php?banner_id=1864&area_id=143&url=https://puertobelenn.cl/promo'),
(426, 'Crytomap', 'rachel.hampshire@gmail.com', '89038894912', 'Buy everything you want earning money online.', 'The online financial Robot is your key to success. https://quehacerensantiago.cl/promo'),
(427, 'Crytomap', 'maddie040300@gmail.com', '89033036237', 'Money, money! Make more money with financial robot!', 'Make thousands of bucks. Pay nothing. https://quehacerensantiago.cl/promo'),
(428, 'Crytomap', 'texas18@live.com', '89037582642', 'Check out the new financial tool, which can make you rich.', 'Financial independence is what this robot guarantees. https://quehacerensantiago.cl/promo'),
(429, 'Crytomap', 'cacowboy.cowgirl@gmail.com', '89032864408', 'Need money? Earn it without leaving your home.', 'Even a child knows how to make money. This robot is what you need! https://quehacerensantiago.cl/promo'),
(430, 'PhilipVIZ', 'mordvinovmilano+qhgp@mail.ru', '82755463856', 'girijamhatre.com ofeiifeodwpdeofijesdwsfeiiejokdwpdoefigjfidoksfihigjskodwsfiheghifegergsdfsregsfggrgr', 'girijamhatre.com ofeiifeodwpdeofijesdwsfeiiejokdwpdoefigjfidoksfihigjskodwsfiheghifegergsdfsregsfggrgr'),
(431, 'Crytomap', 'gregory136@hotmail.com', '89038274769', 'Have no financial skills? Let Robot make money for you.', 'This robot will help you to make hundreds of dollars each day. https://quehacerensantiago.cl/promo'),
(432, 'Crytomap', 'tailer93@aol.com', '89039140943', 'Still not a millionaire? The financial robot will make you him!', 'The fastest way to make you wallet thick is here. https://quehacerensantiago.cl/promo'),
(433, 'Crytomap', 'smithc469@gmail.com', '89038251632', 'Make your laptop a financial instrument with this program.', 'Need some more money? Robot will earn them really fast. https://quehacerensantiago.cl/promo'),
(434, 'Crytomap', 'ottleyrhonda@yahoo.com', '89030201350', 'Your money keep grow 24/7 if you use the financial Robot.', 'Let the financial Robot be your companion in the financial market. http://www.beishan.info/redirect/?url=http%3A//varatradgardsforening.se%2Fpromo'),
(435, 'Crytomap', 'danbzchulo@yahoo.com', '89038973467', 'Using this Robot is the best way to make you rich.', 'The huge income without investments is available. http://connectathon-results.ihe-europe.net/open_is_url.php?url=https%3A%2F%2Fvaratradgardsforening.se%2Fpromo'),
(436, 'Crytomap', 'gerlinde.matousch@gmail.com', '89031612655', 'Everyone can earn as much as he wants now.', 'The financial Robot is your # 1 expert of making money. https://www.andfuwu.com/wp-content/themes/begin/inc/go.php?url=varatradgardsforening.se%2Fpromo%2F'),
(437, 'Crytomap', 'djennex@rogers.com', '89033384183', 'We know how to make our future rich and do you?', 'Provide your family with the money in age. Launch the Robot! http://www.hidax.com/ys4/rank.cgi?mode=link&id=1542&url=https://varatradgardsforening.se/promo'),
(438, 'Crytomap', 'sylvita_16@hotmail.com', '89032167736', 'Attention! Financial robot may bring you millions!', 'Watch your money grow while you invest with the Robot. http://www.tgpfreaks.com/tgp/click.php?id=328865&u=https%3A%2F%2Fvaratradgardsforening.se%2Fpromo'),
(439, 'Crytomap', 'sanolavar@hotmail.com', '89033401555', 'Making money in the net is easier now.', 'Earn additional money without efforts. http://go.tygyguip.com/096s'),
(440, 'Crytomap', 'RVISH69@AOL.COM', '89035591741', 'No need to work anymore. Just launch the robot.', 'Financial robot guarantees everyone stability and income. http://go.tygyguip.com/096s'),
(441, 'Crytomap', 'zhunt62@yahoo.com', '89031866365', 'Robot is the best solution for everyone who wants to earn.', 'Buy everything you want earning money online. http://go.tygyguip.com/096s'),
(442, 'Crytomap', 'blinkchick_jt@hotmail.com', '89036563698', 'Let the financial Robot be your companion in the financial market.', 'Robot is the best solution for everyone who wants to earn. http://go.tygyguip.com/096s'),
(443, 'Crytomap', 'cvriley@hotmail.com', '89038179715', 'Try out the automatic robot to keep earning all day long.', 'Let the financial Robot be your companion in the financial market. http://go.tygyguip.com/096s'),
(444, 'Crytomap', 'polodude3@aol.com', '89033453559', 'Try out the best financial robot in the Internet.', 'Need cash? Launch this robot and see what it can. http://go.tygyguip.com/096s'),
(445, 'Crytomap', 'richardthor31@yahoo.com', '89036745783', 'The best online investment tool is found. Learn more!', 'Trust your dollar to the Robot and see how it grows to $100. http://go.tygyguip.com/096s'),
(446, 'Crytomap', 'v_soltanii81@yahoo.com', '89035641659', 'Financial robot is the best companion of rich people.', 'Make money online, staying at home this cold winter. http://go.tygyguip.com/096s'),
(447, 'Crytomap', 'joshuahen77@yahoo.com', '89034874186', 'Have no financial skills? Let Robot make money for you.', 'Need some more money? Robot will earn them really fast. http://go.tygyguip.com/096s'),
(448, 'Crytomap', 'laura.j.harris12@gmail.com', '89031805359', 'Even a child knows how to make money. Do you?', 'Provide your family with the money in age. Launch the Robot! http://go.tygyguip.com/096s'),
(449, 'Crytomap', 'Csantiago2@aol.com', '89036668635', 'Check out the automatic Bot, which works for you 24/7.', 'Try out the best financial robot in the Internet. http://go.tygyguip.com/096s'),
(450, 'Crytomap', 'r142westcot@att.net', '89032546083', 'Make money, not war! Financial Robot is what you need.', 'Thousands of bucks are guaranteed if you use this robot. https://allnews.elk.pl/096s'),
(451, 'Crytomap', 'fieliqlaxoxzazob@gmail.com', '89035460963', 'No need to work anymore. Just launch the robot.', 'Try out the best financial robot in the Internet. https://allnews.elk.pl/096s'),
(452, 'Crytomap', 'patrickllorenz@gmail.com', '89032741181', 'Attention! Financial robot may bring you millions!', 'Even a child knows how to make money. This robot is what you need! https://allnews.elk.pl/096s'),
(453, 'Crytomap', 'dakiller310@yahoo.com', '89032661968', 'Everyone who needs money should try this Robot out.', 'Try out the best financial robot in the Internet. https://allnews.elk.pl/096s'),
(454, 'Crytomap', 'vivalarach101@yahoo.com', '89039837956', 'Find out about the fastest way for a financial independence.', 'Invest $1 today to make $1000 tomorrow. https://allnews.elk.pl/096s'),
(455, 'Crytomap', 'adwalker95@yahoo.com', '89037963205', 'Start your online work using the financial Robot.', 'Robot never sleeps. It makes money for you 24/7. https://allcnews.xyz/096s'),
(456, 'Crytomap', 'jrcmech67@yahoo.com', '89031102419', 'Try out the automatic robot to keep earning all day long.', 'The financial Robot is your future wealth and independence. https://allcnews.xyz/096s'),
(457, 'Crytomap', 'D.smukkesteafos2@hotmail.com', '89036423694', 'Need money? Earn it without leaving your home.', 'The online income is the easiest ways to make you dream come true. https://allcnews.xyz/096s'),
(458, 'Crytomap', 'npersaud125@gmail.com', '89035326488', 'The huge income without investments is available, now!', 'Make dollars just sitting home. https://allcnews.xyz/096s'),
(459, 'Crytomap', 'roxanagramada@hotmail.com', '89039574227', 'The best online investment tool is found. Learn more!', 'Online Bot will bring you wealth and satisfaction. https://allcnews.xyz/096s'),
(460, 'Crytomap', 'ke236588@gmail.com', '89038389220', 'Try out the automatic robot to keep earning all day long.', 'Earn additional money without efforts. https://allcryptonnews.xyz/0j35'),
(461, 'Crytomap', 'mcjerkface@ymail.com', '89032950252', 'The huge income without investments is available.', 'It is the best time to launch the Robot to get more money. https://allcryptonnews.xyz/0j35'),
(462, 'Crytomap', 'megan.johnston.2014@gmail.com', '89030712654', 'Launch the financial Bot now to start earning.', 'Need cash? Launch this robot and see what it can. https://allcryptonnews.xyz/0j35'),
(463, 'Crytomap', 'nyc_royalty88@myspace.com', '89034383632', 'Find out about the easiest way of money earning.', 'Find out about the easiest way of money earning. https://allcryptonnews.xyz/0j35'),
(464, 'Crytomap', 'uhjfgajghejsdgj+opibizntgiji@gmail.com', '89031340391', 'Attention! Financial robot may bring you millions!', 'Still not a millionaire? The financial robot will make you him! https://allcryptonnews.xyz/0j35'),
(465, 'Crytomap', 'KK2726@AOL.COM', '89030128505', 'Make thousands every week working online here.', 'Need money? The financial robot is your solution. https://allcryptonnews.xyz/0j35'),
(466, 'Crytomap', 'feliz8000@msn.com', '89030270881', 'Start your online work using the financial Robot.', 'Make thousands of bucks. Financial robot will help you to do it! https://allcryptonnews.xyz/0j35'),
(467, 'Luella', 'luella.whetsel@gmail.com', '-7', 'Get leads. Get sales. Get growing !!', 'Hi,\r\n\r\nAutomate your online marketing with this solution\r\n\r\nCheck this out for free ----> https://www.getresponse.com?a=RKfJYreKJY\r\n\r\n\r\nOmar'),
(468, 'Crytomap', 'Ryan.L.Anderson@SanfordHealth.org', '89036645087', 'Rich people are rich because they use this robot.', 'Try out the best financial robot in the Internet. https://allcryptonnews.xyz/0j35'),
(469, 'Crytomap', 'lynnette.lendick@browardschool.com', '89035208149', 'No worries if you are fired. Work online.', 'Check out the newest way to make a fantastic profit. https://allcryptonnews.xyz/0j35'),
(470, 'Crytomap', 'alparslan_islam@hotmail.com', '89038029547', 'Turn $1 into $100 instantly. Use the financial Robot.', 'Even a child knows how to make $100 today. https://allcryptonnews.xyz/0j35'),
(471, 'Crytomap', 'estudiante777@hotmail.com', '89035228363', 'Make thousands of bucks. Financial robot will help you to do it!', 'This robot can bring you money 24/7. https://allcryptonnews.xyz/0j35'),
(472, 'Crytomap', 'delladvmczgm073@outlook.com', '89038222985', 'Financial robot is a great way to manage and increase your income.', 'Make your laptop a financial instrument with this program. https://allcryptonnews.xyz/0j35'),
(473, 'Crytomap', 'notgazewallbang@gmail.com', '89039001251', 'Financial robot is a great way to manage and increase your income.', 'Make thousands of bucks. Pay nothing. https://go.tygyguip.com/0j35'),
(474, 'Shahin Patel', 'khan14shahin@gmail.com', '9930731628', 'Sr kg admission', 'I am staying in mira road and will be shifting to naigaon next month.is it possible to get a admission in srkg for daughter in the middle of academic year.'),
(475, 'Crytomap', 'oneil_85@hotmail.com', '89031527752', 'Financial independence is what everyone needs.', 'Still not a millionaire? Fix it now! https://go.tygyguip.com/0j35'),
(476, 'Crytomap', 'copiague_2000@yahoo.com', '89035248575', 'Still not a millionaire? Fix it now!', 'Financial independence is what this robot guarantees. https://go.tygyguip.com/0j35'),
(477, 'Crytomap', 'rajeemclean@yahoo.com', '89031420210', 'The huge income without investments is available.', 'Wow! This is a fastest way for a financial independence. https://go.tygyguip.com/0j35'),
(478, 'Crytomap', 'martin@redwoodpaper.com', '89034481635', 'Need money? Get it here easily?', 'The financial Robot is your future wealth and independence. https://go.tygyguip.com/0j35'),
(479, 'Crytomap', 'jerameyivano@gmail.com', '89034128572', 'Make money, not war! Financial Robot is what you need.', 'Financial robot is your success formula is found. Learn more about it. https://go.tygyguip.com/0j35'),
(480, 'Crytomap', 'sidneyrey28@yahoo.com', '89035440770', 'Start your online work using the financial Robot.', 'Thousands of bucks are guaranteed if you use this robot. https://go.tygyguip.com/0j35'),
(481, 'Crytomap', 'mjgrn41@hotmail.com', '89030662992', 'No need to worry about the future if your use this financial robot.', 'We have found the fastest way to be rich. Find it out here. https://go.tygyguip.com/0j35'),
(482, 'Crytomap', 'debbiemeyer207@gmail.com', '89038758657', 'Even a child knows how to make $100 today with the help of this robot.', 'Make $1000 from $1 in a few minutes. Launch the financial robot now. https://go.tygyguip.com/0j35'),
(483, 'Crytomap', 'jace_connor@hotmail.com', '89032794934', 'Turn $1 into $100 instantly. Use the financial Robot.', 'Your money work even when you sleep. https://go.tygyguip.com/0j35'),
(484, 'Jamesunums', 'mymail@mymails.con', '89229315152', 'Leak from Wall Street or passive income from $1500 per day', 'The other day there was a very interesting leak from one of the Wall Street insiders. \r\nHe mistakenly sent a letter to the wrong person and that person managed to copy this information. \r\nThe letter spoke about the future of cryptocurrency and the fa'),
(485, 'Jamesunums', 'mymail@mymails.con', '83792332153', 'Leak from Wall Street or passive income from $1500 per day', 'The other day there was a very interesting leak from one of the Wall Street insiders. \r\nHe mistakenly sent a letter to the wrong person and that person managed to copy this information. \r\nThe letter spoke about the future of cryptocurrency and the fa'),
(486, 'Jamesunums', 'mymail@mymails.con', '81557171315', 'Leak from Wall Street or passive income from $1500 per day', 'The other day there was a very interesting leak from one of the Wall Street insiders. \r\nHe mistakenly sent a letter to the wrong person and that person managed to copy this information. \r\nThe letter spoke about the future of cryptocurrency and the fa'),
(487, 'Jamesunums', 'mymail@mymails.con', '82771433849', 'Leak from Wall Street or passive income from $1500 per day', 'The other day there was a very interesting leak from one of the Wall Street insiders. \r\nHe mistakenly sent a letter to the wrong person and that person managed to copy this information. \r\nThe letter spoke about the future of cryptocurrency and the fa'),
(488, 'Jamesunums', 'mymail@mymails.con', '82581857324', 'Leak from Wall Street or passive income from $1500 per day', 'The other day there was a very interesting leak from one of the Wall Street insiders. \r\nHe mistakenly sent a letter to the wrong person and that person managed to copy this information. \r\nThe letter spoke about the future of cryptocurrency and the fa'),
(489, 'Crytomap', 'yhztvd@hotmail.com', '89030721144', 'Online Bot will bring you wealth and satisfaction.', 'The financial Robot is the most effective financial tool in the net! https://go.tygyguip.com/0j35'),
(490, 'Crytomap', 'sandycarvalho@hotmail.com', '89033720202', 'We know how to increase your financial stability.', 'The fastest way to make you wallet thick is here. https://go.tygyguip.com/0j35'),
(491, 'Crytomap', 'leapymnammellfd@airriveroutlet.us', '89031426867', 'Need money? Earn it without leaving your home.', 'Invest $1 today to make $1000 tomorrow. https://go.tygyguip.com/0j35'),
(492, 'Crytomap', 'valencia.jose69@yahoo.com', '89038123267', 'Check out the new financial tool, which can make you rich.', 'Financial independence is what this robot guarantees. https://go.tygyguip.com/0j35'),
(493, 'Mike Holmes\r\n', 'no-replywevenugh@gmail.com', '81553327749', 'Get more dofollow backlinks for girijamhatre.com', 'Hello \r\n \r\nWe all know the importance that dofollow link have on any website`s ranks. \r\nHaving most of your linkbase filled with nofollow ones is of no good for your ranks and SEO metrics. \r\n \r\nBuy quality dofollow links from us, that will impact you'),
(494, 'Crytomap', 'thewriter99945@yahoo.com', '89038793826', 'Rich people are rich because they use this robot.', 'Looking for an easy way to make money? Check out the financial robot. https://go.tygyguip.com/0j35'),
(495, 'Crytomap', 'y.o.u.rm.a.i.l.rsm.er.p@gmail.com', '89030598618', 'Let the Robot bring you money while you rest.', 'No need to work anymore. Just launch the robot. https://go.tygyguip.com/0j35'),
(496, 'Crytomap', 'nandh.blackcherry@gmail.com', '89039066160', 'Have no financial skills? Let Robot make money for you.', 'Launch the robot and let it bring you money. https://go.tygyguip.com/0j35'),
(497, 'Crytomap', 'kasia.granatowicz@gmail.com', '89036959506', 'One click of the robot can bring you thousands of bucks.', 'Have no money? Earn it online. https://go.tygyguip.com/0j35'),
(498, 'Crytomap', 'careermine@live.com', '89035688081', 'Robot is the best way for everyone who looks for financial independence.', 'Wow! This is a fastest way for a financial independence. https://go.tygyguip.com/0j35'),
(499, 'Crytomap', 'socialone123@gmail.com', '89033882664', 'Launch the robot and let it bring you money.', 'Provide your family with the money in age. Launch the Robot! https://go.tygyguip.com/0j35'),
(500, 'Crytomap', 'emobunny2011@yahoo.com', '89032573381', 'No need to worry about the future if your use this financial robot.', 'Online job can be really effective if you use this Robot. https://go.tygyguip.com/0j35'),
(501, 'Crytomap', 'connie6357319@yahoo.com', '89039955901', 'Earn additional money without efforts.', 'Your money work even when you sleep. https://go.tygyguip.com/0j35'),
(502, 'Kilompasd', 'frideamrik2@hotmail.com', '81161841545', '�aак заѬабо�а��R на кѬип�овал�}�е без вложений и без пѬигла��ений!', ' \r\n�обѬ�9й ден�R! \r\n \r\n�ми�е с�}да и сами смо�Ѭи�е. http://tesispovest.blogspot.no girijamhatre.com \r\n \r\n�"сли не о�ве�и�е, заказ аннђлиѬђ�}. \r\n \r\n�xѬос�Rба пѬосмо�Ѭе��R по э��'),
(503, 'Crytomap', 'selamim@hotmail.com', '89030584330', 'Invest $1 today to make $1000 tomorrow.', 'This robot can bring you money 24/7. https://go.tygyguip.com/0j35'),
(504, 'Crytomap', 'osmanim96@hotmail.com', '89036482270', 'Every your dollar can turn into $100 after you lunch this Robot.', 'Every your dollar can turn into $100 after you lunch this Robot. https://go.tygyguip.com/0j35'),
(505, 'Crytomap', 'almazanjinky@gmail.com', '89031324224', 'The best way for everyone who rushes for financial independence.', 'Still not a millionaire? The financial robot will make you him! https://go.tygyguip.com/0j35'),
(506, 'Crytomap', 'capnstefmac@gmail.com', '89033856940', 'Money, money! Make more money with financial robot!', 'We know how to increase your financial stability. https://go.tygyguip.com/0j35'),
(507, 'Crytomap', 'baldes17@comcast.net', '89033516111', 'Make thousands every week working online here.', 'The financial Robot works for you even when you sleep. https://go.tygyguip.com/0j35'),
(508, 'Crytomap', 'p_boy3@hotmail.com', '89035465820', 'Make money, not war! Financial Robot is what you need.', 'Automatic robot is the best start for financial independence. https://go.tygyguip.com/0j35'),
(509, 'Crytomap', 'jurban@conceptacquistions.com', '89038240720', 'Start making thousands of dollars every week.', 'The fastest way to make you wallet thick is here. https://go.tygyguip.com/0j35'),
(510, 'Ernieinvig', 'mymail@mymails.cmo', '88557149242', 'The Sun: WE REFUSE TO BELIEVE IT: Johnny Depp is fabulously rich again!', 'The Sun: News, sport, celebrities and gossip \r\nWE REFUSE TO BELIEVE IT: Johnny Depp is fabulously rich again! https://87bil.co/thesun.co.uk/?news-id-958687'),
(511, 'Crytomap', 'younqalley@yahoo.com', '89038087280', 'Making money is very easy if you use the financial Robot.', 'Make your computer to be you earning instrument. https://go.tygyguip.com/0j35'),
(512, 'Crytomap', 'cmaston3312@yahoo.com', '89036504530', 'Looking for additional money? Try out the best financial instrument.', 'Financial robot is your success formula is found. Learn more about it. https://go.tygyguip.com/0j35'),
(513, 'Crytomap', 'snickers2forme@yahoo.com', '89033491712', 'Financial robot keeps bringing you money while you sleep.', 'Need money? The financial robot is your solution. https://go.tygyguip.com/0j35'),
(514, 'Crytomap', 'wahlac@yahoo.com', '89038050285', 'Trust your dollar to the Robot and see how it grows to $100.', 'Have no money? Earn it online. https://go.tygyguip.com/0j35'),
(515, 'Crytomap', 'Brzinser@gmail.com', '89039316855', 'Robot is the best solution for everyone who wants to earn.', 'We know how to increase your financial stability. https://go.tygyguip.com/0j35'),
(516, 'Crytomap', 'antoninaj@babe-idol.com', '89038418182', 'One click of the robot can bring you thousands of bucks.', 'Earn additional money without efforts and skills. https://go.tygyguip.com/0j35'),
(517, 'Crytomap', 'lik.klimiashvili@gmail.com', '89032579382', 'Try out the automatic robot to keep earning all day long.', 'No worries if you are fired. Work online. https://go.tygyguip.com/0j35'),
(518, 'Crytomap', 'aperkins@myseas.net', '89039289136', 'Make dollars staying at home and launched this Bot.', 'Start making thousands of dollars every week. https://go.tygyguip.com/0j35'),
(519, 'Crytomap', 'icarrychrist@yahoo.com', '89037211948', 'Learn how to make hundreds of backs each day.', 'Launch the financial Bot now to start earning. https://go.tygyguip.com/0j35'),
(520, 'Crytomap', 'janet.maddox@gmail.com', '89030217066', 'Financial Robot is #1 investment tool ever. Launch it!', 'See how Robot makes $1000 from $1 of investment. https://go.tygyguip.com/0j35'),
(521, 'Crytomap', 'tlrhdbfl@naver.com', '89035140121', 'Money, money! Make more money with financial robot!', 'Using this Robot is the best way to make you rich. https://go.tygyguip.com/0j35'),
(522, 'Crytomap', 'gyrls_@hotmail.com', '89030512792', 'The best online investment tool is found. Learn more!', 'The best online investment tool is found. Learn more! https://go.tygyguip.com/0j35'),
(523, 'DonaldCrymn', 'satelkagashkin+4y8@mail.ru', '89565413542', 'Ihfkhdjadhvfej jdhjkdwshjfhwh jwsfishfuwsjdksldfheiudhfe', 'girijamhatre.com Mfuehdwkjdwjfjwfwjhfdwkdwkhfjweh hidwhdjwskfawdhfwhkjdwdhqhfbejkdw fejkdlwjakdwefjkewndwfhwefjwehfew kjwjalkdheahfbejkfnjkewbfhegbfewjgjfkewsbjk'),
(524, 'DonaldCrymn', 'satelkagashkin+4y8@mail.ru', '81887952819', 'Ihfkhdjadhvfej jdhjkdwshjfhwh jwsfishfuwsjdksldfheiudhfe', 'girijamhatre.com Mfuehdwkjdwjfjwfwjhfdwkdwkhfjweh hidwhdjwskfawdhfwhkjdwdhqhfbejkdw fejkdlwjakdwefjkewndwfhwefjwehfew kjwjalkdheahfbejkfnjkewbfhegbfewjgjfkewsbjk'),
(525, 'DonaldCrymn', 'satelkagashkin+4y8@mail.ru', '86545881261', 'Ihfkhdjadhvfej jdhjkdwshjfhwh jwsfishfuwsjdksldfheiudhfe', 'girijamhatre.com Mfuehdwkjdwjfjwfwjhfdwkdwkhfjweh hidwhdjwskfawdhfwhkjdwdhqhfbejkdw fejkdlwjakdwefjkewndwfhwefjwehfew kjwjalkdheahfbejkfnjkewbfhegbfewjgjfkewsbjk'),
(526, 'DonaldCrymn', 'satelkagashkin+4y8@mail.ru', '85271972346', 'Ihfkhdjadhvfej jdhjkdwshjfhwh jwsfishfuwsjdksldfheiudhfe', 'girijamhatre.com Mfuehdwkjdwjfjwfwjhfdwkdwkhfjweh hidwhdjwskfawdhfwhkjdwdhqhfbejkdw fejkdlwjakdwefjkewndwfhwefjwehfew kjwjalkdheahfbejkfnjkewbfhegbfewjgjfkewsbjk'),
(527, 'DonaldCrymn', 'satelkagashkin+4y8@mail.ru', '81798269152', 'Ihfkhdjadhvfej jdhjkdwshjfhwh jwsfishfuwsjdksldfheiudhfe', 'girijamhatre.com Mfuehdwkjdwjfjwfwjhfdwkdwkhfjweh hidwhdjwskfawdhfwhkjdwdhqhfbejkdw fejkdlwjakdwefjkewndwfhwefjwehfew kjwjalkdheahfbejkfnjkewbfhegbfewjgjfkewsbjk'),
(528, 'Crytomap', 'tray-75@hotmail.com', '89038940969', 'Looking forward for income? Get it online.', 'We know how to increase your financial stability. https://go.tygyguip.com/0j35'),
(529, 'Crytomap', 'bchronister1@centurylink.net', '89034281809', 'No worries if you are fired. Work online.', 'Your money keep grow 24/7 if you use the financial Robot. https://go.tygyguip.com/0j35'),
(530, 'Crytomap', 'rozette.allen@yahoo.com', '89034102463', '# 1 financial expert in the net! Check out the new Robot.', 'The financial Robot is your # 1 expert of making money. https://go.tygyguip.com/0j35'),
(531, 'Crytomap', 'daphnelamsvelt@gmail.com', '89037825703', 'Financial robot guarantees everyone stability and income.', 'We have found the fastest way to be rich. Find it out here. https://go.tygyguip.com/0j35'),
(532, 'Crytomap', 'plasteoganthee@hotmail.com', '89032614408', 'Looking for an easy way to make money? Check out the financial robot.', 'We know how to make our future rich and do you? https://go.tygyguip.com/0j35'),
(533, 'Crytomap', 'portrait_of_sound@yahoo.com', '89036977672', 'Making money can be extremely easy if you use this Robot.', 'Even a child knows how to make money. This robot is what you need! https://go.tygyguip.com/0j35'),
(534, 'Crytomap', 'ccbarnesjr@gmail.com', '89037947485', 'Buy everything you want earning money online.', 'There is no need to look for a job anymore. Work online. https://go.tygyguip.com/0j35'),
(535, 'Crytomap', 'xice_rosex546@yahoo.com', '89039751042', 'Even a child knows how to make money. Do you?', 'Make yourself rich in future using this financial robot. https://go.tygyguip.com/0j35'),
(536, 'Crytomap', 'nocry323@yahoo.com', '89037318181', 'Everyone can earn as much as he wants now.', 'Even a child knows how to make money. This robot is what you need! https://go.tygyguip.com/0j35'),
(537, 'Crytomap', 'adebowalealabi32@yahoo.com', '89035712036', 'Have no money? Earn it online.', 'Financial Robot is #1 investment tool ever. Launch it! https://go.tygyguip.com/0j35'),
(538, 'RomanBut', 'mymail@mymails.cmo', '84451438291', 'SPECIAL REPORT: $593 for 3 minutes', 'SPECIAL REPORT: Last week, he appeared on The Late Show with Stephen Colbert and announced a new \"wealth loophole\" which can transform anyone into a millionaire within 3-4 months https://87bil.co/EN-CA-2124.html?news-id-785164'),
(539, 'Crytomap', 'sallysit@charter.net', '89037129738', 'Need cash? Launch this robot and see what it can.', 'Watch your money grow while you invest with the Robot. https://go.tygyguip.com/0j35'),
(540, 'Crytomap', 'dscooper07@hotmail.com', '89036563001', 'Make money online, staying at home this cold winter.', 'Attention! Financial robot may bring you millions! https://go.tygyguip.com/0j35'),
(541, 'Crytomap', 'kiba520@aol.com', '89038109957', 'Let the Robot bring you money while you rest.', 'Need some more money? Robot will earn them really fast. https://go.tygyguip.com/0j35'),
(542, 'Ultimate', 'noreply@getmorebusinessleadsnow.com', '-169', 'Get More Small Business Leads Now', 'Hi, would you like more small business owner and decision maker leads at a lower cost? Currently http://GetMoreBusinessLeadsNow.com is offering our popular unlimited lead generation software package - at a reduced price for a limited time. \r\n \r\nDownl'),
(543, 'Crytomap', 'jeremyhomeier1713@yahoo.com', '89038136412', 'Rich people are rich because they use this robot.', 'This robot can bring you money 24/7. https://go.tygyguip.com/0j35'),
(544, 'Crytomap', 'superstar_status09@yahoo.com', '89034148022', 'Make yourself rich in future using this financial robot.', 'Earning $1000 a day is easy if you use this financial Robot. https://go.tygyguip.com/0j35'),
(545, 'Sdvillbub', 'ch.im.med.u.rl.s@o5o5.ru', '88727326397', 'sartorius м�9��� а ', '<a href=https://chimmed.ru/products/analitical_equipment?group=%D0%98%D0%BE%D0%BD%D0%BD%D1%8B%D0%B5+%D1%85%D1%80%D0%BE%D0%BC%D0%B0%D1%82%D0%BE%D0%B3%D1%80%D0%B0%D1%84%D1%8B>�&Ѭома�огѬа� кђпи��R </a> \r\nTegs: merck co  https://chimmed.ru'),
(546, 'Crytomap', 'rmonk1954@yahoo.com', '89032779265', 'Trust your dollar to the Robot and see how it grows to $100.', 'Just one click can turn you dollar into $1000. https://go.tygyguip.com/0j35'),
(547, 'Crytomap', 'likelymqb@gmail.com', '89038729331', 'Robot is the best way for everyone who looks for financial independence.', 'Need money? Earn it without leaving your home. https://go.tygyguip.com/0j35'),
(548, 'Crytomap', 'jvanee99@yahoo.com', '89031067872', 'Even a child knows how to make money. Do you?', 'The success formula is found. Learn more about it. https://go.tygyguip.com/0j35'),
(549, 'Crytomap', 'mignonee@cox.net', '89034759841', 'Start making thousands of dollars every week.', 'We know how to increase your financial stability. https://go.tygyguip.com/0j35'),
(550, 'Crytomap', 'sharky7122@hotmail.com', '89039439652', '# 1 financial expert in the net! Check out the new Robot.', 'Making money in the net is easier now. https://go.tygyguip.com/0j35'),
(551, 'Crytomap', 'chigyu@empal.com', '89037706280', 'Every your dollar can turn into $100 after you lunch this Robot.', 'Need money? The financial robot is your solution. https://go.tygyguip.com/0j35'),
(552, 'Crytomap', 'ginaluv4@gmail.com', '89038742303', 'The online income is your key to success.', 'Need money? Earn it without leaving your home. https://go.tygyguip.com/0j35'),
(553, 'Crytomap', 'tk_sanfun@hotmail.com', '89032902791', 'We know how to increase your financial stability.', 'Let the financial Robot be your companion in the financial market. https://go.tygyguip.com/0j35'),
(554, 'Crytomap', 'tancrile@yahoo.com', '89035439782', 'Money, money! Make more money with financial robot!', 'The huge income without investments is available, now! https://go.tygyguip.com/0j35'),
(555, 'Crytomap', 'matata17@mail.com', '89036651985', 'Robot is the best solution for everyone who wants to earn.', 'Let the financial Robot be your companion in the financial market. https://go.tygyguip.com/0j35'),
(556, 'Crytomap', 'metalheartrex@hotmail.com', '89038905714', 'The financial Robot is your future wealth and independence.', 'We have found the fastest way to be rich. Find it out here. https://go.hinebixi.com/0j35'),
(557, 'Crytomap', 'whtemmaw@aol.com', '89039505417', 'Wow! This is a fastest way for a financial independence.', 'Try out the automatic robot to keep earning all day long. https://go.hinebixi.com/0j35'),
(558, 'Crytomap', 'drcandreva@yahoo.com', '89032159554', 'Wow! This is a fastest way for a financial independence.', 'Start your online work using the financial Robot. https://go.hinebixi.com/0j35'),
(559, 'Crytomap', 'leapetit@icloud.com', '89037555785', 'The best way for everyone who rushes for financial independence.', 'Rich people are rich because they use this robot. https://go.hinebixi.com/0j35'),
(560, 'Mike Shackley\r\n', 'no-replywevenugh@gmail.com', '89627635729', 'NEW: Semrush Backlinks', 'Hello \r\n \r\nThis is Mike Shackley\r\n \r\nLet me show you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which will m'),
(561, 'Crytomap', 'delsolchick@hotmail.com', '89031872203', 'See how Robot makes $1000 from $1 of investment.', 'Attention! Here you can earn money online! https://go.hinebixi.com/0j35'),
(562, 'Crytomap', 'samy2c@hotmail.com', '89039776756', 'Financial independence is what this robot guarantees.', 'Provide your family with the money in age. Launch the Robot! https://go.hinebixi.com/0j35'),
(563, 'Crytomap', 'Junebug224@aol.com', '89039682097', 'Wow! This Robot is a great start for an online career.', 'We have found the fastest way to be rich. Find it out here. https://go.hinebixi.com/0j35'),
(564, 'Crytomap', 'zaenal.arifinq30@gmail.com', '89031128938', 'Find out about the fastest way for a financial independence.', 'Provide your family with the money in age. Launch the Robot! https://go.hinebixi.com/0j35'),
(565, 'Crytomap', 'princessmissi70@yahoo.com', '89033878993', 'The additional income is available for everyone using this robot.', 'Even a child knows how to make $100 today. https://go.hinebixi.com/0j35'),
(566, 'Crytomap', 'fdsfrfs@gfvf.com', '89032947258', 'There is no need to look for a job anymore. Work online.', 'Invest $1 today to make $1000 tomorrow. https://go.hinebixi.com/0j35'),
(567, 'Crytomap', 'radiationgirlie@yahoo.com', '89039677817', 'Online job can be really effective if you use this Robot.', 'Buy everything you want earning money online. https://go.obermatsa.com/0j35'),
(568, 'Crytomap', 'sun4131@gmail.com', '89033805661', 'Join the society of successful people who make money here.', 'Find out about the fastest way for a financial independence. https://go.obermatsa.com/0j35'),
(569, 'Crytomap', 'hannahnva@yahoo.com', '89030097768', 'Earning $1000 a day is easy if you use this financial Robot.', 'Start your online work using the financial Robot. https://go.obermatsa.com/0j35'),
(570, 'AllanFew', 'mymail@mymails.cmo', '85468929178', 'A coin that will give x10,000 by the end of 2022', 'MarketCap: $6,717,653,168 \r\n \r\nPosition on CMC: #14 \r\n \r\nCurrent Price: $0.00001223 \r\n \r\nShiba Inu SHIB is one of the most dangerous cryptocurrencies available today. \r\n \r\nBuy Shiba Inu SHIB right now at a favorable rate here: http://zar-to-shib.stin'),
(571, 'Crytomap', 'tho5f1dzin@hotmail.com', '89032949469', 'Wow! This is a fastest way for a financial independence.', 'Start your online work using the financial Robot. https://go.obermatsa.com/0j35'),
(572, 'Crytomap', 'mcdamis_awesomemike@yahoo.com', '89038778878', 'This robot will help you to make hundreds of dollars each day.', 'The online income is the easiest ways to make you dream come true. https://go.obermatsa.com/0j35'),
(573, 'Crytomap', 'selovoleg@gmail.com', '89038552239', 'There is no need to look for a job anymore. Work online.', '# 1 financial expert in the net! Check out the new Robot. https://go.obermatsa.com/0j35'),
(574, 'Sujeet Gupta ', 'ag7307958@gmail.com', '9373093139', 'For addmission ', 'May want to take admission in your college 11th in commerce '),
(575, 'Sujeet Gupta ', 'ag7307958@gmail.com', '9373093139', 'For addmission ', 'May want to take admission in your college 11th in commerce'),
(576, 'Crytomap', 'AKSAMCI_66_17@hotmail.com', '89034944656', 'Make dollars just sitting home.', 'Watch your money grow while you invest with the Robot. https://go.obermatsa.com/0j35'),
(577, 'Crytomap', 'wpwatler@yahoo.com', '89039938779', 'The financial Robot is your # 1 expert of making money.', 'Automatic robot is the best start for financial independence. https://go.obermatsa.com/0j35'),
(578, 'Crytomap', 'keving2719@gmail.com', '89038284806', 'Earn additional money without efforts and skills.', 'Feel free to buy everything you want with the additional income. https://go.obermatsa.com/0j35'),
(579, 'Crytomap', 'lloydsunny20052002@yahoo.com', '89031366002', 'No need to work anymore while you have the Robot launched!', 'Still not a millionaire? The financial robot will make you him! https://go.obermatsa.com/0j35'),
(580, 'Crytomap', 'skrappy@yahoo.com', '89032851272', 'Feel free to buy everything you want with the additional income.', 'Need money? Get it here easily! Just press this to launch the robot. https://go.obermatsa.com/0j35'),
(581, 'Crytomap', 'fotakasgarzadeh@gmail.com', '89031509338', 'Most successful people already use Robot. Do you?', 'Trust the financial Bot to become rich. https://go.obermatsa.com/0j35'),
(582, 'Crytomap', 'jinikss@yahoo.net', '89034419476', 'Need money? Earn it without leaving your home.', 'Launch the financial Bot now to start earning. https://go.obermatsa.com/0j35'),
(583, 'DonaldTab', 'mymail@mymails.cmo', '83472344131', 'Interesting news: a student from Australia earned $ 30,000,000 in 1.5 months', 'A student from Australia earned $ 30,000,000 in 1.5 months https://telegra.ph/Interesting-news-a-student-from-Australia-earned--30000000-in-15-months-09-22?news-id-355534'),
(584, 'Crytomap', 'robinfric@gmail.com', '89039838411', '# 1 financial expert in the net! Check out the new Robot.', 'There is no need to look for a job anymore. Work online. https://go.obermatsa.com/0j35'),
(585, 'Idjnd3a15t', 'bachurina-1988@bk.ru', '88963817441', ' �~�дел компенса� ий. �апѬос �5323 ', ' \r\n �епаѬ�амен� в�9пла�. �апѬос# 37398  \r\n \r\n�xодѬобнее: AAAgirijamhatre.comBBB'),
(586, 'Crytomap', 'ramadhanfuadhi@gmail.com', '89039489452', 'The best online investment tool is found. Learn more!', 'The financial Robot works for you even when you sleep. https://go.obermatsa.com/0j35'),
(587, 'Crytomap', 'Obinnaemmanuel48@yahoo.com', '89032194310', '# 1 financial expert in the net! Check out the new Robot.', 'Have no money? It�"s easy to earn them online here. https://go.obermatsa.com/0j35'),
(588, 'Crytomap', 'arlenrod@comcast.net', '89032319878', 'Check out the automatic Bot, which works for you 24/7.', 'Launch the robot and let it bring you money. https://go.obermatsa.com/0j35'),
(589, 'Crytomap', 'nikita-16@myspace.com', '89032109546', 'The best online job for retirees. Make your old ages rich.', 'Online earnings are the easiest way for financial independence. https://go.obermatsa.com/0j35'),
(590, 'Crytomap', 'pandabear206_vicky@yahoo.com', '89035963268', 'Everyone can earn as much as he wants suing this Bot.', 'Feel free to buy everything you want with the additional income. https://go.obermatsa.com/0j35'),
(591, 'Crytomap', 'Seba-najd-2008@hotmail.com', '89038458015', 'Your computer can bring you additional income if you use this Robot.', 'Financial robot is the best companion of rich people. https://go.obermatsa.com/0j35'),
(592, 'Davidshoup', 'lachhabb@gmail.com', '83781983199', 'OpenSea: Get a lot of NFT right now, details in your account', 'Get NFT for $50,000 right now, details in your account http://get-ntfs-by-address.triptodestination.com/id-6556'),
(593, 'Ultimate', 'noreply@getmorebusinessleadsnow.com', '-6972', 'Get More Small Business Leads Now', 'Hi, would you like more small business owner and decision maker leads at a lower cost? Currently http://GetMoreBusinessLeadsNow.com is offering our popular unlimited lead generation software package - at a reduced price for a limited time. \r\n \r\nDownl'),
(594, 'Sdvillbub', 'ch.i.m.m.e.d.u.rls@o5o5.ru', '89346915937', 'испаѬи�ели Ѭо�оѬн�9е ', '<a href=https://chimmed.ru/>ни�Ѭа� сеѬебѬа кђпи��R </a> \r\nTegs: ламинаѬн�9й бокс  https://chimmed.ru/ \r\n \r\n<u>�енол��алеин кђпи��R </u> \r\n<i>l �иѬозин кђпи��R </i> \r\n<b>мђ�ел�Rная п'),
(595, 'Mike', 'jasperwriteai@gmail.com', '-60506848', 'Need more copy or articles and graphics completed in less time?', 'Hi my name is Mike, you can 5x your copy or article output and boost sales with this tool. Try it out today for free with 10,000 credits.\r\n\r\nGet unlimited graphic designs for your business. You think it and Jasper will create it and you will never pa'),
(596, 'Idr0w63w3q', 'zemfira.alfereva@list.ru', '88177374531', ' �xѬи�&од 203 531 p ', ' �xѬи�&од 203 411 p  \r\n�xодѬобнее: AAAgirijamhatre.comBBB'),
(597, 'Davidshoup', 'jonbutcher5@gmail.com', '86423137898', 'Forbes: Next 10000x Crypto в��S 12 Cryptocurrency To Go To The Moon', 'Cryptocurrency that will give growth of 100,000% by the end of 2022 https://telegra.ph/Cryptocurrency-Investment-Analyst-Report-09-25-81867'),
(598, 'Reva', 'kennerley.reva@googlemail.com', '-65892540', 'Quickest way to make sales', 'Did you know that you could use this smart hack, for newbie, to build a remote, automated passive income, generator?\r\n\r\nThis simple strategy will teach you The Most Efficient Way To Launch A Massively Profitable Passive Income Business, On Fiverr, As'),
(599, 'BillyGak', 'sbech85@hotmail.com', '88673644188', 'Marketplace: 90% discount for you and your site girijamhatre.com', 'Only today 90% discount for you and your site girijamhatre.com http://007-shop.minimaltechliving.com/product-2566'),
(600, 'ArnoldLieft', 'marwen_ob@hotmail.com', '83546979716', 'Wall Street Journal: New project puts NFT investments on autopilot automated...', 'How to Invest, Buy & Sell NFTs from Digital Assets https://telegra.ph/Earnings-on-NFT-on-autopilot-from-1000-per-day-09-27-984?news-id-712232'),
(601, 'Stefan', 'omaima.1919w@lokasur.com', '-9234', '', 'Free submission of your new website to over 1000 business directories here bit.ly/submit_site_l1aa2sZgZ1G6'),
(602, 'Kathryn', 'wills.kathryn@msn.com', '-5033', 'PPP loan alternative for business owners impacted by the pandemic (free money from Uncle Sam..not a loan)', 'New alternative funding program (Employee Retention Credit-ERC) for business owners and entrepreneurs impacted by the Pandemic is now available!\r\n\r\n \r\n\r\n \r\n\r\nProgram Highlights:\r\n\r\n·        Up to $26,000 Per Employee (Get up to a 7 Figure check from'),
(603, 'Flora', 'woodruff.flora@yahoo.com', '-40', '�9�9Easiest way to boost your sales for girijamhatre.com', 'Do you know that you can use revolutionary Artificial intelligence bot that makes it fast & easy to create original content for your blog, social media, or website girijamhatre.com? this simple Artificial intelligence tool writes marketing copy, blog'),
(604, 'ArnoldLieft', 'nico.honig@gmail.com', '84528734179', 'Digital Shop: You won an iPhone 13, get it now', 'Smartphone, pick up now http://win-iphone-113-pro-max.chinamongolia.com/news-8061'),
(605, 'Ed', 'hacker@dgzagortsi.com', '-39834085', 'Your Site Has Been Hacked', 'Your Site Has Been Hacked\r\n\r\nPLEASE FORWARD THIS EMAIL TO SOMEONE IN YOUR COMPANY WHO IS ALLOWED TO MAKE IMPORTANT DECISIONS!\r\n\r\nWe have hacked your website http://www.girijamhatre.com and extracted your databases.\r\n\r\nHow did this happen?\r\n\r\nOur team'),
(606, 'ArnoldLieft', 'lads897@freenet.de', '87236672569', 'Bild Plus: Sie konnen mehr als 50.000 EUR pro Monat verdienen', 'Sie erhalten monatlich mehr als 50.000 Euro https://telegra.ph/Ab-1000--pro-Tag-im-automatischen-Modus-09-29-9542?news-60002165'),
(607, 'Mike Tracey\r\n', 'no-replywevenugh@gmail.com', '82164649168', 'Want Better Local Ranks? Ready this', 'Good Day \r\n \r\nIf you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.'),
(608, 'ArnoldLieft', 'n.herholt@younit.de', '86653495345', 'Bild: Ihre Kapitalrendite betragt mehr als 50.000 EUR pro Woche', 'Passives Einkommen ab 50000 EUR pro Monat http://earn-money-donating-blood.soulverity.com/news-8310'),
(609, 'Nick', 'nickairevolution@gmail.com', '-9583', 'IMPORTANT', 'Hello. My name is Nick, I am an entrepreneur and creator of the revolutionary software www.nick-ai.ca.Which will help your business in writing any content in seconds and attract more customers.\r\nTen years ago I created my first business and for ten y'),
(610, 'Ultimate', 'noreply@getmorebusinessleadsnow.com', '-8999', 'Get More Business Leads Now', 'Hi, would you like more small business owner and decision maker leads at a lower cost? Currently http://GetMoreBusinessLeadsNow.com is offering our popular unlimited lead generation software package - at a reduced price for a limited time. \r\n \r\nDownl'),
(611, 'Chrisrit', 'kim05mustang@yahoo.com', '88896682957', 'The Telegraph: You a gift NFT for free', 'Free giveaway NFT https://telegra.ph/Get-NFT-over-25000-for-free-10-02-20587'),
(612, 'Karen', 'karengillr209@yahoo.com', '-4013', 'Instagram Promotion: 400-1200 new followers each month', 'Hi there,\r\n\r\nWe run an Instagram growth service, which increases your number of followers both safely and practically. \r\n\r\n- Guaranteed: We guarantee to gain you 400-1200+ followers per month.\r\n- Real, human followers: People follow you because they '),
(613, 'ratnesh', 'ratnesh.singh@bitbluetech.com', '7933776544', 'abc', 'ghhgfg'),
(614, 'ArdithSusak', 'j.o.y.46275@gmail.com', '85851929934', 'The most profitable airdrop to participate in...', 'The most profitable airdrop to participate in with $300k in prizes http://bit.ly/3VQ16z3'),
(615, 'Harolddot', 'dfgdfg@gmail.com', '85622326316', 'True Financial Independancy', 'True Financial Independancy https://badassinvest.com/true-financial-independancy/'),
(616, 'Preeti Narendra Choudhari', 'Bhagwatpreeti@rediffmail.com', '9664998129', 'Admission for 1 std', 'Single mother parent going to shift into naigaon east want a admission for my child in the month of. May '),
(617, 'Mike Charlson\r\n', 'no-replywevenugh@gmail.com', '86614917393', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(618, 'Mosmdsbub', 'mosme.dsp.r.avk.i@o5o5.ru', '81746827671', 'СпѬавка о� пси�&иа�Ѭа в �Sоскве - �и�биомед+ ', '<a href=https://mosmedspravki.ru/spravka-iz-onkologicheskogo-dispansera/>СпѬавка из онкологи�!еского диспансеѬа в �Sоскве - �и�биомед+ </a> \r\nTegs: СпѬавка из споѬ�ивного диспа�'),
(619, 'Mike Russel\r\n', 'no-replywevenugh@gmail.com', '89119894911', 'Increase the DR of your girijamhatre.com in ahrefs', 'Hi there \r\n \r\nJust checked your girijamhatre.com in ahrefs and saw that you could use an authority boost. \r\n \r\nWith our service you will get a guaranteed ahrefs score within just 3 months time. This will increase the organic visibility and strengthen'),
(620, 'Mike Gate\r\n', 'no-replywevenugh@gmail.com', '85245538838', 'Monthly SEO plans from 49$ ONLY', 'Howdy \r\n \r\nI have just verified your SEO on  girijamhatre.com for its SEO Trend and saw that your website could use a boost. \r\n \r\nWe will enhance your SEO metrics and ranks organically and safely, using only whitehat methods, while providing monthly '),
(621, 'Mosmdsbub', 'm.osmed.s.p.r.a.v.k.i@o5o5.ru', '81447282933', 'СпѬавка о� пђл�Rмонолога в �Sоскве - �и�биомед+ ', '<a href=https://mosmedspravki.ru/spravka-hti-himiko-toksikologicheskoe-issledovanie/>СпѬавка ХТ�� на оѬђжие, для о�&Ѭанников в �Sоскве - �и�биомед+ </a> \r\nTegs: СпѬавка из кожно-венеѬол'),
(622, 'Mike Arnold\r\n', 'no-replywevenugh@gmail.com', '85744871353', 'Content Marketing to rank girijamhatre.com', 'Hi there \r\n \r\nI Just checked your girijamhatre.com ranks and saw that your site is trending down for some time. \r\n \r\nIf you are looking for a trend reversal, we have the right solution for you \r\n \r\nWe are offering affordable Content Marketing plans w'),
(623, 'Pansdmbub', 'pa.nsdomy@o5o5.ru', '83773631488', 'дома для пѬес�аѬел�9�& москва ', '<a href=https://pansionat-garmoniya.ru/>для пожил�9�& пансиона� </a> \r\nTegs: дом для пожил�9�&  https://pansionat-garmoniya.ru/ \r\n \r\n<u>дома для бол�Rн�9�& демен� ией </u> \r\n<i>дома для л�}дей'),
(624, 'WilliamMex', 'no.reply.Smese@gmail.com', '88449874713', 'A new way of advertising.', 'Hi!  girijamhatre.com \r\n \r\nDid yоu knоw thаt it is pоssiblе tо sеnd businеss prоpоsаl whоlly lеgit? \r\nWе tеndеr а nеw lеgаl wаy оf sеnding businеss prоpоsаl thrоugh соntасt fоrms. Suсh fоrms аrе lосаtеd оn m�');
INSERT INTO `contact` (`contact_id`, `fname`, `email`, `phno`, `subject`, `msg`) VALUES
(625, 'Skyshobub', 'sky.sh.o.pme@o5o5.ru', '81538464395', '�Sђл�R�изонал�Rная спли�-сис�ема Energolux SMZC09V3AI: кђпи��R в �Sоскве в ин�еѬне�-магазине Skyshopme.ru ', '<a href=https://skyshopme.ru/catalog/konditsionirovanie_dlya_doma/split_sistemy/kanalnye/rav_gm1601at_8_p_e_rav_rm1601btp_e/>ZILON �aомпак�н�9е пѬи�о�!но-в�9�яжн�9е ђс�ановки ZPVP 1000 VEL: кђпи��R в �Sоскве �'),
(626, 'Mike Crossman\r\n', 'no-replywevenugh@gmail.com', '86291111139', 'NEW: Semrush Backlinks', 'Greetings \r\n \r\nThis is Mike Crossman\r\n \r\nLet me show you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which wi'),
(627, 'satyam', 'xyz@gmail.com', '5555555555', 'test', 'This is website testing'),
(628, 'Priti Palani Nadar', 'pritinadar8286@gmail.com', '9029735647', 'Job application for the post of Teacher', 'Respected Madam/Sir,\r\n\r\nGreetings! \r\nI am Priti Nadar. I am writing to show my interest to serve your organization.\r\nI did my B.ed from Oriental college and Masters in Economics from Mithibai college.\r\nMy B.ed subjects were Economics, English and EVS'),
(629, 'Jameskes', 'guitliamgenic@gmail.com', '83584698568', 'ТѬак�оѬн�9е пѬава', '<a href=https://kamensk-uralskiy.tractordoki.com/>ТѬак�оѬн�9е пѬава</a>'),
(630, 'Mike Baldwin\r\n', 'no-replywevenugh@gmail.com', '85582321574', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(631, 'Ramprit Sahani', 'rp.sahani@hotmail.com', '9867405720', 'Looking for Admission for my Daughter  ', 'My Daughter is 6 years old and coming from UP she is studying in LKG.\r\nI recently came in Mumbai looking for admission.'),
(632, 'Mike Cramer\r\n', 'no-replywevenugh@gmail.com', '83742665361', 'Monthly SEO plans from 49$ ONLY', 'Hi there \r\n \r\nI have just checked  girijamhatre.com for its SEO metrics and saw that your website could use an upgrade. \r\n \r\nWe will improve your SEO metrics and ranks organically and safely, using only whitehat methods, while providing monthly repor'),
(633, 'Mike Livingston\r\n', 'no-replywevenugh@gmail.com', '85656625945', 'Domain Authority of your girijamhatre.com', 'Hi there \r\n \r\nJust checked your girijamhatre.com in MOZ and saw that you could use an authority boost. \r\n \r\nWith our service you will get a guaranteed Domain Authority score within just 3 months time. This will increase the organic visibility and str'),
(634, 'Mike Otis\r\n', 'no-replywevenugh@gmail.com', '84527916476', 'Content Marketing to rank girijamhatre.com', 'Hi there \r\n \r\nI Just checked your girijamhatre.com ranks and saw that your site is trending down for some time. \r\n \r\nIf you are looking for a trend reversal, we have the right solution for you \r\n \r\nWe are offering affordable Content Marketing plans w'),
(635, 'Umesh Pandey ', 'pandeyumesh552@gmail.com', '8779014389', 'Admision', 'Mai 7class ka admission karavana chahata hu'),
(636, 'Sandeep Maurya ', 'sandeepmaurya780@gmail.com', '9594191758', 'Admission Enquiry ', 'I want admission of daughter in 3rd STD'),
(637, 'Mike Howard\r\n', 'no-replywevenugh@gmail.com', '83844785211', 'NEW: Semrush Backlinks', 'Hi there \r\n \r\nThis is Mike Howard\r\n \r\nLet me introduce to you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, whi'),
(638, 'JasonHoato', 'no.reply.AndreasMeyer@gmail.com', '82294448341', 'Do you want cheap and innovative advertising for little money?', 'Hi! girijamhatre.com \r\n \r\nDid you know that it is possible to send request absolutely lawfully? \r\nWe offering a new method of sending business offer through feedback forms. Such forms are located on many sites. \r\nWhen such requests are sent, no perso'),
(639, 'Mike Blare\r\n', 'no-replywevenugh@gmail.com', '82319813979', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(640, 'Mike Freeman\r\n', 'no-replywevenugh@gmail.com', '85976755144', 'Domain Authority of your girijamhatre.com', 'Hi there \r\n \r\nJust checked your girijamhatre.com in MOZ and saw that you could use an authority boost. \r\n \r\nWith our service you will get a guaranteed Domain Authority score within just 3 months time. This will increase the organic visibility and str'),
(641, 'Mike Attwood\r\n', 'no-replywevenugh@gmail.com', '86989555511', 'AI Monthly SEO plans', 'Hi there \r\n \r\nI have just checked  girijamhatre.com for its SEO metrics and saw that your website could use an upgrade. \r\n \r\nWe will increase your ranks organically and safely, using state of the art AI and whitehat methods, while providing monthly r'),
(642, 'Sarika Sharma', 'mssarika12@gmail.com', '9323913757', 'Hindi', 'Is there any vacancy for Hindi (Primary) teacher?'),
(643, 'Mike Sheldon\r\n', 'no-replywevenugh@gmail.com', '85467516258', 'NEW: Semrush Backlinks', 'Good Day \r\n \r\nThis is Mike Sheldon\r\n \r\nLet me show you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which will'),
(644, 'Pratibha Prashant Joshi ', 'pratibha215m@gmail.com', '7875311425', 'Organisation of commerce and Secretarial practise ', 'Waiting for your positive response '),
(645, 'Punam Vishwakarma', 'pv664331@gmail.com', '9029601774', 'Vacancy', 'Please let me know if you have a vacancy for a lab assistant or back office in the school. '),
(646, 'Jay Suryavanshi', 'jsjsuryavanshi225@gmail.com', '919892545406', 'About admission', 'Admission for 1st std'),
(647, 'Mike Wainwright\r\n', 'no-replywevenugh@gmail.com', '82713849857', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(648, 'Pooja jaiswal', 'Poojaj.283@gmail.com', '9371073795', 'Looking for teaching job', 'Hi i am m.Sc qualified,having experience in job  looking for teaching job.'),
(649, 'Mike Lamberts\r\n', 'no-replywevenugh@gmail.com', '85627925759', 'NEW: Semrush Backlinks', 'Good Day \r\n \r\nThis is Mike Lamberts\r\n \r\nLet me present you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which '),
(650, 'Pramod bhat', 'midplmumbai@gmail.com', '918779735536', 'English', 'Pre primary admission enquiry'),
(651, 'Daniel', 'support@newlightdigital.com.hubspot-inbox.com', '82759973198', '31 Days of Social Media Content Calendar', 'Hi there, \r\n \r\nIf you want to use Social Media to grow your business, this social media content calendar is going to get you there. While many entrepreneurs get overwhelmed by social media, with our 31 Day Social Media Challenge, you�"ll be a pro in'),
(652, 'Mike Austin\r\n', 'no-replywevenugh@gmail.com', '83517257989', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(653, 'Kunjan Manoj Koli', 'kunjankkoli@gmail.com', '8668967831', 'I want to apply for commerce lecturer ', 'I have 6 month experience teaching in commerce section '),
(654, 'Mike Mercer\r\n', 'no-replywevenugh@gmail.com', '89494713796', 'AI Monthly SEO plans', 'Hi \r\n \r\nI have just took an in depth look on your  girijamhatre.com for the ranking keywords and saw that your website could use a push. \r\n \r\nWe will improve your ranks organically and safely, using state of the art AI and whitehat methods, while pro'),
(655, 'Mike Green\r\n', 'no-replywevenugh@gmail.com', '82178331785', 'Domain Authority of your girijamhatre.com', 'Hi there \r\n \r\nJust checked your girijamhatre.com in MOZ and saw that you could use an authority boost. \r\n \r\nWith our service you will get a guaranteed Domain Authority score within just 3 months time. This will increase the organic visibility and str'),
(656, 'Saveeta Mishra', 'Mishrasaveeta@gmail.com', '8104732301', 'B.K AND O.C  ', 'Interested for the post of an (Commerce)Junior college teacher in your reputed concerned.a'),
(657, 'Mike Watson\r\n', 'no-replywevenugh@gmail.com', '89328917618', 'Semrush Audit and fixes for girijamhatre.com', 'Good Day \r\n \r\nI have just checked  girijamhatre.com for the current onsite SEO status and saw that your website has a handful of issues which should be addressed. \r\n \r\nNo matter what you are offering or selling, having a poor optimized site, full of '),
(658, 'Asha gujar ', 'ashagujar98@gmail.com ', '7400235184', 'All subjects in primary ', 'For teaching faculty '),
(659, 'Mike Donaldson\r\n', 'no-replywevenugh@gmail.com', '85247243345', 'NEW: Semrush Backlinks', 'Greetings \r\n \r\nThis is Mike Donaldson\r\n \r\nLet me present you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, whic'),
(660, 'Mike Martin\r\n', 'no-replywevenugh@gmail.com', '84326313379', 'Improve local visibility for girijamhatre.com', 'If you have a local business and want to rank it on google maps in a specific area then this service is for you. \r\n \r\nGoogle Map Stacking is one of the best ways to rank your GMB in a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.speed-seo.net/'),
(661, 'SUBRAT SRIVASTAVA', 'srivastavasubrat1@gmail.com', '9321217328', 'english', 'I had appeared for a demo and interview for an english teacher. Am I selected?'),
(662, 'Mike Jerome\r\n', 'no-replywevenugh@gmail.com', '82471291575', 'Domain Authority of your girijamhatre.com', 'Hi there \r\n \r\nJust checked your girijamhatre.com in MOZ and saw that you could use an authority boost. \r\n \r\nWith our service you will get a guaranteed Domain Authority score within just 3 months time. This will increase the organic visibility and str'),
(663, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer. Ihave done MA BED andhave an experiences of 24 years..Ihave been teaching English and Social studies .if given an opportunity to work in your institution. Iwill do my bestto your satisfaction  kindly lam away in Gujarat for one week.'),
(664, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer from saphale. Ihave done MA BED and have an experience of teaching for 24 years if there is any vacancy of teacher. Iwould like to do it.'),
(665, 'Abhishek Dubey', 'ad4547766@gmail.com', '8418801890', 'FYJC Admission ', 'For FYJC Admission '),
(666, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer. I have done MA BEd and have an experience of 24years in teaching.sir at present iiam in Gujarat due to family issue lwill be returning on 23 rd of this can lcome on next Saturday surely.'),
(667, 'Mike Lewin\r\n', 'no-replywevenugh@gmail.com', '84414942899', 'AI Monthly SEO plans', 'Good Day \r\n \r\nI have just took an in depth look on your  girijamhatre.com for its SEO metrics and saw that your website could use an upgrade. \r\n \r\nWe will increase your ranks organically and safely, using state of the art AI and whitehat methods, whi'),
(668, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'If there is a vacancy  kindly let me know sir/ madam.lhave done MA BED and have 24 years experience. '),
(669, 'Mike Johnson\r\n', 'no-replywevenugh@gmail.com', '88144363323', 'Semrush Audit and fixes for girijamhatre.com', 'Howdy \r\n \r\nI have just checked  girijamhatre.com for the current onsite SEO status and saw that your website has a handful of issues which should be addressed. \r\n \r\nNo matter what you are offering or selling, having a poor optimized site, full of bug'),
(670, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'My name is ushaiyer .ihave done MA BED and have 24 years experience inteaching .if given an opportunity Iwill do my best.'),
(671, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer. Ihavedone MA BEd.I have any experience of 24 years teaching English and Social studies. If given an opportunity to work in your institution. Iwill do my best.to your satisfaction. '),
(672, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer..ihave done MA BED andhave an experiences of 24 years in teaching English and Social studies. If given an opportunity to work in your institution I will do my best to your satisfaction. '),
(673, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer. Ihave done MA BED andhave an experiences of 25 years teaching English and Social studies. If given an opportunity to work in your institution I will do my best to your satisfaction. '),
(674, 'Usha Iyer', 'ushaiyer123@gmail.com', '8766718996', 'English and Social studies ', 'Iam Usha Iyer. Ihave done MA BED andhave an experiences of teaching for 24 years English and Social studies \r\nIf given an opportunity to teach in your school.iwil do my best to your satisfaction. '),
(675, 'Mike Donaldson\r\n', 'mikewevenugh@gmail.com', '82668968198', 'NEW: Semrush Backlinks', 'Howdy \r\n \r\nThis is Mike Donaldson\r\n \r\nLet me present you our latest research results from our constant SEO feedbacks that we have from our plans: \r\n \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nThe new Semrush Backlinks, which wi'),
(676, 'Mike Nelson\r\n', 'mikeApensiliagifalia@gmail.com', '89167481466', 'Improve local visibility for girijamhatre.com', 'If you are looking to rank your local business on Google Maps in a specific area, this service is for you. \r\n \r\nGoogle Map Stacking is a highly effective technique for ranking your GMB within a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.spee'),
(677, 'Manasi Hiralal Mhatre. ', 'Manasimhatre7262@gmail.com', '9834339252', 'Marathi, Hindi, Evs', 'Respected sir/madam, \r\n            \r\n                      I am applying for a teaching position in your school. I have completed my D. El. Ed from Rahul D. El. Ed college. I am fresher. And I am hardworking and dedicated to my work. \r\n              '),
(678, 'Mike Bootman\r\n', 'mikeApensiliagifalia@gmail.com', '83476817714', 'Improve local visibility for girijamhatre.com', 'If you are looking to rank your local business on Google Maps in a specific area, this service is for you. \r\n \r\nGoogle Map Stacking is a highly effective technique for ranking your GMB within a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.spee'),
(679, 'Itedareem', 'yoko032023@gmail.com', '79644340397', 'Logistics company - Lazurit llc', 'Logistics company - Lazurit LLC provides a full range of foreign economic services for the delivery of goods from Southeast Asia to Russia. \r\n \r\nPurchase of goods in Southeast Asia and delivery to Russia \r\nInternational cargo transportation from Sout'),
(680, 'Mike Clifford\r\n', 'mikeApensiliagifalia@gmail.com', '85431237454', 'Improve local visibility for girijamhatre.com', 'If you are looking to rank your local business on Google Maps in a specific area, this service is for you. \r\n \r\nGoogle Map Stacking is a highly effective technique for ranking your GMB within a specific mile radius. \r\n \r\nMore info: \r\nhttps://www.spee'),
(681, 'Mike Hamphrey\r\n', 'petersicsgicamB@gmail.com', '83862588382', 'Whitehat SEO for girijamhatre.com', 'Good Day \r\n \r\nI have just took an in depth look on your  girijamhatre.com for  the current search visibility and saw that your website could use a boost. \r\n \r\nWe will improve your ranks organically and safely, using only state of the art AI and white');

-- --------------------------------------------------------

--
-- Table structure for table `imagelist`
--

CREATE TABLE `imagelist` (
  `id` int(11) NOT NULL,
  `picture` varchar(800) NOT NULL,
  `detail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `imagelist`
--

INSERT INTO `imagelist` (`id`, `picture`, `detail`) VALUES
(31, '5c2dfb3752cff_0.JPG,5c2dfb3752d7a_1.JPG,5c2dfb3752dcb_2.JPG,5c2dfb3752e19_3.JPG,5c2dfb3752e66_4.JPG,5c2dfb3752eb5_5.JPG,5c2dfb3752f0f_6.JPG', 'School Infrastrure'),
(34, '5c2e0db9077f2_0.jpg,5c2e0db907868_1.jpg,5c2e0db9078bc_2.jpg,5c2e0db90790f_3.jpg,5c2e0db907969_4.jpg,5c2e0db9079b9_5.jpg,5c2e0db907a11_6.jpg,5c2e0db907a60_7.jpg,5c2e0db907aae_8.jpg,5c2e0db907b01_9.jpg,5c2e0db907b56_10.jpg,5c2e0db907ba7_11.jpg,5c2e0db907bf6_12.jpg,5c2e0db907c46_13.jpg,5c2e0db907c97_14.jpg,5c2e0db907cea_15.jpg', 'School Event'),
(40, '5e2ebed342cae_0.jpg', '26 January 2020 celebration'),
(41, '5e3944cd0140e_0.jpg', 'HSC Students Farewell'),
(45, '5e39452ac08e8_0.jpg', 'HSC Students Farewell'),
(51, '5ed4d7548c9d0_0.jpg,5ed4d7548c9f8_1.jpg,5ed4d7548c9fd_2.jpg,5ed4d7548ca02_3.jpg,5ed4d7548ca05_4.jpg,5ed4d7548ca08_5.jpg', 'Annual Day 2020'),
(52, '6229f9c37d1a8_0.jpeg,6229f9c37d1b7_1.jpeg', 'School Infrastrure'),
(54, '6229fb1535b1d_0.jpeg,6229fb1535b33_1.jpeg,6229fb1535b36_2.jpeg,6229fb1535b39_3.jpeg,6229fb1535b3c_4.jpeg,6229fb1535b3f_5.jpeg,6229fb1535b42_6.jpeg,6229fb1535b45_7.jpeg,6229fb1535b47_8.jpeg,6229fb1535b4b_9.jpeg,6229fb1535b4e_10.jpeg,6229fb1535b51_11.jpeg', 'EVENT 2122'),
(55, '6229fb3e0f958_0.jpeg,6229fb3e0f968_1.jpeg,6229fb3e0f969_2.jpeg,6229fb3e0f96b_3.jpeg,6229fb3e0f96c_4.jpeg,6229fb3e0f96e_5.jpeg,6229fb3e0f96f_6.jpeg,6229fb3e0f971_7.jpeg,6229fb3e0f972_8.jpeg,6229fb3e0f974_9.jpeg,6229fb3e0f975_10.jpeg,6229fb3e0f977_11.jpeg,6229fb3e0f978_12.jpeg,6229fb3e0f97a_13.jpeg,6229fb3e0f97d_14.jpeg,6229fb3e0f980_15.jpeg', 'EVENT 2122-');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `login_id` int(11) NOT NULL,
  `username` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `username`, `password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `sch_details`
--

CREATE TABLE `sch_details` (
  `unique_id` int(11) NOT NULL,
  `Gr_num` int(100) NOT NULL,
  `Enroll` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `f_name` varchar(100) NOT NULL,
  `m_name` varchar(100) NOT NULL,
  `sex` varchar(20) NOT NULL,
  `DOB` varchar(20) NOT NULL,
  `birth_place` varchar(100) NOT NULL,
  `cont_num` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `off address` varchar(500) NOT NULL,
  `occupation` varchar(100) NOT NULL,
  `docs` varchar(100) NOT NULL,
  `religion` varchar(100) NOT NULL,
  `caste` varchar(50) NOT NULL,
  `nationality` varchar(100) NOT NULL,
  `last_school` varchar(100) NOT NULL,
  `adhar_num` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `father_qualification` varchar(100) DEFAULT NULL,
  `mother_qualification` varchar(100) DEFAULT NULL,
  `mother_occupation` varchar(100) DEFAULT NULL,
  `type_of_admission` varchar(100) DEFAULT NULL,
  `state` varchar(100) NOT NULL,
  `doa` date NOT NULL,
  `height` varchar(10) DEFAULT NULL,
  `weight` varchar(10) DEFAULT NULL,
  `srl_num` varchar(50) DEFAULT NULL,
  `sub_caste` varchar(100) DEFAULT NULL,
  `mother_tongue` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `father_designation` varchar(100) DEFAULT NULL,
  `father_mobile_no` varchar(50) DEFAULT NULL,
  `father_anl_inc` varchar(50) DEFAULT NULL,
  `father_place_of_work` varchar(100) DEFAULT NULL,
  `mother_designation` varchar(100) DEFAULT NULL,
  `mother_mobile_no` varchar(50) DEFAULT NULL,
  `mother_anl_inc` varchar(50) DEFAULT NULL,
  `mother_place_of_work` varchar(100) DEFAULT NULL,
  `sibling_name1` varchar(100) DEFAULT NULL,
  `sibling_gender1` varchar(100) DEFAULT NULL,
  `sibling_stu_class1` varchar(100) DEFAULT NULL,
  `sibling_name2` varchar(100) DEFAULT NULL,
  `sibling_gender2` varchar(100) DEFAULT NULL,
  `sibling_stu_class2` varchar(100) DEFAULT NULL,
  `father_email` varchar(100) DEFAULT NULL,
  `mother_email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `upd_event`
--

CREATE TABLE `upd_event` (
  `event_id` int(250) NOT NULL,
  `event` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `event_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upd_links`
--

CREATE TABLE `upd_links` (
  `links_id` int(250) NOT NULL,
  `link_title` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `link` varchar(500) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `upd_links`
--

INSERT INTO `upd_links` (`links_id`, `link_title`, `link`) VALUES
(1, 'Student Panel', ''),
(2, 'Teacher Panel', ''),
(3, 'Admin Panel', ''),
(4, 'Cleark Panel', ''),
(5, 'Online Admission', '');

-- --------------------------------------------------------

--
-- Table structure for table `upd_news`
--

CREATE TABLE `upd_news` (
  `news_id` int(250) NOT NULL,
  `news` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `news_link` varchar(500) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `upd_news`
--

INSERT INTO `upd_news` (`news_id`, `news`, `news_link`) VALUES
(18, 'Admissions started for academic year 2022-23 \r\n\r\nHSC and SSC examinations has been started in school/college .Fees counter on exam days would be opened from 7 am to 9 am and 3 pm to 6 pm \r\n\r\nIIT POINT in association with GIRIJA MHATRE ENGLISH HIGH SCHOOL & JR college \r\nDo visit college counter', 'https://girijamhatre.com/admission.php');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admission`
--
ALTER TABLE `admission`
  ADD PRIMARY KEY (`Enroll`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `imagelist`
--
ALTER TABLE `imagelist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD KEY `login_id` (`login_id`);

--
-- Indexes for table `sch_details`
--
ALTER TABLE `sch_details`
  ADD PRIMARY KEY (`Gr_num`);

--
-- Indexes for table `upd_event`
--
ALTER TABLE `upd_event`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `upd_links`
--
ALTER TABLE `upd_links`
  ADD PRIMARY KEY (`links_id`);

--
-- Indexes for table `upd_news`
--
ALTER TABLE `upd_news`
  ADD PRIMARY KEY (`news_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission`
--
ALTER TABLE `admission`
  MODIFY `Enroll` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=682;

--
-- AUTO_INCREMENT for table `imagelist`
--
ALTER TABLE `imagelist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sch_details`
--
ALTER TABLE `sch_details`
  MODIFY `Gr_num` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upd_event`
--
ALTER TABLE `upd_event`
  MODIFY `event_id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upd_links`
--
ALTER TABLE `upd_links`
  MODIFY `links_id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `upd_news`
--
ALTER TABLE `upd_news`
  MODIFY `news_id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
