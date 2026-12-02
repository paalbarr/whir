<?php

	/**
	 * Log4p. This class generate a simple log file application
	 *  
	 * @author Pablo Albarran <palbarran@codeman.cl> 
 	 * @version 0.2
	 */
	 
	 class Log4p{
	 	
	 	private $registeredClass;
	 	private $configFile;
	 
	    /**
	     * Constructor for class Log4p
	     */			
		function __construct($registeredClass="", $myConfigFile){
			
			$this->registeredClass = $registeredClass;
			$this->configFile = $myConfigFile;
			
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
			$XML_file = $XML_array->getArrayFromFile($this->configFile);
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
				}
			}																													
						
		}
		
		private function getInfoLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." {".$this->registeredClass."} | INFO: ".$message."\n";
			$File = new File($myName, $myPath, "");	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getErrorLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." {".$this->registeredClass."} | ERROR: ".$message."\n";
			$File = new File($myName, $myPath, $myText);
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);				
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getDebugLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." {".$this->registeredClass."} | DEBUG: ".$message."\n";
			$File = new File($myName, $myPath, $myText);	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);			
			$myResult = $File->createFile();
			return $myResult;
		}
		
		private function getWarningLog($myName , $myPath, $message){
			
			$myText = date("D M j G:i:s T Y")." {".$this->registeredClass."} | WARNING: ".$message."\n";
			$File = new File($myName, $myPath, $myText);	
			$mySavedText = $File->readFile();
			$File->setFileText($mySavedText.$myText);			
			$myResult = $File->createFile();
			return $myResult;
		}								
					 	
	 }

	

?>
