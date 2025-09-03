<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($act=='delete' && $id>0) 
{

$select_menu_image=mysqli_query($conn,"select * from  products where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_menu_image);

if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
if($img_rows['image2'] !='')
{
unlink('uploads/'.$img_rows['image2']);
unlink('uploads/'.$img_rows['thumb_image2']);

}
if($img_rows['image3'] !='')
{
unlink('uploads/'.$img_rows['image3']);
unlink('uploads/'.$img_rows['thumb_image3']);

}
if($img_rows['image4'] !='')
{
unlink('uploads/'.$img_rows['image4']);
unlink('uploads/'.$img_rows['thumb_image4']);

}

if($img_rows['image5'] !='')
{
unlink('uploads/'.$img_rows['image5']);

}

$product_DeleteValues = mysqli_query($conn,"delete from products where id = '$ID' ");
if($product_DeleteValues)
{
$alert_msg = 'Product Details Deleted Successfully';
header('Location:list-product.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:list-product.php?alert_msg='.$alert_msg);
}

}

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update products set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from products where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
exit();
}

if($_POST['act1']=='ust1')
{
ob_clean();
//echo $Status;
if($id != '' && $is_out_of_stock != '')
{
$rs_UpdReg = mysqli_query($conn,"update products set is_out_of_stock = '$is_out_of_stock' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from products where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus1('<?=$rows_Reg['id']?>', '<?=$rows_Reg['is_out_of_stock']?>')</script>
<?
exit();
}
//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'list-product.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus(id, st)
}        
});
}//alert(act);


function chStatus1(id,st){
//alert(id);
$.ajax({
url:'list-product.php',
data:'act1=ust1&id='+id+"&is_out_of_stock="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus1(id, st)
}        
});
}//alert(act);

</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';

}
}

function drwStatus1(id, St){

if(St=='1'){

document.getElementById("spSt1"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus1(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-danger padx-5 radius-30">Out of Stock</span>';
} 
else{
document.getElementById("spSt1"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus1(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-success padx-5 radius-30">In Stock</span>';

}
}

</script>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Product</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Product</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="add-product.php" class="btn btn-primary">Add Product</a>

<!-- Modal -->


</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">List Product</h6>
<hr/>
<?  $select_product=mysqli_query($conn,"select * from  products  order by id desc"); 

if(mysqli_num_rows($select_product)>>0){ 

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
<!-- <th>Date</th> -->
<th >Image</th>

<th >Category</th>
<th >Sub Category</th>
<th>Product Name</th>

<th >Status</th>                                 
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_product=mysqli_fetch_array($select_product))

{ 
$SNo = $SNo + 1; 
$product_id=$row_product['id'];
$rcategory_id=$row_product['rcategory_id'];
$category_id=$row_product['category_id'];

$product_name=$row_product['product_name'];

$image1=$row_product['image1'];
$status=$row_product['status'];

$created_datetime=$row_product['created_datetime'];
$created_by=$row_product['created_by'];


?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>
<td><?=$rcategory_id; ?></td>
<td><?=$category_id; ?></td>
<td><? echo wordwrap($product_name, 12, "<br />\n"); ?></td>

<div id="whatsapp_number"></div>

<td><div id="spSt<?=$product_id?>"></div>
<script>drwStatus('<?=$product_id?>', '<?=$status?>')</script></td>


<td>
<div class="d-flex order-actions">

<a href="add-product.php?id=<?=$product_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-product.php?act=delete&id=<?=$product_id ?> ' }"><i class="bx bxs-trash"></i></a>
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




<?php

}

include 'template.php';

?>