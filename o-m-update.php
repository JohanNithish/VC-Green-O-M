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
if(isset($_POST['Submit']))
{
if($Submit=='Add')
{

$insert_om_update=mysqli_query($conn,"insert into o_m_update set company_name='$company_name', client_name='$client_name', park_name='$park_name', ac_capacity='$ac_capacity', dc_capacity='$dc_capacity', wp1='$wp1', wp2='$wp2', solar_1='$solar_1', num_solar_1='$num_solar_1', solar_2='$solar_2', num_solar_2='$num_solar_2', invetor='$invetor', invetor_capacity='$invetor_capacity', num_invetor='$num_invetor', transformer='$transformer', capacity_transformer='$capacity_transformer',  aux='$aux', capacity_aux='$capacity_aux', vcb='$vcb', capacity_vcb='$capacity_vcb', acb='$acb', capacity_acb='$capacity_acb', created_datetime = '$currentTime' ");
if($insert_om_update)
{
$msg = 'Operation and Maintenance Updated Successfully';
header('Location:o-m-update-list.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}
if($Submit=='Update')
{
$insert_om_update=mysqli_query($conn,"update o_m_update set company_name='$company_name', client_name='$client_name', park_name='$park_name', ac_capacity='$ac_capacity', dc_capacity='$dc_capacity', wp1='$wp1', wp2='$wp2', solar_1='$solar_1', num_solar_1='$num_solar_1', solar_2='$solar_2', num_solar_2='$num_solar_2', invetor='$invetor', invetor_capacity='$invetor_capacity', num_invetor='$num_invetor', transformer='$transformer', capacity_transformer='$capacity_transformer',  aux='$aux', capacity_aux='$capacity_aux', vcb='$vcb', capacity_vcb='$capacity_vcb', acb='$acb', capacity_acb='$capacity_acb', modified_datetime = '$currentTime' where id='$id' ");
if($insert_om_update)
{
$msg = 'Operation and Maintenance Updated Successfully';
header('Location:o-m-update-list.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
}
if($ID !='') {
$select_om=mysqli_query($conn,"select * from o_m_update where id='$ID' "); 
$fetch_om_R=mysqli_fetch_array($select_om);
foreach($fetch_om_R as $K1=>$V1) $$K1 = $V1;
}
?>

<style>
.col-md-6, .col-md-3, .col-md-8, .col-md-4, .col-md-2{
  margin-top: 5px;
}
h5{
  margin-top: 8px !important;
      font-size: 1.15rem;
      color: #112665;
}
.card{
      margin-bottom: 1.0rem;
}
.form-control,.form-select{
  line-height: 1;
}
</style>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">O&M</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">O&M Update</li>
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

<div class="col-md-6">
<label for="inputFirstName" class="form-label">Select Company</label>
<select class="form-select" name="company_name" id="company_name"  onChange="getclilentname(this.value);" required>
<option selected="">Select Company</option>
<? 
$sql=mysqli_query($conn,"select * from  client where status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['company_name']?>" <? if($row['company_name'] == $company_name) { ?>selected<? } ?> ><? echo stripslashes($row['company_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-6">
  <label for="inputtext" class="form-label">Client</label>
<span id="ClientName"> 
  <input type="hidden" class="form-control" id="client_name" name="client_name" placeholder="Client Name" value="<?=$client_name; ?>">
<p for="client_name" class="client"><?=$client_name ?></p>
</span>
</div>  
</div>
  </div>
  </div>
  </div>
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="row g-3">
<h5>Park</h5>

<div class="col-md-6">
<label for="inputFirstName" class="form-label">Select Park</label>
<select class="form-select" name="park_name" id="park_name"  required>
<option selected="">Select Park</option>
<? 
$sql=mysqli_query($conn,"select * from  park where status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['park_name']?>" <? if($row['park_name'] == $park_name) { ?>selected<? } ?> ><? echo stripslashes($row['park_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">A/C Capacity</label>
<input type="text" class="form-control"  name="ac_capacity" placeholder="A/C Capacity " value="<?=$ac_capacity; ?>">
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">D/C Capacity</label>
<span id="capacity">
<input type="text" class="form-control"  name="dc_capacity" placeholder="D/C Capacity " value="<?=$dc_capacity; ?>">
</span>
</div>
</div>
</div>
  </div>
  </div>
  <div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Solar Module Type 1</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make</label>
<select class="form-select" name="solar_1" required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='Solar Module' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $solar_1) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">Wp</label>
<input type="text" class="form-control"  name="wp1" placeholder="Wp" value="<?=$wp1; ?>">
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">NOS</label>
<input type="text" class="form-control"  name="num_solar_1" placeholder="NoS" value="<?=$num_solar_1; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
  <div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Solar Module Type 2</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make</label>
<select class="form-select" name="solar_2"    required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='Solar Module' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $solar_2) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">Wp</label>
<input type="text" class="form-control"  name="wp2" placeholder="Wp" value="<?=$wp2; ?>">
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">NOS</label>
<input type="text" class="form-control"  name="num_solar_2" placeholder="Nos" value="<?=$num_solar_2; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
  <div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Inverter</h5>

<div class="col-md-6">
<label for="inputFirstName" class="form-label">Make</label>
<select class="form-select" name="invetor"  required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='Invetor' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $invetor) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">Capacity</label>
<input type="text" class="form-control"  name="invetor_capacity" placeholder="Capacity" value="<?=$invetor_capacity; ?>">
</div>
<div class="col-md-3">
<label for="inputtext" class="form-label">No. of Inverter</label>
<input type="text" class="form-control" name="num_invetor" placeholder="No. of Invetor" value="<?=$num_invetor; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
   <div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Transformer</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make</label>
<select class="form-select" name="transformer"  required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='Transformer' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $transformer) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">Capacity</label>
<input type="text" class="form-control" name="capacity_transformer" placeholder="Capacity" value="<?=$capacity_transformer; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
  <div class="col-xl-4 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Auxiliary Transformers</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make </label>
<select class="form-select" name="aux" required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='AUX' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $aux) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">Capacity</label>
<input type="text" class="form-control"  name="capacity_aux" placeholder="Capacity" value="<?=$capacity_aux; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
<div class="col-xl-4 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>VCB</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make </label>
<select class="form-select" name="vcb" required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='VCB' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $vcb) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">KA</label>
<input type="text" class="form-control"  name="capacity_vcb" placeholder="KA" value="<?=$capacity_vcb; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
    <div class="col-xl-4 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>ACB</h5>

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Make </label>
<select class="form-select" name="acb"  required>
<option selected="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  module_master where type='ACB' and status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['name']?>" <? if($row['name'] == $acb) { ?>selected<? } ?> ><? echo stripslashes($row['name']);?></option>
<?
}
?>  </select>
</div>

<div class="col-md-4">
<label for="inputtext" class="form-label">Amp</label>
<input type="text" class="form-control" name="capacity_acb" placeholder="Amp" value="<?=$capacity_acb; ?>">
</div>
  </div>
  </div>
  </div>
  </div>
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<script>
function getclilentname(val){

$.ajax({
url: "fetch-client.php", 
type: "POST",
data: "company_name="+val,
success: function(result){
$("#ClientName").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>