<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$name=$_POST['name'];
$fetch_name=mysqli_query($conn," select * from module_master where name='$name'"); 
if(mysqli_num_rows($fetch_name)>>0){ 

   $make=mysqli_fetch_array($fetch_name)	  	

?>
<input type="text" class="form-control" id="name" name="ame" placeholder="Client Name" value="<?=$make['name']; ?>">
<? } ?>
