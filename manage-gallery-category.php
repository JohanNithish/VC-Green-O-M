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

if($Submit=='Add')
{

$insert_category=mysqli_query($conn,"INSERT INTO gallery_category set category_name = '$category_name', status = '1', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry ");


if($insert_category)
{
$msg = 'Category Added Successfully';
header('Location:manage-gallery-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}

}

if($Submit=='Update')
{

$update_category=mysqli_query($conn,"update gallery_category set category_name = '$category_name', status = '1',  modified_datetime = NOW() $subQry where id='$MenuId' ");

if($update_category)
{
$msg = 'Category Updated Successfully';
header('Location:manage-gallery-category.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($act=='delete' && $id>0) 
{

$category_DeleteValues = mysqli_query($conn,"delete from gallery_category where id = '$ID' ");
if($category_DeleteValues)
{
$alert_msg = 'Category Details Deleted Successfully';
header('Location:manage-gallery-category.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-gallery-category.php?alert_msg='.$alert_msg);
}

}

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update gallery_category set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from gallery_category where id = '$id'");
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
url:'manage-gallery-category.php',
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


</script>

<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Category</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Category</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Category</button>
<!-- Modal -->

</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">List Category</h6>
<hr/>
<?  $select_category=mysqli_query($conn,"select * from  gallery_category order by id desc "); 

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
<th style="display: none;">SNO</th>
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
$category_id=$row_category['id'];
$category_name=$row_category['category_name'];
$status=$row_category['status'];
$created_datetime=$row_category['created_datetime'];
$created_by=$row_category['created_by'];

$select_name=mysqli_query($conn,"select * from user where Id='$created_by'");
$row_name=mysqli_fetch_array($select_name); 
$created_name =stripslashes($row_name['name']);      


?>
<tr>
  
   <td  style="display: none;"><?=$SNo; ?></td>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=$category_name; ?></td>
<td><div id="spSt<?=$category_id?>"></div>
<script>drwStatus('<?=$category_id?>', '<?=$status?>')</script></td>

<td><?=$created_name; ?></td>
<td>
<div class="d-flex order-actions">

<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$category_id; ?>)"><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-gallery-category.php?act=delete&id=<?=$category_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
<div class="modal-dialog modal-l">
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
<h5 class="mb-0 text-primary color-0d6f00">Add Category</h5>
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
data: "id="+val+"&act=gallery_category",
success: function(result){

$("#output").html(result);
}});
}

</script>	
<?php

}

include 'template.php';

?>