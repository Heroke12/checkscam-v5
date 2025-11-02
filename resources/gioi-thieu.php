<?php require_once('../include/head.php'); ?>
<?php require_once('../include/nav.php'); ?>
<div id="main" class="main">
        <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-breadcrumb">
                    <ol class="breadcrumb">
                                                <li class="breadcrumb-item">
                            <a href="/">Trang chủ</a>
                        </li>
                                                <li class="breadcrumb-item">
                            <a href="">GIỚI THIỆU <?=$site_tenweb;?></a>
                        </li>
                                            </ol>
                </div>
            </div>
        </div>
    </div>

        <div class="container">
                <div class="template-1-single-article bg-white rounded-sm border p-md-4 p-3">
        <div class="title">
            GIỚI THIỆU <?=$site_tenweb;?>
        </div>
        <div class="content">
            <?=$gioithieu;?>
                    </div>

    </div>

        </div>
</div>
<?php require_once('../include/foot.php'); ?>