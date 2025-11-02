<?php include('head.php');?>
<?php include('nav.php');?>
<div class="row mb-2">
          <div class="col-sm-6">
          </div>
        </div>
        <?php
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {
      $create = $ketnoi->query("UPDATE `setting` SET
    `color` = '".$_POST['color']."',
    `sdcolor` = '".$_POST['sdcolor']."' ");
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
                            <h3 class="text-center">CÀI ĐẶC GIAO DIỆN</h3>
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">CHỈNH SỬA TÔNG MÀU</label>
                                <input type="color" class="form-control" name="color" placeholder="Nhập Mã Màu Vd : #FF0000" value="<?=$color;?>">
                            </div>
                        </div>
                        <br>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">CHỈNH SỬA TÔNG MÀU PHỤ</label>
                                <input type="color" class="form-control" name="sdcolor" placeholder="Nhập Mã Màu Vd : #FF0000" value="<?=$sdcolor;?>">
                            </div>
                        </div>
                    <button name="submit" type="submit" class="btn btn-info btn-block">LƯU THAY ĐỔI</button>
                
                    </div>
            </form>
        </div>
    </div>
        <a href="http://ingiacong.co/bang-code-mau/">Click Vào Đay Để Xem Bảng Mã Màu</a>
<?php include('foot.php');?>