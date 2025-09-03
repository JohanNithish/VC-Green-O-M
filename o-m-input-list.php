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
$om_DeleteValues = mysqli_query($conn,"delete from o_m_input where id ='$ID' order by id asc");
$reading_DeleteValues = mysqli_query($conn,"delete from input_reading where input_id ='$ID' order by id asc");
if($om_DeleteValues && $reading_DeleteValues)
{
$alert_msg = 'Operation and Maintenance Input Deleted Successfully';
header('Location:o-m-input-list.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:o-m-input-list.php?alert_msg='.$alert_msg);
}
}
?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">O&M Input</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List O&M</li>
</ol>
</nav>
</div>
</div>
<h6 class="mb-0 text-uppercase">List O&M</h6>
<hr/>
<?  $select_om_input=mysqli_query($conn,"select * from o_m_input order by id desc "); 
if(mysqli_num_rows($select_om_input)>>0){ 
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
<th>VCB</th>
<th>VCB Reading</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_om_input=mysqli_fetch_array($select_om_input))
{ 
$SNo = $SNo + 1; 
$om_input_id=$row_om_input['id'];
$om_input_company=$row_om_input['company_name'];
$om_input_client=$row_om_input['client_name'];
$date=$row_om_input['date'];
$vcb_input=$row_om_input['vcb_input'];
$vcb_reading=$row_om_input['vcb_reading'];
$status=$row_om_input['status'];     
?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td class="ds-none"><?=$SNo; ?></td>
<td><?=$om_input_company; ?><br>Client: <?=$om_input_client; ?></td>
<td><?=$date; ?></td>
<td><?=$vcb_input; ?></td>
<td><?=$vcb_reading; ?></td>
<td>
<div class="d-flex order-actions">
<a href="o-m-input-view.php?id=<?=$om_input_id; ?>" class="btn btn-add btn-sm "  ><i class="lni lni-eye"></i></a>
<a href="o-m-input.php?id=<?=$om_input_id; ?>&type=Reading" class="btn btn-add btn-sm ms-3"  ><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='o-m-input-list.php?act=delete&id=<?=$om_input_id ?> ' }"><i class="bx bxs-trash"></i></a>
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