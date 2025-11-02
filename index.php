<?php require_once ('include/head.php'); ?>
<title><?=$site_mota;?></title>
 <style>
    /* Tùy chỉnh ảnh nền cho modal */
    .custom-modal-bg {
      background-image: url('<?=$site['thumb_model'];?>');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center center;
      /* Thêm độ mờ nếu bạn muốn */
      /* opacity: 0.7; */
    }
  </style>
  <style>
    @keyframes colorTransition {
      0% { color: red; }
      25% { color: orange; }
      50% { color: yellow; }
      75% { color: green; }
      95% { color: blue; }
    }

    .color-changing-text {
      animation: colorTransition 5s infinite; /* 5s là thời gian của mỗi chu kỳ chuyển đổi, infinite để lặp lại vô hạn */
    }
  </style>
  
<?php require_once ('include/nav.php');
$don = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `ticket` WHERE `status` = 'scam' ")) ['COUNT(*)'];
?>
<?php
    $baotri = $site['baotri'];
    if($baotri > 0){
        echo "<br><p><strong><center>Website Đang Được Bảo Trì</center></strong></p>";
        echo "<p><strong><center>Vui Lòng Không Truy Cập Website Trong 30p Nữa!!</p></strong></center>";
    }
?>
<body class="" style=""><div id="main" class="main">
    <div class="section-gap section-intro">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading">
                        <div class="title text-center" data-aos="fade-down" data-aos-delay="200">
                            KIỂM TRA &amp; TỐ CÁO SCAMMER
                        </div>
                        <div class="line" data-aos="fade-down" data-aos-delay="200"></div>
                        <div class="desc text-center" data-aos="fade-down" data-aos-delay="300">
                            <p>Kiểm Tra <strong>"SĐT, STK Ngân Hàng, Tên..."</strong> Trước Khi Giao Dịch Bằng Cách Nhập Thông Tin Vào <strong>"Thanh Tìm Kiếm"</strong></p>
                            <a href="https://<?=$_SERVER['HTTP_HOST']?>/trust-services"><strong>"Check Ở Đây Trước Khi Giao Dịch"</strong></a>
                        </div>
                    </div>
                </div>
                <div class="col-12" data-aos="fade-down" data-aos-delay="500">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-12">
                            <form method="POST" action="/search/scam">
                    <div class="form-group position-relative">
                        <input type="text" class="form-control" name="scam"
                               placeholder="Nhập Sđt Ngân Hàng & Kiểm Tra ">
                                                           <button type="submit">
                            <i class="fa-solid fa-magnifying-glass"  style="color: red"></i>
                        </button>
                    </div>
                     <marquee><h6 style="color: #157DEC">Hiện Nay Có Rất Nhiều Website Giả Mạo Vui Lòng Check Kỹ Trước Khi Giao Dịch!</h6></marquee>
                                <div class="cscam text-center mb-3">
                                    <a href="/scam/create" class="btn-theme btn-theme_primary" style="color: white">
                        <b>GỬI TỐ CÁO LỪA ĐẢO</b>
                    </a>
                    <a href="/trust-services" class="btn-theme btn-theme_success" style="color: white">
                       <b>CHECK QUỸ BẢO HIỂM</b>
                                    </a>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-6" data-aos="fade-down" data-aos-delay="600">
                            <div class="text-center gif">
                                <img src="<?=$site['banner'];?>" alt="ADMIN VIETNAM" class="w-100 img-fluid h-auto" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12" data-aos="fade-down" data-aos-delay="700">
                        <div class="section-heading">
                    <div class="title">
                        <font  style="color: red"><?=$don; ?> SCAM BỊ TỐ CÁO: <?=date('d/m/Y'); ?></font>
                    </div>
                        </div>
                        <div class="col-12" data-aos="fade-down" data-aos-delay="800">
    <div class="row align-items-center justify-content-center">
        <div class="col-lg-6">
            <div class="cscam text-center mb-3">
                <ul class="nav nav-tabs tab-theme" role="tablist">
                    <li class="nav-item">
                        <a id="all-tab" class="nav-link active" data-toggle="tab" href="#nav-0" role="tab" aria-controls="nav-0" aria-selected="true">
                            Tất Cả
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#nav-1" role="tab" aria-controls="nav-1" aria-selected="false">
                            SCAMER
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#nav-2" role="tab" aria-controls="nav-2" aria-selected="false">
                            WEBSITE SCAM
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="tab-content">
    <div class="tab-pane fade active show" id="nav-0" role="tabpanel" aria-labelledby="nav-0-tab">
        <div class="container">
        <div class="scam-tn">
            <div class="scam-list">
                <?php
                $query = "SELECT * FROM `ticket` WHERE `status` = 'scam' ORDER BY `id` DESC LIMIT 0, 8";
                $result = $ketnoi->query($query);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="scam-item d-flex align-items-center py-3 px-4 border bg-white" style="border-radius: 17px; margin-bottom: 9px" data-aos="zoom-in" data-aos-delay="100">
                            <div class="scam-title" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <span class="scam-title_icon">
                                    <iconify-icon icon="twemoji:warning" width="16" height="16"></iconify-icon>
                                </span>
                                <a href="/scams/<?=$row['code']; ?>.html" class="scam-title_link" style="color: black; margin-right: 1px;">
                                    <?=$row['username']; ?> -
                                </a>
                                <span class="scam-title_icon ml-2">
                                <i class="fas fa-money-bill-alt" style="color: #85bb65"></i> 
                                <a><strong><?=$row['money'];?> VNĐ</strong></a>
                                 </span>
                            </div>
                            <div class="scam-info ml-auto">
                                <span class="scam-info_time">
                                    <iconify-icon icon="fluent-emoji:calendar" width="16" height="16"></iconify-icon>
                                    <?=$row['ngay']; ?>
                                </span>
                                <span class="scam-info_phone">
                                   <iconify-icon icon="twemoji:bank" width="16" height="16"></iconify-icon>
                                    <?=$row['ngan_hang']; ?>: <?=$row['stk']; ?>
                                </span>
                                <span class="scam-info_eye">
                                   <iconify-icon icon="carbon:view-filled" width="16" height="16"></iconify-icon>
                                    <?=$row['view']; ?>
                                </span>
                            </div>
                        </div>
                <?php 
                    } 
                } 
                ?>
            </div>
        </div>
    </div>
    </div>

    <div class="tab-pane fade" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
