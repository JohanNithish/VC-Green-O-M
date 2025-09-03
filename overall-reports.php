<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$Status=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($Submit=='Submit')
{

if($type == 'Reading'){
if($fromDate !='' && $endDate !='')
{
$subquery2 .=" and (date(date) BETWEEN '".$fromDate."' and '".$endDate."')";
}
}
else{
if($fromDate !='' && $endDate !='')
{
$subquery2 .=" and (date(panel_clean_date) BETWEEN '".$fromDate."' and '".$endDate."')";
}
}

}
if($type == 'Reading'){

$select_form1=mysqli_query($conn,"select * from  o_m_input where 1=1 and company_name='$CompanyName' $Subqry $subquery2  order by id asc"); 
$sel_total_vcb = mysqli_query($conn,"select COALESCE(sum(vcb_reading),0) as VCBReading from o_m_input where 1=1 and company_name='$CompanyName'  $Subqry $subquery2  order by id asc");
$rVCB = mysqli_fetch_array($sel_total_vcb);
$Total_VCB_reading = $rVCB['VCBReading'];


$sel_total_reading = mysqli_query($conn,"select COALESCE(sum(invetor_reading),0) as InverterReading from input_reading where 1=1 and company_name='$CompanyName'  $Subqry $subquery2  order by id asc");
$rinverterreading = mysqli_fetch_array($sel_total_reading);
 $Total_InverterReading = $rinverterreading['InverterReading'];




}
else{
$select_form1=mysqli_query($conn,"select * from  panel_clean where 1=1 and company_name='$CompanyName' $Subqry $subquery2  order by id asc"); 
$sel_total_vcb = mysqli_query($conn,"select COALESCE(sum(no_panel_clean),0) as PanelCleaned from panel_clean where 1=1 and company_name='$CompanyName'  $Subqry $subquery2  order by id asc");
$rVCB = mysqli_fetch_array($sel_total_vcb);

$Total_VCB_reading = $rVCB['PanelCleaned'];


}

?>
<body >
<h6 class="mb-0 text-uppercase">Overall Report</h6>

<hr/>

<form action="#" method="post">
<div class="row">

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Client</label>
<select class="form-select" name="CompanyName" id="CompanyName"  required>
<option value="" selected="">Select Client</option>
<? 
$sql=mysqli_query($conn,"select * from  client where status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['company_name']?>" <? if($row['company_name'] == $CompanyName) { ?>selected<? } ?> ><? echo stripslashes($row['company_name']);?></option>
<?
}
?>  </select>
</div>

<div class="col-3">
<label for="inputAddress" class="form-label width-100" >Type</label>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="user_type3" value="Reading" <? if($type=='Reading' || $type=='') { echo 'checked'; } ?> >
<label class="form-check-label" for="user_type3">Reading</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="user_type2" value="Panel Cleaning" <? if($type =='Panel Cleaning') { echo 'checked'; } ?> >
<label class="form-check-label" for="user_type2">Panel Cleaning</label>

</div>

</div>
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type='date' class='result form-control' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'>

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type='date' class='result form-control' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>

</div>

<div class="col-md-12 mb-20">
<label class="form-label"></label><br>
<input type="submit" class="btn btn-primary px-5 aling-cent" name="Submit" value="Submit">

</div>
<? if($type != ''){ 
if($type == 'Reading'){ ?>
<div class="col-md-3 mt-20 mb-20">
<label class="form-label report-title" style="font-size: 16px;"><b>Total VCB Reading: <?=$Total_VCB_reading; ?> MW </b></label>
</div>
<div class="col-md-4 mt-20 mb-20">
<label class="form-label report-title" style="font-size: 16px;"><b>Total Inverter Reading: <?=$Total_InverterReading; ?> MW </b></label>
</div> <? } else { ?>
	<div class="col-md-4 mt-20 mb-20">
<label class="form-label report-title"  style="font-size: 16px;"><b>Total Panel Cleaned: <?=$Total_VCB_reading; ?> </b></label>
</div><? }  } ?>
</div> 
</form>

<?  
if($type != ''){
if(mysqli_num_rows($select_form1)>>0){ 


$fetch_client=mysqli_query($conn,"select num_invetor from o_m_update where company_name='$CompanyName' order by id asc"); 
$client_vcb=mysqli_fetch_array($fetch_client);	  	
 $num_invetor = $client_vcb['num_invetor'];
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


<?  if($type == 'Reading'){ ?>

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
 <th class="ds-none">SNO</th>
<th >Date</th>

<th>VCB Reading</th>
<? for($i=1; $i <=$num_invetor; $i++){  ?>
<th>Inverter Reading <?=$i; ?></th><? } ?>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_form1=mysqli_fetch_array($select_form1))

{ 
$SNo = $SNo + 1; 
$reading_id=$row_form1['id'];
$date=$row_form1['date'];
$vcb_reading=$row_form1['vcb_reading'];

?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=date('d-m-Y', strtotime($date))?></td>
<td><?=$vcb_reading; ?></td>
<?   
$sel_reading=mysqli_query($conn,"select * from input_reading where input_id='$reading_id' order by id asc"); 
while($row_reading=mysqli_fetch_array($sel_reading)) { ?>
<td><?=$row_reading['invetor_reading']; ?></td><? } ?>
</tr>
<? } ?>

</tbody>

</table>
</div><? echo $type; } else { ?>

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
 <th class="ds-none">SNO</th>
<th >Date</th>
<th>Wash Type</th>
<th>No.of Panel Cleaned</th>
<th>Status</th>
<th>Pending Panel</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_form1=mysqli_fetch_array($select_form1))

{ 
$SNo = $SNo + 1; 
$cleaning_id=$row_form1['id'];
$panel_clean_date=$row_form1['panel_clean_date'];
$wash_type=$row_form1['wash_type'];
$no_panel_clean=$row_form1['no_panel_clean'];
$status=$row_form1['status'];
$no_pending_panel=$row_form1['no_pending_panel'];
if($status == 'Completed'){
$PendingPanels = '-';
}else{
	$PendingPanels = $no_pending_panel;
}
?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=date('d-m-Y', strtotime($panel_clean_date))?></td>
<td><?=$wash_type; ?></td>
<td><?=$no_panel_clean; ?></td>
<td><?=$status; ?></td>
<td><?=$PendingPanels; ?></td>
</tr>
<? } ?>

</tbody>

</table>
</div><? } ?>



</div>
</div>
<? } else { echo "No Records Found";  } } ?>

<?php

}

include 'template.php';

?>