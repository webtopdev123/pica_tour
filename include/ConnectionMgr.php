<?php

// Load Joomla! configuration file
//require_once('../../configuration.php');

// Create a JConfig object
//$config = new JConfig();

/* define('DB_SERVER','localhost');
define('DB_NAME','picappoi_tour');
define('DB_SERVER_USERNAME','picappoi_tour');
define('DB_SERVER_PASSWORD','v60@8P!dSA'); */

define('DB_SERVER','dedi7068.your-server.de');
define('DB_NAME','picappoi_app');
define('DB_SERVER_USERNAME','picappoi_app');
define('DB_SERVER_PASSWORD','BYhC16Tu55i6i2HW');


define('ADMIN_SITE_TITLE','Administrator');
define('SITE_TITLE', "Welcome! ");
define('DB_PRE','air_');

//define('DB_SERVER','localhost');
//define('DB_NAME','attendance');
//define('DB_SERVER_USERNAME','root');
//define('DB_SERVER_PASSWORD','');

define("ERROR_SAVE","These items have been added to your order.");
define("ERROR_UPDATE","Record has been updated successfully.");
define("ERROR_DELETE","Record has been deleted successfully.");
define("ERROR_UNIQUE","Record already exist.");
define("ERROR_UNIQUE_EMAIL","User with same e-mail id already exist.");
define("ERROR_UNKNOWN","Unknown error.");
define("ERROR_INVALID_USERNAME","Invalid Username or Password.");//login
define("ERROR_LOGOUT","Logged out successfully.");//log out

define("ERROR_CHANGE_PASS","Password changed successfully.");//change Password
define("ERROR_INVALID_OLD_PASS","Invalid Old Password."); //change Password
define("ERROR_UNABLE_CHANGE_PASS","Unable to change Password at this time. Please try later.");//change [assword
define("ERROR_NO_RECORD_FOUND","No record found.");
define("ERROR_LOGIN_TO_ACC","Please Login to access secure area.");
define("ERROR_UPDATE_CART","Cart has been updated successfully.");
define("ERROR_EMPTY_CART","No item in cart!");
define("ERROR_SAVE_DATA","Unable to process order at this time, please try later."); // msg if not saved survey result (member post answers in survey) process-survey.php
define("ERROR_REGISTRATION","Unable to process request this time, please try later.");

class ConnectionMgr
{

	var $con;
	var $cur;
	var $tCount;
	var $arrQry;
	var $errNo;
	var $dbName;

//==========================================================
	
	public function __construct()
	{
		unset($this->con);
		unset($this->dbName);
		$this->dbName = DB_NAME;
	}

//=====================Creating connection ==================	

	function createConnection()
	{
		$this->con = @mysqli_connect(DB_SERVER, DB_SERVER_USERNAME, DB_SERVER_PASSWORD, $this->dbName);
		if(!$this->con) 
			return -1;

		

		//if(!mysqli_select_db($this->dbName)) 
		//	return -2;
		return $this->con;

	}

//===========Executing the select query==================	

	function DML_executeQry($query)
	{
		if(!isset($this->con))
			$this->con=$this->createConnection();

		if($this->con)
		{
			//$eQuery=mysql_real_escape_string($query,$this->errNo);
			$result = mysqli_query($this->con,$query);
			if (!$result) 
			{
				//print "<br>".$query."<br>";
				echo mysqli_error($this->con);
				return -3;
			}		
			return $result;
		}
		else
		{
			return $this->con;
		}
	}
	
//===========================Executing the insert update delete query===============	

	function DDL_executeQry($query)
	{		
		if(!isset($this->con))			
			$this->con=$this->createConnection();			

		if($this->con)
		{
			//$eQuery=mysql_real_escape_string($query,$this->errNo);
			if (!mysqli_query($this->con, $query)) 
			{
				echo $query."<br>";
				echo mysqli_error($this->con);
				exit;
				
				$mysqlErrNo=mysqli_errno($this->con);
				//echo $mysqlErrNo;
				if($mysqlErrNo==1451 || $mysqlErrNo==1062)
					return "-".mysqli_errno($this->con);
				else
					return -3;
			}			
			return mysqli_insert_id($this->con);
		}
		else
		{
			return $this->con;
		}
	}

	function setSecurity($fields,$table,$where,$sessionName)

	{

		$query = "Select $fields from $table where $where";

		//echo $query;		

		$errNoRecom=$this->DML_executeQry($query);								

		$errNo = mysql_fetch_object($errNoRecom);

		if($errNo > 0)

		{

			session_start();

			$_SESSION['username']=$sessionName;

			return $errNo;

		}

		else

			return $errNo;

	}	

	function errorHandeler($errNo)
	{
		$msgQuery = $this->DML_executeQry("SELECT fErrorDetail FROM air_tbl_mysql_code WHERE fErrorNumber = '$errNo'");
		$rec = mysql_fetch_object($msgQuery);
		$msg = $rec->fErrorDetail;
		return $msg;
	}



 //=========================CMS Section==============================================

	function curPageName()
	{

		return substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);
	}



	/*function pageHits($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_hits From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		$page_hits = $data['page_hits']+1;		
		$ob->DDL_executeQry("Update air_basic_pages Set page_hits=$page_hits Where page_url='$page' ");
	}
	*/

	function pageName($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_name From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_name'];
	}

	function pageTitle($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_title From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_title'];
	}

	function pageMetaTitle($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_meta_title From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_meta_title'];
	}

	function pageMetaKeyword($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_meta_keywords From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_meta_keywords'];
	}

	function pageMetaDescription($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_meta_keywords_description From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_meta_keywords_description'];
	}	

	function pageHeading($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_heading From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_heading'];
	}

	function pageContent($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_content From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_content'];
	}

	function pageBanner($page)
	{
		$ob = new ConnectionMgr();
		$result = $ob->DML_executeQry("Select page_banner From air_basic_pages Where page_url='$page'");
		$data = mysql_fetch_array($result);
		return $data['page_banner'];
	}

//=========================End of CMS Section=======================================
//=================================================================================



	function notUnique($sql)

	{

		$result = $this->DML_executeQry($sql);

		return mysql_num_rows($result);

	}
	
	function db_perform($table, $data, $action = 'insert', $parameters = '', $link = 'db_link') 
	{
		reset($data);
		if ($action == 'insert') {
		  $query = 'insert into ' . $table . ' (';
		  while (list($columns, ) = each($data)) {
			$query .= $columns . ', ';
		  }
		  $query = substr($query, 0, -2) . ') values (';
		  reset($data);
		  while (list(, $value) = each($data)) {
			switch ((string)$value) {
			  case 'now()':
				$query .= 'now(), ';
				break;
			  case 'null':
				$query .= 'null, ';
				break;
			  default:
				$query .= '\'' . $this->db_input($value) . '\', ';
				break;
			}
		  }
		  $query = substr($query, 0, -2) . ')';
		} elseif ($action == 'update') {
		  $query = 'update ' . $table . ' set ';
		  while (list($columns, $value) = each($data)) {
			switch ((string)$value) {
			  case 'now()':
				$query .= $columns . ' = now(), ';
				break;
			  case 'null':
				$query .= $columns .= ' = null, ';
				break;
			  default:
				$query .= $columns . ' = \'' . $this->db_input($value) . '\', ';
				break;
			}
		  }
		  $query = substr($query, 0, -2) . ' where ' . $parameters;
		}

		//echo $query;
    	return $this->DDL_executeQry($query);
  	}
	
	function db_input($string) 
	{
    	return addslashes($string);
  	}

}

?>