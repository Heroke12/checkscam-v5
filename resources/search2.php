<?php require_once('../include/head.php'); ?>
<?php require_once('../include/nav.php'); ?>
<?php
if (isset($_POST['uytin'])) {
    $search = htmlspecialchars($_POST['uytin']);
    $sql = mysqli_query($ketnoi, "
    SELECT DISTINCT cards.username, cards.code, cards.image
    FROM cards
    LEFT JOIN category ON cards.code = category.code
    WHERE cards.username LIKE '%$search%' OR 
          cards.id_fb LIKE '%$search%' OR 
          cards.sdt LIKE '%$search%' 
    ORDER BY cards.id DESC
    LIMIT 1
");

$num = mysqli_num_rows($sql);
    if ($sql) {
        $resultData = [];
        while ($row = mysqli_fetch_assoc($sql)) {
            $resultData[] = $row;
        }
        mysqli_free_result($sql);
    } else {
        echo "Query execution failed: " . mysqli_error($ketnoi);
    }

?>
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
                   </div></div>
               
                                                            
                            
                 <marquee><h6 style="color: #157DEC">Chúng Tôi Không Hoàn Trả Về Việc Bạn Giao Dịch Với Fake Nên Vui Lòng Check Kĩ AD Nhé !</h6></marquee>
                                                
                <div class="col-12">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="cate-index" role="tabpanel" aria-labelledby="cate-index-tab">

                                           <div class="shield-inner">                                    
                                        <div class="shield-list">
                                            <div class="shield-title">
                                                
                                                <div class="alert alert-success text-center">
                            Có <?=$num;?> bảo hiểm liên quan đến: <?=$search;?>
                        </div>
                                                
                                            </div>
                                            
<?php
$i=1;
 foreach ($resultData as $result) {
?>
                                                    <div class="shield-item">
                                                        <a href="HTTPS://<?=$_SERVER['HTTP_HOST']?>/admin/<?=$result['code'];?>" class="shield-item_link">
                                                            <img src="<?=$result['image']?>" alt="">
                                                            <?= $i++; ?>. <?=$result['username']?>
                                                        </a>
                                                    </div>
    <?php  } ?>                                                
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

                                                    
                                                                        </div>
                </div>
            </div>
        </div>
    </div>
<?php require_once('../include/foot.php'); } ?>