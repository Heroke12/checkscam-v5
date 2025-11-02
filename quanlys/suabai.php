<?php include('head.php');?>
<?php include('nav.php');?>
<?php
if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
}

$AADDCC = mysqli_query($ketnoi,"SELECT * FROM `news` WHERE `id` = '".$id."' ");
while ($row = mysqli_fetch_array($AADDCC) ) 
{
  if (isset($_POST["btn_submit"])) {
$code = random('QWERTYUIOPASDFGHJKLZXCVBNM1234567890','6');
    mysqli_query($ketnoi,"UPDATE `news` SET
    `tieude` = '".$_POST["tieude"]."',
    `noidung` = '".$_POST['noidung']."',
    `image-news`= '".$_POST['image-news']."',
    `ngaydang`= '".$_POST['ngaydang']."',
    `noidung` = '".$_POST['noidung']."' WHERE `id` = '".$id."' ");
    

    echo '<script type="text/javascript">swal("Thành Công","Save Thành Công","success");
    setTimeout(function(){ location.href = "" },500);</script>';
      
  }

?>
<br>
<div class="row">

<section class="col-lg-12 connectedSortable">
  
<div class="card card-primary">
              <form class="form-horizontal" action="" method="post">
                <div class="card-body">
                    
                  <div class="form-group">
                    <label for="exampleInputEmail1">TIÊU ĐỀ</label>
                    <input type="text" name="tieude" class="form-control" value="<?=$row['tieude'];?>">
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputEmail1">LINK ẢNH</label>
                    <input type="text" name="image-news" class="form-control" value="<?=$row['image-news'];?>">
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputEmail1">DỊCH VỤ CUNG CẤP</label>
                    <textarea name="noidung" class="textarea"><?=$row['noidung'];?></textarea>
                  </div>
                  
                  <div class="form-group">
                    <label for="exampleInputEmail1">NGÀY TẠO</label>
                    <input type="text" name="ngaydang" class="form-control" value="<?=$row['ngaydang'];?>">
                  </div>

                <div class="card-footer">
                  <button type="submit" name="btn_submit" class="btn btn-primary">Lưu</button>
                </div>
                <?php require_once('last.php'); ?>
              </form>
            </div>
</section>

</div>
<?php }?>
<?php include('foot.php');?>