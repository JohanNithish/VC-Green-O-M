<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$solar_name = addslashes($solar_name);
if($Submit=='Add')
{
$insert_solar_module=mysqli_query($conn,"INSERT INTO module_master set type='Solar Module', name = '$solar_name', status = '$status',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
if($insert_solar_module)
{
$msg = 'Solar Module Added Successfully';
header('Location:manage-solar-module.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit=='Update')
{
$update_solar_module=mysqli_query($conn,"update module_master set name = '$solar_name', status = '$status', modified_datetime ='$currentTime'  where id='$solar_id' ");
if($update_solar_module)
{
$msg = 'Solar Module Updated Successfully';
header('Location:manage-solar-module.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
if($act=='delete' && $ID>0) 
{
$solar_module_DeleteValues = mysqli_query($conn,"delete from module_master where id ='$ID' ");
if($solar_module_DeleteValues)
{
$alert_msg = 'Solar Module Details Deleted Successfully';
header('Location:manage-solar-module.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-solar-module.php?alert_msg='.$alert_msg);
}
}
?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Solar Module</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Solar Module</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Solar Module</button>
<!-- Modal -->
</div>
</div>
</div>
<h6 class="mb-0 text-uppercase">List Solar Module</h6>
<hr/>
<?  $select_solar_module=mysqli_query($conn,"select * from module_master where type='Solar Module'"); 
if(mysqli_num_rows($select_solar_module)>>0){ 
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
<th>SNo</th>
<th>Solar Module Name</th>
<th>Status</th>
<th>Created By</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_solar_module=mysqli_fetch_array($select_solar_module))
{ 
$SNo = $SNo + 1; 
$solar_id=$row_solar_module['id'];
$solar_module_name=$row_solar_module['name'];
$status=$row_solar_module['status'];
$created_datetime=$row_solar_module['created_datetime'];
$created_by=$row_solar_module['created_by'];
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
<td><?=$SNo; ?></td>
<td><?=$solar_module_name; ?></td>
<td><?=$status; ?></td>
<td><?=$created_name; ?></td>
<td>
<div class="d-flex order-actions">
<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$solar_id; ?>)"><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-solar-module.php?act=delete&id=<?=$solar_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
<h5 class="mb-0 text-primary color-af251c">Add Solar Module</h5>
</div>
<hr>
<div id="output"></div>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=solar_module",
success: function(result){
$("#output").html(result);
}});
}
</script>	
<?php
}
include 'template.php';
?>