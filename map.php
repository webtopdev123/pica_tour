<?php
	include('include/header.php');
	
	$property_id = 0;
	$Query = "SELECT id, agent_logo, record_no, exterior_photo, type, vacation_rental from property WHERE id = '" . $_REQUEST['tour'] . "'";
	$result_property = $con->DML_executeQry($Query);
	$row_property = mysqli_fetch_object($result_property);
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

	<!-- Skitter Styles -->
	<link href="css/skitter.styles.css" type="text/css" media="all" rel="stylesheet" />
	
	<!-- Skitter JS -->
	<script type="text/javascript" language="javascript" src="js/jquery-1.6.3.min.js"></script>
	<script type="text/javascript" language="javascript" src="js/jquery.easing.1.3.js"></script>
	<script type="text/javascript" language="javascript" src="js/jquery.animate-colors-min.js"></script>
	<script type="text/javascript" language="javascript" src="js/jquery.skitter.min.js"></script>
	
	<!-- Init Skitter -->
	<script type="text/javascript" language="javascript">
		$(document).ready(function() {
			$('.box_skitter_large').skitter({
				theme: 'clean',
				numbers_align: 'center',
				progressbar: true, 
				dots: true, 
				preview: true
			});
		});
	</script>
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

<?php
	$address = str_replace('#', '', $address); 
?>

<section>
	<div id="Container-Div">
    		<iframe width="100%" height="500" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=<?=$address?>&ftid=0x89b63545bca7b2e5:0xfa7fde74ed81f86&amp;t=m&amp;output=embed"></iframe>
            <br />
            <small><a href="https://maps.google.com/maps?f=q&amp;source=embed&amp;hl=en&amp;geocode=&amp;q=<?=$address?>&amp;ie=UTF8&amp;hq=<?=$address?>&amp;t=m" style="color:#0000FF;text-align:left" target="_blank">View Larger Map</a></small>    
     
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