<div class="container">
    <div class="scam-tn">
        <div class="scam-list">
            <?php
            $dichvurightt = 'scam';
            $query = "SELECT * FROM `ticket` WHERE `loai` = '$dichvurightt' AND `status` = 'scam' ORDER BY `id` DESC LIMIT 0, 8";
            $result = $ketnoi->query($query);
            if ($result->num_rows > 0) {
                while ($scam = $result->fetch_assoc()) {
            ?>
                    <div class="scam-item d-flex align-items-center py-3 px-4 border bg-white" style="border-radius: 17px; margin-bottom: 9px" data-aos="zoom-in" data-aos-delay="100">
                        <div class="scam-title" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <span class="scam-title_icon">
                                <iconify-icon icon="twemoji:warning" width="16" height="16"></iconify-icon>
                            </span>
                            <a href="/scams/<?=$scam['code']; ?>.html" class="scam-title_link" style="color: black; margin-right: 1px;">
                                <?=$scam['username']; ?> -
                            </a>
                            <span class="scam-title_icon ml-2">
                                <i class="fas fa-money-bill-alt" style="color: #85bb65"></i> 
                                <a><strong><?=$scam['money'];?> VNĐ</strong></a>
                                 </span>
                        </div>
                        <div class="scam-info ml-auto">
                            <span class="scam-info_time">
                               <iconify-icon icon="fluent-emoji:calendar" width="16" height="16"></iconify-icon>
                                <?=$scam['ngay']; ?>
                            </span>
                            <span class="scam-info_phone">
                               <iconify-icon icon="twemoji:bank" width="16" height="16"></iconify-icon>
                                <?=$scam['ngan_hang']; ?>: <?=$scam['stk']; ?>
                            </span>
                            <span class="scam-info_eye">
                               <iconify-icon icon="carbon:view-filled" width="16" height="16"></iconify-icon>
                                <?=$scam['view']; ?>
                            </span>
                        </div>
                    </div>
            <?php 
                } 
            } 
            ?>
        </div>
    </div>
