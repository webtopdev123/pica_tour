<?php
	
	include('include/header.php');
	include('include/ConnectionMgr.php');	
	include('include/ConnectionMgr2.php');	
	
	$con = new ConnectionMgrx();
	$con2 = new ConnectionMgr();
	define('UPLOAD_DIR','../app/uploads/');
	
	$property_id = 0;

	if (isset($_REQUEST['booking_no']) && $_REQUEST['booking_no']!='')
	{
		$Query = "SELECT id, agent_logo, record_no, agent_logo, exterior_photo, ga_id, type, 
		vacation_rental, address, square_footage
		FROM property WHERE record_no = '" . $_REQUEST['booking_no'] . "'";
	}
	else
	{
		$Query = "SELECT id, agent_logo, record_no, agent_logo, exterior_photo, ga_id, type, 
		vacation_rental, address, square_footage
		FROM property WHERE id = '" . $_REQUEST['tour'] . "'";
	}
	
	$result_property = $con->DML_executeQry($Query);
	$row_property = mysqli_fetch_object($result_property);
	if(empty($row_property)){
		die;
	}
	
	
	

	$exterior_photo = $row_property->exterior_photo;	
	$property_id = (isset($row_property->id)) ? $row_property->id : 0;
	$type = $row_property->type;
	$tour_id = $row_property->id;

	$vacation_rental = $row_property->vacation_rental;
	   
	if (isset($_REQUEST['fID']) && $_REQUEST['fID']!='')
	{
		$_SESSION['floor_id'] = $_REQUEST['fID'];
	}
	
	if (isset($_REQUEST['fID']) && $_REQUEST['fID']!='')
		$Query = 'SELECT * FROM property_levels WHERE property_id = '.$property_id.' AND id = '.$_SESSION['floor_id'];	
	else
		$Query = 'SELECT * FROM property_levels WHERE property_id = '.$property_id;

	//echo $Query;
	$resultP = $con->DML_executeQry($Query);
	$rowP = mysqli_fetch_object($resultP);
	$level = (isset($rowP->id))?$rowP->id:0; 
	
	
	if ($type == 2)
		$Query = "SELECT * from property_pictures WHERE property_id = " . $property_id;
	else
		$Query = "SELECT * from property_pictures WHERE property_id = " . $property_id . " AND level = ".$level;

	$result_property_pictures = $con->DML_executeQry($Query);
	
	$mode = (isset($_REQUEST['mode']) && $_REQUEST['mode']!='')?$_REQUEST['mode']:'';
	
	if (isset($rowP->offset_left))
		$offset_width = $rowP->offset_left.'px';
	
	
	$imageSize = getimagesize('../tour-creator/floorImages/'.$rowP->image);
	$imgWidth = $imageSize[0];
	$imgHeight = $imageSize[1];
	$homeWidth = 220;
	$widthPercent = $homeWidth/$imgWidth;
	
	if($imgWidth < 220){
		$homeWidth = $imgWidth;
		//$widthPercent = $homeWidth/$imgWidth/1.78;
	}
	
	$homeHeight = $imgHeight*$widthPercent;
	
	$overlay = false;
	
	
	
	if (isset($_REQUEST['booking_no']) && $_REQUEST['booking_no']!='')
	{
		$booking_no	= $_REQUEST['booking_no'];
	}
	else
	{
		$Queryx = "SELECT record_no FROM property WHERE id = '" . $_REQUEST['tour'] . "'";
		$resultx = $con->DML_executeQry($Queryx);
		$rowx = mysqli_fetch_object($resultx);
		$booking_no	= $rowx->record_no;
	}
	
	
	$QueryImages = "SELECT * FROM images WHERE booking_id = '" . $booking_no . "'";	
	$resultImages = $con2->DML_executeQry($QueryImages);
	$imageArray = array();
	$jk = 0;
	while($rowImages = mysqli_fetch_object($resultImages))
	{
		$imageArray[$rowImages->image] = $rowImages->display;
		//$imageArray[$jk]['display'] = $rowImages->display;
		$jk++;
	}
	
	
	$Query = "SELECT * FROM booking WHERE booking_id = '" . $booking_no . "'";	
	$resultBooking = $con2->DML_executeQry($Query);
	$rowBooking = mysqli_fetch_object($resultBooking);
	
	
	
	$Query2 = "SELECT * FROM blocked_agents WHERE photographer_id = '" . $rowBooking->photographer_id . "' AND agent_id = '" . $rowBooking->agent_id . "' ";
	$resultBlocked = $con2->DML_executeQry($Query2);
	$rowBlocked = mysqli_fetch_object($resultBlocked);
	
	$Query3 = "SELECT overlay FROM user WHERE user_id = '" . $rowBooking->photographer_id . "'";
	$resultUser = $con2->DML_executeQry($Query3);
	$rowUser = mysqli_fetch_object($resultUser);
	
	if($rowBooking->agent_payment == 0 && $rowBlocked->group_id == 1 && $rowUser->overlay!='' && file_exists(UPLOAD_DIR . $rowUser->overlay)){
		$overlay = true;
		$replaceString = '/editor/ivt';
	}
	if($rowBooking->photographer_payment == 0 && $rowBlocked->group_id == 1 && $rowUser->overlay!='' && file_exists(UPLOAD_DIR . $rowUser->overlay)){
		$overlay = true;
		$replaceString = '/ivt';
	}
	
	
	/*FE details*/
	$Query_fe = "SELECT * FROM property_details WHERE booking_id = '" . $row_property->record_no . "'";
	$amenities_images_front = '';
	$result_fe = $con2->DML_executeQry($Query_fe);
	$row_fe = mysqli_fetch_object($result_fe);
	if (isset($row_fe->building_amenities) && $row_fe->building_amenities!='')
	{	
		$dir_building = '../app/amenities/'.$rowBooking->photographer_id.'/building/'.$row_fe->building_amenities.'/';
		$images_building = glob($dir_building."*.{jpg,JPG,png,PNG}", GLOB_BRACE);
		
		$queryR = 'SELECT * FROM amenity_folders WHERE folder = "'.$row_fe->building_amenities.'" && photographer_id = ' . $rowBooking->photographer_id;	
		$resultR = $con2->DML_executeQry($queryR);
		$rowR = mysqli_fetch_object($resultR);
		$frontAmenities = $rowR->fe_data;
		
		foreach($images_building as $images_buildingA){				 
			if(pathinfo($images_buildingA, PATHINFO_FILENAME) == $frontAmenities){
				$amenities_images_front = $images_buildingA;
			}			
		}
	}
	
	/*FE details*/
	
	//echo $widthPercent;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<title>Homes Eye View</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="css/styles.css" type="text/css" media="all" rel="stylesheet" />
	<!--<link rel="stylesheet" href="http://www.formmail-maker.com/var/demo/jquery-popup-form/colorbox.css" />-->

	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.min.css" title="Featherlight Styles" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.gallery.min.css" title="Featherlight Styles" />

	<?php /*
	<!-- Skitter Styles -->
	<link href="css/skitter.styles.css" type="text/css" media="all" rel=	"stylesheet" />
	*/ ?>
	
	<!-- Skitter JS -->
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
	<script src="http://www.formmail-maker.com/var/demo/jquery-popup-form/jquery.colorbox-min.js"></script>-->
	
	<script src="//code.jquery.com/jquery-1.12.4.js"></script>
	<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	  
