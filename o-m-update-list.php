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
$om_DeleteValues = mysqli_query($conn,"delete from o_m_update where id ='$ID' order by id asc");
if($om_DeleteValues)
{
$alert_msg = 'Operation and Maintenance Details Deleted Successfully';
header('Location:o-m-update-list.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:o-m-update-list.php?alert_msg='.$alert_msg);
}
}
?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">O&M Update</div>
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
<?  $select_om_update=mysqli_query($conn,"select * from o_m_update order by id desc "); 
if(mysqli_num_rows($select_om_update)>>0){ 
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
<th class="ds-none">SNO</th>
<th>Company Info</th>
<th>Park Info</th>
<th>Solar Module</th>
<th>Inverter</th>
<th>Transformer</th>

<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_om_update=mysqli_fetch_array($select_om_update))
{ 
$SNo = $SNo + 1; 
$om_update_id=$row_om_update['id'];
$om_update_company=$row_om_update['company_name'];
$om_update_client=$row_om_update['client_name'];
$park_name=$row_om_update['park_name'];
$ac_capacity=$row_om_update['ac_capacity'];
$dc_capacity=$row_om_update['dc_capacity'];
$solar_1=$row_om_update['solar_1'];
$solar_2=$row_om_update['solar_2'];
$num_solar_1=$row_om_update['num_solar_1'];
$num_solar_2=$row_om_update['num_solar_2'];
$invetor=$row_om_update['invetor'];
$num_invetor=$row_om_update['num_invetor'];
$invetor_capacity=$row_om_update['invetor_capacity'];
$transformer=$row_om_update['transformer'];
$capacity_transformer=$row_om_update['capacity_transformer'];
$capacity_aux=$row_om_update['capacity_aux'];
$aux=$row_om_update['aux'];
$vcb=$row_om_update['vcb'];
$capacity_vcb=$row_om_update['capacity_vcb'];
$capacity_acb=$row_om_update['capacity_acb'];
$acb=$row_om_update['acb'];
$status=$row_om_update['status'];     
?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>

<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><?=$om_update_company; ?></td>
<td><?=$park_name; ?> <?if($ac_capacity !=''){ ?><br><? echo "AC: "; echo $ac_capacity;}?> <? if($dc_capacity !=''){ ?><br><? echo "DC: "; echo $dc_capacity;} ?></td>
<td><?if($solar_1 !=''){echo "Type 1- "; echo $solar_1; ?>:<?=$num_solar_1;} ?><?if($solar_2 !=''){ ?><br><?echo "Type 2- "; echo $solar_2; ?>:<?=$num_solar_2;} ?></td>
<td><?=$invetor; ?><?if($invetor_capacity !=''){ ?><br><?echo "Capacity: "; echo $invetor_capacity; } ?>
<?if($num_invetor !=''){ ?><br><?echo "No. of Inverter: "; echo $num_invetor;} ?></td>
<td><?if($transformer){ echo $transformer;} ?><?if($capacity_transformer){ ?><br><? echo "Capacity: "; echo $capacity_transformer; } ?></td>

<td>
<div class="d-flex order-actions">
<a href="o-m-update.php?id=<?=$om_update_id; ?>" class="btn btn-add btn-sm"  ><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='o-m-update-list.php?act=delete&id=<?=$om_update_id ?> ' }"><i class="bx bxs-trash"></i></a>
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