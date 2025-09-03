<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($_SESSION['USERTYPE']=='1'){
$Subqry="and created_by ='".$_SESSION['UID']."'";
}

//include "image-upload-script.php";
if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
}

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{
$insert_category=mysqli_query($conn,"insert into popular_category set category_name = '$category_name', url = '$url',    sorting_order = '$sorting_order',  status = '$status',  created_datetime = '$currentTime' $img_subqry ");
if($insert_category)
{
$msg = 'Category Added Successfully';
header('Location:manage-popular-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update')
{
$select_popular_image=mysqli_query($conn,"select * from  popular_category where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_popular_image);

if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
}
}

$update_popular=mysqli_query($conn,"update popular_category set category_name = '$category_name', url = '$url', status = '$status'  $img_subqry where id='$ID' ");

if($update_popular)
{
$msg = 'Category Updated Successfully';
header('Location:manage-popular-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_popular=mysqli_query($conn,"select * from popular_category where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_popular);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}


?>
<script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>

<link rel="stylesheet" href="crop/croppie.css"/>
<body>
<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>



<? if($ID !=''){?>
<div class="col-xl-12" style="margin:0 auto; ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Popular Category</h5>
<hr/>
</div>

<hr>
<div class="row g-3">

<div class="col-md-4">
<label for="inputMenu" class="form-label">Category Name</label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Category Name" required>

</div>

<div class="col-md-4">
<label for="inputMenu" class="form-label">URL</label>
<input type="text" class="form-control" id="url" name="url" value="<?=$url; ?>" placeholder="URL" required>
</div>

<div class="col-md-4">
<label for="inputMenu" class="form-label">Priority</label>
<input type="number" class="form-control" id="sorting_order" name="sorting_order" value="<?=$sorting_order; ?>" placeholder="Priority" required>

</div>

<div class="col-md-4">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 1</label>
<input class="form-control" type="file" id="file1" name="file1" <? if($image1 =='') { echo "required"; } ?> onchange="preview(1)">
<input type="text" name="filetext1" value="<?=$profile_picture; ?>" class="form-control input-hidden" id="profile_images1" placeholder="profile_images" <? if($image1 =='') { echo "required"; } ?>>

<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$image1)) { $image1 = 'uploads/'.$image1; } else { $image1 = 'uploads/'.$image1; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> --><br> <img src="<?=$image1?>" style=" max-height:100px;">
<? } ?></div>

<div id="uploaded_image1"></div>
</div>

<div class="col-5">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

<hr/>

</div>
</div>
</div>
</div> 
<? } ?>


</div>
</form>

<h6 class="mb-0 text-uppercase">List Popular Category</h6>
<hr/>
<?  $select_popular_category=mysqli_query($conn,"select * from popular_category where 1=1 $Subqry order by id desc"); 

if(mysqli_num_rows($select_popular_category)>>0){ 
?>                    
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->

<th>Category</th>

<th>Image 1</th>
<th>URL</th>
<th>Priority</th>
<th>Status</th>
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_popular_category=mysqli_fetch_array($select_popular_category))

{ 
$SNo = $SNo + 1; 
$category_id=$row_popular_category['id'];
$category_name=$row_popular_category['category_name'];
$url=$row_popular_category['url'];
$image1=$row_popular_category['image1'];
$status=$row_popular_category['status'];
$sorting_order=$row_popular_category['sorting_order'];
if($status == 1){
$Status='Active';
}else{
$Status='Inactive';
}
?>
<tr>


<td><?=$category_name; ?></td>

<td><img src="uploads/<?=$image1; ?>" width="100px"></td>

<td><a href="<?=$url; ?>" target="_blank" class="text-underline">Go to Category</a></td>
<td><?=$sorting_order; ?></td>

<td><?=$Status; ?></td>
<td>
<div class="d-flex order-actions">

 <a href="manage-popular-category.php?id=<?=$category_id ?>" class="btn btn-add btn-sm " ><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-popular-category.php.php?act=delete&id=<?=$category_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>  
<!--  -->


<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg1">
<div class="modal-content">
<div class="modal-body">
  <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>
<? if($ID ==''){ ?><script src="assets/js/jquery.min.js"></script><? } ?>
<script>  
$(document).ready(function(){

  $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:600,
      height:600,
      type:'square' //circle
    },
    boundary:{
      width:620,
      height:620
    }
  });

  // $('#upload_image').on('change', function(){
   
  // });


  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image'+ID).html(data);
        }
      });
    })
  });

});  


function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
  $('#uploadimageModal').modal('hide');

}

</script>

<?php

}

include 'template.php';

?>