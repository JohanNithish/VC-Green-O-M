<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$category_name = addslashes($category_name);
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);

$filename1 = $_FILES['image']['name'];
$filesize1 = $_FILES['image']['size'];
$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
$image_size1 = ($filesize1 / 1024);
if($filename1 != '')
{
if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png')
{
$path1 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename1);
$image_path1 = "uploads/category-images/".$path1;
copy($_FILES['image']['tmp_name'],$image_path1);
chmod($image_path1,0777);
$subQry .= ", image_upath = '".$path1."'";

//create thumbnail image
$max_width = '600';
$max_height = '600';

if($ext1=='jpg') $ext1 = 'jpeg';
$t = 'imagecreatefrom'.$ext1;
$t = str_replace('.','',$t);
$img = $t($image_path1);

$orig_width = imagesx( $img );
$orig_height = imagesy( $img );
$width = $orig_width;
$height = $orig_height;

# taller
if ($height > $max_height) {
$width = ($max_height / $height) * $width;
$height = $max_height;
}

# wider
if ($width > $max_width) {
$height = ($max_width / $width) * $height;
$width = $max_width;
}

$image_p = imagecreatetruecolor($width, $height);
if($ext1 == "png")
{
imagealphablending($image_p, false);
$colorTransparent = imagecolorallocatealpha($image_p, 0, 0, 0, 127);
imagefill($image_p, 0, 0, $colorTransparent);
imagesavealpha($image_p, true);
}
if($ext1 == "gif")
{
$trnprt_indx = imagecolortransparent($img);
if ($trnprt_indx >= 0)
{
//its transparent
$trnprt_color = imagecolorsforindex($img, $trnprt_indx);
$trnprt_indx = imagecolorallocate($image_p, $trnprt_color['red'], $trnprt_color['green'], $trnprt_color['blue']);
imagefill($image_p, 0, 0, $trnprt_indx);
imagecolortransparent($image_p, $trnprt_indx);
}
}
imagecopyresampled($image_p, $img, 0, 0, 0, 0, $width, $height, $orig_width, $orig_height);
$pathToImages = 'uploads/category-images/';
$fname = $max_width.'-'.$path1;
if($ext1=="jpeg" || $ext1=="jpg")
{
imagejpeg( $image_p, "{$pathToImages}{$fname}" );
}
elseif($ext1=="png")
{
imagepng( $image_p, "{$pathToImages}{$fname}" );
}
elseif($ext1=="gif")
{
imagegif( $image_p, "{$pathToImages}{$fname}" );
}

}
}

if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

$insert_category=mysqli_query($conn,"INSERT INTO subcategory set rcategory_id = '$rcategory_id', category_name = '$category_name', sorting_order = '$sorting_order',  status = '$status', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry ");

if($insert_category)
{
$msg = 'Sub Category Added Successfully';
header('Location:manage-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}

}

if($Submit=='Update')
{

$select_menu_image=mysqli_query($conn,"select * from  subcategory where id='$MenuId' "); 

$img_rows=mysqli_fetch_array($select_menu_image);

if($path1 !='')
{ 
if($img_rows['image_upath'] !='')
{
unlink('uploads/category-images/'.$img_rows['image_upath']);
unlink('uploads/category-images/600-'.$img_rows['image_upath']);
}
}

$update_category=mysqli_query($conn,"update subcategory set rcategory_id = '$rcategory_id', category_name = '$category_name',  sorting_order = '$sorting_order',  status = '$status',  meta_title = '$meta_title', meta_keywords = '$meta_keywords', meta_description = '$meta_description', modified_datetime = NOW() $subQry where id='$MenuId' ");


if($update_category)
{
$msg = 'Sub Category Updated Successfully';
header('Location:manage-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($act=='delete' && $id>0) 
{

$select_menu_image=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_menu_image);


if($img_rows['image_upath'] !='')
{
unlink('uploads/category-images/'.$img_rows['image_upath']);
unlink('uploads/category-images/600-'.$img_rows['image_upath']);
}

$menu_DeleteValues = mysqli_query($conn,"delete from subcategory where id = '$ID' ");
if($menu_DeleteValues)
{
$alert_msg = 'Sub Category Details Deleted Successfully';
header('Location:manage-category.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-category.php?alert_msg='.$alert_msg);
}

}


if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update subcategory set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from subcategory where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
exit();
}

?>
<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'manage-category.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus(id, st)
}        
});
}//alert(act);


</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';

}
}


</script>          <!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Category</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Sub Category</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Sub Category</button>
<!-- Modal -->

</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">List Sub Category</h6>
<hr/>
<?  $select_category=mysqli_query($conn,"select * from  subcategory where category_id='' order by sorting_order desc "); 

if(mysqli_num_rows($select_category)>>0){ 

?>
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
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th>Menu</th>
<th>Priority</th>
<th>Category</th>
<th>Status</th>
<th>Created By</th>
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_category=mysqli_fetch_array($select_category))

{ 
$SNo = $SNo + 1; 
$rcategory_id=$row_category['rcategory_id'];
$category_id=$row_category['category_id'];
$CatId=$row_category['id'];
$category_name=$row_category['category_name'];
$menu_priority=$row_category['sorting_order'];
$status=$row_category['status'];
$created_by=$row_category['created_by'];

$select_menu_category=mysqli_query($conn,"select * from  category where id='$rcategory_id' ");
$row=mysqli_fetch_array($select_menu_category);

$menu_name =stripslashes($row['category_name']);

// if($status == 1){
//    $status='<span class="label-custom label label-default">Active</span>';
// }else{
//     $status='<span class="label-danger label label-default">Inactive</span>'; 
// }

$select_name=mysqli_query($conn,"select * from user where Id='$created_by'");
$row_name=mysqli_fetch_array($select_name); 
$created_name =stripslashes($row_name['name']);      

?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=$rcategory_id; ?></td>
<td><?=$category_name; ?></td>
<td><?=$menu_priority; ?></td>
<td><div id="spSt<?=$CatId?>"></div>
<script>drwStatus('<?=$CatId?>', '<?=$status?>')</script></td>
<td><?=$created_name; ?></td>
<td>
<div class="d-flex order-actions">

<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$CatId; ?>)"><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-category.php?act=delete&id=<?=$CatId ?> ' }"><i class="bx bxs-trash"></i></a>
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

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0d6f00"></i>
</div>
<h5 class="mb-0 text-primary color-0d6f00">Add Sub Category</h5>
</div>
<hr>

<div id="output"></div>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>

<script>

function getedit(val){


$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=category",
success: function(result){

$("#output").html(result);
}});
}

</script>   
<?php

}

include 'template.php';

?>