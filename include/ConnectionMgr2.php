<?php
/* define('DB_SERVER','localhost');
define('DB_NAME','picappoi_app');
define('DB_SERVER_USERNAME','picappoi_app');
define('DB_SERVER_PASSWORD','P1c@ppoi@pp');
 */
 
 /* define('DB_SERVER_2','dedi7068.your-server.de'); */
 define('DB_SERVER_2','dedi7068.your-server.de');
define('DB_NAME_2','picappoi_tour');
define('DB_SERVER_USERNAME_2','picappoi_tour');
define('DB_SERVER_PASSWORD_x','MipNcx5LFr1Pgdtd');



class ConnectionMgrx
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
		$this->dbName = DB_NAME_2;
	}

//=====================Creating connection ==================	

	function createConnection()
	{
		$this->con = mysqli_connect(DB_SERVER_2, DB_SERVER_USERNAME_2, 'MipNcx5LFr1Pgdtd', $this->dbName);
		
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

}

?>