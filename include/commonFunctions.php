<?php
	
	function redirectPage($pagename,$postmsg,$returnVariables='')
	{
		echo "Loading....";
		echo ("<form action='". $pagename ."' method='post' name='frmRdirect' id='frmRdirect'>\n");
		echo ("<input name='msg' id='msg' type='hidden' value='$postmsg'>\n");
		if(is_array($returnVariables))
		{
			foreach($returnVariables as $key=>$val)
			{
				echo ("<input name='$key' id='$key' type='hidden' value='$val'>\n");
			}
		}
		echo "</form>\n";
		echo ("<script language='JavaScript'>\n");		
		echo ("document.getElementById('frmRdirect').submit();\n");
		echo ("</script>\n");
		exit;
	}
//=======================================================================
	function errorHandeler($errNo)
	{
		$path='include/messages.xml';	
		$count=0;	
		if (file_exists($path)) 
		{
			if(is_readable($path))
			{
				$xml = simplexml_load_file($path);
				foreach($xml->MSG as $a)
				{
					echo $a;
					if($xml->MSG[$count]->ID==$errNo)
						return $xml->MSG[$count]->DESC; 
					$count=$count+1;
				}
			}
		}
		return false;
	}
//===================================================
	function checkBoxVal($chkBoxName)
	{
		if(isset($_POST[$chkBoxName]))
			 return $_POST[$chkBoxName];
		else
			return 0;
	} 
//=====================================================================	
	function getVar($var)
	{
		$rVar=$_REQUEST[$var];
		$rVar=str_replace("'","''",trim($rVar));
		$rVar=str_replace('"','""',$rVar);
		return $rVar;
	}
//=================================================================================	
function dateCheck($arrayDate)
{

	for($count=0;$count < count($arrayDate);$count++)
	{
		$arr=split('/',$arrayDate[$count]);
		$arrVal=mktime(0, 0, 0, $arr[0],$arr[1],$arr[2]);
		$arrayDate[$count]=$arrVal;
	}
	asort($arrayDate);
	foreach($arrayDate as $Key=>$val)
	{
		return  $Key;
	}
}
//========================================

function ValidateEmail($email)
{

$regex = '/([a-z0-9_.-]+)'. # name

'@'. # at

'([a-z0-9.-]+){2,255}'. # domain & possibly subdomains

'.'. # period

'([a-z]+){2,10}/i'; # domain extension 

if($email == '') { 
	return false;
}
else {
$eregi = preg_replace($regex, '', $email);
}

return empty($eregi) ? true : false;
}
//================================================================================
function mySqlDateFormat($rdate)
{
	list($day, $month,$year) = split('[/.-]', $rdate);
	return $year."/".$month."/".$day;
}
function dateFormat($rdate)
{
	if(!is_null($rdate))
	{
		list($year, $month,$day) = split('[/.-]', $rdate);
		return $day."/".$month."/".$year;
	}
	return '';
}
//=============================For Listing===========================
function splitText($text,$length)
{
		$shortText='';
		if(strlen($text)>$length)
		{
			$shortText=substr($text,0,$length);
			$shortText=$shortText.'...';
			$shortText="<span title='$text'>$shortText</span>";
			return $shortText;
		}
		else
		return $text;
}
//=======Seting secuirty=======================================================
function setMemberSecuirty($page_name = "")
{
	@session_start();
	$arr = array('pagName'=>$page_name);
	if(!isset($_SESSION['member_id']) || $_SESSION['member_id'] <= 0)
		redirectPage("login.php",ERROR_LOGIN_TO_ACC, $arr);
}
?>