<?php include('head.php');?>
<?php include('nav.php');?>
<?php
$don = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `ticket` WHERE `status` = 'xuly' ")) ['COUNT(*)'];
$news = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `news` WHERE `status` = 'hoantat' ")) ['COUNT(*)'];
$uytin = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `cards`")) ['COUNT(*)'];
$dv = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `category`")) ['COUNT(*)'];
$doitac = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `dttc`")) ['COUNT(*)'];
$ctv = mysqli_fetch_assoc(mysqli_query($ketnoi, "SELECT COUNT(*) FROM `usersctv`")) ['COUNT(*)'];

?>
<div class="alert alert-info alert-dismissible">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<h5><i class="icon fas fa-info"></i> Bản Cập Nhật Mới</h5>
<b>Version <?=$config['version'];?></b><br>
  <b>Chức Năng Mới Trong Bản Cập Nhập</b>
  <ul>
      <li>Login Admin Bằng 2FA</li>
	  <li>Tạo Mã Số Gdv Auto</li>
	  <li>Có Bot Tele Checkadmin</li>
      <li>Cập Nhập Lại Một Số Tính Năng Cũ</li>
   </ul>
  <p>Developer By : <b><a href="https://t.me/vanducmedia" style="text-decoration: none">Văn Công Đức ✓ </a></b></p>
</div>
<br>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-3 col-6">
           <div class="small-box bg-success">
            <div class="inner">
              <h3><?=$uytin;?></h3>
              <b><p>TỔNG HỒ SƠ UY TÍN</p></b>
            </div>
            <div class="icon">
              <i class="fas fa-check-double"></i>
            </div>
            <a href="suauytin.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?=$dv;?></h3>
             <b> <p>TỔNG CHUYÊN MỤC</p></b>
            </div>
            <div class="icon">
              <i class="fas fa-list-ol"></i>
            </div>
            <a href="chuyen-muc.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?=$news;?></h3>
              <b><p>TỔNG BÀI VIẾT</p></b>
            </div>
            <div class="icon">
              <i class="fas fa-clipboard-list"></i>
            </div>
            <a href="news.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?=$don;?></h3>
              <b><p>ĐƠN TỐ CÁO</p></b>
            </div>
            <div class="icon">
              <i class="fas fa-exclamation-circle"></i>
            </div>
             <a href="ho-tro.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
       <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
              <h3><?=$doitac;?></h3>
              <b><p>ĐỐI TÁC HIỆN CÓ</p></b>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="doitac.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?=$ctv;?></h3>
              <b><p>TỔNG HỒ SƠ CTV</p></b>
            </div>
            <div class="icon">
              <i class="fas fa-user"></i>
            </div>
            <a href="quantri.php" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?=$config['version'];?></h3>
              <p>Version</p>
            </div>
            <div class="icon">
              <i class="fas fa-cloud-download-alt"></i>
            </div>
              <a href="/" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?=$config['tacgia'];?></h3>
              <p>Developer By</p>
            </div>
            <div class="icon">
              <i class="fas fa-book-reader"></i>
            </div>
            <a href="https://dichvuright.com" class="small-box-footer">Xem Ngay <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
<?php include('foot.php');?>