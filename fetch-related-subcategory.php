<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='') header('Location:index.php');
date_default_timezone_set("Asia/Kolkata");
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$Pagename=basename($_SERVER['PHP_SELF']); 
$rcategory_id=$_GET['rcategory_id'];
$category_id=$_GET['category_id'];
$related_product_id=$_GET['subcategory_id'];
$cnt=$_GET['cnt'];
if($related_product_id !='undefined'){
$Proqry = "and product_name='$related_product_id'";
}
 
?>
<select name="related_product_id[]" id="product_id<?=$cnt; ?>" class="form-control" required>
 <option value="" <? if($related_product_id == '') { ?>selected<? } ?>>Select Product</option>
 

  <? $fetch_scat_id=mysqli_query($conn, "select * from products where rcategory_id='$rcategory_id' and category_id = '$category_id' $Proqry order by product_name asc");



						if(mysqli_num_rows($fetch_scat_id)>>0)
						{
						while($scat_id_details=mysqli_fetch_array($fetch_scat_id))
						{
						?>
  <option value="<?=$scat_id_details['product_name']?>" <? if($scat_id_details['product_name'] == $related_product_id) { ?>selected<? } ?> ><?=stripslashes($scat_id_details['product_name']);?></option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Product Found</option>
  <?
	}
?>
</select>
