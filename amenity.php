<?php

	include('include/header.php');
	
	$property_id = 0;
	
	$Query = "SELECT id, record_no, amenity, type, vacation_rental from property WHERE id = '" . $_REQUEST['tour'] . "'";
	$result_property = $con->DML_executeQry($Query);
	$row_property = mysqli_fetch_object($result_property);
	$amenity = $row_property->amenity;
	$property_id = $row_property->id;
	$type = $row_property->type;
	
	$vacation_rental = $row_property->vacation_rental;
	
	$mode = (isset($_REQUEST['mode']) && $_REQUEST['mode']!='')?$_REQUEST['mode']:'';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<title>Homes Eye View</title>
	
	<link href="css/styles.css" type="text/css" media="all" rel="stylesheet" />

	<script src="js/tabcontent.js" type="text/javascript"></script>
    <link href="css/css2.css" rel="stylesheet" type="text/css">
	<?php include_once("analyticstracking.php") ?>
</head>
<body>

<header>
	<div id="Headers">
        <div id="Headers-Div">
            <div id="Header-Top">
                <?php include('include/top-header.inc.php'); ?>
            </div>
            <div class="clr"></div>
	        <div id="Header-Bot">
            	<?php include('include/navigation.inc.php'); ?>
            </div>
        </div>

    </div>
</header>
<div class="clr"></div>

<section>
	
    <div id="Container-Div">
    	
        <table width="100%" cellspacing="3" align="center"  style="background:#fff; padding:25px;">
        
        <?php
		
			$amenity_pics = explode(", ", $amenity);
			
			
			foreach($amenity_pics as $dir)
			{
				//echo $dir;
				
				//check if directory exist
				if (!is_dir($dir)){ die('<td align="center">No amenity photographs have been assigned for this property!</td>'); } 
	
				$images = glob($dir."*.{jpg,JPG}", GLOB_BRACE);
				//$images = glob($dir."*.*", GLOB_BRACE);
				
				//var_dump($images);
				$i = 1;
				echo '<tr>';	
				
				foreach($images as $image) 
				{
							
					
		?>
					<td align="right">
						<img src="thumb.php?src=<?php echo $image ?>&size=590x" />
					</td>
        <?php
					/* <img src="<?=$image?>" width="590"> */
					
					$i++;
				
					if ($i==3){
						echo '</tr><tr>';
						$i=1;
					}
				}
				
			}
		?>
        
        </table>
        
        <!--<div class="gallerycontainer" style="width:500px; min-height:450px;"> 
            <a class="thumbnail" href="#thumb"><img src="image/amenity/l1.jpg" border="0"><span><img src="image/amenity/a1.jpg"></span></a> 
            <a class="thumbnail" href="#thumb"><img src="image/amenity/l2.jpg" border="0"><span><img src="image/amenity/a2.jpg"></span></a>
            <a class="thumbnail" href="#thumb"><img src="image/amenity/l3.jpg" border="0"><span><img src="image/amenity/a3.jpg"></span></a> 
            <a class="thumbnail" href="#thumb"><img src="image/amenity/l4.jpg" border="0"><span><img src="image/amenity/a4.jpg"></span></a> 
        </div>-->
    <div class="clr"></div>
    </div>	
</section>
        <div class="clr"></div>

<footer>
	<div id="Footers">
	    <?php include('include/footer.inc.php'); ?>
  	</div>
</footer>
    
</body>
</html>
