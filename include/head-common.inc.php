<?php

	@session_start();

	//======================================

	include("include/commonFunctions.php");
	include("include/ConnectionMgr.php");
	$con = new ConnectionMgr();
	$page = $con->curPageName();

	//=========== Products Sub Cateogries ======================

	if(isset($page) && $page != '')
	{

		$selQuery = "SELECT * FROM air_basic_pages WHERE page_url = '$page' ";

		$errNo = $con->DML_executeQry($selQuery);

		$row = mysql_fetch_object($errNo);

		$pagePageTitle = $row->page_title;

		$pagePageMetaTitle = $row->page_meta_title;

		$pageKeyword = $row->page_meta_keywords;

		$pageKeywordDescription = $row->page_meta_keywords_description;

		$pageBanner = $row->page_banner;

		$pageHeading = $row->page_heading;

		$pageContent = stripslashes($row->page_content);
		
		$menu = $row->menu_item;

	}	

	//==========================================================

?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">



<html xmlns="http://www.w3.org/1999/xhtml">



<head>

<link rel="shortcut icon" href="logo.jpg" type="image/x-icon"/> 

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



<title>O&B :: Administrator</title>



<link href="style/Jago-Foundation-Styles.css" rel="stylesheet" type="text/css" />



<!--Menu Script Starts-->



<script type="text/javascript" src="js/Menuscript.js"></script>



<!--Menu Script Ends-->



<!--Light Box Script Starts-->



<link media="screen" rel="stylesheet" href="css/colorbox.css" />



<script src="js/jquery.min.js"></script>



<script src="js/jquery.colorbox.js"></script>



<script>



    $(document).ready(function(){



    //$.noConflict();



        //Examples of how to assign the ColorBox event to elements



        $("a[rel='example5']").colorbox();



    });



</script>



<!--Light Box Script Ends-->



</head>