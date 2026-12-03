<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/helper/class_File.php");
include_once (WHIR."/src/io_whirize/helper/class_XmlToArray.php");

/**
  * Writes log messages as configured in a logger file.
  *
  * The configuration (for example `web-inf/logger.xml`) holds:
  *
  * | Element | Meaning |
  * |---|---|
  * | `mode` | `print` (to the output), `file` (appended to `path`), or `gelf` (sent to Graylog over UDP) |
  * | `path` | Log file, for mode `file` |
  * | `transport` | JSON with `host` and `port`, for mode `gelf` |
  * | `status` | `on` or `off` |
  * | `level` | `info`, `error`, `debug`, `warning`, or `all` |
  * | `template` | Line format; the words `date`, `class`, `level`, and `message` are replaced |
  *
  * @api
  */
 class Logger{

 	private $registeredClass;
 	private $configFile;

    /**
	 * Creates a logger for a class.
	 *
	 * @param string $registeredClass Name written as `class` in each message.
	 * @param string $configFile      Path of the logger configuration.
	 */
	function __construct($registeredClass, $configFile){

		$this->registeredClass = $registeredClass;
		$this->configFile = $configFile;

    	return TRUE;

	}

	/**
	 * Releases the logger.
	 */
	function __destruct(){
		return TRUE;
	}

    /**
	 * Writes a message when logging is on and its level is enabled.
	 *
	 * ```php
	 * $Logger = new Logger("HomeForm", "./web-inf/logger.xml");
	 * $Logger->append("info", "Contact form sent.");
	 * ```
	 *
	 * @param string $type    Level: `info`, `error`, `debug`, or `warning`.
	 * @param string $message Message.
	 *
	 * @return void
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

	/**
	 * Sends a message to the destination of the configured mode.
	 *
	 * @param string           $message   Message.
	 * @param SimpleXMLElement $mode      Mode: `print`, `file`, or `gelf`.
	 * @param SimpleXMLElement $path      Log file, for mode `file`.
	 * @param SimpleXMLElement $transport GELF transport, for mode `gelf`.
	 * @param SimpleXMLElement $template  Line format.
	 * @param string           $type      Level.
	 *
	 * @return void
	 */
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

	/**
	 * Writes a message to the output.
	 *
	 * @wraps echo
	 *
	 * @param string $message Formatted message.
	 *
	 * @return bool Always true.
	 */
	private function printL($message){
		echo $message."\n";
		return TRUE;
	}

	/**
	 * Appends a message to a log file.
	 *
	 * @param string $message Formatted message.
	 * @param string $file    Path of the log file.
	 *
	 * @return mixed Result of `File::createFile()`.
	 */
	private function writeL($message, $file){
		$File = new File($file, "");
		$savedText = $File->readFile();
		$File->setFileText($savedText.$message);
		$result = $File->createFile();
		return $result;
	}

	/**
	 * Sends a message to Graylog over UDP.
	 *
	 * The class name is sent as the additional field `facility`.
	 *
	 * @wraps Gelf\Publisher::publish()
	 *
	 * @param string           $message   Message.
	 * @param string           $type      Level: `info`, `error`, `debug`, or `warning`.
	 * @param SimpleXMLElement $transport JSON with `host` and `port`.
	 *
	 * @return void
	 */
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
                  ->setAdditional("facility", $this->registeredClass);
          break;
      case "ERROR":
          $Message->setShortMessage($message)
              ->setLevel(\Psr\Log\LogLevel::ERROR)
              ->setAdditional("facility", $this->registeredClass);
          break;
      case "DEBUG":
          $Message->setShortMessage($message)
              ->setLevel(\Psr\Log\LogLevel::DEBUG)
              ->setAdditional("facility", $this->registeredClass);
          break;
      case "WARNING":
          $Message->setShortMessage($message)
            ->setLevel(\Psr\Log\LogLevel::WARNING)
            ->setAdditional("facility", $this->registeredClass);
          break;
    }

		return $Publisher->publish($Message);

	}

	/**
	 * Formats a message with the template.
	 *
	 * @wraps str_ireplace()
	 *
	 * @param string $message  Message.
	 * @param string $level    Level.
	 * @param string $template Line format with `date`, `class`, `level`, and `message`.
	 *
	 * @return string Formatted message.
	 */
	private function getL($message, $level, $template){
		$_search = array("date","class","message","level");
		$_replace = array(date("D M j G:i:s T Y"),$this->registeredClass,$message."\n",$level);
		return str_ireplace($_search, $_replace, $template);
	}

 }
?>
