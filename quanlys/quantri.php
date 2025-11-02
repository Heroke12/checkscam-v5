<?php include('head.php');?>
<?php include('nav.php');?>
<div class="row mb-2">
          <div class="col-sm-6">
          </div>
        </div>
        
<?php
if (isset($_GET['xoa'])) {
    $delete = $_GET['xoa'];

    $create = mysqli_query($ketnoi,"DELETE FROM `usersctv` WHERE `id` = '".$delete."' ");

    if ($create) {
      echo '<script type="text/javascript">swal("Thành Công","Xóa thành công","success");setTimeout(function(){ location.href = "quantri.php" },500);</script>'; 
    } else {
      echo '<script type="text/javascript">swal("Lỗi","Lỗi máy chủ","error");setTimeout(function(){ location.href = "quantri.php" },1000);</script>'; 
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
                            <h3 class="text-center">THÊM HỒ SƠ CTV</h3>
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">TÀI KHOẢN</label>
                                <input type="text" class="form-control" name="username" placeholder="Nhập tài Khoản" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">MẬT KHẨU</label>
                                <input type="text" class="form-control" name="password" placeholder="Nhập mật khẩu" required="">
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
                <h3 class="card-title">DANH SÁCH TÀI KHOẢN | MẬT KHẨU</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
                <table id="datatable1" class="table table-bordered table-striped">
                  <thead>                  
                    <tr>
                      <th class="text-center">TÀI KHOẢN</th>
                      <th class="text-center">MẬT KHẨU</th>
                      
                      <th class="text-center">THAO TÁC</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
$i = 1;
$result = mysqli_query($ketnoi,"SELECT * FROM `usersctv` ORDER BY id desc limit 0, 100000");
while($row = mysqli_fetch_assoc($result))
{

?>
                    <tr>
                      <td><?=$row['username'];?></td>
                      <td><?=$row['password'];?></td>
                      
                      <td class="text-center">
                        
                        <a href="quantri.php?xoa=<?=$row['id'];?>" class="btn btn-default">
                          XÓA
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
        
<?php
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {
      $create = mysqli_query($ketnoi,"INSERT INTO `usersctv` SET
        `username` = '".$_POST['username']."',
        `password` = '".$_POST['password']."' ");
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
<?php include('foot.php');?>
<?php require_once('last.php'); ?>