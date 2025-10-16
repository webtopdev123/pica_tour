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
		vacation_rental, address, square_footage, label_show
		FROM property WHERE record_no = '" . $_REQUEST['booking_no'] . "'";
	}
	else
	{
		$Query = "SELECT id, agent_logo, record_no, agent_logo, exterior_photo, ga_id, type, 
		vacation_rental, address, square_footage, label_show
		FROM property WHERE id = '" . $_REQUEST['tour'] . "'";
	}
	
	$result_property = $con->DML_executeQry($Query);
	$row_property = mysqli_fetch_object($result_property);
	$label_show = $row_property->label_show;
	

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
	$show_white = $rowP->show_white;
	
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
		$widthPercent = $homeWidth/$imgWidth/1.78;
	}
	
	$homeHeight = $imgHeight*$widthPercent;
	
	
	//Overlay Code
	//echo $widthPercent;
	//0.68965517241379
	//$widthPercent = 0.68965517241379;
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
	
	$diff = 600  - $imgWidth;
	$right = $diff/4;

	//  echo $amenities_images_front."****************";
	//  echo "<br>";
	//  echo "<pre>";
	//  print_r($imageArray);
	//  echo "<br>";
	//  echo $rowP->front_elevation."^^^^^^^^^^^^";
	//  echo basename($rowP->front_elevation);
	//  die;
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
	  <script>
	  jQuery( function() {
		//jQuery( "#home2" ).draggable({ containment: "parent" });
		var width 		= $(window).width();			
		if(width > 1024){
			jQuery( "#home2" ).mouseenter(function(){
				jQuery(this).css('opacity','1');
			}).mouseleave(function(){
				jQuery(this).css('opacity','.1');
			})
		}
	  } );
	  </script>
	
	<style>
	
	body {
		overflow: hidden; /* Hide scrollbars */
	}
		#home2 {
			
			position: absolute;
			width: <?php //echo $homeWidth?>600px;
			height: <?php //echo $homeHeight?>auto;
			margin-left: 10px;
			margin-top: 10px;
			right: -<?php echo $right?>px;
			margin-right: 10px;
			top: 0;
			cursor: pointer;
			transform: scale(0.4);
			transform-origin: right top;
			
		}
		#mainDiv{
			position:relative;
			/*width:1200px;*/
			/* width:98%; */
			width: 800px;
			height:580px;
			/*background-image: url(../image/mainlevel.jpg), url(../image/floor_plan_tour_DSC0429.jpg);*/
			background-repeat: no-repeat;
			/*background-position: 50px 10px, 505px 50px;
			background-position: 9% 50%,98% 50%;*/
			background-position: 9% 50%,98% 50px;
			background-size: auto auto, 580px auto;
			margin:0px auto;
			font-family:verdana, arial, sans-serif;
			/*margin-right:40px;
			text-align:center;
			background:#fff;*/
			border:1px solid transparent;
			/* box-shadow: #999 10px 10px 5px;  */
		}
		#Container-Div	{
			/*width:1250px;*/
			width:100%;
			margin:auto;
			/*padding:30px 0;	*/
			padding:10px 0;	
			/*background:url(../images/wall.jpg) repeat-x;*/
		}
	</style>
	
	<script>
		var shown = false;
		<?php /*
		$(document).ready(function(){
			$(".iframe").colorbox({iframe:true, fastIframe:false, width:"450px", height:"480px", transition:"fade", scrolling   : false});
		
		});
		*/ ?>
		
		function HideElevation(img)
		{	
			console.log('img => '+img);
			//if (!shown)
			//{
				$('#home2').css("background-image", "url(/tour-creator/floorImages/<?=$rowP->image?>), url(" + img + ")");  
				shown = true;
				lastShownImg=img;
			//}	
		}
		
		function ShowImage(img){
			//mainDiv
			var width 		= $(window).width();			
			/* if(width < 1024){
				if(window.innerHeight < window.innerWidth){
					$('#mainDiv').attr("style", "background-size: contain!important;");
				}else{
					if(ratio > 1){
						$('#mainDiv').attr("style", "background-size: 50%!important;");
					}else{
						$('#mainDiv').attr("style", "background-size: 70%!important;");
					}
				}
				
				$("#home2").css('opacity', 1);
			} */
			$('#mainDiv').css("background-image", "url('" + img + "')");
			
			$('.imgOnMobile').attr("src", img);
			
			$('#mainDiv').css("background-position", "center center");
			$('#mainDiv').css("background-color", "transparent");
		}
	</script>
	
	
	<style>
		#cboxOverlay{ background:#666666; }
	</style>

	<?php /*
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
    */ ?>
	
    <style type="text/css">
		/* Add CSS code below this line */ 
		/*ADD CSS HERE ADD CSS HERE*/
		 
		 <?php 
		 		$i = 1;
				$widthPercent = 1;
		 		while($row_b = mysqli_fetch_object($result_property_pictures))
				{
					/*?>
					div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent?>px; width: <?php echo ($row_b->width+5)*$widthPercent?>px; height: <?php echo ($row_b->height+5)*$widthPercent?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
					.div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent?>px; width: <?php echo ($row_b->width+5)*$widthPercent?>px; height: <?php echo ($row_b->height+5)*$widthPercent?>px;  filter: alpha(opacity=0);     opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }
					.div_label<?=$i?> p{color: #08a162;font-weight: bold;}
					.div_label<?=$i?> p span{color: #7fcfae;}
					@media only screen 
						and (max-width: 1024px) 
							and (orientation: portrait) { 
							div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width+5)*$widthPercent*1?>px; height: <?php echo ($row_b->height+5)*$widthPercent*1?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
						.div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width+5)*$widthPercent*1?>px; height: <?php echo ($row_b->height+5)*$widthPercent*1?>px;  filter: alpha(opacity=0);opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }	
							
					}
					@media only screen 
						  and (max-width: 1024px) 
						  and (orientation: landscape) {
							  div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width+5)*$widthPercent*1?>px; height: <?php echo ($row_b->height+5)*$widthPercent*1?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
							 .div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top-$rowP->offset_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left-$rowP->offset_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width+5)*$widthPercent*1?>px; height: <?php echo ($row_b->height+5)*$widthPercent*1?>px;  filter: alpha(opacity=0);opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }	 
						  }
					<?php */
					
					
					?>
					div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent?>px; left: <?php echo ($row_b->m_left)*$widthPercent?>px; width: <?php echo ($row_b->width)*$widthPercent?>px; height: <?php echo ($row_b->height)*$widthPercent?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
					.div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent?>px; left: <?php echo ($row_b->m_left)*$widthPercent?>px; width: <?php echo ($row_b->width)*$widthPercent?>px; height: <?php echo ($row_b->height)*$widthPercent?>px;  filter: alpha(opacity=0);     opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }
					.div_label<?=$i?> p{color: #08a162;font-weight: bold;}
					.div_label<?=$i?> p span{color: #7fcfae;}
					@media only screen 
						and (max-width: 1024px) 
							and (orientation: portrait) { 
							div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width)*$widthPercent*1?>px; height: <?php echo ($row_b->height)*$widthPercent*1?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
						.div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width)*$widthPercent*1?>px; height: <?php echo ($row_b->height)*$widthPercent*1?>px;  filter: alpha(opacity=0);opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }	
							
					}
					@media only screen 
						  and (max-width: 1024px) 
						  and (orientation: landscape) {
							  div#box-link<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width)*$widthPercent*1?>px; height: <?php echo ($row_b->height)*$widthPercent*1?>px; filter: alpha(opacity=0); opacity: 1;Z-INDEX: 999; cursor: pointer;}
							 .div_label<?=$i?> { position: absolute; top: <?php echo ($row_b->m_top)*$widthPercent*1?>px; left: <?php echo ($row_b->m_left)*$widthPercent*1?>px; width: <?php echo ($row_b->width)*$widthPercent*1?>px; height: <?php echo ($row_b->height)*$widthPercent*1?>px;  filter: alpha(opacity=0);opacity: 1; text-align: center; vertical-align: middle; margin: auto auto; }	 
						  }
					<?php
					
					
		 			$i++;
				}
		?>
		p.div_show{position: absolute;top: 50%;left: 50%;margin-right: -50%;transform: translate(-50%, -50%); font-size: 8px;}
		#home2{
			opacity: 1;
			text-align:center;
		}
		#home2 img {
			/* width: 100%; */
			margin-bottom: 10px;
			margin-top: 45px;
		}
		.enlarge {
			position: absolute;
			z-index: 1;
			right: 50px;
			top: 50px;
			width: 50px;
			height: 50px;
		}
		.enlarge svg.minus{
			display: none;
		}
		.enlarge svg.plus{
			display: block;
		}		
		.enlarged2 svg.minus{
			display: block;
		}
		.enlarged2 svg.plus{
			display: none;
		}
		.enlarged{
			transform: scale(0.6)!important;
		}
		.enlarged2{
			transform: scale(0.8)!important;
		}
		
		.enlarge svg {
			width: 45px;
			height: 45px;
		}
	</style>
