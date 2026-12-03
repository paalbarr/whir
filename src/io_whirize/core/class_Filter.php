<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once(WHIR."/src/io_whirize/core/interface/class_Filter.php");

/**
 * Runs the filters declared in `filter_config.xml` around an action.
 *
 * A filter is a method of an application class, declared for one action and one
 * moment: `entry` (before the action) or `exit` (after it).
 *
 * @internal
 */
class Filter implements _Filter_{
	
	private $extentionRepository;
	
    /**
	 * Creates the filter runner.
	 *
	 * @param string $path Path of `filter_config.xml`.
	 */
	function __construct($path="./web-inf/action/filter_config.xml"){
		
		$this->extentionRepository = $path;

    	return TRUE;
	}

	/**
	 * Releases the filter runner.
	 */
	function __destruct(){
		return TRUE;	
	}
	
    /**
	 * Returns the path of the filter configuration.
	 *
	 * @return string Path of `filter_config.xml`.
	 */
	public function getExtentionRepository(){
		return $this->extentionRepository;
	}		
	
    /**
	 * Sets the path of the filter configuration.
	 *
	 * @param string $path Path of `filter_config.xml`.
	 *
	 * @return void
	 */
	public function setExtentionRepository($path){
		$this->extentionRepository = $path;
	}

    /**
	 * Tells whether the filter configuration file exists.
	 *
	 * @wraps is_file()
	 *
	 * @return bool True when the file exists.
	 */
	public function existFilterSet(){
		if(is_file(self::getExtentionRepository())){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}
	
    /**
	 * Runs the filter declared for an action and a moment, if any.
	 *
	 * @param string $action Action id.
	 * @param string $type   Moment: `entry` or `exit`.
	 *
	 * @return void
	 */
	public function execute($action, $type){
		$__extention = self::generateStructure($action, $type);
		$Whir = new Whir();
		if(is_array($__extention) && $__extention["class"]!=""){
			$Whir->import($__extention["class"]);
			
			$className = null;
			$className = (string)$__extention["className"];
			$Object = new $className();			
			$method=null;
			$method = (string)$__extention["method"];
			$Object->$method();
		}		
	}		
	
	/**
	 * Returns the filter declared for an action and a moment.
	 *
	 * Ends the script with an error message when the configuration file does not exist.
	 *
	 * @param string $forAction Action id.
	 * @param string $type      Moment: `entry` or `exit`.
	 *
	 * @return array<string, string>|null Filter with keys `id`, `class`, `className`, and `method`; null when none is declared.
	 */
	private function generateStructure($forAction, $type){
		$a_form = null;
		if(self::existFilterSet(self::getExtentionRepository())){
			$a_extention = self::getExtentionByAction($forAction, $type);
			if(is_array($a_extention)){
				return $a_extention;
			}
		}else{
			die("ERROR: No exist the xml file in this path: ".self::getExtentionRepository());	
		}			
	}
	
	/**
	 * Searches the configuration for the filter of an action and a moment.
	 *
	 * @param string $forAction Action id.
	 * @param string $type      Moment: `entry` or `exit`.
	 *
	 * @return array<string, string>|null Filter with keys `id`, `class`, `className`, and `method`; null when none is declared.
	 */
	private function getExtentionByAction($forAction, $type){
		$a_data = null;	
		$a_data_tmp = null;	
		$a_data_final = null;		
		$XML_array = self::readXmlResource(self::getExtentionRepository());
		
		foreach ($XML_array as $extention): 
		    $a_data[] = array('for'=>(string)$extention['for'],'type'=>(string)$extention['type'],'class'=>(string)$extention['class'],'className'=>(string)$extention['className'],'method'=>(string)$extention['method']);
		endforeach;	
		
		if($a_data != null ){
			foreach($a_data as $key => $value){
				if($value["for"] == $forAction && $value["type"] == $type){
					$a_data_final["id"] = $value["for"];
					$a_data_final["class"] = $value["class"];
					$a_data_final["className"] = $value["className"];
					$a_data_final["method"] = $value["method"];
					}
				}
			}
				
			return $a_data_final;			
		}
		
		/**
		 * Loads an XML file.
		 *
		 * @wraps simplexml_load_file()
		 *
		 * @param string $path Path of the XML file.
		 *
		 * @return SimpleXMLElement|false Parsed document, or false on failure.
		 */
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}		
	
	}
?>
