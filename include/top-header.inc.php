<?php

	//$Query = "SELECT id, address, agent_logo, square_footage, bedrooms, list_price from property WHERE name = '" . $_REQUEST['tour'] . "'";
	//$result_property = $con->DML_executeQry($Query);
	//$row_property = mysql_fetch_object($result_property);
	
	//if (!isset($_SESSION['address']) && $_SESSION['address']=='')
	//{
		////********************************** Fetch Address, price, square footage, bedrooms, agent logo ****************************************************
		//$Query = "SELECT value FROM yp5_facileforms_subrecords WHERE record = " . $row_property->record_no . " and name = 'agentemail' ";
		//$resultProperty = $con->DML_executeQry($Query);
		//$rowProperty = mysql_fetch_object($resultProperty);
		//$email = $rowProperty->value;
		
		/*
		$Query = "SELECT name, value FROM yp5_facileforms_subrecords WHERE record = " . $row_property->record_no . " and name IN ('agentfirstname','agentlastname','agentemail','userid') ";
		$resultProperty = $con->DML_executeQry($Query);
		while ($rowProperty = mysqli_fetch_object($resultProperty))
		{
			if ($rowProperty->name == 'agentfirstname')
				$agentfirstname = $rowProperty->value;
				
			else if ($rowProperty->name == 'agentlastname')
				$agentlastname = $rowProperty->value;
				
			else if ($rowProperty->name == 'agentemail')
				$email = $rowProperty->value;
			
			else if ($rowProperty->name == 'userid')
				$userid = $rowProperty->value;
		}
		*/

		$agent_name = $agentfirstname . ' ' . $agentlastname;
		
		// ************************************************ Agent Logo *******************************************************************
		// $Query = "SELECT value FROM `yp5_facileforms_subrecords` WHERE name = 'agentlogo' 
		// AND record = (SELECT value FROM yp5_facileforms_subrecords WHERE name = 'agentid' AND record = " . $row_property->record_no . ")";
		
		////(SELECT record FROM yp5_facileforms_subrecords WHERE VALUE = '".$email."' and name='aemail')";
		////SELECT value FROM yp5_facileforms_subrecords WHERE name = 'agentid' AND record = " . $row_property->record_no; 
		
		//$resultAgent = $con->DML_executeQry($Query);
		//$rowAgent = mysql_fetch_object($resultAgent);
		//$agent_logo = str_replace('/home/homeseye/public_html/','http://m26.siteground.biz/~homeseye/', $rowAgent->value);
		// *******************************************************************************************************************************
		
		// ************************************************* Photographer Logo ***********************************************************
		/*
		$Query = ' SELECT sr.* FROM `yp5_facileforms_records` r INNER JOIN 
			yp5_facileforms_subrecords sr ON r.id = sr.record
			WHERE r.form = 22 AND r.user_id = ' . $userid;
	
		$resultPhoto = $con->DML_executeQry($Query);
	
		while($rowPhoto = mysqli_fetch_object($resultPhoto))
		{
			if ($rowPhoto->name == 'clogo')
				$plogo = $rowPhoto->value;
		}
		*/

		if (isset($plogo))
			$photo_logo = str_replace('/home/homeseye/public_html/','http://m26.siteground.biz/~homeseye/', $plogo);

		// *******************************************************************************************************************************
		
		//-------------------------------------------------------------------------------------------------
		/*
		$Query = "SELECT value FROM `yp5_facileforms_subrecords` WHERE name = 'findaddress' AND record = " . $row_property->record_no;
		$resultffs = $con->DML_executeQry($Query);
		$rowffs = mysqli_fetch_object($resultffs);
		$address = str_replace(' ','+',$rowffs->value);

		$Query = "SELECT * FROM `yp5_facileforms_subrecords` WHERE name IN ('squarefootage','bedrooms','listprice','rental') AND record = " . $row_property->record_no;
		$resultffsubs = $con->DML_executeQry($Query);
		while ($rowffsubs = mysqli_fetch_object($resultffsubs))
		{
			if ($rowffsubs->name == 'squarefootage')
				$square_footage = $rowffsubs->value;
				 
			else if	($rowffsubs->name == 'bedrooms')
				$bedrooms = $rowffsubs->value;
			
			else if ($rowffsubs->name == 'listprice')
				$list_price = $rowffsubs->value;
			
			else if ($rowffsubs->name == 'rental')
				$rental = $rowffsubs->value;
			
		}
		*/
		
		$_SESSION['address'] 		= $row_property->address;
		//$_SESSION['property_id'] 	= $id;
		$_SESSION['list_price']		= $list_price;
		$_SESSION['square_footage'] = $row_property->square_footage;
		$_SESSION['bedrooms'] 		= $bedrooms;
		$_SESSION['rental'] 		= $rental;
		//$_SESSION['agent_logo'] 	= $agent_logo;
		//*********************************************************************************************************************************************************
	//}
?>
<?php
//images/Logo.jpg
?>
<div id="Logo"><a href="#"><?php if ($mode=='' && isset($photo_logo)){ ?><img src="<?=$photo_logo?>" alt="Logo" border="0" width="150px" /><?php } ?></a></div>
<div id="Head-Center">
    <div id="Address"><?=str_replace('+',' ',$_SESSION['address'])?></div>
    
	<?php if ($vacation_rental != 1) { ?> 
	
		<div class="Head-Box">
			<div>Price</div>
			<span>$<?=$_SESSION['list_price']?></span>
		</div>
		<div class="Head-Box">
			<div>Est. Square Footage</div>
			<span><?=$_SESSION['square_footage']?></span>
		</div>
		<div class="Head-Box">
			<div>Beds</div>
			<span><?=$_SESSION['bedrooms']?></span>
		</div>
	
	<?php } else { ?>

		<div class="Head-Box">
			<div></div>
			<span></span>
		</div>
		<div class="Head-Box">
			<div>Property Name</div>
			<span><?=$_SESSION['rental']?></span>
		</div>
		<div class="Head-Box">
			<div></div>
			<span></span>
		</div>
	
	<?php } ?>
	
</div>
<div id="Client-Logo">
	<?php /* <a href="/contact.php"><?php if ($mode==''){ ?><img src="<?=$_SESSION['agent_logo']?>" alt="client-logo" border="0" /><?php } ?></a> */ ?>
	<?php if ($mode==''){ ?>
	<p><?=$agent_name?></p>
	<p><?=$email?></p>
	<p>&nbsp;</p>
	<p><a class='iframe' href="http://m26.siteground.biz/~homeseye/test/staging/new/tour/form.php?email=<?=$email?>">Contact Agent</a></p>
	<?php } ?>
</div>
<div class="clr"></div>