</head>
<body>
<?php include_once("analyticstracking.php") ?>
<header>	
	<?php include('include/navigation.inc.php'); ?>
</header>

<div class="clr"></div>

<section>
	<div id="Container-Div">
    	 <!--<div id="Floor-Plan"> -->
          
		  <?php if ($type==2) { ?> 
			<div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/<?=$exterior_photo?>); background-position: 50% 25%; background-size:100%;">
			
		  <?php } elseif ($type==3) { ?> 
			<div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>); background-position: 50% 10%;">
			
		  <?php } else { ?>
			<?php /* <div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$exterior_photo?>); background-position: <?=$offset_width?> 50%, 98% 50px;"> */ 
			
			if($overlay){
				
				/* $tmpPic = str_replace($replaceString,"/editor",$rowP->front_elevation);
				$tmpPic = str_replace($replaceString,"/editor/highres",$rowP->front_elevation); */
				$tmpPic = str_replace($replaceString,"/temp",$rowP->front_elevation);
			}else{
				$tmpPic = str_replace("/ivt","",$rowP->front_elevation);
				//$tmpPic = $rowP->front_elevation;				
			}
			
			if(file_exists($tmpPic)){
				$rowP->front_elevation = $tmpPic;
			}
			/* if(file_exists(str_replace("/ivt","",$rowP->front_elevation))){
				$rowP->front_elevation = str_replace("/ivt","", $rowP->front_elevation);
			} */
			?>

			<div id="mainDiv" style="background-image: url('<?php if($amenities_images_front!=''){ echo $amenities_images_front; }elseif($imageArray[basename($rowP->front_elevation)]) { echo $rowP->front_elevation; }else{ echo 'https://www.picappoint.com/tour/no-image.png';}?>');    background-size: contain;background-position: center center; background-color: transparent;">
			
			
			
				<div class="menuDropDown">
					
					<ul>
					<?php
						$main_name = '';
						$Query = "SELECT id,name, other from property_levels WHERE property_id = '" . $property_id . "' AND image <> '' ";
						$result_property = $con->DML_executeQry($Query);
						$i=1;
						
						while ($row_property = mysqli_fetch_object($result_property))
						{
							$row_property_name = ($row_property->other!="")?$row_property->other:$row_property->name;
							
							$property_name = ($_REQUEST['fID']==$row_property->id)?'<span style="color:#018633;">'.$row_property_name.'</span>':$row_property_name;
							if($_REQUEST['fID']==$row_property->id){
								$main_name = $row_property_name;
							}elseif(!isset($_REQUEST['fID']) && $i == 1){
								$main_name = $row_property_name;
							}
					?>
							<li><a style="width:50px;" href="<?php echo 'index.php?tour='.$tour_id.'&mode='.$_REQUEST['mode'].'&fID='.$row_property->id?>"><?php echo $property_name?></a></li>
					<?php    
							$i++;	
						}
					?>
					</ul>
					<div class="titleBox"><?php echo $main_name;?></div>
				</div>
				
					
				<?php /*
				background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$rowP->front_elevation?>); background-position: <?=$offset_width?> 50%, 98% 50px; background-size: auto;
				*/?>
				
				<div class="showOnMobile">
					<img src="<?php if($amenities_images_front!=''){ echo $amenities_images_front; }elseif($imageArray[basename($rowP->front_elevation)]) { echo $rowP->front_elevation; }else{ echo 'https://www.picappoint.com/tour/no-image.png';}?>" class="imgOnMobile" />
				</div>
				
				<div id = "home2" class="enlarged">
					<div class="enlarge">
						<svg class="plus" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg"><title/><g><path d="M54,0A42.051,42.051,0,0,0,12,42a41.5989,41.5989,0,0,0,8.48,25.0356L1.7578,85.7578a5.9994,5.9994,0,1,0,8.4844,8.4844L28.9644,75.52A41.5989,41.5989,0,0,0,54,84,42,42,0,0,0,54,0Zm0,72A30,30,0,1,1,84,42,30.0315,30.0315,0,0,1,54,72Z"/><path d="M66,36H60V30a6,6,0,0,0-12,0v6H42a6,6,0,0,0,0,12h6v6a6,6,0,0,0,12,0V48h6a6,6,0,0,0,0-12Z"/></g></svg>
						
						<svg class="minus" viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg"><title/><g><path d="M54,0A42.051,42.051,0,0,0,12,42a41.5989,41.5989,0,0,0,8.48,25.0356L1.7578,85.7578a5.9994,5.9994,0,1,0,8.4844,8.4844L28.9644,75.52A41.5989,41.5989,0,0,0,54,84,42,42,0,0,0,54,0Zm0,72A30,30,0,1,1,84,42,30.0278,30.0278,0,0,1,54,72Z"/><path d="M66,36H42a6,6,0,0,0,0,12H66a6,6,0,0,0,0-12Z"/></g></svg>
					</div>
				
				
				<img src="/tour-creator/floorImages/<?php echo $rowP->image;?>"/>
				
			  <?php } ?>	 
				 
				 <?php if ($type == 1 || $type == 4) { ?> 
				 <div>
					<?php 
						$i = 1;
						mysqli_data_seek($result_property_pictures, 0);
						while($row_b = mysqli_fetch_object($result_property_pictures))
						{	
							if($overlay){
								$tempPic = str_replace($replaceString,"/temp",$row_b->picture);
							}else{
								$tempPic = str_replace("/ivt","",$row_b->picture);
							}
							
							if(file_exists($tempPic)){
								$row_b->picture = $tempPic;
							}
							if($i==1){
								$fImg = $row_b->picture;
							}
							
							/* $d_top = $row_b->d_top-4;
							$d_left = $row_b->d_left-4; */
							$d_top = $row_b->d_top;
							$d_left = $row_b->d_left;
							$p_size = $row_b->p_size;
							$p_transform = $row_b->p_transform;
							
							$width = ($row_b->width+5)*$widthPercent;
							$height =($row_b->height+5)*$widthPercent;
							
							
							$dStyle = '';
							/* if($d_top){
								$dStyle .= 'top: '.$d_top*$widthPercent.'px;';
							}
							if($d_left){
								$dStyle .= 'left: '.$d_left*$widthPercent.'px;';
							} */
							
							if($width){
								$dStyle .= 'width: '.($width-5).'px;';
							}
							if($height){
								$dStyle .= 'height: '.($height-5).'px;';
							}
							
							if($dStyle!=''){
								$dStyle .= 'position:relative;';
							}
							
							
					?>
							<?php if($row_b->width_d !="" && $row_b->height_d !=""){?>
							<div class='div_label<?=$i?>'>
								<div style="<?php echo $dStyle;?> <?php if($show_white ==1 && ($row_b->show_white == 1 || $row_b->show_white == null)){?>background-color:#fff;<?php }elseif($show_white == 0 && ($row_b->show_white == 1 || $row_b->show_white == null)){ ?>background-color:#fff;<?php } ?>">
									<?php 
									$hidedim = false;
									$style = '';
									if($p_size){
										$style .= 'font-size:' . $p_size*$widthPercent*1 . 'px;';
									}
									if($p_transform){
										
										$style .= 'writing-mode:' . $p_transform . ';text-orientation: upright;';
									}
									
									if($d_top){
										$style .= 'top: '.$d_top*$widthPercent.'px;';
									}
									if($d_left){
										$style .= 'left: '.$d_left*$widthPercent.'px;';
									}
									
									//$style .= 'display: inline-table;';
									$style .= 'position:relative;';
									if($p_transform == 'vertical-rl'){
										$hidedim = true;
									}
									
									if($label_show == 1){
										if($row_b->label != '■'){
											$style .= 'display:none;';
										}										
									}
									
									/*class="div_show"*/ 
									
									$pClass='';
									if($style==''){
										$pClass='div_show';
									}
									if($row_b->label !=""){
									?>
									<p class="<?php echo $pClass;?>" style="<?php echo $style;?>" data-info="<?php echo $row_b->id?>"><?php echo $row_b->label?>
										<?php if($row_b->width_d !=0 && $row_b->height_d !=0 && !$hidedim){?>
											<span style="width: 100%;float: left;"><?php echo $row_b->width_d?> x <?php echo $row_b->height_d?></span>
										<?php } ?>								
									</p>
									<?php } ?>
								</div>
							</div>
							<?php }?>
							
							<div data-src="<?php echo $row_b->picture?>" onmouseover="ShowImage('<?php if($imageArray[basename($row_b->picture)]) { echo $row_b->picture; }else{ echo 'https://www.picappoint.com/tour/no-image.png';}?>')" id="box-link<?php echo $i?>"></div>
							<link rel="preload" href="<?php echo $row_b->picture?>" as="image">

								<!--<a class="pics" href="#nogo">
								<img id="box-link<?=$i?>" onmouseover="HideElevation('<?=$rowP->front_elevation?>')"><span><img src ="<?=$row_b->picture?>" style="max-width:580px;max-height:525px;"></span>
								</a>--> 
					<?php 
							$i++;
						}
					?>
				 </div>
				 <?php if($rowP->front_elevation == ""){					 
					 ?>
					 <script>
					 ShowImage('<?php echo $fImg;?>');
					 </script>
					 <?php
				 }?>
				<?php } ?>
				 
				 <?php if ($type==2) { ?>
					<?php /*
					<div class="flexslider carousel" style="width: 1105px; height: 84px; float:left; margin:450px 0px 0px 45px;">
						<ul class="slides">		
						<?php 
							mysqli_data_seek($result_property_pictures, 0);
							while($row_b = mysqli_fetch_object($result_property_pictures))
							{		
						?>
								<li><a class="thumbnail gallery2" href="<?=$row_b->picture?>"><img src="<?=$row_b->picture?>" /></a></li>
						<?php 
							}
						?>
						</ul>
					</div>
					*/ ?>
				 <?php } elseif ($type==3) { ?>
					
				 <?php } else { ?>
					<?php /*
					<div class="flexslider carousel" style="width: 580px; height: 84px; float:left; margin:450px 0px 0px 603px;">
						<ul class="slides">
						<?php 
							mysqli_data_seek($result_property_pictures, 0);
							while($row_b = mysqli_fetch_object($result_property_pictures))
							{		
						?>
								<li><a class="thumbnail gallery2" href="<?=$row_b->picture?>"><img src="<?=$row_b->picture?>" /></a></li>
						<?php 
							}
						?>					
					  </ul>
					</div>
					*/ ?>
				 <?php } ?> 
							   
			 </div>
         </div>
        <!--</div>-->
        <div class="clr"></div>
    </div>	
