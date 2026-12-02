<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import("src.core.interface.class_BusinessExtension");

	/**
	 * PHP4E_BusinessExtension. This class implement a Business Extension Pattern in PHP4E Core
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package PHP4E Core
	 */

	class PHP4E_BusinessExtension implements BusinessExtension
	{
		private $extesionRepository;
		
	    /**
	     * Constructor for class PHP4E_BusinessExtension
	     */			
		function __construct($myRepository="./src/extension/extension.xml"){
			
			$this->extensionRepository = $myRepository;

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E_BusinessExtension
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
	    /**
	     * This method return an extension repository 
	     * 
	     * @access public
	     * @return string
	     */			
		public function getExtensionRepository(){
			return $this->extensionRepository;
		}		
		
	    /**
	     * This method modify an extension repository 
	     * 
	     * @access public
	     * @return void
	     */			
		public function setExtensionRepository($extensionRepository){
			$this->extensionRepository = $extensionRepository;
		}
	
	    /**
	     * This method return if exist extension repositories
	     * 
	     * @access public
	     * @return boolean
	     */		
		public function existExtensionSet(){
			if(is_file(self::getExtensionRepository())){
				return TRUE;
			}
			else{
				return FALSE;
			}
		}
		
	    /**
	     * This method transform an extension in a execution object 
	     * 
	     * @access public
	     * @return void
	     */			
		public function execute($forAction, $type){
			$__extension = self::generateStructure($forAction, $type);
			$PHP4E = new PHP4E();
			if($__extension["class"]!=""){
				$PHP4E->import($__extension["class"]);
				$Object = new $__extension["className"]();
				$Object->$__extension["method"]();
			}		
		}		
		
		private function generateStructure($forAction, $type){
			$a_form = null;
			if(self::existExtensionSet(self::getExtensionRepository())){
				$a_extension = self::getExtensionByAction($forAction, $type);
				if(is_array($a_extension)){
					return $a_extension;
				}
			}else{
				die("ERROR: No exist the xml file in this path: ".self::getExtensionRepository());	
			}			
		}
		
		private function getExtensionByAction($forAction, $type){
			$a_data = null;	
			$a_data_tmp = null;	
			$a_data_final = null;		
			$XML_array = self::readXmlResource(self::getExtensionRepository());
			
			foreach ($XML_array as $extension): 
			    $a_data[] = array('for'=>(string)$extension['for'],'type'=>(string)$extension['type'],'class'=>(string)$extension['class'],'className'=>(string)$extension['className'],'method'=>(string)$extension['method']);
			endforeach;	
			
			foreach($a_data as $key => $value){
				if($value["for"] == $forAction && $value["type"] == $type){
					$a_data_final["id"] = $value["for"];
					$a_data_final["class"] = $value["class"];
					$a_data_final["className"] = $value["className"];
					$a_data_final["method"] = $value["method"];
				}
			}
				
			return $a_data_final;			
		}
		
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}		
	
	}
?>
