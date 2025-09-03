<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
$Type=$_GET['type'];
$msg=$_GET['msg'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

if(isset($_POST['Submit']))
{
if($Submit=='Add')
{
$CountReading = count(array_filter($invetor_reading));
if($CountReading >> 0){
$insert_om_update=mysqli_query($conn,"insert into o_m_input set company_name='$company_name', client_name='$client_name', date='$date', vcb_input='$vcb_input', vcb_reading='$vcb_reading', noof_invetor='$noof_invetor',  created_datetime= '$currentTime' ");
$input_id   =   $conn->insert_id;
$invetor_readings= count($invetor_reading);
for($x=0; $x<$invetor_readings; $x++){
$reading=$invetor_reading[$x];
$reading_num=$num_reading[$x];
$insert_om_update=mysqli_query($conn,"insert into input_reading set  input_id='$input_id',  date='$date', company_name='$company_name', invetor_name='$invetor', invetor_reading_num='$reading_num', invetor_reading='$reading', invetor_capacity='$invetor_capacity', created_datetime= '$currentTime' ");
}
}
if($no_panel_clean !='' && $status !=''){

$insert_panel_update=mysqli_query($conn,"insert into panel_clean set company_name='$company_name', client_name='$client_name',  panel_clean_date='$date', wash_type='$wash_type', no_panel_clean='$no_panel_clean', pannel_remarks='$pannel_remarks', status='$status', no_pending_panel='$no_pending_panel', created_datetime= '$currentTime' ");
}

if($insert_om_update || $insert_panel_update)
{
$msg = 'Operation and Maintenance Reading Added Successfully';
header('Location:o-m-input-list.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit=='Update')
{

if($Type == 'Reading'){
$update_om_update=mysqli_query($conn,"update o_m_input set company_name='$company_name', client_name='$client_name', date='$date', vcb_input='$vcb_input', vcb_reading='$vcb_reading', noof_invetor='$noof_invetor', modified_datetime = '$currentTime' where id='$ID' ");
$invetor_readings= count($invetor_reading);
for($x=0; $x<$invetor_readings; $x++){

$reading=$invetor_reading[$x];
$reading_num=$num_reading[$x];
$update_om_reading=mysqli_query($conn,"update input_reading set   date='$date', company_name='$company_name', invetor_name='$invetor',  invetor_reading='$reading', invetor_capacity='$invetor_capacity', created_datetime= '$currentTime'  where input_id='$ID' and invetor_reading_num='$reading_num'");
}
}
if($Type == 'Panel'){
$update_panel_update=mysqli_query($conn,"update panel_clean set company_name='$company_name', client_name='$client_name',  panel_clean_date='$date', wash_type='$wash_type', no_panel_clean='$no_panel_clean', pannel_remarks='$pannel_remarks', status='$status', no_pending_panel='$no_pending_panel', modified_datetime = '$currentTime' where id='$ID' ");

}

if($update_om_update || $update_panel_update)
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
if($ID !='' && $Type=='Reading') {
$select_om=mysqli_query($conn,"select * from o_m_input where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
$currentdate = $date;

// $select_reading=mysqli_query($conn,"select * from input_reading where id='$ID' "); 
// $fetch_reading=mysqli_fetch_array($select_reading);
// foreach($fetch_reading as $K1=>$V1) $$K1 = $V1;
}

if($ID !='' && $Type=='Panel') {
$select_om=mysqli_query($conn,"select * from panel_clean where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
$currentdate = $panel_clean_date;

}

?>
<body <? if($ID !=''){?> onload="getclilentvcb('<?=$company_name; ?>');"<?}?>>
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
<div class="col-md-4">
  <label for="inputtext" class="form-label">Reading Date</label>
<input type="date" class="form-control"  name="date" placeholder="Date " value="<?if($ID !=''){echo $date; } else{ echo $currentdate;} ?>"> 
</div> 
</div>
  </div>
  </div>
  </div>
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="row g-3">
<h5>VCB Reading in MW</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make </label>
<input type="hidden" class="form-control" id="vcb_input" name="vcb_input" placeholder="VCB" value="<?=$vcb_input; ?>">
<p for="vcb_input" class="client"><?=$vcb_input; ?></p>
</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">Reading (MW)</label>
<input type="text" class="form-control"  name="capacity_vcb" placeholder="MW" value="<?=$vcb_reading; ?>">
</div>
</div>
</div>
  </div>
  </div>
</div>
</div>


</form>
<script>
function getclilentvcb(val){

$.ajax({
url: "fetch-client-vcb.php", 
type: "POST",
data: "company_name="+val+"&Inputid=<?=$ID; ?>&Type=<?=$Type; ?>",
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