</section>
<div class="clr"></div>
<footer>
	<div id="Footers">
   		<?php include('include/footer.inc.php'); ?>
  	</div>
</footer>

<style>
#Navigation{
	display: none;
}
.menuDropDown {
    position: absolute;
    left: 8px;
    top: 8px;
    border: solid 1px #fff;
    border-radius: 5px;
    padding: 3px 10px;
    background: #fff;
    color: #3e3e3e;
	cursor: pointer;
	width: 17%!important;
}
.menuDropDown ul{
	display: none;
	position: absolute;
    top: 27px;
    border: solid 1px #fff;
    /* padding: 10px; */
    left: 0;
    background: #fff;
    border-radius: 5px;
	width: 140%!important;
}
.menuDropDown:hover ul{
	display: block;
}

.menuDropDown ul li:last-child {
    border-bottom: none;
}
.menuDropDown ul li {
    padding: 5px 5%;
    border-bottom: solid 1px #ccc;
    width: 90%!important;
}
.menuDropDown ul li a {
    color: #606060!important;
	width: 100%!important;
}

.showOnMobile{
	display: none;
}


/* Portrait */
@media only screen 
  and (max-width: 1024px) 
  and (orientation: portrait) {
		div#mainDiv {
			background-image: none!important;
		}
		.showOnMobile{
			display: block;
			height: 100%;
			width: 100%;
			display: flex;
			justify-content: flex-start;
			flex-direction: column;
		}
		
		.imgOnMobile {
			max-height: 100%;
			margin: auto;
			display: flex;
			max-width: 100%;
		}
		#Navigation{
			width: 100%;
		}
		#Footers {
			display:none;
			width: 96%!important;
			margin: 0 2%;
			min-width: 10%!important;
		}
		#Footers table {
			width: 100%;
		}
		#Navigation-Sub {
			display: none;
		}
		#mainDiv{
			width: 96%;
			margin: 0 2%;
			height: 250px;
			/*margin-bottom: 250px;*/
		}
		
		/* height: 290.6976744186px; */
			/* height: 581.3953488372px; */
			
			/* position: relative;
			width: 220px;
			
			right: 0;
			top: 0;
			cursor: pointer;
			text-align: center;
			margin: 260px auto 20px auto;
			opacity: 1!important; */
		/* #home2 {
			transform: scale(.45);
			transform-origin: top right;
		} */
		#Navigation{
			display: none;
		}
		.menuDropDown {
			display: block;
		}
}

