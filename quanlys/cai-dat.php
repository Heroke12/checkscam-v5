<?php include('head.php');?>
<?php include('nav.php');?>
<div class="row mb-2">
    <div class="col-sm-12">
        <br>
    </div>
</div>

<div class="row mb-2">
<div class="col-lg-12 col-15">
        <div class="alert alert-info" role="alert">
  <b>Đã Cập Nhập Version <?=$config['version'];?> Thành Công </b><br>
  <b>Ngày Cập Nhập Gần Nhất : 15-4-2024</b> <br>
  <p>Được Thực Hiện Bởi <b><a href="https://dichvuright.com" style="text-decoration: none"><?=$config['tacgia'];?>  </a></b></p>
</div>
        </div>
<?php
    if (isset($_POST["submit"]) && isset($_SESSION['admin']))
    {
      $create = $ketnoi->query("UPDATE `setting` SET
        `site_logo` = '".$_POST['site_logo']."',
        `name` = '".$_POST['name']."',
        `music` = '".$_POST['music']."',
        `banner` = '".$_POST['banner']."',
        `facebook` = '".$_POST['facebook']."',
        `gmail_ad` = '".$_POST['gmail_ad']."',
        `sdt_admin` = '".$_POST['site_sdt_momo']."',
        `site_tenweb` = '".$_POST['site_tenweb']."',
        `modal` = '".$_POST['modal']."',
        `musicadmin` = '".$_POST['musicadmin']."',
        `baotri` = '".$_POST['baotri']."',
        `site_mota` = '".$_POST['site_mota']."' ");

      if ($create)
      {
        echo '<script type="text/javascript">swal("Thành Công","Lưu thành công","success");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
      else
      {
        echo '<script type="text/javascript">swal("Thất Bại","Lỗi máy chủ","error");setTimeout(function(){ location.href = "" },1000);</script>'; 
        die;
      }
    }

?>
<div class="row mb-2">
    <div class="col-sm-6">

    </div><!-- /.col -->
</div><!-- /.row -->

    <div class="col-md-12">
        <div class="card">
            <form class="form-horizontal" enctype="multipart/form-data" action="" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h3 class="text-center">Thông Tin</h3>
                            <hr>
                            </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputFile">Ảnh Logo Web</label>
                                <input type="text" class="form-control" name="site_logo" placeholder="logo"
                                    value="<?=$site_logo;?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">TÊN WEB</label>
                                <input type="text" class="form-control" name="site_tenweb" placeholder="CHECKSCAM.INFO"
                                    value="<?=$site_tenweb;?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Mô Tả</label>
                                <input type="text" class="form-control" name="site_mota"
                                    placeholder="Hệ thống tố cáo scamer" value="<?=$site_mota;?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">BANNER</label>
                                <input type="text" name="banner" class="form-control" placeholder="Lấy Link Ảnh Dán Vào"
                                    value="<?=$site['banner'];?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">TÊN ADMIN</label>
                                <input type="text" class="form-control" name="name" placeholder="blabla"
                                    value="<?=$site['name'];?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Link Facebook Admin</label>
                                <input type="url" class="form-control" name="facebook" placeholder="https://www.facebook.com/dichvuright"
                                    value="<?=$site['facebook'];?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Gmail Admin</label>
                                <input type="text" class="form-control" name="gmail_ad" placeholder="Nhập Gmail Admin(admin@admin)"
                                    value="<?=$site['gmail_ad'];?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">SĐT Admin</label>
                                <input type="text" class="form-control" placeholder="Nhập số điện thoại"
                                    name="site_sdt_momo"
                                    value="<?=$site_sdt_momo;?>">
                            </div>
                           </div>
                           
                         <div class="col-md-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Nhạc Nền Website</label>
                                <input type="url" class="form-control" placeholder="https://dichvuright.com/nhac.mp3/"
                                    name="music" value="<?=$site['music'];?>">
                            </div>
                         </div>
                         
                         <div class="col-md-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Nhạc Nền Khi Truy Cập Hồ Sơ</label>
                                <input type="url" class="form-control" placeholder="https://dichvuright.com/nhac.mp3/"
                                    name="musicadmin" value="<?=$site['musicadmin'];?>">
                            </div>
                         </div>
                         <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Bảo Trì</label>
                                                    <select class="form-control select2bs4" name="baotri">
                                                        <option <?=$baotri == 1 ? 'selected' : '';?>
                                                            value="1">ON
                                                        </option>
                                                        <option <?=$baotri == 0 ? 'selected' : '';?>
                                                            value="0">
                                                            OFF
                                                        </option>
                                                    </select>
                                                    <i>Chọn ON website sẽ bật chế độ bảo trì</i>
                                                </div>
                                            </div>
                         <div class="col-md-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Chỉnh Sửa Thông Báo</label>
                                <textarea name="modal" placeholder="Nhập Thông Báo" class="textarea"><?=$site['modal'];?></textarea>
                            </div>
                        </div>
                    <button name="submit" type="submit" class="btn btn-info btn-block">LƯU THAY ĐỔI</button>
                
                    </div>
            </form>
        </div>
    </div>
    <!-- /.card -->
</div>

<!-- /.col -->
</div>
<!-- /.row (main row) -->
<script src="dist/jquery-asColor.js"></script>
<script src="dist/jquery-asGradient.js"></script>
<script src="dist/jquery-asColorPicker.js"></script>
<script src="dist/colorpicker.js"></script>
<script>
$(function() {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', {
        'placeholder': 'dd/mm/yyyy'
    })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', {
        'placeholder': 'mm/dd/yyyy'
    })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
        timePicker: true,
        timePickerIncrement: 30,
        locale: {
            format: 'MM/DD/YYYY hh:mm A'
        }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month')
                    .endOf('month')
                ]
            },
            startDate: moment().subtract(29, 'days'),
            endDate: moment()
        },
        function(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
        }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
        format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
        $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    });

    $("input[data-bootstrap-switch]").each(function() {
        $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

})
</script>

<script>
  $(function () {
    $("#datatable2").DataTable({
      "responsive": false,
      "autoWidth": false,
    });
  });
</script>
<?php include('foot.php');?>
<?php require_once('last.php'); ?>