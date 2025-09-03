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

$insert_menu=mysqli_query($conn,"INSERT INTO category set category_name = '$category_name', sorting_order = '$sorting_order', status = '$status', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry ");

if($insert_menu)
{
$msg = 'Category Added Successfully';
header('Location:manage-menu.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';

}

}

if($Submit=='Update')
{


$update_menu=mysqli_query($conn,"update category set category_name = '$category_name', sorting_order = '$sorting_order', status = '$status',  meta_title = '$meta_title', meta_keywords = '$meta_keywords', meta_description = '$meta_description', modified_datetime = NOW() $subQry where id='$MenuId' ");


if($update_menu)
{
$msg = 'Category Updated Successfully';
header('Location:manage-menu.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($act=='delete' && $ID>0) 
{


$menu_DeleteValues = mysqli_query($conn,"delete from category where id = '$ID' ");
if($menu_DeleteValues)
{
$alert_msg = 'Category Details Deleted Successfully';
header('Location:manage-menu.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-menu.php?alert_msg='.$alert_msg);
}

}


?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Category</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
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
<?  $select_menu=mysqli_query($conn,"select * from  category order by sorting_order asc "); 

if(mysqli_num_rows($select_menu)>>0){ 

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
<th>Status</th>
<th>Created By</th>
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_menu=mysqli_fetch_array($select_menu))

{ 
$SNo = $SNo + 1; 
$menu_id=$row_menu['id'];
$menu_name=$row_menu['category_name'];
$menu_priority=$row_menu['sorting_order'];
$status=$row_menu['status'];
$created_datetime=$row_menu['created_datetime'];
$created_by=$row_menu['created_by'];

if($status == 1){
$status='<span class="label-custom label label-default">Active</span>';
}else{
$status='<span class="label-danger label label-default">Inactive</span>'; 
}
$select_name=mysqli_query($conn,"select * from user where Id='$created_by'");
$row_name=mysqli_fetch_array($select_name); 
$created_name =stripslashes($row_name['name']);      


?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=$menu_name; ?></td>
<td><?=$menu_priority; ?></td>
<td><?=$status; ?></td>
<td><?=$created_name; ?></td>
<td>
<div class="d-flex order-actions">

<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$menu_id; ?>)"><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-menu.php?act=delete&id=<?=$menu_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Add Category</h5>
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
data: "id="+val+"&act=menu",
success: function(result){

$("#output").html(result);
}});
}

</script>	
<?php

}

include 'template.php';

?>