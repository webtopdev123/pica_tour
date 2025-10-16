<?php

	include('include/header.php');
	$property_id = 0;
	$Query = "SELECT id, record_no, exterior, ga_id, type, vacation_rental from property WHERE id = '" . $_REQUEST['tour'] . "'";
	$result_property = $con->DML_executeQry($Query);
	$row_property = mysqli_fetch_object($result_property);
	$exterior = $row_property->exterior;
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
	<?php /*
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
	*/ ?>
	<?php include('include/navigation.inc.php'); ?>
</header>

<div class="clr"></div>

<section>
	
    <div id="Container-Div">
        
        <table width="100%" cellspacing="3" align="center" style="background:#fff; padding:25px;">
        
        <?php
		
			$exterior_pics = explode(", ", $exterior);
			$i = 1;
			
			echo '<tr>';			
			foreach($exterior_pics as $pic)
			{	
		?>
        		<td align="right"><img src="../<?=$pic?>" width="590" height="391"></td>
        <?php
				$i++;
				
				if ($i==EXTERIOR_COLUMNS){
					echo '</tr><tr>';
					$i=1;
				}
			}
		?>
        
        </table>
        
        <!--<div class="gallerycontainer" style="width:500px; min-height:450px;"> 
            <a class="thumbnail" href="#thumb"><img src="image/exterior/e1a.jpg" border="0"><span><img src="image/exterior/e1.jpg"></span></a> 
            <a class="thumbnail" href="#thumb"><img src="image/exterior/e2a.jpg" border="0"><span><img src="image/exterior/e2.jpg"></span></a>
            <a class="thumbnail" href="#thumb"><img src="image/exterior/e3a.jpg" border="0"><span><img src="image/exterior/e3.jpg"></span></a> 
            <a class="thumbnail" href="#thumb"><img src="image/exterior/e4a.jpg" border="0"><span><img src="image/exterior/e4.jpg"></span></a> 
            <a class="thumbnail" href="#thumb"><img src="image/exterior/e4a.jpg" border="0"><span><img src="image/exterior/e4.jpg"></span></a>                                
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
