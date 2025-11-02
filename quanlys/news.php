<?php include('head.php');?>
<?php include('nav.php');?>
<div class="row mb-2">
          <div class="col-sm-6">
          </div>
        </div>
        <?php
        $time = date("h:i:s");
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {
      $ngaydang = date('d-m-Y');
      $tieude = $_POST["tieude"];
      $link = xoadau($tieude);
      $create = mysqli_query($ketnoi,"INSERT INTO `news` SET
        `ngaydang` = '$ngaydang',
        `tieude` = '$tieude',
        `image-news` = '".$_POST['image-news']."',
        `noidung` = '".$_POST['noidung']."',
        `link` = '".$link."'  ");
      if ($create)
      {
        echo '<script type="text/javascript">swal("Thành Công","Thêm thành công","success");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
      else
      {
        echo '<script type="text/javascript">swal("Thất Bại","Lỗi máy chủ","error");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
    }

?>
<?php
if (isset($_GET['xoa'])) {
    $delete = $_GET['xoa'];

    $create = mysqli_query($ketnoi,"DELETE FROM `news` WHERE `id` = '".$delete."' ");

    if ($create) {
      echo '<script type="text/javascript">swal("Thành Công","Xóa thành công","success");setTimeout(function(){ location.href = "news.php" },500);</script>'; 
    } else {
      echo '<script type="text/javascript">swal("Lỗi","Lỗi máy chủ","error");setTimeout(function(){ location.href = "news.php" },1000);</script>'; 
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
                            <h3 class="text-center">TIN TỨC</h3>
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">TIÊU ĐỀ</label>
                                <input type="text" class="form-control" name="tieude" placeholder="Nhập tiêu đề" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">LINK ẢNH</label>
                                <input type="text" class="form-control" name="image-news" placeholder="Nhập Link ảnh" required="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1">NỘI DUNG </label>
                                <textarea name="noidung" placeholder="Nhập Nội Dung" class="textarea"></textarea>
                            </div>
                        </div>
                        
                        
                    <button name="submit" type="submit" class="btn btn-info btn-block">LƯU THAY ĐỔI</button>
                
                    </div>
            </form>
        </div>
    </div>


        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">DANH SÁCH BÀI QUẢNG CÁO</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
                <table id="datatable1" class="table table-bordered table-striped">
                  <thead>                  
                    <tr>
                      <th class="text-center">TIÊU ĐỀ</th>
                      <th class="text-center">NỘI DUNG</th>
                      <th class="text-center">ẢNH</th>
                      <th class="text-center">THAO TÁC</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
$i = 1;
$result = mysqli_query($ketnoi,"SELECT * FROM `news` ORDER BY id desc limit 0, 100000");
while($row = mysqli_fetch_assoc($result))
{

?>
                    <tr>
                      <td class="text-center"><?=$row['tieude'];?></td>
                      <td><?=$row['noidung'];?></td>
                      <td class="text-center"><img src="<?=$row['image-news'];?>" alt="pic" height="80px"></td>
                      <td>
                                    <a href="suabai.php?id=<?=$row['id'];?>" class="btn btn-default">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="news.php?delete=<?=$row['id'];?>" class="btn btn-default">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </td>
                    </tr>
<?php }?>
                  </tbody>
                </table>
              </div>
              </div>
            </div>
          </div>
        </div>     
<?php include('foot.php');?>
<?php require_once('last.php'); ?>