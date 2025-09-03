<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$company_name=$_POST['company_name'];
$fetch_company=mysqli_query($conn,"select * from client where company_name='$company_name'"); 
if(mysqli_num_rows($fetch_company)>>0){ 

   $client=mysqli_fetch_array($fetch_company)	  	

?>
<input type="hidden" class="form-control" id="client_name" name="client_name" placeholder="Client Name" value="<?=$client['client_name']; ?>">
<p for="client_name" class="client"><?=$client['client_name']; ?></p>
<? } ?>
