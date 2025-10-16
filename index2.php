<?php
	
	include('include/header.php');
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
	
	$left = 140;

	if (isset($rowP->offset_left))
		$offset_width = ($rowP->offset_left).'px';

	$factor = 260;
	$width = 800;
	$reduce_by_factor = 20;
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<title>Homes Eye View</title>
	
	<?php /* <link href="css/styles2.css" type="text/css" media="all" rel="stylesheet" /> */ ?>
	<link rel="stylesheet" href="http://www.formmail-maker.com/var/demo/jquery-popup-form/colorbox.css" />

	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.min.css" title="Featherlight Styles" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.gallery.min.css" title="Featherlight Styles" />
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

	<!-- Skitter JS -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
	<script src="http://www.formmail-maker.com/var/demo/jquery-popup-form/jquery.colorbox-min.js"></script>
	
	<script>
		var shown = false;
		<?php /*
		$(document).ready(function(){
			$(".iframe").colorbox({iframe:true, fastIframe:false, width:"450px", height:"480px", transition:"fade", scrolling   : false});
		
		});
		*/ ?>
		
		function HideElevation(img)
		{	
			$('#home2').css("background-image", "url(/tour-creator/floorImages/<?=$rowP->image?>), url(" + img + ")");  
		}
	</script>
	
	<style>
		/*
		#Headers-Div	{
			width:1250px;
			height:216px;
			margin:auto;
		}
		#header-Top	{
			width:1250px;
			height:132px;
			float:left;
		}
		*/

		#Container-Div	{
			width: 100%;
			/* width: 600px; */
			/* margin: inherit; auto */
			/* padding:30px 0; */
			padding: 0px;	
			/*background:url(../images/wall.jpg) repeat-x;*/
		}
		#home2 {
			position:relative;
			width: 100%;
			/* width:600px; */
			height:800px;
			/*background-image: url(../image/mainlevel.jpg), url(../image/floor_plan_tour_DSC0429.jpg);*/
			background-repeat: no-repeat;
			/*background-position: 50px 10px, 505px 50px;
			background-position: 9% 50%,98% 50%;*/
			background-position: 0px 350px,0px 0px;
			background-size: 330px, 100%;
			margin: 0px;
			font-family:verdana, arial, sans-serif;
			/*margin-right:40px;
			text-align:center;
			background:#fff;*/
			/* border:1px solid #c7c7c7; */
			/* box-shadow: #999 10px 10px 5px; 	*/
		}
		#cboxOverlay{ background:#666666; }
		#home2 a.pics {position: absolute;}
		#home2 a.pics img.thumb {display:block; border:1px solid #000;}

		#home2 a.pics span {display:none; /*border:0;*/ width:100%; background-color: #fff; border:hidden; text-align:center; }
		#home2 a.pics span img {margin-top:5px; margin-left:5px; border:hidden; }

		#home2 a.pics:hover {white-space:normal;}
		#home2 a.pics:hover img.thumb {border:1px solid #fff;}
		/*#home2 a.pics:hover span {display:block; position:absolute; left:580px; top:0px; height:580px;}*/
		#home2 a.pics:hover span {display:block; position:absolute; left:0px; top:0px; height:525px;}

		#home2 a.pics:active img.thumb {border:1px solid #fc0;} 
		/*#home2 a.pics:active span {display:block; position:absolute; left:580px; top:0px; height:580px;}*/
		#home2 a.pics:active span {display:block; position:absolute; left:0px; top:0px; height:525px;}

		#home2 a.pics:focus {outline:0;}
		#home2 a.pics:focus img.thumb {border:1px solid #fc0}
		/*#home2 a.pics:focus span {display:block; position:absolute; left:580px; top:0px; outline:0; height:580px;}*/
		#home2 a.pics:focus span {display:block; position:absolute; left:0px; top:0px; outline:0; height:525px;}
	</style>
	
    <style type="text/css">
		/* Add CSS code below this line */ 
		/*ADD CSS HERE ADD CSS HERE*/
		 
		 <?php 
		 		$i = 1;
				
		 		while($row_b = mysqli_fetch_object($result_property_pictures))
				{
					/* img#box-link<?=$i?> { position: absolute; top: <?=$row_b->m_top?>px; left: <?=$row_b->m_left?>px; width: <?=$row_b->width+5?>px; height: <?=$row_b->height+5?>px; zoom: 1; filter: alpha(opacity=0); opacity: 0; } */
					if ($row_b->m_left-$left < 0)
						$offset_left = $row_b->m_left-100;
					else
						$offset_left = $row_b->m_left-$left;
		 ?>
					img#box-link<?=$i?> { 
						position: absolute; 
						top: <?=($row_b->m_top+$factor)?>px; 
						left: <?=($offset_left)?>px; 
						width: <?=($row_b->width+5)-($reduce_by_factor)?>px; 
						height: <?=($row_b->height+5)-($reduce_by_factor)?>px; 
						filter: alpha(opacity=0); 
						opacity: 0; 
					}
		 <?php 
		 			$i++;
				}
		 ?>
	</style>
