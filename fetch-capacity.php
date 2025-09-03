<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$park_name=$_POST['park_name'];
$fetch_capacity=mysqli_query($conn,"select * from park where park_name='$park_name'"); 
if(mysqli_num_rows($fetch_capacity)>>0){ 

   $capacity=mysqli_fetch_array($fetch_capacity)	  	

?>
<input type="text" class="form-control" id="capacity" name="capacity" placeholder="Capacity" value="<?=$capacity['capacity']; ?>">
<? } ?>
