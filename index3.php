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
	
	if (isset($rowP->offset_left))
		$offset_width = $rowP->offset_left.'px';

    $left_offset = 40;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<title>Homes Eye View</title>
	
	<?php /* <link href="css/styles.css" type="text/css" media="all" rel="stylesheet" /> */ ?>
	<link rel="stylesheet" href="http://www.formmail-maker.com/var/demo/jquery-popup-form/colorbox.css" />

	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.min.css" title="Featherlight Styles" />
	<link type="text/css" rel="stylesheet" href="release/featherlight.gallery.min.css" title="Featherlight Styles" />

	<?php /*
	<!-- Skitter Styles -->
	<link href="css/skitter.styles.css" type="text/css" media="all" rel=	"stylesheet" />
	*/ ?>
	
	<!-- Skitter JS -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
	<script src="http://www.formmail-maker.com/var/demo/jquery-popup-form/jquery.colorbox-min.js"></script>
	
	<style>

		body { 
			font-family: Arial,Tahoma; 
			color:#333; 
			background: #f2f2f2;
			margin:0;
		}
		.clr	{ clear:both;}
		a		{ color:#018633; text-decoration:none; outline:none; }
		a:hover	{ color:#000; text-decoration:none; outline:none; }
		#Headers	{
			width:100%;
			/*height:216px;*/
			height:175px;
			margin:auto;
			background:url(../images/header-bg.jpg) repeat-x;
			float:left;
		}
		#Headers-Div	{
			width:100%;
			height:216px;
			margin:auto;
		}
		#header-Top	{
			width:100%;
			height:132px;
			float:left;
		}
		#Logo	{
			width:295px;
			height:115px;
			float:left;	
			text-align:center;
			margin-top:15px;
		}
		#Head-Center	{
			width:630px;
			height:88px;
			float:left;
			padding:10px 10px 0 10px ;	
			margin-top:16px;
			background:#fff;
			border:1px solid #c7c7c7;
			-moz-border-radius:10px;
			-webkit-border-radius:10px;
			border-radius:10px;	
		}
		#Address	{
			width:630px;
			height:35px;
			text-align:center;
			line-height:30px;
			font-family: 'franklin_gothic_medium_condRg'; 
			border-bottom:1px solid #ccc;
			margin-bottom:5px;
		}
		.Head-Box	{
			width:210px; 
			height:40px;
			float:left;
		}
		.Head-Box	div {
			width:210px;
			height:20px;
			line-height:20px;
			float:left;
			text-align:center;
			font-size:14px;
			color:#018633;
		}
		.Head-Box	span {
			width:210px;	
			height:20px;
			float:left;
			line-height:20px;
			display:block;
			text-align:center;
			font-size:14px;
		}
		#Client-Logo	{
			width:300px;
			height:100px;
			float:left;	
			text-align:center;
			margin-top:15px;
		}
		#Header-Bot	{
			width:100%;
			/*height:84px;*/
			height:44px;
			float:left;
		}
		#Navigation	{
			/* width:900px;
			height:44px;
			margin:auto;
			padding:0 0 0 350px; */
			width:800px; 
			margin:0 auto;
			background-color: #BEC0C2;
			background-image: linear-gradient(315deg, #d9d9d9 0%, #BEC0C2 74%);
		}
		#Navigation	a {
			/* height:44px; */
			float:left;
			margin-top:2px;
			line-height:44px;
			padding:0 40px;
			font-size:15px;
			font-weight:bold;
			color:#333;
			text-transform:uppercase;
		}
		#Navigation	a:hover {
			/* background:url(../images/nav-over.png) repeat-x;
			color:#fff; */
		}
		.Active-Nav	{
			/* background:url(../images/nav-over.png) repeat-x;
			color:#fff !important; */
		}
		#Navigation-Sub	{
			width:600px;
			height:39px;
			margin:auto;
			text-align:center;
			line-height:42px;
			font-size:16px;
			font-family: 'franklin_gothic_medium_condRg';		
		}
		#Navigation-Sub	a {
			margin-left: 15px ;
			margin-right: 15px ;
			color:#666 ;
			font-size:16px;
		}
		#Navigation-Sub	a:hover {
			color:#018633 ;
		}
		#Floor-Plan	{
			width:600px;
			height:470px;
			float:left;
			margin-right:40px;
			border:1px solid #c7c7c7;
			background:#fff;
			text-align:center;
			box-shadow: #999 1px 1px 3px; 		
		}
		#Gallery-Plan	{
			width:606px;
			height:476px;
			float:left;
		}
		#page { 
			margin: 0 auto; 
			width: 600px; 
			background: #fff; 
			padding:0; 
			margin:0; 
			border: 1px solid #777; 
			box-shadow: #999 1px 1px 3px; 
		}
		#page h1 { font-weight: normal; font-size: 32px; letter-spacing: -2px; margin:0 0 20px 0; border-bottom: 1px solid #ddd; padding:0 0 10px 0; }
		#page h2 { font-weight: bold; font-size: 22px; letter-spacing: -1px; font-style: italic; margin:40px 0 0 0; }
		#page h3 { float: right; }
		#page h3 a { font-weight: normal; font-size: 16px; color:#004499; }
		#page h3 a:hover { color:#333; }

		#Footers	{
			width:100%;
			/* min-width:100%; */
			height:60px;
			margin:auto;
			/*background:#018633;*/
			/*background:url(../images/footer-bg.jpg) repeat-x;*/
			line-height:20px;
			/*color:#fff;*/
			font-size:11px;
			float:left;
		}

		#home2 a.pics {position: absolute;}
		#home2 a.pics img.thumb {display:block; border:1px solid #000;}

		#home2 a.pics span {display:none; /*border:0;*/ width:610px; background-color: #fff; border:hidden; text-align:center; }
		#home2 a.pics span img {margin-top:50px; margin-left:25px; border:hidden; }

		#home2 a.pics:hover {white-space:normal;}
		#home2 a.pics:hover img.thumb {border:1px solid #fff;}

		#home2 a.pics:hover span {
            display:block; position:absolute; left:250px; top:0px; /*z-index:10;*/ height:580px;
        }

		#home2 a.pics:active img.thumb {border:1px solid #fc0;} 
		#home2 a.pics:active span {display:block; position:absolute; left:250px; top:0px; /*z-index:5;*/ height:580px;}

		#home2 a.pics:focus {outline:0;}
		#home2 a.pics:focus img.thumb {border:1px solid #fc0}
		#home2 a.pics:focus span {display:block; position:absolute; left:250px; top:0px; /*z-index:5;*/ outline:0; height:580px;}

		#primary_nav_wrap
		{
			/*margin-top:15px*/
		}

		#primary_nav_wrap ul
		{
			list-style:none;
			position:relative;
			float:left;
			margin:0;
			padding:0
		}

		#primary_nav_wrap ul a
		{
			display:block;
			color:#333;
			text-decoration:none;
			font-weight:700;
			font-size:12px;
			/*line-height:32px;
			padding:0 15px;*/
			font-family:"HelveticaNeue","Helvetica Neue",Helvetica,Arial,sans-serif
		}

		#primary_nav_wrap ul li
		{
			position:relative;
			float:left;
			margin:0;
			padding:0
		}

		#primary_nav_wrap ul li.current-menu-item
		{
			/*background:#ddd*/
		}

		#primary_nav_wrap ul li:hover
		{
			background:#f6f6f6
		}

		#primary_nav_wrap ul ul
		{
			display:none;
			position:absolute;
			top:100%;
			left:0;
			background:#47B568;
			padding:0;
			z-index:100;
		}

		#primary_nav_wrap ul ul li
		{
			float:none;
			width:200px;
			
		}

		#primary_nav_wrap ul ul a
		{
			line-height:120%;
			padding:10px 15px !important;
			color:#fff;
			background-image:none !important;
		}

		#primary_nav_wrap ul ul ul
		{
			top:0;
			left:100%
		}

		#primary_nav_wrap ul li:hover > ul
		{
			display:block
		}
		
        #home2 {
			position:relative;
			/*width:1200px;*/
			width:98%;
			height:580px;
			/*background-image: url(../image/mainlevel.jpg), url(../image/floor_plan_tour_DSC0429.jpg);*/
			background-repeat: no-repeat;
			/*background-position: 50px 10px, 505px 50px;
			background-position: 9% 50%,98% 50%;*/
			background-position: 0px 50px,50% 50px;
			/*background-size: auto auto, 580px auto;*/
            background-size: 260px, 100%;
			margin:0px auto;
			font-family:verdana, arial, sans-serif;
			/*margin-right:40px;
			text-align:center;
			background:#fff;*/
			border:1px solid #c7c7c7;
			box-shadow: #999 10px 10px 5px; 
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
				
		 		while($row_b = mysqli_fetch_object($result_property_pictures))
				{
					/* img#box-link<?=$i?> { position: absolute; top: <?=$row_b->m_top?>px; left: <?=$row_b->m_left?>px; width: <?=$row_b->width+5?>px; height: <?=$row_b->height+5?>px; zoom: 1; filter: alpha(opacity=0); opacity: 0; } */
		 ?>
		 		img#box-link<?=$i?> { position: absolute; top: <?=$row_b->m_top?>px; left: <?=$row_b->m_left-$left_offset?>px; width: <?=$row_b->width+5?>px; height: <?=$row_b->height+5?>px; filter: alpha(opacity=0); opacity: 0; }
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
			<?php /* <div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$exterior_photo?>); background-position: <?=$offset_width?> 50%, 98% 50px;"> */ ?>
			<div id = "home2" style="background-color:#fff; background-image: url(/tour-creator/floorImages/<?=$rowP->image?>), url(<?=$rowP->front_elevation?>);">
			
		  <?php } ?>	 
			 
			 <?php if ($type == 1 || $type == 4) { ?> 
			 <div>
				<?php 
					$i = 1;
					mysqli_data_seek($result_property_pictures, 0);
					while($row_b = mysqli_fetch_object($result_property_pictures))
					{		
				?>
						<a class="pics" href="#nogo"><img id="box-link<?=$i?>" onmouseover="HideElevation('<?=$rowP->front_elevation?>')">
							<span>
								<img src ="<?=$row_b->picture?>" style="max-width:480px; max-height:425px;">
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
</section>
<div class="clr"></div>
<footer>
	<div id="Footers" style="width:90%;">
		<table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin:auto;" >
		<tr>
			<td width="100%">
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