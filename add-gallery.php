<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$filename1 = $_FILES['image1']['name'];
$filesize1 = $_FILES['image1']['size'];
if($filename1 != '')
{
$image_info1 = getimagesize($_FILES["image1"]["tmp_name"]);
$image_width1 = $image_info1[0];
$image_height1 = $image_info1[1];
$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
$image_size1 = ($filesize1 / 1024);
if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png')
{
$path1 = time().'_'.str_replace(" ","_",$filename1);
$image_path1 = "uploads/gallery-images/".$path1;
$up_path1 = "gallery-images/".$path1;
copy($_FILES['image1']['tmp_name'],$image_path1);
chmod($image_path1,0777);

$img_subqry = ", image1 = '$up_path1'";

// some settings
$max_upload_width = 400;
$max_upload_height = 400;

$fld_name = 'image1';

// if uploaded image was JPG/JPEG
if($_FILES[$fld_name]["type"] == "image/jpeg" || $_FILES[$fld_name]["type"] == "image/pjpeg"){  
$image_source = imagecreatefromjpeg($_FILES[$fld_name]["tmp_name"]);
}   
// if uploaded image was GIF
if($_FILES[$fld_name]["type"] == "image/gif"){  
$image_source = imagecreatefromgif($_FILES[$fld_name]["tmp_name"]);
} 
// BMP doesn't seem to be supported so remove it form above image type test (reject bmps) 
// if uploaded image was BMP
if($_FILES[$fld_name]["type"] == "image/bmp"){  
$image_source = imagecreatefromwbmp($_FILES[$fld_name]["tmp_name"]);
}     
// if uploaded image was PNG
if($_FILES[$fld_name]["type"] == "image/x-png"){
$image_source = imagecreatefrompng($_FILES[$fld_name]["tmp_name"]);
}


$tmb_remote_file = "uploads/gallery-images/".time().'_thumb_'.str_replace(" ","_",$_FILES[$fld_name]["name"]);
$tmb_image_path1 = "gallery-images/".time().'_thumb_'.str_replace(" ","_",$_FILES[$fld_name]["name"]);
imagejpeg($image_source,$tmb_remote_file,100);
chmod($tmb_remote_file,0755);
$img_subqry .= ", thumb_image1 = '$tmb_image_path1'";


// get width and height of original image
list($image_width, $image_height) = getimagesize($tmb_remote_file);
if($image_width>$max_upload_width || $image_height >$max_upload_height){
$proportions = $image_width/$image_height;
if($image_width>$image_height){
$new_width = $max_upload_width;
//$new_height = round($max_upload_width/$proportions);
$new_height = $max_upload_height;
}   
else{
$new_height = $max_upload_height;
//$new_width = round($max_upload_height*$proportions);
$new_width = $max_upload_width;
}   

$new_image = imagecreatetruecolor($new_width , $new_height);
$image_source = imagecreatefromjpeg($tmb_remote_file);
imagecopyresampled($new_image, $image_source, 0, 0, 0, 0, $new_width, $new_height, $image_width, $image_height);
imagejpeg($new_image,$tmb_remote_file,100);
imagedestroy($new_image);
}
imagedestroy($image_source);
}
} 

$title = addslashes($title);
$description = addslashes($description);


if(isset($_POST['Submit']))
{


if($Submit=='Add')
{


$insert_gallery=mysqli_query($conn,"insert into gallery set title = '$title', description = '$description', status = '$status', created_datetime = '$currentTime' $img_subqry ");
echo "insert into gallery set title = '$title', description = '$description', status = '$status', created_datetime = '$currentTime' $img_subqry";

if($insert_gallery)
{

$msg = 'Gallery Added Successfully';
header('Location:list-gallery.php?msgs='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}

if($Submit=='Update')
{

$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);

if($path1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
}

$update_gallery=mysqli_query($conn,"update gallery set title = '$title',description = '$description', modified_datetime='$currentTime' $img_subqry where id='$ID' ");
if($update_gallery)
{
$msg = 'Gallery Updated Successfully';
header('Location:list-gallery.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_gallery_id=mysqli_query($conn,"select * from  gallery where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_gallery_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>
<style>

input:required:focus {
border: 2px solid red;
outline: none;
}

</style>
<body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Gallery</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Gallery</li>
</ol>
</nav>
</div>
</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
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
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Gallery Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<!-- <div class="col-md-6">
<label for="inputtext" class="form-label">Title</label>
<input type="text" class="form-control" id="title" name="title" placeholder="Title" value="<?=$title; ?>" >
</div> -->
<div class="col-md-6">
<label for="inputLastName" class="form-label">Category</label>

<select class="form-select" name="title" id="title"  required>
<option selected="">Select Category</option>
<? 
$sql=mysqli_query($conn,"select * from  gallery_category where status = '1' ORDER BY category_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $title) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>
</select>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Image (600px * 600px)</label>
<input class="form-control" type="file" id="image1" name="image1" <? if($image1 =='') { echo "required"; } ?>>
<br />
<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> --><br> <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
<? } ?></div>
</div>
<div class="col-12">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" maxlength="110" placeholder="Description..." rows="2" name="description" required><?=stripslashes($description)?></textarea>
</div>

<hr/>


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
</div>
</div>
</div>

</div>  

<div class="row g-3">

<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

</div>
</div>
</form>


<?php
}
include 'template.php';
?>