<?php include('head.php');?>
<?php include('nav.php');?>
<div class="row mb-2">
          <div class="col-sm-6">
          </div>
        </div>
        <?php
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {
      $create = $ketnoi->query("UPDATE `lienhe` SET
     `linktele` = '".$_POST['linktele']."',
    `color_dvtg` = '".$_POST['color_dvtg']."',
    `color_phitg_atm` = '".$_POST['color_phitg_atm']."',
    `tele` = '".$_POST['tele']."' ");
      if ($create)
      {
        echo '<script type="text/javascript">swal("Thành Công","Lưu Thành Công","success");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
      else
      {
        echo '<script type="text/javascript">swal("Thất Bại","Lỗi máy chủ","error");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
    }

?>

<script> 
$(document).ready(function(){
setInterval(function(){
      $("#table_auto").load(window.location.href + " #table_auto" );
}, 1000);
});
</script>
<div class="row mb-2">
    <div class="col-sm-6">

    </div>
</div>
    <div class="col-md-12">
        <div class="card">
            <form class="form-horizontal" enctype="multipart/form-data" action="" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h3 class="text-center">SETUP Màu/sciprt Live Chat</h3>
                            <hr>
                        </div>
                        <br>
                                <label class="col-sm-4 col-form-label">JavaSciprt</label>
                                <div class="col-sm-12">
                                    <div class="form-line">
                                        <textarea class="form-control" name="tele"
                                            rows="6"><?=$tele;?></textarea>
                                    </div>
                                    <i>Chứa sciprt Live Chat, Google Analytics hoặc các sciprt khác.</i>
                                </div>
                            </div>
                            <div class="col-md-8">
                            <div class="form-group">
                                <label for="exampleInputFile">Link Box Tele </label>
                                <input type="text" class="form-control" name="linktele" placeholder="Nhập Màu Phí tg" value="<?=$linktele;?>">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="exampleInputFile">CHỈNH SỬA MÀU PHÍ GDTG </label>
                                <input type="text" class="form-control" name="color_phitg_atm" placeholder="Nhập Màu Phí tg" value="<?=$color_phitg_atm;?>">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="exampleInputFile">CHỈNH SỬA MÀU DVTG(0->XXX₫)</label>
                                <input type="text" class="form-control" name="color_dvtg" placeholder="Nhập Màu Phí DVTG (Từ 0₫->199₫)" value="<?=$color_dvtg;?>">
                            </div>
                        </div>
                    <button name="submit" type="submit" class="btn btn-info btn-block">LƯU THAY ĐỔI</button>
                
                    </div>
            </form>
        </div>
    </div>
        
<?php include('foot.php');?>