</div>

    </div>

    <div class="tab-pane fade" id="nav-2" role="tabpanel" aria-labelledby="nav-2-tab">
    <div class="container">
    <div class="scam-tn">
        <div class="scam-list">
            <?php
            $dichvurightt = 'web';
            $query = "SELECT * FROM `ticket` WHERE `loai` = '$dichvurightt' AND `status` = 'scam' ORDER BY `id` DESC LIMIT 0, 8";
            $result = $ketnoi->query($query);
            if ($result->num_rows > 0) {
                while ($web = $result->fetch_assoc()) {
            ?>
                    <div class="scam-item d-flex align-items-center py-3 px-4 border bg-white" style="border-radius: 17px; margin-bottom: 9px" data-aos="zoom-in" data-aos-delay="100">
                        <div class="scam-title" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <span class="scam-title_icon">
                                <iconify-icon icon="pepicons-pop:internet"  style="color: #cd2d2d"></iconify-icon>
                            </span>
                            <a href="/scams/<?=$web['code']; ?>.html" class="scam-title_link" style="color: black; margin-right: 1px;">
                                <?=$web['username']; ?> -
                            </a>
                            <span class="scam-title_icon ml-2">
                                <i class="fas fa-money-bill-alt" style="color: #85bb65"></i> 
                                <a><strong><?=$web['money'];?> VNĐ</strong></a>
                                 </span>
                        </div>
                        <div class="scam-info ml-auto">
                            <span class="scam-info_time">
                                <iconify-icon icon="fluent-emoji:calendar" width="16" height="16"></iconify-icon>
                                <?=$web['ngay']; ?>
                            </span>
                            <span class="scam-info_phone">
                                <iconify-icon icon="twemoji:bank" width="16" height="16"></iconify-icon>
                                <?=$web['ngan_hang']; ?>: <?=$web['stk']; ?>
                            </span>
                            <span class="scam-info_eye">
                               <iconify-icon icon="carbon:view-filled" width="16" height="16"></iconify-icon>
                                <?=$web['view']; ?>
                            </span>
                        </div>
                    </div>
            <?php 
                } 
            } 
            ?>
        </div>
    </div>
</div>
</div>
    </div>


            <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="900">
    <a href="/scams" class="btn-theme btn-theme_primary" style="color: white">
        <b>XEM CHI TIẾT CÁC ĐƠN TỐ CÁO</b>
    </a>
