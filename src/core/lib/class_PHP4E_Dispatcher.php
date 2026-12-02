<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import("src.core.interface.class_Dispatcher");

	/**
	 * PHP4E_Dispatcher. This class implement a Dispatcher Pattern in PHP4E Core
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package PHP4E Core
	 */

	class PHP4E_Dispatcher implements Dispatcher
	{
		private $defaultAction;
		private $withOnion;
		private $action;
		private $actionRepository;
		private $forward;
		
	    /**
	     * Constructor for class PHP4E_Dispatcher
	     */			
		function __construct($myRepository="./web-inf/action/dispatch_config.xml"){
			
			$this->actionRepository = $myRepository;
			$this->forward = new PHP4E_Forward();

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E_Dispatcher
	     */
		function __destruct(){
			
			return TRUE;
			
		}

	    /**
	     * This method return the default action 
	     * 
	     * @access public
	     * @return string
	     */		
		public function getDefaultAction(){
			if ( file_exists ($this->getActionRepository()) ){
				$XML_array = self::readXmlResource($this->getActionRepository());
				$answer = $XML_array->defaultAction;
			}else{
				die("ERROR: No exist dispatch_config.xml file");
			}	
			
			return $answer;	
		}
		
	    /**
	     * This method return the onion option 
	     * 
	     * @access public
	     * @return string
	     */		
		public function getWithOnion(){
			if ( file_exists ($this->getActionRepository()) ){
				$XML_array = self::readXmlResource($this->getActionRepository());
				$answer = $XML_array->withOnion; 
			}else{
				die("ERROR: No exist dispatch_config.xml file");
			}	
			
			return $answer;	
		}		
		
	    /**
	     * This method return the action 
	     * 
	     * @access public
	     * @return string
	     */		
		public function getAction(){
			return $this->action;
		}
		
	    /**
	     * This method modify the action 
	     * 
	     * @access public
	     * @return void
	     */			
		public function setAction($action){
			$this->action = $action;
		}
		
	    /**
	     * This method return an action repository 
	     * 
	     * @access public
	     * @return string
	     */			
		public function getActionRepository(){
			return $this->actionRepository;
		}		
		
	    /**
	     * This method modify an action repository 
	     * 
	     * @access public
	     * @return void
	     */			
		public function setActionRepository($actionRepository){
			$this->actionRepository = $actionRepository;
		}
		
	    /**
	     * This method generate a array with values to send by POST or GET
	     * 
	     * @access public
	     * @return array
	     */			
		public function buildForm(){
			
			$__form = null;
			
			if(count($_POST) > 0){
				foreach($_POST as $key => $value){
					$__form[$key] = $value;
				}	
			}	
			
			if(count($_GET) > 0){
				foreach($_GET as $key => $value){
					$__form[$key] = $value;
				}	
			}			
			
			if(count($__form) == 0){
				//load default
				if($this->getDefaultAction() != "" || $this->getDefaultAction() != null){
					$__form["action"] = $this->getDefaultAction();
				}else{
					//error
					$__form["action"] = "none";
				}
			}	
			
			return $__form;
			
		}
	
	    /**
	     * This method return if exist action repositories
	     * 
	     * @access public
	     * @return boolean
	     */		
		public function existActionSet(){
			if(is_file(self::getActionRepository())){
				return TRUE;
			}
			else{
				return FALSE;
			}
		}
		
		public function execute(){
			if($this->getWithOnion == "true"){
				$this->executeWithOnion();
			}else{
				$this->executeWithoutOnion();
			}
		}
		
		
	    /**
	     * This method transform an action in a execution object 
	     * 
	     * @access public
	     * @return void
	     */			
		private function executeWithoutOnion(){
			$__action = self::generateStructure(self::getActionRepository());
			$PHP4E = new PHP4E();
			$PHP4E->import($__action["class"]);
			$Object = new $__action["className"]();

			$BusinessExtension = new PHP4E_BusinessExtension();
			$BusinessExtension->execute(self::getAction(), "entry");
			$Object->$__action["method"]();
			$BusinessExtension->execute(self::getAction(), "exit");
			$__action = self::getForward($__action);

			if($__action["forward"]!=""){
				$__request = self::getActionById($__action["forward"]);
				$PHP4E->import($__request["class"]);
				$Object = new $__request["className"]();
				$Object->$__request["method"]();
			}			
		}

	    /**
	     * This method transform an action in a execution object, but first it ask to Onion if it can to execute the action
	     * 
	     * @access public
	     * @return void
	     */	
		private function executeWithOnion(){
			$restriction = $this->isUserInRestriction();
			$Onion = new Onion();
			$__action = self::generateStructure(self::getActionRepository());
			$__answer = $Onion->notExecute($restriction, self::getAction());
			if($__answer){
				die("ERROR: It cannot execute this action id: ".self::getAction());
			}else{
				$PHP4E = new PHP4E();
				$PHP4E->import($__action["class"]);
				$Object = new $__action["className"]();
				$BusinessExtension = new PHP4E_BusinessExtension();
				$BusinessExtension->execute(self::getAction(), "entry");
				$Object->$__action["method"]();
				$BusinessExtension->execute(self::getAction(), "exit");				
				$__action = self::getForward($__action);
				
				if($__action["forward"]!=""){
					$__request = self::getActionById($__action["forward"]);
					$PHP4E->import($__request["class"]);
					$Object = new $__request["className"]();
					$Object->$__request["method"]();
				}				
			}	
			 		
		}	
		
		public function isUserInRestriction(){
			if($_SESSION["restriction"] != "" || $_SESSION["restriction"] != null){
				return $_SESSION["restriction"];	
			}else{
				return "none";
			}
		}	
		
		private function generateStructure($xmlActionPath){
			$a_form = null;
			if(self::existActionSet($xmlActionPath)){
				$a_action = self::getActionById(self::getAction());
				if(is_array($a_action)){
					return $a_action;
				}else{
					if(self::getAction()==""){
						self::setAction("[empty]");
					}
					die("ERROR: No exist this action id: ".self::getAction());
				}
			}else{
				die("ERROR: No exist the xml file in this path: ".$xmlActionPath);	
			}			
		}
		
		private function getActionById($actionId){
			$a_data = null;	
			$a_data_tmp = null;	
			$a_data_final = null;		
			$XML_array = self::readXmlResource(self::getActionRepository());
			
			foreach ($XML_array as $action): 
			    $a_data[] = array('id'=>(string)$action['id'],'class'=>(string)$action['class'],'className'=>(string)$action['className'],'method'=>(string)$action['method'],'forward'=>(string)$action['forward']);
			endforeach;	
			
			foreach($a_data as $key => $value){
				if($value["id"] == $actionId){
					$a_data_final["id"] = $value["id"];
					$a_data_final["class"] = $value["class"];
					$a_data_final["className"] = $value["className"];
					$a_data_final["method"] = $value["method"];
					$a_data_final["forward"] = $value["forward"];
				}
			}
				
			return $a_data_final;			
		}
		
		private function getForward($__action){

			if($this->forward->__forward() != ""){
				$__action["forward"] = $this->forward->__forward();
				$this->forward->cleanForward();
			}	
			
			return $__action;
		}
		
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}		
	
	}
?>
