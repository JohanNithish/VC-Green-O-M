<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "image-upload-script.php";

$product_name = addslashes($product_name);
$product_code = addslashes($product_code);
$product_description = addslashes($product_description);
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);
if(isset($_POST['Submit']))
{

if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
$img_subqry .= ", thumb_image2 = '$filetext2'";
}
if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
$img_subqry .= ", thumb_image3 = '$filetext3'";
}
if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
$img_subqry .= ", thumb_image4 = '$filetext4'";
}

if($Submit=='Add')
{

$insert_product=mysqli_query($conn,"insert into products set rcategory_id = '$rcategory_id',category_id = '$category_id',  product_name = '$product_name', product_description = '$product_description', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', created_datetime = NOW() $img_subqry ");
$products_id = $conn->insert_id;

for($i=0; $i<=count($relatedrcategory_id); $i++)
{
if($relatedrcategory_id[$i] !='')
{ 

$tot_count = $tot_count +1;

$RelMenu_name=addslashes($relatedrcategory_id[$i]); 
$RelCategory_name=addslashes($related_category_id[$i]); 
$RelProduct_name=addslashes($related_product_id[$i]); 

$related_InsValues=mysqli_query($conn,"insert into related_product set product_id='$products_id', rcategory_id='$RelMenu_name', category_id = '$RelCategory_name', product_name = '$RelProduct_name'");

}
}
if($insert_product)
{
$msg = 'Product Added Successfully';
header('Location:list-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update')
{
$select_product_image=mysqli_query($conn,"select * from products where id='$ID' "); 
$img_rows=mysqli_fetch_array($select_product_image);

if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
}
}

if($filetext2 !='')
{ 
if($img_rows['image2'] !='')
{

unlink('uploads/'.$img_rows['image2']);

}
}

if($filetext3 !='')
{ 
if($img_rows['image3'] !='')
{

unlink('uploads/'.$img_rows['image3']);
}
}

if($filetext4 !='')
{ 
if($img_rows['image4'] !='')
{
unlink('uploads/'.$img_rows['image4']);
}
}
if($path5 !='')
{ 
if($img_rows['image5'] !='')
{
unlink('uploads/'.$img_rows['image5']);
// unlink('uploads/'.$img_rows['thumb_image5']);

}
}
$del_related_product_rows = mysqli_query($conn,"delete from related_product where product_id='$ID'");
$update_product=mysqli_query($conn,"update products set rcategory_id = '$rcategory_id',category_id = '$category_id',  product_name = '$product_name', product_description = '$product_description', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', created_datetime = NOW() $img_subqry where id='$ID' ");
$LastProductId = $ID;
for($i=0; $i<=count($relatedrcategory_id); $i++)
{
if($relatedrcategory_id[$i] !='')
{ 

$tot_count = $tot_count +1;

$RelMenu_name=addslashes($relatedrcategory_id[$i]); 
$RelCategory_name=addslashes($related_category_id[$i]); 
$RelProduct_name=addslashes($related_product_id[$i]); 


$related_InsValues=mysqli_query($conn,"insert into related_product set product_id='$LastProductId', rcategory_id='$RelMenu_name', category_id = '$RelCategory_name', product_name = '$RelProduct_name'");

}
}
if($update_product)
{
$msg = 'Product Updated Successfully';
header('Location:list-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  products where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$CategoryId=$rows_R['category_id'];

}

?>

<script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>

<link rel="stylesheet" href="crop/croppie.css"/>

<body onLoad="getcategory('<?=$rcategory_id; ?>');<?  $select_relatedproduct=mysqli_query($conn,"select * from  related_product where product_id='$ID'"); $sno =0; while($row_realsproduct=mysqli_fetch_array($select_relatedproduct)) { $SNo = $SNo + 1;  ?>getrelatedcategory('<?=$row_realsproduct["rcategory_id"]; ?>', <?=$SNo; ?>,'<?=$row_realsproduct["category_id"]; ?>');getrelatedsubcategory('<?=$row_realsproduct["rcategory_id"]; ?>','<?=$row_realsproduct["category_id"]; ?>', <?=$SNo; ?>,'<?=$row_realsproduct["product_name"]; ?>');<? } ?>">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Products</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Product</li>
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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">

<div class="row g-3">
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Category</label>
<select class="form-select" name="rcategory_id" id="rcategory_id"  onChange="getcategory(this.value);" required>
<option selected="">Select Category</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Sub Category</label>
<span id="Category_ID" >
<select name="category_id" id="category_id" class="form-control" >
<option value="">Select Sub Category</option>
</select>
</span>
</div>
<div class="col-md-4">
<label for="inputtext" class="form-label">Product Name</label>
<input type="text" class="form-control" id="product_name" name="product_name" placeholder="Product Name" value="<?=$product_name; ?>">
</div>
<hr>
<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 1</label>
<input class="form-control" type="file" id="file1" name="file1" <? if($image1 =='') { echo "required"; } ?> onchange="preview(1)">
<input type="text" name="filetext1" value="<?=$profile_picture; ?>" class="form-control input-hidden" id="profile_images1" placeholder="profile_images" <? if($image1 =='') { echo "required"; } ?>>

<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> --><br> <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
<? } ?></div>
<div id="uploaded_image1"></div>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 2</label>
<input class="form-control" type="file" id="file2" name="file2" onchange="preview(2)">
<input type="hidden" name="filetext2" value="<?=$profile_picture; ?>" class="form-control" id="profile_images2" placeholder="profile_images" >
<br>
<div id="output2">
<? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src2?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image2"></div>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 3</label>
<input class="form-control" type="file" id="file3" name="file3" onchange="preview(3)">

<input type="hidden" name="filetext3" value="<?=$profile_picture; ?>" class="form-control" id="profile_images3" placeholder="profile_images" >
<br />

<div id="output3">
<? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src3?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image3"></div>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 4</label>
<input class="form-control" type="file" id="file4" name="file4" onchange="preview(4)">
<input type="hidden" name="filetext4" value="<?=$profile_picture; ?>" class="form-control" id="profile_images4" placeholder="profile_images" >
<br />
<div id="output4">
<? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br> <img src="<?=$thumb_img_src4?>" style=" max-height:100px;">
<? } ?>
</div>
<div id="uploaded_image4"></div>
</div>
<!-- //catlagoue Upload -->
<div class="col-md-6">
<label for="inputLastName" class="form-label"> Catalogue Upload <span class="color-red">(PDF only) </span></label>
<input class="form-control" type="file" id="file5" name="file5">

