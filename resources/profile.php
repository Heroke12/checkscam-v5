<?php
require_once '../include/header.php';
require_once '../include/nav.php';
if (isset($_GET['code'])) {
    $id = $_GET['code'];
}
$result = mysqli_query($ketnoi,"SELECT * FROM `cards` WHERE `code` = '".$id."' ORDER BY id desc limit 0, 1");
while($row = mysqli_fetch_assoc($result))
{
?>
<title> [ ADMIN ] Administrator VietNam BH |<?=$row['username'];?></title>
<div id="main" class="main">
     <div class="modal fade" id="modal-qr" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" data-aos="zoom-out-down" data-aos-delay="200">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Scan QR code</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <center>
                 <p>QR THÔNG TIN & THANH TOÁN</p>
                  </center>
               <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-6 text-center">
                  <img src="" class="img-fluid" id="img-qr" alt="" width="153" height="153">
                  <p>QR BANK</p>
                 </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-6 text-center">
             <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://www.facebook.com/<?=$row['id_fb'];?>" class="img-fluid" alt="">
             <p>QR Facebook</p>
             </div>
            </div>
             </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
        <div class="section-gap section-profile">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 col-lg-10">
                    <div class="profile-inner">
                        <div class="profile-avatar">
                            <img src="<?=$row['image'];?>" alt="">
                        </div>
                        <div class="profile-title">
                            <?=$row['username'];?> <img src="https://i.imgur.com/pdF33Fl.gif" alt="Đã Xác Minh" style="height: 30px;">
                        </div>
                        <div class="profile-buttons">
                            <div class="btn-checkmess">
                                <a href="<?=$linktele;?>" class="btn-theme btn-theme_primary" target="_blank">
                                   <i class="fab fa-telegram"></i>  
                                     Check Bot AD
                                    <span></span>
                                </a>
                                <a href="http://t.me/<?=$row['telegram'];?>/" class="description-hidden">
                                    <span>Ấn vào "Check Tele Auto" Gửi stk,sđt,linkfb để check admin real nhé ...!</span>
                                    <button>
                                        Ok
                                    </button>
                                </a>
                                <div class="description-overlay"></div>
                            </div>
                            <a href="https://facebook.com/<?=$row['id_fb'];?>/" class="btn-theme btn-theme_primary" target="_blank">
                                   <i class="fab fa-facebook-square"></i>
                                     Check Facebook
                                <span style="top: -28.9062px; left: 424.172px;"></span>
                            </a>
                        </div>
                        
                        
                        <div class="profile-boxs">
                            <div class="row row-col-15">
                                <div class="col-md-6">
                                    <div class="profile-box" >
                                        <div class="profile-box_content">
                                            <div class="profile-box_content__title">
                                                 Thông tin liên Hệ :
                                                <ul class="pl-3 mb-0">
                                            </div>
                                            <div class="profile-box_content__list">
                                                <p>
                                                    <span>
                                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/Facebook_Logo_%282019%29.png/1200px-Facebook_Logo_%282019%29.png" alt="">
                                                    </span>
                                                    Check Facebook:
                                                    <a href="https://fb.com/<?=$row['id_fb'];?>" target="_blank">
                                                        <?=$row['id_fb'];?>
                                                    </a>
                                                    
                                                </p>
                                                <p>
                                                    <span>
                                                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/01/Logo-Zalo-Arc.png" alt="https://cdn.haitrieu.com/wp-content/uploads/2022/01/Logo-Zalo-Arc.png">
                                                    </span>
                                                    Check Zalo:
                                                    <a href="https://zalo.me/<?=$row['sdt'];?>/" target="_blank">
                                                        <?=$row['sdt'];?>
                                                    </a>
                                                    
                                                </p>
                                                <p>
                                                <span>
                                                        <img src="https://i.imgur.com/6yUbPAX.png" alt"dichvuright"
                                                    </span>
                                                    Check Tele:
                                                    <a href="https://t.me/<?=$row['telegram'];?>/" target="_blank">
                                                        <?=$row['telegram'];?>
                                                    </a>
                                                    
                                                </p>
                                                <p>
                                                    <span>
                                                          <img src="https://seeklogo.com/images/G/google-chrome-logo-95B6A0B483-seeklogo.com.png" alt="https://seeklogo.com/images/G/google-chrome-logo-95B6A0B483-seeklogo.com.png">
                                                    </span>
                                                    Website:
                                                    <a href="//<?=$row['website'];?>/">
                                                        <?=$row['website'];?>
                                                    </a>
                                                    
                                                </p>
                                            </div>
                                            <div class="profile-box_content__image">
                                                 <?php
if ($row['qrbank'] == 'mb') {
    $nganhang = 'MBbank';
    $stk = $row['mb'];
} elseif ($row['qrbank'] == 'mm') {
    $nganhang = 'MOMO';
    $stk = $row['momo'];
} elseif ($row['qrbank'] == 'bidv') {
    $nganhang = 'BIDV';
    $stk = $row['bidv'];
} elseif ($row['qrbank'] == 'scb') {
    $nganhang = 'SCB';
    $stk = $row['scb'];
} elseif ($row['qrbank'] == 'vcb') {
    $nganhang = 'VCB';
    $stk = $row['vcb'];
} elseif ($row['qrbank'] == 'agri') {
    $nganhang = 'Agribank';
    $stk = $row['agri'];
} elseif ($row['qrbank'] == 'tpbank') {
    $nganhang = 'TPBank';
    $stk = $row['tpbank'];
} elseif ($row['qrbank'] == 'vtbank') {
    $nganhang = 'VietinBank';
    $stk = $row['vtbank'];
} elseif ($row['qrbank'] == 'acb') {
    $nganhang = 'ACB';
    $stk = $row['acb'];
} elseif ($row['qrbank'] == 'tcb') {
    $nganhang = 'Techcombank';
    $stk = $row['tcb'];
} else {
   
    $nganhang = '';
    $stk = ''; 
}
?>

<button type="button" class="btn btn-white btn-qr" width="150" height="150" data-nganhang="<?=$nganhang;?>" data-stk="<?=$stk;?>" data-toggle="modal" data-target="#modal-qr">
    <img src="https://i.imgur.com/NUv1bQn.png">
</button>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="profile-box">
                                        <div class="profile-box_content">
                                            <div class="profile-box_content__title">
                                                Quỹ Bảo Hiểm <?=$site_tenweb;?> 
                                            </div>
                                            <div class="profile-box_content__desc">Từ Ngày<strong class="text-danger"> <?=$row['ngay'];?></strong>
                                                Khách hàng sẽ được <strong class="text-success"><?=$site_tenweb;?></strong>  bảo hiểm an toàn giao dịch với số
                                                    tiền trong quỹ bảo hiểm 
                                                    <strong class="text-danger"><?=format_cash($row['money']);?> VND</strong> của <strong class="text-danger"><?=$row['username'];?></strong></p>
                                            </div>
                                            <div class="profile-box_content__image">
                                                <img src="https://i.imgur.com/3LRgYby.png" alt="Đã Xác Minh" style="height: 140px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                     <div class="profile-boxs">
                        <div class="profile-box profile-box_nopr">
                                <div class="profile-box_content">
                                    <div class="profile-box_content__title">
                             Vui lòng kiểm tra kỹ thông tin trước khi giao dịch tránh
                                        Fake:
                                    </div>
                                    <div class="profile-box_content__subtitle">
</div>
                                    
                                   <ul class="pl-3 mb-0">
                                       <?php
                                                              if ($row['momo'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/1FQtorr.png" height="15"> <b>MOMO</b> : <a href="tel:'. $row['momo'].'">'. $row['momo'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['momo'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Momo\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['mb'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/ftwE7Es.png" height="15"> <b>MB Bank</b> : <a href="tel:'. $row['mb'].'">'. $row['mb'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['mb'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công MBbank\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['bidv'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/LEmCjng.png" height="15"> <b>BIDV</b> : <a href="tel:'. $row['bidv'].'">'. $row['bidv'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['bidv'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công BIDV\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['zalop'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/Bqe2xw5.png" height="15"> <b>ZALO PAY</b> : <a href="tel:'. $row['zalop'].'">'. $row['zalop'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['zalop'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công ZaloPay\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['scb'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/nKqvckY.png" height="15"> <b>SCB</b> : <a href="tel:'. $row['scb'].'">'. $row['scb'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['scb'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Scb\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['vcb'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/DoAAoml.png" height="15"> <b>VCB</b> : <a href="tel:'. $row['vcb'].'">'. $row['vcb'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['vcb'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Vietcombank\')"> </i></a>';
                                                                             }
                                                                              ?>

<div class="profile-box_content_watermark">
<img src="<?=$site_logo;?>" alt="">
</div>

<?php
                                                              if ($row['agri'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/LUoNgQX.png" height="15"> <b>AGRIBANK</b> : <a href="tel:'. $row['agri'].'">'. $row['agri'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['agri'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công AGRIBANK\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['tsr'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/yaaWIHf.png" height="15"> <b>THESIEURE</b> : <a href="tel:'. $row['tsr'].'">'. $row['tsr'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['tsr'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Thesieure\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['gt1s'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/jnN4Daf.png" height="15"> <b>GACHTHE1S</b> : <a href="tel:'. $row['gt1s'].'">'. $row['gt1s'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['gt1s'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Gachthe1s\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['tpbank'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/VMDqAEz.png" height="15"> <b>TP BANK</b> : <a href="tel:'. $row['tpbank'].'">'. $row['tpbank'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['tpbank'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Tpbank\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['vtbank'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/3glZrQx.png" height="15"> <b>VIETTINBANK</b> : <a href="tel:'. $row['vtbank'].'">'. $row['vtbank'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['vtbank'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công VietTinBank\')"> </i></a>';
                                                                             }
                                                                              ?>
<?php
                                                              if ($row['acb'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/F2SA7Ju.png" height="15"> <b>ACB</b> : <a href="tel:'. $row['acb'].'">'. $row['acb'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['acb'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công ACB\')"> </i></a>';
                                                                             }
                                                                              ?>

<?php
                                                              if ($row['tcb'] == null) {
                                                                echo '';
                                                                 } else {
                                                                echo '<li class="oo9gr5id" dir="auto"> <img src="https://i.imgur.com/Fwe8AU1.png" height="15"> <b>TECHCOMBANK</b> : <a href="tel:'. $row['tcb'].'">'. $row['tcb'].'</a> <a href="javascript:void(0)" class="copy-text" data-text="' . $row['tcb'] . '"><i class="fas fa-copy" onclick="alert(\'Copy Thành Công Techcombank\')"> </i></a>';
                                                                             }
                                                                              ?>
</ul>
    <div class="profile-box_content">
    <div class="profile-box_content__subtitle">
        Dịch Vụ Cung Cấp :
</div>
 <ul class="pl-3 mb-0">
                                        
                                        <?php
                                        $atm = $row['dichvucungcap'];
                                        $delimiters = array("|");
                                        $atm = str_replace($delimiters, $delimiters[0], $atm);
                                        $arrKeyword= explode($delimiters[0], $atm);
                                        foreach ($arrKeyword as $key)
                                        {
                                           echo '<li class="oo9gr5id" dir="auto">'.$key.'</li>';
                                        }
                                        ?>
     
                                    </ul>
        </div>
        <p><strong>Lưu Ý:</strong> Tránh trường hợp Nick Fake, Ảnh Fake, Link Fake, Rửa
                                            Tiền…. Người dùng hãy nhớ Chát đúng Facebook, Gọi đúng SĐT, Chuyển khoản
                                            đúng những STK có ở trong trong link bảo hiểm này Admin cam kết bạn sẽ
                                            an toàn trong mọi giao dịch..!!!</p>
        </div>
        </div>

</div>
                        
              

                       <div class="profile-desc">
                            <p class="cc"><b>⚠️ <u>LƯU Ý KHI GIAO DỊCH</u>:</b> Hãy luôn tuân thủ <b><a href="/post/dieukhoan.html" target="_blank">Nội Quy Giao Dịch</a></b>. Để tránh gặp Fake, Scam. Bạn nhớ Kiểm Tra Kỹ "<b>Link BH</b>, <b>Link fb ad</b>, <b>Sđt</b>, <b>Stk</b>" hoặc gửi vào <b><a href="https://dichvuright.com" target="_blank">Cộng đồng DichVuRight</a></b>. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var qrButtons = document.querySelectorAll('.btn-qr');

    qrButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var nganhang = button.getAttribute('data-nganhang');
            var stk = button.getAttribute('data-stk');
            var modalNganhang = document.querySelector('.modal-nganhang');
            var modalStk = document.querySelector('.modal-stk');
            var qrImage = document.getElementById('img-qr');

            if (modalNganhang && modalStk) {
                modalNganhang.innerText = nganhang;
                modalStk.innerText = stk;
            }

            if (qrImage) {
                if (nganhang === "MOMO") {
                    qrImage.src = "https://chart.googleapis.com/chart?chs=500x500&cht=qr&chl=2|99|" + stk + "|||0|0|||transfer_myqr";
                } else {
                    qrImage.src = "https://img.vietqr.io/image/" + nganhang + "-" + stk + "-1tPF23Q.jpg";
                }
            }
        });
    });
});

</script>
<script>
  AOS.init();
</script>
<?php require_once('../include/foot.php'); ?>
    <?php include('last.php');?>
<?php } ?>