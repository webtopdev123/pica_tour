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



<!--Banner Script Starts-->



<!--<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>-->



<link rel="stylesheet" href="style/Banner-Style.css" type="text/css" media="screen" />



<script type="text/javascript">var _siteRoot='index.html',_root='index.html';</script>



<script type="text/javascript" src="js/jquery.js"></script>



<script type="text/javascript" src="js/scripts.js"></script>



<!--Banner Script Ends-->



</head>