<br />

<div id="output5">
<? if($image5 !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$image4; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> </a><br> <img src="assets/images/Our/pdf.png" style=" max-height:100px;">
<? } ?>
</div>
</div>


<hr>

<div class="col-12">
<label for="inputAddress" class="form-label">Meta Title</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="3" name="meta_title" ><?=stripslashes($meta_title)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress2" class="form-label">Meta Description</label>
<textarea class="form-control" id="inputAddress2" placeholder="Meta Description..." rows="3" name="meta_description" ><?=stripslashes($meta_description)?></textarea>
</div>
<div class="col-12">
<label for="inputAddress2" class="form-label">Meta Keywords</label>
<textarea class="form-control" id="inputAddress2" placeholder="Meta Keywords 2..." rows="3" name="meta_keywords" ><?=stripslashes($meta_keywords)?></textarea>
</div>
<hr/>
<div class="col-12">
<label for="inputAddress" class="form-label">Long Description</label>
<textarea id="editor1" name="product_description" ><?=stripslashes($product_description)?></textarea>
</div>



<? if($ID =='') { ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<h5 class="mb-0 text-uppercase">Related Products</h5>
<hr/>
</div>
<hr>
<div id="frm_scentsreal">
<div class="row g-2 mt-10" id="p_scentsreal">
<div class="col-md-3">
<label for="inputtext" class="form-label">Select Category</label>
<select class="form-select" name="relatedrcategory_id[]" id="related_rcategory1" onChange="getrelatedcategory(this.value,1);" required="">
<option value="" selected="">Select Category</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Sub Category</label>
<span id="Related_Category_ID1" >
<select name="related_category_id[]" id="related_category_id1" class="form-control" >
<option value="">Select Sub Category</option>
</select>
</span>
</div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Product</label>
<span id="Related_Subcategory_ID1" >
<select name="related_product_id[]" id="related_product_id1" class="form-control" >
<option value="">Select Product</option>
</select>
</span>
</div>
<div class="col-md-2">
<label for="inputtext" class="form-label">Action</label>
<button type="button" id="addScntreal" class="btn btn-primary" style="width: 100%">Add </button>
</div>
</div>
</div>
</div>
</div>
</div> <? } else { ?>
<div class="col-xl-12 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<h5 class="mb-0 text-uppercase">Related Products</h5>
<hr/>
</div>
<hr>
<div id="frm_scentsreal">
<div class="row g-3 mt-10" >
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Category</label></div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Sub Category</label></div>
<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Product</label></div>
<div class="col-md-2">
<label for="inputFirstName" class="form-label">Action</label></div>
</div>
<? $selectRelated_P = mysqli_query($conn, "select * from related_product where product_id='$ID'"); 
$R=0;
while($row_related_p=mysqli_fetch_array($selectRelated_P)) {
$R=$R+1;
$MenuName = $row_related_p['rcategory_id'];
?>
<div class="row g-2 mt-10" id="p_scentsreal">
<div class="col-md-3">
<select class="form-select" name="relatedrcategory_id[]" id="related_rcategory<?=$R; ?>"  onChange="getrelatedcategory(this.value,<?=$R; ?>);" required>
<option selected="">Select Category</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $MenuName) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>  </select>
</div>
<div class="col-md-3">
<span id="Related_Category_ID<?=$R; ?>" >
<select name="related_category_id[]" id="related_category_id<?=$R; ?>" class="form-control" >
<option value="">Select Sub Category</option>
</select>
</span>
</div>
<div class="col-md-4">
<span id="Related_Subcategory_ID<?=$R; ?>" >
<select name="related_product_id[]" id="related_product_id<?=$R; ?>" class="form-control" >
<option value="">Select Product</option>
</select>
</span>
</div>
<? if($R == 1){ ?>
<div class="col-md-2">

<button type="button" id="addScntreal" class="btn btn-primary" style="width: 100%">Add </button>
</div><? } else { ?>
<div class="col-md-2" id="remScntreal" onclick="removeContreal(this);"><button type="button" class="btn btn-danger " style="width: 100%">Remove</button></div><? } ?>
</div><? } ?>
</div>
</div>
</div>
</div> <? } ?>
<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>
</div>
</form>
<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
	<a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