/* Landscape */
@media only screen 
  and (max-width: 1024px) 
  and (orientation: landscape) { 
  
		div#mainDiv {
			background-image: none!important;
		}
		.showOnMobile{
			display: block;
			height: 100%;
			width: 50%;
			display: flex;
			justify-content: center;
			flex-direction: column;
		}
		
		.imgOnMobile {
			max-height: 100%;
			display: flex;
			max-width: 100%;
			margin: auto;
		}
		
		
		#Navigation{
			width: 100%;
		}
		#Footers {
			display:none;
			width: 96%!important;
			margin: 0 2%;
			min-width: 10%!important;
		}
		#Footers table {
			width: 100%;
		}
		#Navigation-Sub {
			display: none;
		}
		
		#mainDiv{
			width: 100%;
			/* margin: 0 2%; */
			height: 250px;
			/* margin-left: 50%; */
		}
		/* #home2 {
			position: relative;
			width: 220px;			
			height: 436.0465116279px;
			right: 0;
			top: 0px;
			cursor: pointer;
			text-align: center;
			margin: 0 auto 0 -84%;
			opacity: 1!important;
		} */
		/* #home2 {
			transform: scale(.45);
			transform-origin: top right;
		} */
		#Navigation{
			display: none;
		}
		.menuDropDown {
			display: block;
		}
		
		/* #home2 img {
			width: 70%;
			margin-bottom: 10px;
		} */
}
#Footers{
	display: none;
}


