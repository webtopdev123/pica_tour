<?php

	$selQuery = "SELECT fEmail FROM air_tbl_admin ";
	$errNo = $con->DML_executeQry($selQuery);
	$row = mysql_fetch_object($errNo);

	$to_email = $row->fEmail;
	
?>