</div>
        </div>
    </div>
     
       <div class="section-gap section-service">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading">
                        <div class="title" data-aos="fade-up" data-aos-delay="100">
                            Dịch Vụ Nổi Bật
                        </div>
                        <div class="line" data-aos="fade-up" data-aos-delay="100"></div>
                        <div class="desc" data-aos="fade-up" data-aos-delay="100">
                            Các tin tức nổi bật về tình trạng scam hiện nay. Hãy đọc tin tức để phòng hờ các kẻ xấu lợi
                            dụng scam
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="row row-col-10">
                                                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-card">
                                <div class="service-bg_main"></div>
                                <div class="service-bg_before"></div>
                                <div class="service-bg_after"></div>
                                <div class="service-icon">
                                    <iconify-icon icon="emojione-monotone:magnifying-glass-tilted-right"></iconify-icon>
                                </div>
                                <div class="service-content">
                                    <a href="/" class="service-content_title">
                                        Kiểm Tra Lừa Đảo
                                    </a>
                                    <div class="service-content_desc">
                                        Bạn chỉ cần nhập SDT, STK ngân hàng, thông tin của scammer vào trong ô tìm kiếm sẽ được phơi bày
                                    </div>
                                </div>
                                <div class="service-action">
                                    <a href="/" class="btn-theme btn-theme_white">
                                        Truy Cập
                                        <span></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                                                    <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-card">
                                <div class="service-bg_main"></div>
                                <div class="service-bg_before"></div>
                                <div class="service-bg_after"></div>
                                <div class="service-icon">
                                   <iconify-icon icon="ph:seal-warning-fill"></iconify-icon>
                                </div>
                                <div class="service-content">
                                    <a href="/scam/create" class="service-content_title">
                                        Tố cáo lừa đảo
                                    </a>
                                    <div class="service-content_desc">
                                        Bạn muốn tố cáo một ai đó đang lừa đảo bạn ,đã đủ chứng cứ để kẻ lừa đảo phải chịu hình phạt
                                    </div>
                                </div>
                                <div class="service-action">
                                    <a href="/scam/create" class="btn-theme btn-theme_white">
                                        Tố cáo
                                        <span></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                                                    <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                            <div class="service-card">
                                <div class="service-bg_main"></div>
                                <div class="service-bg_before"></div>
                                <div class="service-bg_after"></div>
                                <div class="service-icon">
                                    <iconify-icon icon="eos-icons:admin"></iconify-icon>
                                </div>
                                <div class="service-content">
                                    <a href="/trust-services" class="service-content_title">
                                        Check quỹ bảo hiểm
                                    </a>
                                    <div class="service-content_desc">
                                        Check quỹ bảo hiểm được Admin VietNam đảm bảo xác nhận uy tín trên từng giao dịch
                                    </div>
                                </div>
                                <div class="service-action">
                                    <a href="/trust-services" class="btn-theme btn-theme_white">
                                        Xem Ngay
                                        <span></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                                                    <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                            <div class="service-card">
                                <div class="service-bg_main"></div>
                                <div class="service-bg_before"></div>
                                <div class="service-bg_after"></div>
                                <div class="service-icon">
                                  <iconify-icon icon="streamline:web-solid"></iconify-icon>
                                </div>
                                <div class="service-content">
                                    <a href="https://dichvugiare.net" class="service-content_title">
                                       DICHVUGIARE.NET
                                    </a>
                                    <div class="service-content_desc">
                                        Tất cả các mã nguồn được kiểm tra kỹ lưỡng trước khi được đưa lên nền tảng của chúng tôi, đảm bảo tính ổn định và bảo mật.
                                    </div>
                                </div>
                                <div class="service-action">
                                    <a href="https://dichvugiare.net" class="btn-theme btn-theme_white">
                                        Mua Ngay
                                        <span></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                                                </div>
                </div>
            </div>
        </div>
    </div>
    </div></b>
        <div class="section-gap section-article">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-heading">
                            <div class="title" data-aos="fade-up" data-aos-delay="300">
                                <b><font>TIN TỨC NỔI BẬT</font></b>
                            </div>
                        </div>
                    <div class="col-12">
                        <div class="row row-col-10">
                        <?php
$result = mysqli_query($ketnoi, "SELECT * FROM `news` WHERE `status` = 'hoantat' ORDER BY id desc limit 0, 10");
while ($row = mysqli_fetch_assoc($result))
{ ?>
                                                        <div class="col-12 col-sm-6 col-lg-3">
                                <a href="/news/<?=$row['link']; ?>" class="article-card card">
                                    <div class="card-header">
                                        <img src="<?=$row['image-news']; ?>"
                                             class="mw-100 image-cover transition-default">
                                    </div>
                                    <div class="card-body py-0 d-flex flex-column">
                                        <div class="card-meta">
                                           Ngày đăng:&nbsp;<?=$row['ngaydang']; ?>
                                        </div>
                                        <div class="card-title">
                                        <?=$row['tieude']; ?>
                                        </div>
                                        <div class="card-text">
                                            
                                        </div>
                                        <div class="card-link mt-auto">
                                           <center> Xem chi tiết <i class="fa-solid fa-check"></i></center>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php
} ?>                                
                        </div>
                    </div>
                </div>
            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div>

       
<script>
$(document).ready(function() {
$("#staticBackdrop").modal('show');
});
function hidden_noti(){
    $("#staticBackdrop").modal('hide');
}
function hidden_noti_2h(){
document.cookie = 'hidden_noti=1700316234'
$("#staticBackdrop").modal('hide');
};
</script>
<script>
  AOS.init();
</script>
<?php require_once ('include/foot.php'); ?>
<?php require_once ('include/last.php'); ?>
<?php require_once ('resources/lienhe.php'); ?>
