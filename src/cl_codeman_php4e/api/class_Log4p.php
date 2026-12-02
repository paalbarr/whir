<?php

include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_File.php";

/**
 * Log4p. 
 * 
 * Clase que permite generar traza y archivo log para aplicaciones
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>   
 * @version 0.1
 * @package API
 */
 
 class Log4p{
 	
 	private $registeredClass;
 	private $configFile;
 
    /**
     * Constructor recibe como parametro opcional el nombre de la clase a logear y de
     * caracter obligatorio el path de configuración
     */		
	function __construct($registeredClass="", $configFile){
		
		$this->registeredClass = $registeredClass;
		$this->configFile = $configFile;
		
    	return TRUE;
		
	}

	function __destruct(){	
		return TRUE;
	}
		
    /**
     * Método que retorna que escribe una linea de log, subdivididos en 4 tipos (info, error, debug, warning) 
     * 
     * @access public
     * @param $type, $message
     * @return array
     */
	public function createLog($type, $message=""){

		$XML_array = new XmlToArray();
		$XML_file = $XML_array->getArrayFromFile($this->configFile);
		$name = $XML_file->name;
		$path = $XML_file->path;
		$status = $XML_file->status;
		$level = $XML_file->level;
			
		if (strtolower($status) == "on"){
			switch($type){
					
				case strtolower($type) == "info":
						if($level==$type || $level=="all"){
							self::pushLog($name, $path, $message, $type);
						}
						break;
				case strtolower($type) == "error":
						if($level==$type || $level=="all"){
							self::pushLog($name, $path, $message, $type);
						}
						break;
				case strtolower($type) == "debug":
						if($level==$type || $level=="all"){
							self::pushLog($name, $path, $message, $type);
						}
						break;
				case strtolower($type) == "warning":
						if($level==$type || $level=="all"){
							self::pushLog($name, $path, $message, $type);
						}
						break;	
			}
		}elseif(strtolower($status) == "out"){
			switch($type){
					
				case strtolower($type) == "info":
						if($level==$type || $level=="all"){
							self::printLog($message, $type);
						}
						break;
				case strtolower($type) == "error":
						if($level==$type || $level=="all"){
							self::printLog($message, $type);
						}
						break;
				case strtolower($type) == "debug":
						if($level==$type || $level=="all"){
							self::printLog($message, $type);
						}
						break;
				case strtolower($type) == "warning":
						if($level==$type || $level=="all"){
							self::printLog($message, $type);
						}
						break;	
			}
		}																													
					
	}
	
	private function printLog($message, $type){
		
		echo date("D M j G:i:s T Y")." {".$this->registeredClass."} | ".strtoupper($type).": ".$message."\n";
		return TRUE;	
	}
	
	private function pushLog($name, $path, $message, $type){
		
		$text = date("D M j G:i:s T Y")." {".$this->registeredClass."} | ".strtoupper($type).": ".$message."\n";
		$File = new File($name, $path, "");	
		$savedText = $File->readFile();
		$File->setFileText($savedText.$text);
		$result = $File->createFile();
		return $result;
	}								
				 	
 }
?>
