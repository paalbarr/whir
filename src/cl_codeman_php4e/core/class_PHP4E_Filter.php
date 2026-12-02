<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import("src.cl_codeman_php4e.interface.class_Filter");

	/**
	 * PHP4E_BusinessExtention. This class implement a Filter Pattern in PHP4E Core
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package PHP4E Core
	 */

	class PHP4E_Filter implements Filter{
		
		private $extetionRepository;
		
	    /**
	     * Constructor for class PHP4E_Filter
	     */			
		function __construct($myRepository="./web-inf/action/filter_config.xml"){
			
			$this->extentionRepository = $myRepository;

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E_Filter
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
	    /**
	     * This method return an filter repository 
	     * 
	     * @access public
	     * @return string
	     */			
		public function getExtentionRepository(){
			return $this->extentionRepository;
		}		
		
	    /**
	     * This method modify an filter repository 
	     * 
	     * @access public
	     * @return void
	     */			
		public function setExtentionRepository($extentionRepository){
			$this->extentionRepository = $extentionRepository;
		}
	
	    /**
	     * This method return if exist filter repositories
	     * 
	     * @access public
	     * @return boolean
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
	     * This method transform an filter in a execution object 
	     * 
	     * @access public
	     * @return void
	     */			
		public function execute($forAction, $type){
			$__extention = self::generateStructure($forAction, $type);
			$PHP4E = new PHP4E();
			if($__extention["class"]!=""){
				$PHP4E->import($__extention["class"]);
				$Object = new $__extention["className"]();
				$Object->$__extention["method"]();
			}		
		}		
		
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
		
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}		
	
	}
?>