</head>
<body>
<?php include_once("analyticstracking.php") ?>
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
	<?php include('include/navigation2.inc.php'); ?>
</header>

<div class="clr"></div>

<div id="Container-Div">
		<!--<div id="Floor-Plan"> -->
		
		<?php if ($type==2) { ?> 
		<div id = "home2" style="background-color:#fff; 
						background-image: url(/tour-creator/<?=$exterior_photo?>); 
						background-size:100%;">
		
		<?php } elseif ($type==3) { ?> 
		<div id = "home2" style="background-color:#fff; 
						background-image: url(/tour-creator/floorImages/<?=$rowP->image?>);">
		
		<?php } else { ?>
		<?php /* <div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$exterior_photo?>); background-position: <?=$offset_width?> 50%, 98% 50px;"> */ ?>
		<?php /* width: <?=$width?>px; background-size: auto, contain; */ ?>
			<div id = "home2" style="background-color:#fff; 
						background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$rowP->front_elevation?>); 
						width: 100%;">
		
		<?php } ?>	 
			
			<?php if ($type == 1 || $type == 4) { ?> 

			<?php /*
			<div>
				<a class="pics" href="#nogo">
					<img id="box-link1" onmouseover="HideElevation('')" onmouseleave="HideElevation('../app/propertyimages/208/_DSC0105.jpg')">
					<span style="width:100%;">
						<img src ="../app/propertyimages/208/_DSC0107.jpg" style="max-width:580px;max-height:525px;">
					</span>
				</a> 
				<a class="pics" href="#nogo">
					<img id="box-link2" onmouseover="HideElevation('../app/propertyimages/208/_DSC0105.jpg')">
					<span style="width:100%;">
						<img src ="../app/propertyimages/208/_DSC0106.jpg" style="max-width:580px;max-height:525px;">
					</span>
				</a> 
			</div>
			*/ ?>
			
			<div>
			<?php 
				$i = 1;
				mysqli_data_seek($result_property_pictures, 0);
				while($row_b = mysqli_fetch_object($result_property_pictures))
				{		
			?>
					<a class="pics" href="#nogo">
						<img id="box-link<?=$i?>" onmouseover="HideElevation('<?=$rowP->front_elevation?>')">
						<span>
							<img src ="<?=$row_b->picture?>" style="max-width:400px; max-height:350px;">
						</span>
					</a> 
			<?php 
					$i++;
				}
			?>
			</div>
			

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
	<!--</div>-->
	<div class="clr"></div>
</div>	
<div class="clr"></div>
<footer>
	<div id="Footers" style="width:90%; min-width: 0px; float: auto;">
		<table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin:auto;" >
			<tr>
				<td>
					Floor plan illustrations are provided for convenience purposes only,
					with the permission of the seller. All measurements are approximate
					and not guaranteed to be exact or to scale. Buyer should confirm
					measurements using their own source
				</td>
			</tr>
		</table>
  	</div>
</footer>
    
<!-- jQuery -->
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js"></script>
  <script>window.jQuery || document.write('<script src="js/libs/jquery-1.7.min.js">\x3C/script>')</script>

  <!-- FlexSlider -->
  <script defer src="js/jquery.flexslider.js"></script>

  <script type="text/javascript">
    
	$(function(){
      SyntaxHighlighter.all();
    });
	
    $(window).load(function()
	{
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