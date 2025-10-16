<?php $filename = basename($_SERVER['PHP_SELF']); ?>
<div id="Navigation">
<nav id="primary_nav_wrap">
<?php
	$Query = "SELECT id,name from property_levels WHERE property_id = '" . $property_id . "' AND image <> '' ";
	$result_property = $con->DML_executeQry($Query);
	$i=1;
	
	while ($row_property = mysqli_fetch_object($result_property))
	{	
		$property_name = ($_REQUEST['fID']==$row_property->id)?'<span style="color:#018633;">'.$row_property->name.'</span>':$row_property->name;
?>
		<a style="width:50px;" href="<?='index.php?tour='.$tour_id.'&mode='.$_REQUEST['mode'].'&fID='.$row_property->id?>"><?=$property_name?></a>
<?php    
		$i++;	
	}
?>
</nav>
</div>
<?php /*
<ul>
  <li> 
	...
  </li>
</ul> 
*/ ?>
  
  <?php /*
	<?php if ($type==2) { ?>	
		<a href="index.php?tour=<?=$property_id?>&mode=<?=$_REQUEST['mode']?>" <?=($filename=='index.php')?'class="Active-Nav"':''?>>Tour</a>
    
	<?php } else { ?>
		<a href="#" <?=($filename=='index.php')?'class="Active-Nav"':''?>>Tour</a>
		
	<?php } ?>
	
	<?php if ($type!=2) { ?>  
	<ul>
	 <?php
		$Query = "SELECT id,name from property_levels WHERE property_id = '" . $property_id . "' AND image != '' ";
		$result_property = $con->DML_executeQry($Query);
		$i=1;
		
		while ($row_property = mysqli_fetch_object($result_property))
		{	
			$property_name = ($_REQUEST['fID']==$row_property->id)?'<span style="color:#018633;">'.$row_property->name.'</span>':$row_property->name;
			
	?>
	
			<li><a style="width:170px;" href="<?='index.php?tour='.$tour_id.'&mode='.$_REQUEST['mode'].'&fID='.$row_property->id?>"><?=$property_name?></a></li>
	
	<?php    
			$i++;	
		}
    ?>
	</ul>
	<?php } ?>
	
  </li>
  <li><a href="map.php?tour=<?=$tour_id?>&mode=<?=$_REQUEST['mode']?>" <?=($filename=='map.php')?'class="Active-Nav"':''?>>Map</a></li>
  
  <?php if ($type==1 || $type==4) { ?>  
  <li> <a href="exterior.php?tour=<?=$tour_id?>&mode=<?=$_REQUEST['mode']?>" <?=($filename=='exterior.php')?'class="Active-Nav"':''?>>Exterior</a> </li>
  <?php } ?>
  
  </ul>
  */ ?>


<div id="Navigation-Sub">
    <?php
	/*
    $Query = "SELECT id,name from property_levels WHERE property_id = '" . $property_id . "'";
    $result_property = $con->DML_executeQry($Query);
	$i=1;
	
    while ($row_property = mysql_fetch_object($result_property))
    {
		echo ($i==1)?'':'|';
		
		$property_name = ($_REQUEST['fID']==$row_property->id)?'<span style="color:#018633;">'.$row_property->name.'</span>':$row_property->name;
		
    ?>
        <a href="<?='index.php?tour='.$_REQUEST['tour'].'&mode='.$_REQUEST['mode'].'&fID='.$row_property->id?>"><?=$property_name?></a>
    <?php    
		$i++;	
     }
	 
	 */
    ?>
	
</div>