@media only screen 
  and (min-width: 1024px) {
		#home2{
			transition: all .5s linear;
		}
}

@media only screen 
  and (max-width: 1024px) 
  and (orientation: portrait) { 
	  .enlarge{
		  display: none;
	  }
	#mainDiv{
		background-position: top center!important;
		width: 90%!important;
		
		margin: 0 auto;
		background-size: 70%!important;
	}
	/* #home2 {
		transform-origin: center right;
		transform:scale(1);
		left: 0;
		right: 0;
		margin: 0 auto;
		top: 300px;
	} */
	
	#home2 {
		top: 250px;
		transform-origin: center top;
		transform: scale(.6);
		margin: 0 auto;
		left:0px;
	}
}
@media only screen 
  and (max-width: 1024px) 
  and (orientation: landscape) { 
	  .enlarge{
		  display: none;
	  }

	#mainDiv{
		background-position: left center!important;
		width: 70%!important;
		background-size: contain!important;
	}
	#home2 {
		right: 0;
		transform-origin: top right!important;
	}
	/* #home2 {
		transform-origin: center right;
		transform: translateY(-15%) scale(.7);
	} */
}



</style>
    
<!-- jQuery 
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js"></script>
  <script>window.jQuery || document.write('<script src="js/libs/jquery-1.7.min.js">\x3C/script>')</script>
