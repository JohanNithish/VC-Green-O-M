<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
$msg=$_GET['msg'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
if(isset($_POST['Submit']))
{
if($Submit=='Add')
{

$insert_om_update=mysqli_query($conn,"insert into panel_clean set company_name='$company_name', client_name='$client_name',  panel_clean_date='$panel_clean_date', wash_type='$wash_type', no_panel_clean='$no_panel_clean', pannel_remarks='$pannel_remarks', status='$status', no_pending_panel='$no_pending_panel', created_datetime= '$currentTime' ");

if($insert_om_update)
{
$msg = 'Operation and Maintenance Panel Clean Added Successfully';
header('Location:panel-clean-list.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit=='Update')
{
$insert_om_update=mysqli_query($conn,"update o_m_update set company_name='$company_name', client_name='$client_name', park_name='$park_name', ac_capacity='$ac_capacity', dc_capacity='$dc_capacity', solar_1='$solar_1', num_solar_1='$num_solar_1', solar_2='$solar_2', num_solar_2='$num_solar_2', invetor='$invetor', invetor_capacity='$invetor_capacity', num_invetor='$num_invetor', transformer='$transformer', capacity_transformer='$capacity_transformer',  aux='$aux', capacity_aux='$capacity_aux', vcb='$vcb', capacity_vcb='$capacity_vcb', acb='$acb', capacity_acb='$capacity_acb', modified_datetime = '$currentTime' where id='$id' ");
if($insert_om_update)
{
$msg = 'Operation and Maintenance Reading Updated Successfully';
header('Location:o-m-input-list.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
if($ID !='') {
$select_om=mysqli_query($conn,"select * from o_m_input where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
// $select_reading=mysqli_query($conn,"select * from input_reading where id='$ID' "); 
// $fetch_reading=mysqli_fetch_array($select_reading);
// foreach($fetch_reading as $K1=>$V1) $$K1 = $V1;
}
?>
<div id="ClientNameVCB">
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">O&M</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">O&M Input</li>
</ol>
</nav>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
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
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="row g-3">
<h5>Company</h5>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Company Name</label>
<select class="form-select" name="company_name" id="company_name"  onChange="getclilentvcb(this.value);" required>
<option selected="">Select Company</option>
<? 
$sql=mysqli_query($conn,"select * from  o_m_update ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['company_name']?>" <? if($row['company_name'] == $company_name) { ?>selected<? } ?> ><? echo stripslashes($row['company_name']);?></option>
<?
}
?>  </select>
</div>

<div class="col-md-4">
  
  <label for="inputtext" class="form-label">Client</label>
<input type="hidden" class="form-control" id="client_name" name="client_name" placeholder="Client Name" value="<?=$client_name; ?>">
<p for="client_name" class="client"><?=$client_name; ?></p>
</div> 

</div>
  </div>
  </div>
  </div>
<div class="col-xl-6 ">

  </div>
</div>
</div>


</form>
<script>
function getclilentvcb(val){

$.ajax({
url: "fetch-panel-clean.php", 
type: "POST",
data: "company_name="+val,
success: function(result){
$("#ClientNameVCB").html(result);
}});
}

function getpanelstatus(type){
if(type == 1){
$("#pendin_panel").show();
}else{
$("#pendin_panel").hide();

}
}
</script>
<?php
}
include 'template.php';
?>