</head>
<body>
  
  <style>
	#home2{
		position: relative;
		width: 600px;
		text-align: center;
	}
	
	#home2 img{
		margin-top: 45px;
	}
  </style>
  <div id="home2" style="">
				<img src="/tour-creator/floorImages/<?php echo $rowP->image;?>"/>
				
	 
				 
				 <?php if ($type == 1 || $type == 4) { ?> 
				
					<?php 
						$i = 1;
						mysqli_data_seek($result_property_pictures, 0);
						while($row_b = mysqli_fetch_object($result_property_pictures))
						{
							?>
							<div style="border: solid 1px #000;
								position: absolute;
								left: <?php echo $row_b->m_left;?>px;
								top: <?php echo $row_b->m_top;?>px;
								width: <?php echo $row_b->width;?>px;
								height: <?php echo $row_b->height;?>px;
							">
								<?php 
								
									$d_top = $row_b->d_top;
									$d_left = $row_b->d_left;
									$p_size = $row_b->p_size;
									$p_transform = $row_b->p_transform;
									$hidedim = false;
									$style = '';
									if($p_size){
										$style .= 'font-size:' . $p_size*1 . 'px;';
									}
									if($p_transform){
										
										$style .= 'writing-mode:' . $p_transform . ';text-orientation: upright;';
									}
									
									if($d_top){
										$style .= 'top: '.$d_top.'px;';
									}
									if($d_left){
										$style .= 'left: '.$d_left.'px;';
									}
									
									//$style .= 'display: inline-table;';
									$style .= 'position:relative;';
									if($p_transform == 'vertical-rl'){
										$hidedim = true;
									}
									/*class="div_show"*/ 
									
									$pClass='';
									if($style==''){
										$pClass='div_show';
									}
									?>
									<p class="<?php echo $pClass;?>" style="<?php echo $style;?>" data-info="<?php echo $row_b->id?>"><?php echo $row_b->label?>
										<?php if($row_b->width_d !=0 && $row_b->height_d !=0 && !$hidedim){?>
											<span style="width: 100%;float: left;"><?php echo $row_b->width_d?> x <?php echo $row_b->height_d?></span>
										<?php } ?>								
									</p>
							</div>
							<?php
						}
					?>
				
				 <?php if($rowP->front_elevation == ""){					 
					 ?>
					 <script>
					 ShowImage('<?php echo $fImg;?>');
					 </script>
					 <?php
				 }?>
				<?php } ?>
				 
				 <?php if ($type==2) { ?>
					
				 <?php } elseif ($type==3) { ?>
					
				 <?php } else { ?>
					
				 <?php } ?> 
							   
			 </div>
  
  <script>
	const resizeObserver = new ResizeObserver((entries) => {
		console.log(jQuery("#home").width());
	})
	resizeObserver.observe(document.getElementById("home2"));
  </script>
  
</body>
</html>
