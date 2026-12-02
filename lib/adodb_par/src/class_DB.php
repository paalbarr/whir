<?php

	class DB{
		
		public $type;
		public $host;		
		public $user;
		public $password;
		public $dbase;						
		
		function __construct(){
			
			$path = "./lib/adodb_par/conf/conf.xml";
			$xml = @simplexml_load_file($path);
			
			$this->type = $xml->type;
			$this->host = $xml->host;
			$this->user = $xml->user;
			$this->password = $xml->password;
			$this->dbase = $xml->dbase;
			
			return TRUE;
			
		}
		
		function __destruct(){
			
			return TRUE;
			
		}
		
		
				
	}

?>
