<?php include('head.php');?>
<?php include('nav.php');?>
<?php
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {   
      $create = mysqli_query($ketnoi,"INSERT INTO `dttc` SET
        `link` = '".$_POST['link']."',
        `url` = '".$_POST['url']."' ");
      if ($create)
      {
        echo '<script type="text/javascript">swal("Thành Công","thêm thành công","success");setTimeout(function(){ location.href = "" },1000);</script>'; 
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
if (isset($_GET['delete'])) 
{
    $delete = $_GET['delete'];

    $create = mysqli_query($ketnoi,"DELETE FROM `dttc` WHERE `id` = '".$delete."' ");

    if ($create)
    {
      echo '<script type="text/javascript">swal("Thành Công","Xóa thành công","success");setTimeout(function(){ location.href = "doitac.php" },500);</script>'; 
    }
    else
    {
      echo '<script type="text/javascript">swal("Lỗi","Lỗi máy chủ","error");setTimeout(function(){ location.href = "doitac.php" },1000);</script>'; 
    }
}
?>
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
                            <h3 class="text-center">ĐỐI TÁC</h3>
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">TÊN WEBSITE</label>
                                <input type="text" class="form-control" name="link" placeholder="Tên Website Đối Tác" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">URL WEBSITE ĐỐI TÁC</label>
                                <input type="text" class="form-control" name="url" placeholder="Url Đối Tác" required="">
                            </div>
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
                <h3 class="card-title">Danh Sách Đối Tác</h3>     
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px">ID</th>
                                <th>Tên Đối Tác</th>
                                <th>Url Đối Tác</th>
                                <th>THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody>
                            </div>
                            <?php
$result = mysqli_query($ketnoi,"SELECT * FROM `dttc` ORDER BY id desc ");
while($row = mysqli_fetch_assoc($result))
{
?>
                            <tr>
                                <td><?=$row['id'];?></td>
                                <td><?=$row['link'];?></td>
                                <td><?=$row['url'];?></td>
                                <td>
                                    <a href="?delete=<?=$row['id'];?>" class="btn btn-default">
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
        <br>
<?php include('foot.php');?>
<?php include('last.php');?>
