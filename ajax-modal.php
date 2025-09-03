<?
extract($_REQUEST);
include 'dilg/cnt/join.php';

$ID = $_POST['id'];
if($_POST['act']=='park') 
{ 
if($ID !='0') {
$select_park=mysqli_query($conn,"select * from park where id='$ID' "); 
$park_R=mysqli_fetch_array($select_park);
foreach($park_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">Park Name</label>
<input type="text" class="form-control" id="type" name="park_name" value="<?=$park_name; ?>" placeholder="Park Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Park Name" required>
</div>

<div class="col-md-4">
<label for="inputMenu" class="form-label">Capacity in MW</label>
<input type="text" class="form-control" id="type" name="capacity" value="<?=$capacity; ?>" placeholder="Capacity in MW" required >
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='client') 
{ 
if($ID !='0') {
$select_client=mysqli_query($conn,"select * from client where id='$ID' "); 
$client_R=mysqli_fetch_array($select_client);
foreach($client_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputMenu" class="form-label">Select Park</label>
<select class="form-select" name="park" id="select_park"  onChange="getclilentname(this.value);" required>
<option selected="">Select Park</option>
<? 
$sql=mysqli_query($conn,"select * from  park where status = '1' ORDER BY id asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['park_name']?>"><? echo stripslashes($row['park_name']);?></option>
<?
}
?>  </select>


</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Company Name</label>
<input type="text" class="form-control" id="type" name="company_name" value="<?=$company_name; ?>" placeholder="Company Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Company Name" required>
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Client Name</label>
<input type="text" class="form-control" id="type" name="client_name" value="<?=$client_name; ?>" placeholder="Client Name" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Email</label>
<input type="text" class="form-control" id="type" name="email" value="<?=$email; ?>" placeholder="Email" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Phone Number</label>
<input type="text" class="form-control" id="type" name="phone_num" value="<?=$phone_num; ?>" placeholder="Phone Number" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Contact Person Name</label>
<input type="text" class="form-control" id="type" name="person_name" value="<?=$person_name; ?>" placeholder="Contact Person Name" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">GST Number</label>
<input type="text" class="form-control" id="type" name="gst_number" value="<?=$gst_number; ?>" placeholder="GST Number"  >
</div>
<div class="col-md-4">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>
                 </div>
                 <div class="col-md-4">
<label for="inputMenu" class="form-label">Address</label>
<textarea  class="form-control" id="type" name="address" rows="4" cols="50" placeholder="Address" required ><?=$address; ?></textarea>
</div>
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='solar_module') 
{ 
if($ID !='0') {
$select_solar_module=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$solar_module_R=mysqli_fetch_array($select_solar_module);
foreach($solar_module_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">Name</label>
<input type="text" class="form-control" id="type" name="solar_name" value="<?=$name; ?>" placeholder="Name" required >
<input type="hidden" class="form-control"  name="solar_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='invetor') 
{ 
if($ID !='0') {
$select_invetor=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$invetor_R=mysqli_fetch_array($select_invetor);
foreach($invetor_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">Invetor</label>
<input type="text" class="form-control" id="type" name="invetor" value="<?=$name; ?>" placeholder="Invetor " required >
<input type="hidden" class="form-control"  name="invetor_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='transformer') 
{ 
if($ID !='0') {
$select_transformer=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$transformer_R=mysqli_fetch_array($select_transformer);
foreach($transformer_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">Transformer</label>
<input type="text" class="form-control" id="type" name="transformer" value="<?=$name; ?>" placeholder="Transformer " required >
<input type="hidden" class="form-control"  name="transformer_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='aux') 
{ 
if($ID !='0') {
$select_aux=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$aux_R=mysqli_fetch_array($select_aux);
foreach($aux_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">AUX</label>
<input type="text" class="form-control" id="type" name="aux" value="<?=$name; ?>" placeholder="AUX " required >
<input type="hidden" class="form-control"  name="aux_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='vcb') 
{ 
if($ID !='0') {
$select_vcb=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$vcb_R=mysqli_fetch_array($select_vcb);
foreach($vcb_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">VCB</label>
<input type="text" class="form-control" id="type" name="vcb" value="<?=$name; ?>" placeholder="VCB " required >
<input type="hidden" class="form-control"  name="vcb_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='acb') 
{ 
if($ID !='0') {
$select_acb=mysqli_query($conn,"select * from module_master where id='$ID' "); 
$acb_R=mysqli_fetch_array($select_acb);
foreach($acb_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-5">
<label for="inputMenu" class="form-label">ACB</label>
<input type="text" class="form-control" id="type" name="acb" value="<?=$name; ?>" placeholder="ACB " required >
<input type="hidden" class="form-control"  name="acb_id" value="<?=$ID; ?>" placeholder="Name" required>
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='om_imput') 
{ 
if($ID !='0') {
$select_client=mysqli_query($conn,"select * from client where id='$ID' "); 
$client_R=mysqli_fetch_array($select_client);
foreach($client_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputMenu" class="form-label">Client Name</label>
<input type="text" class="form-control" id="type" name="client_name" value="<?=$client_name; ?>" placeholder="Client Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Company Name" required>
</div>

<div class="col-md-4">
<label for="inputMenu" class="form-label">Date</label>
<input type="text" class="form-control" id="type" name="date" value="<?=$date; ?>" placeholder="Date" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">VCB Reading in MW</label>
<input type="text" class="form-control" id="type" name="vcb_reading" value="<?=$vcb_reading; ?>" placeholder="VCB Reading" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Invetor Reading 1</label>
<input type="text" class="form-control" id="type" name="invetor_reading_1" value="<?=$invetor_reading_1; ?>" placeholder="Invetor Reading 1" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Invetor Reading 2</label>
<input type="text" class="form-control" id="type" name="invetor_reading_2" value="<?=$invetor_reading_2; ?>" placeholder="Invetor Reading 2" required >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Invetor Reading 3</label>
<input type="text" class="form-control" id="type" name="invetor_reading_3" value="<?=$invetor_reading_3; ?>" placeholder="Invetor Reading 3"  >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Invetor Reading 4</label>
<input type="text" class="form-control" id="type" name="invetor_reading_4" value="<?=$invetor_reading_4; ?>" placeholder="Invetor Reading 4"  >
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Invetor Reading 5</label>
<input type="text" class="form-control" id="type" name="invetor_reading_5" value="<?=$invetor_reading_5; ?>" placeholder="Invetor Reading 5"  >
</div>
<div class="col-md-3">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio2">Inactive</label>

                </div>
                 </div>
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>



<? } ?>
<?  
$Company_name = $_POST['company_name'];
if($_POST['act']=='clientname') 
{ 
$select_client_name=mysqli_query($conn,"select * from client where company_name='$Company_name' "); 
$client_name_R=mysqli_fetch_array($select_client_name);
foreach($client_name_R as $K1=>$V1) $$K1 = $V1;
}
?>
<script type="text/javascript">
$('#client_name').val('<?=$client_name; ?>');
</script>

<?  
$Capacity = $_POST['park_name'];
if($_POST['act']=='park_name') 
{ 
$select_capacity=mysqli_query($conn,"select * from park where park_name='$park_name' "); 
$capacity_R=mysqli_fetch_array($select_capacity);
foreach($capacity_R as $K1=>$V1) $$K1 = $V1;
}
?>
<script type="text/javascript">
$('#capacity').val('<?=$capacity; ?>');
</script>
