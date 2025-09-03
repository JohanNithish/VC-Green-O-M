<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
<a href="home.php">	<img src="assets/images/Our/vc-green.png" style="width:100px;"></a>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-repeat"></i>
</div>
<div class="menu-title">Manage Master</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-park.php') { ?>mm-active<? } ?>"> <a href="manage-park.php"><i class="bx bx-right-arrow-alt"></i>Park Master</a>
</li>
<li class="<? if($Pagename=='manage-client.php') { ?>mm-active<? } ?>"> <a href="manage-client.php"><i class="bx bx-right-arrow-alt"></i>Client Master </a></li>

<li class="<? if($Pagename=='manage-solar-module.php') { ?>mm-active<? } ?>"> <a href="manage-solar-module.php"><i class="bx bx-right-arrow-alt"></i>Solar Module Master</a>
</li>
<li class="<? if($Pagename=='manage-invetor.php') { ?>mm-active<? } ?>"> <a href="manage-invetor.php"><i class="bx bx-right-arrow-alt"></i>Inverter Master</a>
</li>
<li class="<? if($Pagename=='manage-transformer.php') { ?>mm-active<? } ?>"> <a href="manage-transformer.php"><i class="bx bx-right-arrow-alt"></i>Transformer Master</a>
</li>
<li class="<? if($Pagename=='manage-aux.php') { ?>mm-active<? } ?>"> <a href="manage-aux.php"><i class="bx bx-right-arrow-alt"></i>Auxiliary Transformers</a>
</li>
<li class="<? if($Pagename=='manage-vcb.php') { ?>mm-active<? } ?>"> <a href="manage-vcb.php"><i class="bx bx-right-arrow-alt"></i>VCB</a>
</li>
<li class="<? if($Pagename=='manage-acb.php') { ?>mm-active<? } ?>"> <a href="manage-acb.php"><i class="bx bx-right-arrow-alt"></i>ACB</a>
</li>
</li>
</ul>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-circle-plus"></i>
</div>
<div class="menu-title">O&M Update</div>
</a>
<ul>
<li class="<? if($Pagename=='o-m-update.php') { ?>mm-active<? } ?>"> <a href="o-m-update.php"><i class="bx bx-right-arrow-alt"></i>O&M Update</a>
</li>
<li class="<? if($Pagename=='o-m-update-list.php') { ?>mm-active<? } ?>"> <a href="o-m-update-list.php"><i class="bx bx-right-arrow-alt"></i>O&M List </a></li>
</ul>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">O&M Input</div>
</a>
<ul>
<li class="<? if($Pagename=='o-m-input.php') { ?>mm-active<? } ?>"> <a href="o-m-input.php"><i class="bx bx-right-arrow-alt"></i>O&M Input</a>
</li>
<li class="<? if($Pagename=='o-m-input-list.php' || $Pagename=='o-m-input-view.php') { ?>mm-active<? } ?>"> <a href="o-m-input-list.php"><i class="bx bx-right-arrow-alt"></i>O&M List </a></li>
<li class="<? if($Pagename=='panel-clean-list.php') { ?>mm-active<? } ?>"> <a href="panel-clean-list.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean List </a></li>

</ul>
</li>
<? /*
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Panel Clean</div>
</a>
<ul>
<li class="<? if($Pagename=='add-panel-clean.php') { ?>mm-active<? } ?>"> <a href="add-panel-clean.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean Input</a>
</li>
<li class="<? if($Pagename=='panel-clean-list.php') { ?>mm-active<? } ?>"> <a href="panel-clean-list.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean List </a></li>
</ul>
</li> */ ?>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-line-chart"></i>
</div>
<div class="menu-title">Reports</div>
</a>
<ul>
<li class="<? if($Pagename=='overall-reports.php') { ?>mm-active<? } ?>"> <a href="overall-reports.php"><i class="bx bx-right-arrow-alt"></i>Overall Reports</a>
</li>
</ul>
</li>

<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>