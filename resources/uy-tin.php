<?php require_once('../include/head.php'); ?>
<title>Dịch Vụ Uy Tín - <?=$site_tenweb;?></title>
<head>
<audio src="<?=$site['music']?>" autoplay="autoplay"></audio>
</head>
<?php require_once('../include/nav.php'); ?>
<div id="main" class="main">
        <div class="section-gap section-shield section-intro">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading">
                        <div class="title">
                          </i>QUỸ BẢO HIỂM ADMIN</i>
                        </div>
                        <br>
                  <div class="col-12">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-12">
                            <form method="POST" action="/search/uytin">
                    <div class="form-group position-relative">
                        <input type="text" class="form-control" name="uytin"
                               placeholder="Nhập Sđt Ngân Hàng & Tên GDV ">
                                                           <button type="submit">
                            <iconify-icon icon="line-md:person-search"></iconify-icon>
                        </button>
                    </div>
                </div>
                </div>
                </div>
                <div class="line"></div>
                <div class="tab">
                    <ul class="nav nav-tabs tab-theme" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#cate-index" role="tab" aria-controls <p class=""><b>⚠️ <u>LƯU Ý KHI GIAO DỊCH</u>:</b> Hãy luôn tuân thủ <b><a href="" target="_blank">Nội Quy Giao Dịch</a></b>. Để tránh gặp Fake, Scam. Bạn nhớ Coppy "<b>Link BH</b>, <b>Link fb ad</b>, <b>Sđt</b>, <b>Stk</b>" gửi vào <b><a href="https://t.me/" target="_blank">Gr Check Real, Fake, Scam</a></b>. Bot tele sẽ tự động kiểm tra và trả lời ...!</p>
                                    </a>
                                </li>
                                </a>
                                
                                </ul>
                                </div>
        
                 <marquee><h6 style="color: #157DEC">Chúng Tôi Không Hoàn Trả Về Việc Bạn Giao Dịch Với Fake Nên Vui Lòng Check Kĩ AD Nhé !</h6></marquee>
                                                
                <div class="col-12">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="cate-index" role="tabpanel" aria-labelledby="cate-index-tab">
<?PHP foreach($ketnoi->query("SELECT * FROM `category` ORDER BY id asc") as $lmg){ ?>
                                           <div class="shield-inner" >                                    
                                        <div class="shield-list">
                                            <div class="shield-title">
                                                <i class="fa-solid fa-star fa-spin" <font style="color: var(--primary-color);"></i>
                                                <?=$lmg['code'];?>
                                                <i class="fa-solid fa-star fa-spin" <font style="color: var(--primary-color);"></i>
                                            </div>
<?php
$i = 1;
foreach($ketnoi->query("SELECT * FROM `cards` ORDER BY id asc") as $check){
    if($check['dich_vu'] == $lmg['code']) {
?>
                                                    <div class="shield-item"  data-aos="zoom-in-down" data-aos-delay="200">
                                                        <a href="HTTPS://<?=$_SERVER['HTTP_HOST']?>/admin/<?=$check['code'];?>" class="shield-item_link">
                                                            <img src="<?=$check['image']?>" alt="">
                                                            <?=$i++?>. <?=$check['username']?>
                                                        </a>
                                                    </div>
    <?php  } } ?>                                                
                                        </div>
                                    </div>
                                    <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Lắng nghe sự kiện click trên các tab DVCC
document.querySelectorAll('.nav-link').forEach(tab => {
    tab.addEventListener('click', () => {
        const dvcc = tab.getAttribute('data-dvcc'); // Lấy giá trị DVCC từ tab

        // Lặp qua tất cả các hồ sơ và ẩn/hiện dựa trên DVCC
        document.querySelectorAll('.shield-item').forEach(profile => {
            const profileDvcc = profile.getAttribute('data-dvcc');

            if (dvcc === 'all' || profileDvcc === dvcc) {
                profile.style.display = 'block';
            } else {
                profile.style.display = 'none';
            }
        });
    });
});
// Lắng nghe sự kiện khi thẻ "Tất cả" được nhấn
    const allTab = document.getElementById('all-tab');
    allTab.addEventListener('click', () => {
        // Hiển thị tất cả các hồ sơ
        document.querySelectorAll('.shield-item').forEach(profile => {
            profile.style.display = 'block';
        });
    });
</script>
<script>
  AOS.init();
</script>
<?php require_once('../include/foot.php'); ?>
<?php include('last.php');?>
<?php require_once('../resources/lienhe.php'); ?>