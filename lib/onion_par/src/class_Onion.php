<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import_package("lib.util_par"); 
	$PHP4E->import("lib.onion_par.interface.class_GuiChanger");
	$PHP4E->import("lib.onion_par.src.class_OnionMain");		
	
	/**
	 * Onion. This class contains methods that implements a security model
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
	 */
	 
	class Onion extends OnionMain implements GuiChanger{
	 	
		private $userDefinition;
	 	private $groupDefinition;
	 	private $restrictionDefinition;
	 	private $cssRepository;
	 	private $encryptType;	 	
	 	private $configPath;
	 	private $auth;
	 	private $defaultAction;
	 	private $defaultError;
	 	private $errorAction;
	 	private $errorError;
	 
	    /**
	     * Constructor for class Onion
	     */			
		function __construct($myUserDefinition="", $myGroupDefinition="", $myRestrictionDefinition="", $myCssRepository="", $myEncryptType="none", $myConfigPath="./lib/onion_par/conf/conf.xml"){
			
			$this->userDefinition = $myUserDefinition;
			$this->groupDefinition = $myGroupDefinition;
			$this->restrictionDefinition = $myRestrictionDefinition;
			$this->cssRepository = $myCssRepository;
			$this->encryptType = $myEncryptType;			
			$this->configPath = $myConfigPath;

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class Onion
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function getUserDefinition(){
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile(self::getConfigPath());
			return $XML_file->userDefinition;			
		}
		
		public function setUserDefinition($userDefinition){
			$this->userDefinition = $userDefinition;
		}
		
		public function getGroupDefinition(){
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile(self::getConfigPath());
			return $XML_file->groupDefinition;			
		}
		
		public function setGroupDefinition($groupDefinition){
			$this->groupDefinition = $groupDefinition;
		}
		
		public function getRestrictionDefinition(){
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile(self::getConfigPath());
			return $XML_file->restrictionDefinition;			
		}
		
		public function setRestrictionDefinition($restrictionDefinition){
			$this->restrictionDefinition=$restrictionDefinition;
		}
		
		public function getCssRepository(){
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile(self::getConfigPath());
			return $XML_file->cssRepository;			
		}
		
		public function setCssRepository($cssRepository){
			$this->cssRepository=$cssRepository;
		}		
		
		public function getEncryptType(){
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile(self::getConfigPath());
			return $XML_file->encryptType;			
		}
		
		public function setEncryptType($encryptType){
			$this->encryptType=$encryptType;
		}
		
		public function getConfigPath(){
			return $this->configPath;
		}
			
		public function setConfigPath($configPath){
			$this->xmlRepository = $configPath;	
		}
		
	    /**
	     * This method return if a user is valid
	     * 
	     * @access public
	     * @return boolean
	     */			
		public function isUser($userName="", $password=""){
			$__password = $this->encrypt(self::getEncryptType(), $password);
					
			$XML_array = self::readXmlResource(self::getUserDefinition()."/user.xml");
			$a_data = $XML_array->user;
			foreach($a_data as $key => $object){
				if( ( $userName==$object->user_name ) && ( $password==$object->password ) ){
					return TRUE;
				}	
			}
			
			return FALSE;
			
		}

	    /**
	     * This method return the groups asociates to user
	     * 
	     * @access public
	     * @return array
	     */	
		public function getGroupByUser($userName){
					
			$XML_array = self::readXmlResource(self::getGroupDefinition()."/group.xml");
			$a_data = $XML_array->group;
			foreach($a_data as $key => $object){
				$__data = $object->members;
				$__data = explode(":", $__data);
				$ArrayList = new ArrayList($__data);
				if($ArrayList->contains($userName)){
					$a_tmp[] = array("name" => (string)$object->name, "restrictions" => (string)$object->restrictions);
				}
			}
			
			return $a_tmp;
			
		}	
		
		/**
	     * This method return the restrictions data
	     * 
	     * @access public
	     * @return data
	     */	
		public function getRestrictionsData($restriction, $form){
			$__disable = null;
			$__hide = null;
			$__block = null;
			if($restriction!="none"){		
				$XML_array = self::readXmlResource(self::getRestrictionDefinition()."/restriction.xml");
				if($XML_array->$restriction->form->name == $form){
					$__disable = explode(":",$XML_array->$restriction->form->disable);
					$__hide = explode(":",$XML_array->$restriction->form->hide);	
					$__block = explode(":",$XML_array->$restriction->form->block);										
					$a_tmp = array("disable"=>$__disable, "hide"=>$__hide, "block"=>$__block);
				}
			}else{
				$a_tmp = array();	
			}
			return $a_tmp;
			
		}
		
		/**
	     * This method return the restricted actions
	     * 
	     * @access public
	     * @return data
	     */	
		public function getRestrictedActions($restriction){
			$__onionAction = null;
			if($restriction!="none"){		
				$XML_array = self::readXmlResource(self::getRestrictionDefinition()."/restriction.xml");
				$__onionAction = explode(":", $XML_array->$restriction->action);				
				$a_tmp = array("action"=>$__onionAction);
			}else{
				$a_tmp = array();	
			}
			return $a_tmp;
			
		}		
		
		/**
	     * This method return the new structure
	     * 
	     * @access public
	     * @return array
	     */			
		public function changeHtmlForm($arrayStructure, $restrictions){
			if( count ($restrictions) > 0  ){
				$__disable = $restrictions["disable"];
				$__hide = $restrictions["hide"];
				$__block = $restrictions["block"];
				$ArrayDisable = new ArrayList($__disable);
				$ArrayHide = new ArrayList($__hide);
				$ArrayBlock = new ArrayList($__block);
				foreach($arrayStructure as $block => $form){
					foreach($form as $element => $data){
						foreach($data as $key => $properties){
							if($properties["name"]!="action"){
								if($ArrayDisable->contains($properties["name"])){
									$arrayStructure[$block][$element][$key]["disabled"] = TRUE;
								}
								
								if($ArrayHide->contains($properties["name"])){
									unset($arrayStructure[$block][$element][$key]);
								}
								
								if($ArrayBlock->contains($element)){
									unset($arrayStructure[$block][$element]);
								}								
							}
						}
					}
				}
			}
			return $arrayStructure;				
		}
		
	    /**
	     * Generate a css file using the html elements of form
	     * 
	     * @access public
	     * @return boolean
	     */			
		public function cssFetch($arrayStructure, $cssFile){			
			$data = null;
			$a_structure = $arrayStructure;
			if(!is_file(self::getCssRepository()."/".$cssFile)){
				$PaintFace = new PaintFace();
				echo "WARNING: No exist the cssfile in this path: '".self::getCssRepository()."/".$cssFile."'. Making it.";
				$data = "//css file generated for onion_par - ".date("Y-m-d.H:i:s")."\n";
				$data .= "body\n{\n}\n\n";
				$data .= "div#main\n{\n}\n\n";
				foreach($a_structure["block"] as $block_id => $a_elements){
					$data .= "div#".$block_id."\n{\n}\n\n"; 
					foreach($a_elements as $key => $values){
						if($values["type"]=="component"){
							$Component = new PaintFaceComponent();
							$data .= $Component->getComponentCss($values["name"], $values["id"]);
						}else{
							$data .= $PaintFace->getType($values["type"])."#".$values["id"]."\n{\n}\n\n";
						}	
					}							
				}
				$data .= "form\n{\n}\n\n";				
				$File = new File($cssFile, self::getCssRepository(), $data);
				$File->createFile();
				return TRUE;		
			}
			return FALSE;
		}		
		
		public function notExecute($restriction, $action){
			$myTruth = null;
			$__onionAction = $this->getRestrictedActions($restriction);
			$ArrayAction = new ArrayList($__onionAction["action"]);
			if($ArrayAction->contains($action)){
				$myTruth = TRUE;		
			}else{
				$myTruth = FALSE;
			}
						
			return $myTruth;
		}
		
		private function readXmlResource($path){	
			$XML_array = new XmlToArray();
			$XML_file = $XML_array->getArrayFromFile($path);
			return $XML_file;							
		}
		
	}
?>
