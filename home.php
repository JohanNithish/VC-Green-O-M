<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';

$sel_total_client = mysqli_query($conn,"select * from client order by id desc");
$total_client = mysqli_num_rows($sel_total_client);

?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<div class="col">
<div class="card radius-10 bg-success Order">
<div class="card-body"><a href="overall-reports.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total Clients</p>
<h4 class="my-1 text-white"><?=$total_client; ?></h4>

</div>
<div class="widgets-icons bg-white text-success ms-auto"><i class="fadeIn animated bx bx-comment-add"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-primary  Packed bg-gradient">
<div class="card-body">
<a href="overall-reports.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Reading Details</p>
<h4 class="my-1 text-white"></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-cart-alt"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger Shipped bg-gradient">
<div class="card-body">
<a href="overall-reports.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Panel Cleaned Details</p>
<h4 class="my-1 text-white"></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-cookie"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>
   <?php
   
}

include 'template.php';

?>