<?php

	/**
	 * Schema.
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package Schema
	 */

	class Schema
	{
		private $message;
		private $pathFile;
		private $pathConfig;
		
	    /**
	     * Constructor for class Schema
	     */			
		function __construct($pathConfig=""){
			$PHP4E = new PHP4E();
			$this->pathConfig = $PHP4E->getManifest_Path()."/lib/schema_par/conf/conf.xml";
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
		
		public function getPath(){
			$xml = $this->readXmlResource($this->pathConfig);
			$PHP4E = new PHP4E();
			return $PHP4E->getManifest_Path().$xml->schema;
			
		}		
		
		private function getValue($type){
			$xml = $this->readXmlResource($this->getPath());
			return $xml->$type;
		}
				
		private function readXmlResource($path){
			$xml = @simplexml_load_file($path);
			return $xml;			
		}		
		
	}
?>