var scntDivreal = $("#frm_scentsreal");
var j = $("[id=p_scentsreal]").length + 1;
$(function() {
$("#addScntreal").click(function() {
if(j <= 20){
$(
'<div class="row g-3 mt-10" id="p_scentsreal"><div class="col-md-3"><select class="form-select" name="relatedrcategory_id[]" id="related_rcategory'+j+'" onChange="getrelatedcategory(this.value,'+j+');" required><option  selected="">Select Menu</option><? $sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); while($row=mysqli_fetch_array($sql)){ ?><option value="<?=$row['category_name']?>"  ><? echo stripslashes($row['category_name']);?></option><? } ?></select></div><div class="col-md-3"><span id="Related_Category_ID'+j+'" ><select name="related_category_id[]" id="related_category_id'+j+'" class="form-control" ><option value="">Select Category</option></select></span></div><div class="col-md-4"><span id="Related_Subcategory_ID'+j+'" ><select name="related_product_id[]" id="related_product_id'+j+'" class="form-control" ><option value="">Select Product</option></select></span></div><div class="col-md-2" id="remScntreal" onclick="removeContreal(this);"><button type="button" class="btn btn-danger " style="width: 100%">Remove</button></div></div>'
).appendTo(scntDivreal);

j++;
}
return false;
});
});

function removeContreal(_this) {
if (j > 1) {
$(_this).parent().remove();
j--;
}
}

function removeCont(_this) {
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

</script>

<script src="https:////cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
<!-- <script>

CKEDITOR.replace("ckplot");
CKEDITOR.instances["ckplot"].setData()
</script> -->

<script>  
$(document).ready(function(){

	$image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:530,
      height:530,
      type:'square' //circle
    },
    boundary:{
      width:550,
      height:530
    }
  });

  // $('#upload_image').on('change', function(){
   
  // });


  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image'+ID).html(data);
        }
      });
    })
  });

});  


function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
	$('#uploadimageModal').modal('hide');

}

</script>
<script>

CKEDITOR.replace( 'editor');

</script>

<script>

CKEDITOR.replace( 'editor1');

</script>
<script>

CKEDITOR.replace( 'editor2');
</script>

<script type="text/javascript">
function getXMLHTTP() {
var xmlhttp=false;
try{
xmlhttp=new XMLHttpRequest();
}
catch(e) {     
try{        
xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
}
catch(e){
try{
xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
}
catch(e1){
xmlhttp=false;
}
}
}

return xmlhttp;
}

function getrelatedcategory(rcategory_id,cnt,catid) {   

var strURL="fetch-related-category.php?cnt="+cnt+"&rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id="+catid;

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Related_Category_ID'+cnt).innerHTML=req.responseText;    

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}

function getrelatedsubcategory(rcategory_id, category_id,cnt,subcateid) {    

var strURL="fetch-related-subcategory.php?cnt="+cnt+"&rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id="+subcateid;

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Related_Subcategory_ID'+cnt).innerHTML=req.responseText;   

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}
function getcategory(rcategory_id) {   
// alert(rcategory_id);
var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$CategoryId?>";

var req = getXMLHTTP();

if (req) {

req.onreadystatechange = function() {
if (req.readyState == 4) {
// only if "OK"
if (req.status == 200) {            
document.getElementById('Category_ID').innerHTML=req.responseText;    

} else {
alert("There was a problem while using XMLHTTP:\n" + req.statusText);
}
}       
}     
req.open("GET", strURL, true);
req.send(null);
}   
}


function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}

function validateForm(){

}

</script>
<!-- <script>

CKEDITOR.replace("ckplot2");
CKEDITOR.instances["ckplot2"].setData()
</script> -->


<?php

}

include 'template.php';

?>