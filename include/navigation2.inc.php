<?php $filename = basename($_SERVER['PHP_SELF']); ?>
<div id="Navigation" style="width:100%">
	<nav id="primary_nav_wrap">
	<?php
		$Query = "SELECT id,name from property_levels 
		WHERE property_id = '" . $property_id . "' AND image <> '' ";
		$result_property = $con->DML_executeQry($Query);
		$i=1;
	?>
	<select id="ddlMenu">
	<?php while ($row_property = mysqli_fetch_object($result_property)){
		$property_name = ($_REQUEST['fID']==$row_property->id)?'<span style="color:#018633;">'.$row_property->name.'</span>':$row_property->name;
	?>
		<?php /* <a style="width:50px;" href="<?='index2.php?tour='.$tour_id.'&mode='.$_REQUEST['mode'].'&fID='.$row_property->id?>"><?=$property_name?></a> */ ?>
		<option value="<?=$row_property->id?>" <?=($_REQUEST['fID']==$row_property->id)?'selected':''?>><?php echo $property_name; ?></option>
	<?php $i++;	} ?>
	</select>
	</nav>
</div>
<?php /*
<ul>
  <li> 
	...
  </li>
</ul> 
*/ ?>
<script>
	$("#ddlMenu").change(function () {
        var floorID = this.value;
        window.location='index2.php?tour=<?=$tour_id?>&mode=<?=$_REQUEST['mode']?>&fID='+floorID;
    });
</script>