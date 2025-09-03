<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$currentdate = date('Y-m-d');
$Company_name=$_POST['company_name'];
$fetch_client=mysqli_query($conn,"select * from o_m_update where company_name='$Company_name' "); 
if(mysqli_num_rows($fetch_client)>>0){ 
$client_vcb=mysqli_fetch_array($fetch_client);	  	
foreach($client_vcb as $K1=>$V1) $$K1 = $V1;;
if($num_solar_2 ==''){
$num_solar_2 = 0;
}else{
	$num_solar_2= $num_solar_2;
}
?>
<style>
h5{
color: #112665;
}
</style>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">O&M</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Panel Input</li>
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



<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Panel Clean  - <?=$num_solar_1 + $num_solar_2; ?> ( Panels )</h5>

<div class="col-md-4">
<label for="inputtext" class="form-label">Date</label>
<input type="date" class="form-control"  name="panel_clean_date" placeholder="Date " value="<?=$panel_clean_date; ?>"> 
</div> 
<div class="col-md-4">
<label for="inputAddress" class="form-label width-100" >Wash Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="wash_type" id="inlineRadio1" value="Wet" <? if($wash_type =='Wet' || $wash_type=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Wet</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="wash_type" id="inlineRadio2" value="Dry" <? if($wash_type =='Dry') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Dry</label>

</div>

</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">No of Panel Cleaned</label>
<input type="text" class="form-control"  name="no_panel_clean" placeholder="NOS" value="">
</div>

<div class="col-md-6">
<label for="inputtext" class="form-label">Remarks</label>
<textarea class="form-control" name="pannel_remarks"></textarea></div>
<div class="col-md-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio5" value="Completed" <? if($status =='Completed') { echo 'checked'; } ?> required onclick="getpanelstatus(0);">
<label class="form-check-label" for="inlineRadio5">Completed</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio4" value="Pending" <? if($status =='Pending' ) { echo 'checked'; } ?> required onclick="getpanelstatus(1);">
<label class="form-check-label" for="inlineRadio4">Pending</label>
</div>
</div>
<div class="col-md-4 ds-none" id="pendin_panel">
<label for="inputtext" class="form-label">Pending Panel (NOS)</label>
<input type="text" class="form-control"  name="no_pending_panel" placeholder="NOS" value="">
</div>
</div>
</div>
</div>
</div>
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5 " value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>
<? } ?>


