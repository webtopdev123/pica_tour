<?php

	@session_start();

	//======================================

	include("../tour-creator/include/commonFunctions.php");
	include("../tour-creator/include/ConnectionMgr2.php");

	$con = new ConnectionMgr2();
	$page = $con->curPageName();
	
	define('AMENITY_COLUMNS','3');
	define('EXTERIOR_COLUMNS','3');

?>