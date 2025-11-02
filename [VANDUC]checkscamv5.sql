-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 07, 2024 at 11:44 PM
-- Server version: 10.3.39-MariaDB-cll-lve
-- PHP Version: 8.1.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `checkscamvn_checkscamvn`
--

-- --------------------------------------------------------

--
-- Table structure for table `bangchung`
--

CREATE TABLE `bangchung` (
  `id` int(11) NOT NULL,
  `code` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `image` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bangchung`
--

INSERT INTO `bangchung` (`id`, `code`, `image`) VALUES
(37, 'dang-minh-kiet', '/storage/bangchung/BC_70534.png'),
(141, 'hmm', '/storage/bangchung/BC_82917.png'),
(142, 'duykhanhdepzaivcl', '/storage/bangchung/BC_28567.png'),
(143, 'duykhanhdepzaivcl', '/storage/bangchung/BC_58329.png'),
(144, 'duykhanhdepzaivcl', '/storage/bangchung/BC_94501.png'),
(145, 'd', '/storage/bangchung/BC_74513.png'),
(146, 'd', '/storage/bangchung/BC_06423.png'),
(147, 'checkscamvn', '/storage/bangchung/BC_36185.png'),
(148, 'checkscamvn', '/storage/bangchung/BC_45128.png'),
(149, 'checkscamvn', '/storage/bangchung/BC_54931.png'),
(150, 'checkscamvn', '/storage/bangchung/BC_28795.png'),
(151, 'checkscamvn', '/storage/bangchung/BC_40598.png'),
(152, 'adminvn', '/storage/bangchung/BC_58691.png');

-- --------------------------------------------------------

--
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `id` int(11) NOT NULL,
  `code` varchar(32) DEFAULT NULL,
  `username` text NOT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `linkfb` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `sdt` text DEFAULT NULL,
  `telegram` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `id_fb` text DEFAULT NULL,
  `website` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `dich_vu` text DEFAULT NULL,
  `money` text DEFAULT NULL,
  `gmail` text DEFAULT NULL,
  `ngan_hang` text DEFAULT NULL,
  `momo` text DEFAULT NULL,
  `qrbank` text DEFAULT NULL,
  `mb` text DEFAULT NULL,
  `zalop` text DEFAULT NULL,
  `bidv` text DEFAULT NULL,
  `scb` text DEFAULT NULL,
  `vcb` text DEFAULT NULL,
  `agri` text DEFAULT NULL,
  `tsr` text DEFAULT NULL,
  `gt1s` text DEFAULT NULL,
  `tpbank` text DEFAULT NULL,
  `vtbank` text DEFAULT NULL,
  `acb` text DEFAULT NULL,
  `tcb` text DEFAULT NULL,
  `dichvucungcap` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `ngay` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `cards`
--

INSERT INTO `cards` (`id`, `code`, `username`, `image`, `linkfb`, `sdt`, `telegram`, `id_fb`, `website`, `dich_vu`, `money`, `gmail`, `ngan_hang`, `momo`, `qrbank`, `mb`, `zalop`, `bidv`, `scb`, `vcb`, `agri`, `tsr`, `gt1s`, `tpbank`, `vtbank`, `acb`, `tcb`, `dichvucungcap`, `ngay`) VALUES
(434, 'van-cong-duc-', 'Văn Công Đức ✓	', 'https://i.imgur.com/Jst1g5I.png', 'https://www.facebook.com/duc03.doithere1s	', '0849270311', 't.me/vanducmedia', '100038122081836', '0849270311', 'Thiết Kế Website', '0', NULL, NULL, '', 'mb', '', '', '', '', '', '', '', '', '', '', '', '', 'Dịch vụ website', '08/05/2024');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `code` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `code`) VALUES
(52, 'QUẢN LÝ & ĐIỀU HÀNH'),
(55, 'QTV ĐƯỢC PHÉP NHẬN GDV'),
(56, 'GDV MMO UY TÍN'),
(57, 'Thiết Kế Website');

-- --------------------------------------------------------

--
-- Table structure for table `dichvu`
--

CREATE TABLE `dichvu` (
  `id` int(11) NOT NULL,
  `tieude` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `noidung` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `click` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'success'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dttc`
--

CREATE TABLE `dttc` (
  `id` int(11) NOT NULL,
  `link` text DEFAULT NULL,
  `url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dttc`
--

INSERT INTO `dttc` (`id`, `link`, `url`) VALUES
(14, 'TOLUADAO.COM', 'https://toluadao.com'),
(17, 'GACHTHEGDV.FUN', 'https://gachthegdv.fun/');

-- --------------------------------------------------------

--
-- Table structure for table `lienhe`
--

CREATE TABLE `lienhe` (
  `id` int(11) NOT NULL,
  `mess` text DEFAULT NULL,
  `sdt` text DEFAULT NULL,
  `color_phitg_atm` text DEFAULT NULL,
  `color_dvtg` text DEFAULT NULL,
  `tele` text DEFAULT NULL,
  `linktele` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `lienhe`
--

INSERT INTO `lienhe` (`id`, `mess`, `sdt`, `color_phitg_atm`, `color_dvtg`, `tele`, `linktele`) VALUES
(1, 'https://fb.com', 'https://zalo.me/', 'red', 'black', '<a href=\"https://t.me/dichvuright\" id=\"linkzalo\" target=\"_blank\" rel=\"noopener noreferrer\">\r\n    </div>\r\n    <div class=\"fcta-telegram-vi-tri-nut\">\r\n        <div id=\"fcta-telegram-tracking\" class=\"fcta-telegram-nen-nut\">\r\n            <div id=\"fcta-telegram-tracking\" class=\"fcta-telegram-ben-trong-nut\">\r\n                <i class=\"fab fa-telegram fa-2x\"></i>\r\n            </div>\r\n            <div id=\"fcta-telegram-tracking\" class=\"fcta-telegram-text\">\r\n                Chat Ngay\r\n            </div>\r\n        </div>\r\n    </div>\r\n</a>\r\n<style>\r\n    @keyframes zoom {\r\n        0% {\r\n            transform: scale(.5);\r\n            opacity: 0\r\n        }\r\n\r\n        50% {\r\n            opacity: 1\r\n        }\r\n\r\n        to {\r\n            opacity: 0;\r\n            transform: scale(1)\r\n        }\r\n    }\r\n\r\n    @keyframes lucidgentelegram {\r\n        0% to {\r\n            transform: rotate(-25deg)\r\n        }\r\n\r\n        50% {\r\n            transform: rotate(25deg)\r\n        }\r\n    }\r\n\r\n    .jscroll-to-top {\r\n        bottom: 100px\r\n    }\r\n\r\n    .fcta-telegram-ben-trong-nut svg path {\r\n        fill: #fff\r\n    }\r\n\r\n    .fcta-telegram-vi-tri-nut {\r\n        position: fixed;\r\n        bottom: 60px;\r\n        right: 20px;\r\n        z-index: 999\r\n    }\r\n\r\n    .fcta-telegram-nen-nut,\r\n    div.fcta-telegram-mess {\r\n        box-shadow: 0 1px 6px rgba(0, 0, 0, .06), 0 2px 32px rgba(0, 0, 0, .16)\r\n    }\r\n\r\n    .fcta-telegram-nen-nut {\r\n        width: 50px;\r\n        height: 50px;\r\n        text-align: center;\r\n        color: #fff;\r\n        background: #43a1f3;\r\n        border-radius: 50%;\r\n        position: relative\r\n    }\r\n\r\n    .fcta-telegram-nen-nut::after,\r\n    .fcta-telegram-nen-nut::before {\r\n        content: \"\";\r\n        position: absolute;\r\n        border: 1px solid #43a1f3;\r\n        background: #43a1f3;\r\n        z-index: -1;\r\n        left: -20px;\r\n        right: -20px;\r\n        top: -20px;\r\n        bottom: -20px;\r\n        border-radius: 50%;\r\n        animation: zoom 1.9s linear infinite\r\n    }\r\n\r\n    .fcta-telegram-nen-nut::after {\r\n        animation-delay: .4s\r\n    }\r\n\r\n    .fcta-telegram-ben-trong-nut,\r\n    .fcta-telegram-ben-trong-nut i {\r\n        transition: all 1s\r\n    }\r\n\r\n    .fcta-telegram-ben-trong-nut {\r\n        position: absolute;\r\n        text-align: center;\r\n        width: 30%;\r\n        height: 46%;\r\n        left: 7px;\r\n        bottom: 24px;\r\n        line-height: 50px;\r\n        font-size: 20px;\r\n        opacity: 1\r\n    }\r\n\r\n    .fcta-telegram-ben-trong-nut i {\r\n        animation: lucidgentelegram 1s linear infinite\r\n    }\r\n\r\n    .fcta-telegram-nen-nut:hover .fcta-telegram-ben-trong-nut,\r\n    .fcta-telegram-text {\r\n        opacity: 0\r\n    }\r\n\r\n    .fcta-telegram-nen-nut:hover i {\r\n        transform: scale(.5);\r\n        transition: all .5s ease-in\r\n    }\r\n\r\n    .fcta-telegram-text a {\r\n        text-decoration: none;\r\n        color: #fff\r\n    }\r\n\r\n    .fcta-telegram-text {\r\n        position: absolute;\r\n        top: 6px;\r\n        text-transform: uppercase;\r\n        font-size: 12px;\r\n        font-weight: 700;\r\n        transform: scaleX(-1);\r\n        transition: all .5s;\r\n        line-height: 1.5\r\n    }\r\n\r\n    .fcta-telegram-nen-nut:hover .fcta-telegram-text {\r\n        transform: scaleX(1);\r\n        opacity: 1\r\n    }\r\n\r\n    div.fcta-telegram-mess {\r\n        position: fixed;\r\n        bottom: 63px;\r\n        right: 58px;\r\n        z-index: 99;\r\n        background: #fff;\r\n        padding: 7px 25px 7px 15px;\r\n        color: #43a1f3;\r\n        border-radius: 50px 0 0 50px;\r\n        font-weight: 700;\r\n        font-size: 15px\r\n    }\r\n\r\n    .fcta-telegram-mess span {\r\n        color: #43a1f3 !important\r\n    }\r\n\r\n    span#fcta-telegram-tracking {\r\n        font-family: Roboto;\r\n        line-height: 1.5\r\n    }\r\n\r\n    .fcta-telegram-text {\r\n        font-family: Roboto\r\n    }\r\n    </style>', 'https://t.me/dichvuright');

-- --------------------------------------------------------

--
-- Table structure for table `loaiscam`
--

CREATE TABLE `loaiscam` (
  `id` int(11) NOT NULL,
  `code` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loaiscam`
--

INSERT INTO `loaiscam` (`id`, `code`) VALUES
(1, 'scam'),
(2, 'web');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `tieude` varchar(255) NOT NULL,
  `noidung` text NOT NULL,
  `image-news` varchar(255) NOT NULL,
  `link` varchar(32) DEFAULT NULL,
  `luotxem` varchar(225) DEFAULT '0',
  `status` varchar(50) NOT NULL DEFAULT 'hoantat',
  `ngaydang` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int(11) NOT NULL,
  `site_domain` text DEFAULT NULL,
  `site_logo` text DEFAULT NULL,
  `site_tenweb` text DEFAULT NULL,
  `site_mota` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `facebook` text CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `sdt_admin` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `dttc` text DEFAULT NULL,
  `color` varchar(255) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `sdcolor` varchar(255) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `modal` text DEFAULT NULL,
  `news` text DEFAULT NULL,
  `token_tele` text DEFAULT NULL,
  `chatid_tele` text DEFAULT NULL,
  `banner` text DEFAULT NULL,
  `music` text DEFAULT NULL,
  `musicadmin` text DEFAULT NULL,
  `thumb_model` text DEFAULT NULL,
  `gmail_ad` text DEFAULT NULL,
  `baotri` varchar(64) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `gioithieu` text NOT NULL,
  `dieukhoan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `site_domain`, `site_logo`, `site_tenweb`, `site_mota`, `name`, `facebook`, `sdt_admin`, `dttc`, `color`, `sdcolor`, `modal`, `news`, `token_tele`, `chatid_tele`, `banner`, `music`, `musicadmin`, `thumb_model`, `gmail_ad`, `baotri`, `gioithieu`, `dieukhoan`) VALUES
(1, '/', 'https://i.imgur.com/1HXdM1R.png', 'ADMIN.VN', '[ADMIN.VN] - HỆ THÔNG KIẾM TRA CÁC SCAMMER - CHECK UY TÍN', 'ADMIN.VN', 'https://kiemtrakdv.com', '', 'DichVuRight.Com', '#1eeb66', '#eb1c1c', '<div><font color=\"#232323\"><br></font></div><p style=\"text-align: center; caret-color: rgb(35, 35, 35);\"><font color=\"#311873\"><span style=\"font-size: 22px;\"><b>CHECK TRƯỚC KHI GIAO DỊCH</b></span></font></p><h1 style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; font-size: 14px; color: rgb(35, 35, 35); padding: 0px; font-family: rb, sans-serif; text-align: center;\"><p style=\"margin-right: 0px; margin-bottom: 7px; margin-left: 0px; color: rgb(60, 64, 67); padding: 0px;\"><span style=\"padding: 0px; margin: 0px; color: rgb(0, 0, 0);\">Lưu ý: V<span style=\"padding: 0px; margin: 0px;\">ui Lòng Check Kĩ</span></span></p><p style=\"margin-right: 0px; margin-bottom: 7px; margin-left: 0px; padding: 0px;\"><span style=\"padding: 0px; margin: 0px;\"><font color=\"#157DEC\">★ ★ ★ ★ ★</font></span></p></h1><p style=\"text-align: center; caret-color: rgb(35, 35, 35); color: rgb(35, 35, 35);\" open=\"\" sans\",=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" -webkit-text-size-adjust:=\"\" 100%;=\"\" text-align:=\"\" center;\"=\"\"><span style=\"font-size: 16px;\"><br></span></p>', '<p>Helo</p>', '<br /><b>Notice</b>:  Undefined variable: token_tele in <b>/home/admincss/public_html/adminvietnam/cai-dat.php</b> on line <b>95</b><br />', '1', 'https://i.imgur.com/1HXdM1R.png', '', '', 'https://i.imgur.com/h50k2Eu.jpg', '', '0', ' <h1>              <strong>   </strong>    <strong>                      </strong>Giới Thiệu</h1>  <h2>Sự ra đời <?=$site_tenweb;?> :</h2>  <p>Mục đích mà mình muốn lập ra trang <strong>website</strong> này để cho các bạn có thể check admin dễ dàng hơn trong việc giao dịch đảm bảo sự <strong>hài lòng cho bên mua</strong> và <strong>thỏa mãn cho bên bán </strong>,cụ thể từng admin có mức <strong>quỹ bảo hiểm</strong> được phân bổ ,mức thế chấp ,lĩnh vực khác nhau trong các nền tảng mạng xã hội . Truy cập trang <strong>website</strong> lợi ích cho bạn có thể kiểm tra được <strong>admin chính hãng </strong>được <strong>Qũy bảo hiểm admin</strong> đảm bảo uy tín an toàn giao dịch dưới mọi hình thức . Khi xãy ra sự cố không mong muốn , số tiền quỹ bảo hiểm sẽ được phân chia hoàn trả lại cho những nạn nhân .</p>  <h2>Ý tưởng của mình:</h2>  <p><strong>Phân tích:</strong></p>  <ul> 	<li>Thuật toán Facebook luôn hạn chế việc tìm kiếm những thông tin, dữ liệu kiểu STK ngân hàng, Số CMT, SĐT….</li> 	<li>Bạn sẽ không thể tìm thấy kết quả gì khi search những từ khóa liên quan đến thông tin cá nhân trên Fb, trừ khi bạn là thành viên trong Gr có bài tố cáo đó, hoặc có một chút gì đó liên quan đến STK đã bị tố cáo đó . thì bạn mới có thể nhìn thấy bài bài phốt</li> 	<li>Cho dù bạn có phốt, tố cáo một ai đó lên các Group trên FB thì 1, 2 ngày sau Admin thường sẽ xóa bài đó của bạn, vì nội dung vi phạm chính sách, gây ảnh hưởng đến Group của họ. hoặc nếu admin không gỡ, thì kẻ lừa đảo bạn chỉ cần dùng một vài tut, trick fb là có thể khiến bài của bạn bị Facebook báo vi phạm vè gỡ ngay sau đó.</li> </ul>  <p><strong>Mục đích:</strong></p>  <ul> 	<li>Tạo ra một Website lưu trữ dữ liệu lừa đảo trên mxh mà không chịu bất kỳ hạn chế seach của một thuật toán nào trên Facebook</li> 	<li>Là nơi bạn có thể tố cáo kẻ lừa đảo, và phát tán thông tin kẻ lừa đảo đó lên Google, Facebook giúp người dùng có thể tìm kiếm 1 cách dễ dàng những thông tin lừa đảo</li> 	<li>Là nơi giới thiệu cho bạn biết những người chuyên làm dịch vụ trên mxh, link Fb chuẩn, thông tin chuẩn của một người làm dv nào đó.</li> 	<li>Là nơi lưu trữ bằng chứng lừa đảo, cung cấp góp phần nào thúc đẩy quá trình thu thập dữ liệu phục vụ cho công tác điều tra của “Cục An ninh mạng và phòng, chống tội phạm sử dụng công nghệ cao”</li> </ul>  <p><strong>Lời khuyên:</strong></p>  <ul> 	<li>Facebook thì có thể do bị hack rồi mang đi lừa đảo, hoặc dùng Facebook clone, Via, Fake trung gian….</li> 	<li>Chứng minh nhân dân, giấy tờ tùy thân có thể dùng Photoshop chỉnh sửa</li> 	<li>SĐT thì sim rác rất nhiều, không thiếu</li> 	<li>Chúng thậm chí có thể Fake cả 1 trang facebook tĩnh rồi quay lại video log acc, đọc tn cho bạn xem..</li> 	<li>Người thân nhắn tin chuyển tiền hộ vào 1 STK lạ thì đừng vội chuyển, hãy nhấc đt lên và gọi trực tiếp cho người thân để xác thực nhé ..!</li> </ul>  <p>Vậy nên đừng bao giờ tin những gì mà người đối diện đưa cho bạn xem qua trên màn hình máy tính. Mắt thấy tay sờ, tai nghe vẫn còn bị lừa, huống chi là mấy cái hình ảnh trên mạng. Chỉ có 1 thông tin duy nhất và chuẩn xác nhất mà chúng ta có thể xác định được kẻ lừa đảo là ai đó chính là <strong>“Số Tài Khoản Ngân Hàng”</strong> mà kẻ Scam dùng để nhận tiền.</p>  <h2>Hệ thống website bao gồm 4 Mục:</h2>  <ul> 	<li>Mục 1: Ô tìm kiếm <strong>“STK Ngân Hàng”</strong> kiểm tra dữ liệu Scam</li> 	<li>Mục 2: Nút <strong>“Gửi đơn tố cáo”</strong> những kẻ Scam</li> 	<li>Mục 3: Danh sách những <strong>“Tài khoản Scam cập nhật mới nhất”</strong> trong ngày</li> 	<li>Mục 4: “<strong>Chi tiết thông tin Scam”</strong> bao gồm: Chủ tài khoản, STK ngân hàng, Bằng chứng, TT người tố cáo, Link nguồn phốt</li> </ul>  <h2>Hoạt động dựa trên:</h2>  <ul> 	<li>Sự đóng góp hỗ trợ của mọi người trên MXH</li> 	<li>Lưu trữ thông tin chính là “<strong>Chủ tài khoản</strong>“, “<strong>STK Ngân hàng</strong>” của kẻ lừa đảo.</li> 	<li>Chức năng <strong><a href=\"/scam/create\">Tố cáo</a> </strong>để đưa thông tin của những kẻ lừa đảo lên website</li> 	<li>Chức năng tìm kiếm thông tin người giao dịch dựa theo  <strong>“STK Ngân hàng”</strong></li> </ul>  <p>Các bạn hãy hình thành cho mình thói quen <strong>“Kiểm tra STK Ngân hàng, SĐT “</strong> trên website <strong><a href=\"/\"><?=$site_tenweb;?></a> </strong>để tránh bị Scam, mất tiền oan các bạn nhé….!</p>  <ol> 	<li><strong>Checkscam.info</strong> là website để người dùng<strong> tố cáo & kiểm tra những dữ liệu Scam</strong> được chia sẻ bởi nhiều người dùng trong cộng đồng <strong>MXH Facebook</strong></li> 	<li>Những bài do Admin đăng đều có Link nguồn phốt trên Facebook, và Profile người đăng phốt</li> 	<li>Những bài đăng do thành viên tố cáo thì <strong>người đăng nội dung tố cáo sẽ chịu trách nhiệm</strong> về tính xác thực của nội dung mình đăng lên.</li> 	<li>Chỉ có SĐT tố cáo nằm ở mục liên hệ của bài phốt, nhắn tin SMS cho admin mới có thể xóa được đơn tố cáo</li> 	<li>Website luôn luôn có khâu <strong>kiểm chứng với những nội đăng lên</strong>, nhưng <strong>không thể chắc chắn 100%</strong> thông tin là hoàn toàn chính xác, Vậy nên người bị tố cáo có thể<strong> <a href=\"/\">Liên Hệ</a></strong> với người tố cáo hoặc Admin để được giải quyết</li> </ol>  <h2>Lời muốn nói:</h2>  <ul> 	<li><strong>Mọi thứ trên Website đều miễn phí</strong>. Nếu nhờ website bạn đã có lần <strong>Phát hiện và né tránh được Scam</strong> hoặc giúp ích 1 phần nào đó cho bạn<strong>. </strong>Hãy <strong>ủng hộ mình </strong>bằng những <strong>chia sẻ, gim nhóm, gửi bài tố cáo, gửi data scam.. </strong>như vậy sẽ giúp được cộng đồng nhiều hơn… Cám ơn. Cám ơn các bạn rất nhiều”</li> 	<li><strong>Website phát triển</strong> phần lớn <strong>nhờ vào sự ủng hộ </strong>và <strong>truyền thông</strong> của các bạn <strong>Admin Group.</strong></li> 	<li><strong>Những AE làm DV uy tín được mình tin tưởng và giới thiệu</strong> trên Website có thể <strong>ủng hộ</strong> mình bằng những bài pots<strong> Giới thiệu website</strong> với ae bạn bè trên<strong> FB cá nhân</strong> hoặc <strong>Group ae quản lý</strong> .. Mình cám ơn!</li> 	<li>Mình tạo ra website, và mình cũng hiểu những hạn chế, điểm yếu của nó. Mình mong các <strong>AE cao thủ trong giới Coder, MMO, Trick FB, bên công an, ban ngành các cấp</strong>…  ủng hộ mình, ủng hộ website để loại bỏ những thành phần K làm mà đòi có ăn, Scam, Lừa đảo trên mxh.</li> 	<li>Website tạo ra dựa trên ý tưởng giúp ích cho cộng đồng xanh sạch, vậy nên mong mình mọi người cùng xây dựng chứ <strong>đừng sân si, phá hoại</strong></li> 	<li>Nội dung trên website được kiểm duyệt dựa trên kinh nghiệm phân tích của mình nên vẫn sẽ có thể có những sai sót, nhầm lẫn, Vậy nên mọi vấn đề về sai sót, nhầm lẫn thông tin các bạn vui lòng liên hệ với mình để được giải quyết</li> 	<li><strong><?=$site_tenweb;?></strong> tự tạo ra <strong>lợi nhuận</strong> và dùng chính<strong> lợi nhuận</strong> đó để <strong>duy trì website</strong> và <strong>trả tiền cho CTV thu thập dữ liệu lừa đảo</strong> bổ sung vào data</li> 	<li>Cam kết 100% Code website wp đơn giản, dễ sử dụng. <strong>không yêu cầu, thu thập, lưu trữ</strong> <strong>bất kì thông</strong> </li> 	<li><strong>ADMIN:  </strong>: <a href=\"https://t.me/Cardvip247dev\">Văn Khánh </a></li> </ul>', ' <h1>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;ĐIỀU KHOẢN</h1>  <h3><strong>1. Quỹ Bảo Hiểm <!--?=$site_tenweb;?--></strong></h3>  <ul> 	<li> 	<p><strong>Nhóm GDV GDTG bảo hiểm từ 500.000đ trở lên phí duy trì không phát sinh , số lượng tuyển giới hạn .</strong></p> 	</li> 	<li><strong>Nhóm các dịch vụ Trung Gian số lượng nhiều trong ngày - Đổi Tiền , cung cấp các dịch vụ Mua Bán&nbsp; Phí tạo link BH 10k/1link</strong>&nbsp;Các tháng về sau sẽ không phải đóng thêm bất kỳ một khoản phí dv nào nữa. Time cam kết duy trì BH là 5 tháng (rút trước 5 tháng -80%, rút sau 5 tháng hoàn 100%). thay đổi thông tin trong link BH phí<strong>&nbsp;10.000đ/1 lần update</strong></li> 	<li><strong>Điều kiện để được tham gia BH</strong> 	<ul> 		<li>Bạn phải là người có kinh nghiệm làm nghề, có uy tín trong gr, cộng đồng, fan</li> 		<li>Bạn phải chưa từng bị phốt trên cộng đồng mạng về bất cứ hình thức liên quan đến tiền sử đã từng scam&nbsp;</li> 	</ul> 	</li> 	<li><strong>Đóng BH bạn cần cung cấp những thông tin sau:</strong></li> </ul>  <ul> 	<li> 	<ul> 		<li>1 ảnh CMND, căn cước mặt trước, sau (rõ nét)</li> 		<li>Video 5s quay mặt, tay cầm cmnd (rõ nét)</li> 		<li>Địa chỉ thường trú</li> 		<li>1 ảnh đại diện</li> 		<li>1 ảnh bìa</li> 		<li>Zalo, SĐT</li> 		<li>ID Facebook</li> 		<li>Các DV cung cấp</li> 		<li>Các STK đang sử dụng</li> 		<li>Nếu bạn đủ điều kiện liên hệ gdvmmo24h.info<a href=\"https://gdvmmo24h.info\"> tại đây</a></li> 	</ul> 	</li> 	<li><strong>Nghiêm cấm</strong>&nbsp;việc&nbsp;<strong>lợi dụng uy tín BH Admin</strong>&nbsp;để mở web kêu gọi&nbsp;<strong>đóng góp, thu cọc, bảo hiểm, Q/c</strong>&nbsp;những dv vi phạm pháp luật&nbsp;</li> 	<li><strong>GDVMMO24H xin từ chối bảo hiểm &amp;&nbsp;</strong><strong>không bảo hiểm</strong>&nbsp;cho những&nbsp;<strong>dịch vụ vi phạm pháp luật.&nbsp;</strong>Các bạn sẽ phải tự chịu trách nhiệm với những thiệt hại nếu cố tình tham gia mua bán giao dịch, sử dụng những dịch vụ vi phạm pháp luật</li> 	<li><strong>Quỹ bảo hiểm&nbsp;</strong>sẽ dùng để&nbsp;<strong>cam kết</strong>&nbsp;<strong>uy tín, tạo niềm tin</strong>&nbsp;với khách hàng cho&nbsp;<strong>dịch vụ mà bạn đăng ký</strong>. Và dùng để&nbsp;<strong>hoàn trả cho khách hàng khi bạn có dấu hiệu Scam.</strong></li> 	<li><strong>Tạo Quỹ Bảo Hiểm&nbsp;</strong>đồng nghĩa với việc bạn đồng ý “khi có vấn đề tranh chấp sảy ra giữa “<strong>Người bán dịch vụ</strong>” &amp; “<strong>Người mua dịch vụ</strong>” trên website thì <strong>Admin.vn</strong>&nbsp;sẽ là người phân xử và có 100% quyền quyết định đúng sai”.</li> 	<li><strong>Rút Bảo Hiểm:&nbsp;</strong>người rút bh cần&nbsp;<strong>Post 1 bài</strong>&nbsp;thông báo&nbsp;trên trang&nbsp;<strong>FB cá nhân</strong>&nbsp;với nội dung&nbsp;<strong>“…… xin rút bảo hiểm tại Admin.vn&nbsp;– Ngày ……”</strong>.&nbsp; Yêu cầu&nbsp;<strong>rút tiền bảo hiểm</strong>&nbsp;của bạn sẽ được thực hiện sau<strong>&nbsp;14 ngày.&nbsp;</strong>Và sẽ bị&nbsp;<strong>Treo BH</strong>&nbsp;nếu có sảy ra&nbsp;<strong>tranh chấp hay dấu hiệu Scam</strong>.</li> 	<li>Để tạo ra một cộng đồng uy tín &amp; chất lương,<strong>&nbsp;Admin</strong>&nbsp;hoàn toàn có quyền&nbsp;<strong>đơn phương chấm dứt hợp tác</strong>,&nbsp;<strong>hoàn trả bảo hiểm</strong>&nbsp;nếu&nbsp;<strong>Dịch vụ</strong>&nbsp;của bạn&nbsp;<strong>không đảm bảo chất lượng&nbsp;</strong>và<strong>&nbsp;gây ra nhiều tranh cãi</strong></li> 	<li>Mọi điều khoản được đưa ra trên <strong>Admin.vn&nbsp;</strong>nhằm&nbsp;<strong>bảo vệ người mua</strong>, mang lại&nbsp;<strong>uy tín cho người bán</strong>&nbsp;và tạo ra một môi trường cộng đồng mua bán lành mạnh và minh bạch nhất.</li> </ul>  <h3><strong>2. Quy trình giải quyết của <!--?=$site_tenweb;?--> :</strong></h3>  <ul> 	<li><strong>Người tố cáo:</strong>  	<ul> 		<li>Bài tố cáo phải có bằng chứng đủ để tố cáo. ít nhất là 1 ảnh bill chuyển khoản và 1, vài ảnh đoạn chát. Phần nội dung tố cáo hãy trình bày để admin hiểu về sự việc của bạn. Phần Zalo liên hệ phải điền đúng Zalo của bạn, vì chỉ có bạn mới là người có thể gỡ bỏ bài tố cáo đó</li> 		<li>Để yêu cầu gỡ bỏ bài mà bạn đã tố cáo, bạn vui lòng ib cho Admin gửi&nbsp;<strong>“Link bài tố cáo”</strong>&nbsp;,&nbsp;<strong>“Lý do gỡ bỏ”</strong>&nbsp;và&nbsp;<strong>“Số Zalo liên hệ trong bài tố cáo đó”</strong></li> 	</ul> 	</li> 	<li><strong>Người kháng cáo:</strong> 	<ul> 		<li>Để kháng cáo một bài tố cáo nhầm lẫn, sai sự thật, bạn vui lòng ib cho Admin gửi&nbsp;<strong>“Link bài tố cáo”</strong>&nbsp;&amp; “<strong>Lý do bạn kháng cáo”</strong></li> 	</ul> 	</li> 	<li><strong>Đối với các box giao dịch:</strong> 	<ul> 		<li>Việc trong box phân giải thế nào là việc của GDV xử lý (mỗi gdv có 1 cách xử lý khác nhau, box của gdv nào thì theo luật của gdv đó). Admin chỉ tham gia khi giao dịch viên đó Scam</li> 	</ul> 	</li> </ul>  <h3><strong>3. Lợi ích khi tạo quỹ Bảo Hiểm</strong></h3>  <ul> 	<li>Link Bảo Hiểm, là bằng chứng để bạn cam kết sự uy tín trong dịch vụ của các bạn với khách hàng</li> 	<li>Được hiển thị trong DS “những dịch vụ uy tín” của Admin</li> 	<li>Được tiếp cận với 5.000 -7.500 người mỗi ngày đều là dân mua bán online, MMO… đến từ Google và Facebook, các Group….</li> 	<li>Được hưởng lợi ích uy tín từ sự ảnh hưởng thương hiệu của Checkscam trong giới mua bán, cộng đồng mạng Online</li> </ul>  <h3><strong>4. Lợi ích cho người dùng website</strong></h3>  <ul> 	<li>Người dùng có thể đọc, biết &amp; cập nhật được tình trạng Scam, lừa đảo mỗi ngày diễn ra nhiều như thế nào</li> 	<li>Được biết đến những câu chuyện, kiểu cách, cách thức mà bọn lừa đảo hay sử dụng để chiếm đoạt tài sản người dùng</li> 	<li>Được tư vấn, giới thiệu, biết đến và hỗ trợ sử dụng những dịch vụ tốt nhất, tránh những sai lầm k đáng có khi mua bán online</li> 	<li><strong>Được Admin bảo vệ quyền lợi và lợi ích khi</strong>&nbsp;sử dụng dịch vụ đã đóng quỹ bảo hiểm MMO<strong>:</strong> 	<ul> 		<li>Admin.vn chỉ giải quyết bảo hiểm khi bạn&nbsp;<strong>“giao dịch trực tiếp”</strong>&nbsp;với người đóng BH tại checkscam.</li> 		<li>Bạn sẽ được bảo vệ quyền lợi khi sảy ra tranh chấp, được hỗ trợ đền bù&nbsp;<strong>(Số tiền được đền bù sẽ bằng tổng số tiền còn trong quỹ bảo hiểm của người đó chia cho số người bị Scam theo %)</strong></li> 	</ul> 	</li> </ul>  <h3><strong>5. Lợi ích cho những người tố cáo Scam, lừa đảo</strong></h3>  <ul> 	<li>Đăng phốt trên các Group Facebook thường sẽ bị Admin Group Xóa do nội dung vi phạm chính sách FB. Để đăng phốt mà không bao giờ bị xóa bài thì hãy đăng lên Admin</li> 	<li>Người bị Scam có thêm cơ hội lấy lại được số tiền đã bị mất, lừa đảo</li> 	<li>Được tố cáo &amp; lưu trữ thông tin kẻ đã lừa đảo bạn một cách lâu nhất, khi cần tìm search là thấy</li> 	<li>Được liên kết với những người cùng bị lừa bởi 1 tên lừa đảo để tố cáo lên pháp luật</li> </ul>  <h3><strong>6. Điều khoản về người và nội dung tố cáo:</strong></h3>  <ul> 	<li>Bạn đồng ý rằng bài báo cáo của bạn sẽ được chia sẻ thông tin cho các bên thứ ba bao gồm Checkscam và các tổ chức, cá nhân khác, mục đích để ngăn chặn lừa đảo tái diễn</li> 	<li>Bạn đồng ý rằng bạn chịu trách nhiệm trước pháp luật, nếu như bạn truyền bá các thông tin sai lệch và phỉ báng người khác.<br> 	Khi cần, bạn phải có trách nhiệm tham gia vào quá trình xác minh để chứng thực vụ lừa đảo</li> 	<li>Bạn đồng ý nhận thông tin về việc nếu bên lừa đảo yêu cầu xóa bài và cam kết giải quyết, đền bù thiệt hại.</li> 	<li>Bạn đồng ý rằng Checkscam được phép tiếp quản thông tin của người viết bài báo cáo lừa đảo và kẻ gian, bao gồm thông tin cá nhân (tên, số điện thoại, số tài khoản, ID, v.v.) để hỗ trợ ngăn chặn sự tái diễn hành vì lừa đảo, cũng như khắc phục thiệt hại cho nạn nhân.</li> 	<li>Nếu bạn vi phạm các điều khoản của thỏa thuận, bạn có thể bị phạt. 	<ul> 		<li>Làm tổn hại đến uy tín của người khác bằng cách vu khống qua hệ thống mạng thông tin.</li> 		<li>Viết bài tố cáo do có tư thù cá nhân và mục đích xấu khác.</li> 		<li>Đây có thể được coi là hành vi phỉ báng, vu khống và cản trở hoạt động kinh doanh. Theo đó bạn có thể bị phạt cả về án dân sự và hình sự.</li></ul></li> 	 </ul>');

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `money` varchar(255) CHARACTER SET armscii8 COLLATE armscii8_general_ci NOT NULL,
  `ly_do` text DEFAULT NULL,
  `status` varchar(32) NOT NULL,
  `sdt` text DEFAULT NULL,
  `ngan_hang` text DEFAULT NULL,
  `stk` text DEFAULT NULL,
  `hoten_np` text DEFAULT NULL,
  `sdt_np` text DEFAULT NULL,
  `link_report` text DEFAULT NULL,
  `linkfb` text DEFAULT NULL,
  `code` text DEFAULT NULL,
  `loai` varchar(255) CHARACTER SET armscii8 COLLATE armscii8_general_ci NOT NULL,
  `view` varchar(225) DEFAULT NULL,
  `ngay` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `ticket`
--

INSERT INTO `ticket` (`id`, `username`, `money`, `ly_do`, `status`, `sdt`, `ngan_hang`, `stk`, `hoten_np`, `sdt_np`, `link_report`, `linkfb`, `code`, `loai`, `view`, `ngay`) VALUES
(18, 'duykhanh.dev', '12212', 'SCAM WEB SHOP , NHẬN TIỀN BLOCK AE NÉ ', 'scam', '0707527845', 'Momo', '0707527845', 'Admin', '093838373', NULL, 'https://facebook.com/duykhanhdepzai', 'dang-minh-kiet', 'web', '449', '15-10-2023'),
(41, 'dichvuvn', '1212', 'duykahnhdepzaivcl', 'scam', '2939239', 'MBBANK', 'ccc', 'cc', 'cc', 'ccc', NULL, 'hmm', 'web', '22', '12-12-2023'),
(42, 'toiuytin', '121212', 'đẹp zai quá nên scam', 'scam', '0978009289', 'TPBANK', '11818112007', 'bố là duy khánh', '242', 'cc', NULL, 'duykhanhdepzaivcl', 'web', '17', '12-12-2023'),
(43, 'checkscam', '4343', 'cc', 'scam', '0559818207', 'VIETCOMBANK', '0984487037', 'coed', '33', '33', NULL, 'd', 'web', '9', '12-12-2023'),
(44, 'adminvn', '54545', 'SCAM WEB SHOP , NHẬN TIỀN BLOCK AE NÉ ', 'scam', '0707527845', 'Momo', '0707527845', 'Admin', '093838373', NULL, '', 'dang-minh-kiet', 'web', '449', '15-10-2023'),
(45, 'kdvmm', '454545', 'duykahnhdepzaivcl', 'scam', '2939239', 'MBBANK', 'ccc', 'cc', 'cc', 'ccc', NULL, 'hmm', 'web', '22', '12-12-2023'),
(46, 'admincs', '54545', 'đẹp zai quá nên scam', 'scam', '0978009289', 'TPBANK', '11818112007', 'bố là duy khánh', '242', 'cc', NULL, 'duykhanhdepzaivcl', 'web', '17', '12-12-2023'),
(47, 'checkaz', '54545456', 'cc', 'scam', '0559818207', 'VIETCOMBANK', '0984487037', 'coed', '33', '33', NULL, 'd', 'web', '9', '12-12-2023'),
(48, 'baohim', '254325', 'SCAM WEB SHOP , NHẬN TIỀN BLOCK AE NÉ ', 'scam', '0707527845', 'Momo', '0707527845', 'Admin', '093838373', NULL, '', 'dang-minh-kiet', 'web', '449', '15-10-2023'),
(49, ' cc/zz', '65234', 'duykahnhdepzaivcl', 'scam', '2939239', 'MBBANK', 'ccc', 'cc', 'cc', 'ccc', NULL, 'hmm', 'web', '22', '12-12-2023'),
(50, 'duykhanhdepzaivcl.vn', '7632352345', 'đẹp zai quá nên scam', 'scam', '0978009289', 'TPBANK', '11818112007', 'bố là duy khánh', '242', 'cc', NULL, 'duykhanhdepzaivcl', 'web', '17', '12-12-2023'),
(51, 'toiuytinzz', '645645', 'cc', 'scam', '0559818207', 'VIETCOMBANK', '0984487037', 'coed', '33', '33', NULL, 'd', 'web', '9', '12-12-2023'),
(52, 'Đặng Minh Kiệt ', '54352424', 'SCAM WEB SHOP , NHẬN TIỀN BLOCK AE NÉ ', 'scam', '0707527845', 'Momo', '0707527845', 'Admin', '093838373', NULL, '', 'dang-minh-kiet', 'scam', '449', '15-10-2023'),
(53, ' cc', '56563424', 'duykahnhdepzaivcl', 'scam', '2939239', 'MBBANK', 'ccc', 'cc', 'cc', 'ccc', NULL, 'hmm', 'scam', '22', '12-12-2023'),
(54, 'duykhanhdepzaivcl', '77777', 'đẹp zai quá nên scam', 'scam', '0978009289', 'TPBANK', '11818112007', 'bố là duy khánh', '242', 'cc', NULL, 'duykhanhdepzaivcl', 'scam', '17', '12-12-2023'),
(55, 'đ', '6666666', 'cc', 'scam', '0559818207', 'VIETCOMBANK', '0984487037', 'coed', '33', '33', NULL, 'd', 'scam', '9', '12-12-2023'),
(57, 'https://checkscam.vn', '1000000', 'cccc', 'scam', '4444444444433', 'VCB', '0984487037', 'bố là duy khánh', '44', '', 'https://www.facebook.com/tgadminuytin', 'checkscamvn', 'web', '8', '09-04-2024'),
(58, 'https://admin.vn', '111,111,111', 'dddd', 'scam', '0978009289', 'VTB', '0984487037', 'ccc', '1313131313', '', 'https://www.facebook.com/Thanhcute2409', 'adminvn', 'web', '9', '09-04-2024');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(32) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `code` varchar(32) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `password` varchar(32) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `code`, `password`) VALUES
(1, 'ADMIN', 'ADMIN', 'ADMIN');

-- --------------------------------------------------------

--
-- Table structure for table `usersctv`
--

CREATE TABLE `usersctv` (
  `id` int(11) NOT NULL,
  `username` varchar(32) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `password` varchar(32) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `usersctv`
--

INSERT INTO `usersctv` (`id`, `username`, `password`) VALUES
(1, 'dichvuright', 'dichvuright');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bangchung`
--
ALTER TABLE `bangchung`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `dichvu`
--
ALTER TABLE `dichvu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dttc`
--
ALTER TABLE `dttc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lienhe`
--
ALTER TABLE `lienhe`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `loaiscam`
--
ALTER TABLE `loaiscam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `usersctv`
--
ALTER TABLE `usersctv`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bangchung`
--
ALTER TABLE `bangchung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=435;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `dichvu`
--
ALTER TABLE `dichvu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dttc`
--
ALTER TABLE `dttc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `lienhe`
--
ALTER TABLE `lienhe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loaiscam`
--
ALTER TABLE `loaiscam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usersctv`
--
ALTER TABLE `usersctv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