-->
  <!-- FlexSlider -->
  <script defer src="js/jquery.flexslider.js"></script>

  <script type="text/javascript">
  /* alert(screen.availWidth)
  alert(screen.availHeight) */
	$(function(){
		if(jQuery(document).outerWidth() <= 600){
			var left = (jQuery("#mainDiv").width()-300)/2;
			//$("#home2").css("transform-origin",((600-$(window).width())/2.3) + "px top");
			$("#home2").css("transform-origin","left top");
			$("#home2").css("transform","scale(0.5)!important");
			$("#home2").attr("style","transform:scale(0.5)!important; transform-origin: left top;left:" + left + "px");
		}else if(jQuery(document).outerWidth() >= 600 && jQuery(document).outerWidth() <= 1024){
			console.log("test13213")
			$("#home2").css("transform-origin","center top");
			$("#home2").removeClass("enlarged");
			$("#home2").removeClass("enlarged2");
		}{
			//$("#home2").css("transform-origin","top right");
		}
      SyntaxHighlighter.all();
    });
	
	window.addEventListener("orientationchange", function() {
		
		if(jQuery(document).outerWidth() <= 1024){
			if(window.innerWidth < window.innerHeight){
				var imgHeight = jQuery("#home2 img").outerHeight();
				var homeHeight = (350-imgHeight)/2
				//jQuery("#home2").css('margin-top', homeHeight + 'px');
				
			}
			if(window.innerHeight < window.innerWidth){
 				jQuery("#home2").removeAttr('style');
			}
			
		}	
					
	}, false);
	
    $(window).load(function()
	{
		
		$(".enlarge").click(function(){
			if($(this).parent().hasClass("enlarged")){
				$(this).parent().removeClass("enlarged")
				$(this).parent().addClass("enlarged2")
				
			}else if($(this).parent().hasClass("enlarged2")){
				$(this).parent().removeClass("enlarged2")
				//$(this).parent().addClass("enlarged2")
			}else{
				$(this).parent().addClass("enlarged");
			}
		})
		
		if(jQuery(document).outerWidth() <=1024){
			if(window.innerWidth > window.innerHeight){
				var imgHeight = jQuery("#home2 img").outerHeight();
				var homeHeight = (350-imgHeight)/2
				//jQuery("#home2").css('margin-top', homeHeight + 'px');
			}
			
		}
		
      $('.flexslider').flexslider({
        animation: "slide",
        animationLoop: false,
		slideshow: false,  
        itemWidth: 125,
        itemMargin: 5,
        pausePlay: false,
        start: function(slider){
          $('body').removeClass('loading');
        }
      });
    });
	
  </script>

  <script src="release/featherlight.min.js" type="text/javascript" charset="utf-8"></script>
  <script src="release/featherlight.gallery.min.js" type="text/javascript" charset="utf-8"></script>

	<script>
		$(document).ready(function(){
			$('.gallery2').featherlightGallery({
				gallery: {
					next: 'next »',
					previous: '« previous'
				},
				variant: 'featherlight-gallery2'
			});
		});
	</script>	
	
	<!-- Syntax Highlighter -->
  <script type="text/javascript" src="js/shCore.js"></script>
  <script type="text/javascript" src="js/shBrushXml.js"></script>
  <script type="text/javascript" src="js/shBrushJScript.js"></script>
  
</body>
</html>