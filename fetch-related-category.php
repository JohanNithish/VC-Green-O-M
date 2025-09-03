<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='') header('Location:index.php');

include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$rcategory_id=$_GET['rcategory_id'];
$CategoryId=$_GET['category_id'];
$callsubcatfunction=$_GET['callsubcatfunction'];
$cnt=$_GET['cnt'];

?>

<select name="related_category_id[]" id="related_category_id<?=$cnt; ?>" class="form-control" <? if($callsubcatfunction == 1) { ?> onChange="getrelatedsubcategory('<?=$rcategory_id;?>', this.value,<?=$cnt;?>);" <? } ?> required>
  <option value="" <? if($category_id == '') { ?>selected<? } ?>>Select Sub Category</option>


  <? $fetch_pcat_id=mysqli_query($conn,"select * from subcategory where rcategory_id='$rcategory_id' and category_id = '' order by sorting_order asc"); 
   
   	  if(mysqli_num_rows($fetch_pcat_id)>>0){ 
						
						
						while($pcat_id_details=mysqli_fetch_array($fetch_pcat_id))
						{
						?>
  <option value="<?=$pcat_id_details['category_name']?>" <? if($pcat_id_details['category_name'] == $CategoryId) { ?>selected<? } ?> >
  <?=stripslashes($pcat_id_details['category_name']);?>
  </option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Category Found</option>
  <?
	}
?>
</select>
