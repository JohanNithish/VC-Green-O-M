<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($act=='delete' && $ID>0) 
{
$om_DeleteValues = mysqli_query($conn,"delete from panel_clean where id ='$ID' order by id asc");
if($om_DeleteValues)
{
$alert_msg = 'Panel Clean Deleted Successfully';
header('Location:panel-clean-list.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:panel-clean-list.php?alert_msg='.$alert_msg);
}
}
?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Panel Clean</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Panel Clean</li>
</ol>
</nav>
</div>
</div>
<h6 class="mb-0 text-uppercase">List Panel Clean</h6>
<hr/>
<?  $select_Cleaning=mysqli_query($conn,"select * from panel_clean order by id desc "); 
if(mysqli_num_rows($select_Cleaning)>>0){ 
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
<th class="ds-none">SNO</th>
<th>Company Info</th>
<th>Date</th>
<th>Wash Type</th>
<th>No.of Panel Cleaned</th>
<th>Status</th>
<th>Pending</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_clean=mysqli_fetch_array($select_Cleaning))
{ 

$SNo = $SNo + 1; 
$cleaning_id=$row_clean['id'];
$om_input_company=$row_clean['company_name'];
$om_input_client=$row_clean['client_name'];
$panel_clean_date=$row_clean['panel_clean_date'];
$no_panel_clean=$row_clean['no_panel_clean'];

 $wash_type=$row_clean['wash_type'];
$status=$row_clean['status'];
$no_pending_panel=$row_clean['no_pending_panel'];
if($status == 'Completed'){
$PendingPanels = '-';
}else{
	$PendingPanels = $no_pending_panel;
}  

?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td class="ds-none"><?=$SNo; ?></td>
<td><?=$om_input_company; ?><br>Client: <?=$om_input_client; ?></td>

<td><?=date('d-m-Y', strtotime($panel_clean_date))?></td>
<td><?=$wash_type; ?></td>
<td><?=$no_panel_clean; ?></td>
<td><?=$status; ?></td>
<td><?=$PendingPanels; ?></td>
<td>
<div class="d-flex order-actions">
<a href="o-m-input.php?id=<?=$cleaning_id; ?>&type=Panel" class="btn btn-add btn-sm ms-3"  ><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='panel-clean-list.php?act=delete&id=<?=$cleaning_id ?> ' }"><i class="bx bxs-trash"></i></a>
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

<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=aux",
success: function(result){
$("#output").html(result);
}});
}
</script>	
<?php
}
include 'template.php';
?>