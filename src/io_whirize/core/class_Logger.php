<?php
include_once (WHIR."/src/io_whirize/helper/class_File.php");
include_once (WHIR."/src/io_whirize/helper/class_XmlToArray.php");

/**
 * Logger.
 *
 * Clase que permite generar traza y archivo log para aplicaciones
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>
 * @version 0.3
 */

 class Logger{

 	private $registeredClass;
 	private $configFile;

    /**
     * Constructor recibe como parametro opcional el nombre de la clase a logear, path para archivo
     * de configuración es obligatorio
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
	public function append($type, $message=""){

		$XML_array = new XmlToArray();
		$XML_file = $XML_array->getArrayFromFile($this->configFile);

		$mode = $XML_file->mode;
		$path = $XML_file->path;
		$transport = $XML_file->transport;
		$status = $XML_file->status;
		$level = $XML_file->level;
		$template = $XML_file->template;

		if (strtolower($status) == "on"){
			switch(strtolower($type)){
				case "info":
						if($level==$type || $level=="all"){
							self::pushLog($message, $mode,$path,$transport,$template,$type);
						}
						break;
				case "error":
						if($level==$type || $level=="all"){
							self::pushLog($message, $mode,$path,$transport,$template,$type);
						}
						break;
				case "debug":
						if($level==$type || $level=="all"){
							self::pushLog($message, $mode,$path,$transport,$template,$type);
						}
						break;
				case "warning":
						if($level==$type || $level=="all"){
							self::pushLog($message, $mode,$path,$transport,$template,$type);
						}
						break;
			}
		}

	}

	private function pushLog($message, $mode,$path,$transport,$template,$type){
		switch(strtolower($mode)){
			case "print":
				$this->printL($this->getL($message, $type, $template));
				break;
			case "file":
				$this->writeL($this->getL($message, $type, $template), $path);
				break;
			case "gelf":
				$this->sendG($message, $type, $transport);
				break;
		}
	}

	private function printL($message){
		echo $message."\n";
		return TRUE;
	}

	private function writeL($message, $file){
		$File = new File($file, "");
		$savedText = $File->readFile();
		$File->setFileText($savedText.$message);
		$result = $File->createFile();
		return $result;
	}

	private function sendG($message, $type, $transport){
		$_transport = (array)json_decode($transport[0]);
		$Transport = new Gelf\Transport\UdpTransport($_transport["host"], $_transport["port"]);
		$Publisher = new Gelf\Publisher();
		$Publisher->addTransport($Transport);

		$Message = new Gelf\Message();

    switch(mb_strtoupper($type)){
      case "INFO":
      		$Message->setShortMessage($message)
                  ->setLevel(\Psr\Log\LogLevel::INFO)
                  ->setFacility($this->registeredClass);
          break;
      case "ERROR":
          $Message->setShortMessage($message)
              ->setLevel(\Psr\Log\LogLevel::ERROR)
              ->setFacility($this->registeredClass);
          break;
      case "DEBUG":
          $Message->setShortMessage($message)
              ->setLevel(\Psr\Log\LogLevel::DEBUG)
              ->setFacility($this->registeredClass);
          break;
      case "WARNING":
          $Message->setShortMessage($message)
            ->setLevel(\Psr\Log\LogLevel::WARNING)
            ->setFacility($this->registeredClass);
          break;
    }

		return $Publisher->publish($Message);

	}

	private function getL($message, $level, $template){
		$_search = array("date","class","message","level");
		$_replace = array(date("D M j G:i:s T Y"),$this->registeredClass,$message."\n",$level);
		return str_ireplace($_search, $_replace, $template);
	}

 }
?>
