<?php

	/**
	 * Log4p. This class generate a simple log file application
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
	 */
	 
	 class Log4p{
	 	
	 	private $logType;
	 	private $configPath;
	 
	    /**
	     * Constructor for class Log4p
	     */			
		function __construct($myType="", $myConfigPath="./lib/log4p_par/conf"){
			
			$this->logType = $myType;
			$this->configPath = $myConfigPath;
			
	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class Log4p
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		/**
		 * Create log file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */		
		public function createLog($myType, $message=""){

			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile($this->configPath."/conf.xml");
			$name = $XML_file->name;
			$path = $XML_file->path;
			$status = $XML_file->status;
				
			if (strtolower($status) == "on"){
				switch($myType){
						
					case strtolower($myType) == "info":
							self::getInfoLog($name, $path, $message);
							break;
					case strtolower($myType) == "error":
							self::getErrorLog($name, $path, $message);
							break;
					case strtolower($myType) == "debug":
							self::getDebugLog($name, $path, $message);
							break;
					case strtolower($myType) == "warning":
							self::getWarningLog($name, $path, $message);
							break;	
					case strtolower($myType) == "network":
							self::getNetworkLog($name, $path, $message);
							break;
				}
			}																													
						
		}
		
		private function getInfoLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." | INFO: ".$message."\n";
			$File = new File($myName, $myPath, "");	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getErrorLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." | ERROR: ".$message."\n";
			$File = new File($myName, $myPath, $myText);
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);				
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getDebugLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." | DEBUG: ".$message."\n";
			$File = new File($myName, $myPath, $myText);	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);			
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getWarningLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." | WARNING: ".$message."\n";
			$File = new File($myName, $myPath, $myText);	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);			
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getNetworkLog($myName , $myPath, $message){

			$Network = new Network();
			$myText = date("D M j G:i:s T Y")." | NETWORK: ".gethostbyaddr($Network->getIp())." | ".$_SERVER['HTTP_USER_AGENT']." - ".$message."\n";			
			$File = new File($myName, $myPath, $myText);	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);			
			$myResult = $File->createFile();
			return $myResult;				
		}										
					 	
	 }

	

?>
