<?php

	/**
	 * Schema.
	 *  
	 * @author Pablo Albarran <palbarran@codeman.cl> 
 	 * @version 0.2
 	 * @package Schema
	 */

	class Schema
	{
		private $pathFile;
		private $pathConfig;
		
	    /**
	     * Constructor for class Schema
	     */			
		function __construct($pathFile){
			$PHP4E = new PHP4E();
			$this->pathFile = $pathFile;
	    	return TRUE;
		}
		
	    /**
	     * Destructor for class Schema
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function getData($type){
			
			return $this->getValue($type);
			
		}		
		
		private function getValue($type){
			$xml = $this->readXmlResource($this->pathFile);
			return $xml->$type;
		}
				
		private function readXmlResource($path){
			$xml = @simplexml_load_file($path);
			return $xml;			
		}		
		
	}
?>
