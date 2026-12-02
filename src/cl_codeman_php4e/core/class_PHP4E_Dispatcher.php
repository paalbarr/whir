<?php
	
include_once("./interface/class_Dispatcher.php");

/**
 * PHP4E_Dispatcher
 * 
 * Clase que implementa la ejecución de actions y control de variables transferidas dentro del flujo de ejecución.
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.2
 * @package Core
 */

class PHP4E_Dispatcher implements Dispatcher{
	
	private $defaultAction;
	private $withOnion;
	private $action;
	private $actionRepository;
	private $forward;
	
    /**
 	 * El contructor acepta como parametro opcional el path de ubicación para el archivo de configuración dispatch_config
     */				
	function __construct($repository="./web-inf/action/dispatch_config.xml"){
		
		$this->actionRepository = $repository;
		$this->forward = new PHP4E_Forward();

    	return TRUE;
		
	}
	
	function __destruct(){
		return TRUE;
	}

    /**
     * Método que retorna el action por defecto configurado en dispatch_config
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * print_r($PHP4E_Dispatcher->getDefaultAction());
	 * ?>
	 * </code>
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
     * Método que permita saber si la ejecución está subyugada al monitoreo de seguridad efectuado por Onion
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * print_r($PHP4E_Dispatcher->getWithOnion());
	 * ?>
	 * </code>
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
     * Método que permite obtener el action contenido actualmente 
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * print_r($PHP4E_Dispatcher->getAction());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */		
	public function getAction(){
		return $this->action;
	}
	
    /**
     * Método que permite modificar el action contenido dentro del objeto actual
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * $PHP4E_Dispatcher->setAction("login");
	 * print_r($PHP4E_Dispatcher->getAction());
	 * ?>
	 * </code>
     * 
     * @access public
     * @param $action
     * @return void
     */			
	public function setAction($action){
		$this->action = $action;
	}
	
    /**
     * Método que retorna el path actualmente configurado para acceder a dispatch_config
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * print_r($PHP4E_Dispatcher->getActionRepository());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */			
	public function getActionRepository(){
		return $this->actionRepository;
	}		
	
    /**
     * Método que modifica el repositorio de actions configurado
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * $PHP4E_Dispatcher->setActionRepository("./my/new/path");
	 * print_r($PHP4E_Dispatcher->getActionRepository());
	 * ?>
	 * </code> 
     * 
     * @access public
     * @param $repository
     * @return void
     */			
	public function setActionRepository($repository){
		$this->actionRepository = $repository;
	}
	
    /**
     * Método que recolecta los valores enviados por metodos POST or GET incluyendolos en un unico array. Incluyendo el action
     * ordenado a ser ejecutado.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * $__form = $PHP4E_Dispatcher->buildForm;
	 * print_r($_form);
	 * ?>
	 * </code> 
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
     * Método que evalua y retorna si existe el repositorio de actions configurado.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * if($PHP4E_Dispatcher->existActionSet()){
	 * 	echo "Existe!";
	 * }els{
	 * 	echo "No existe!";
	 * }
	 * ?>
	 * </code> 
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
	
    /**
     * Método que ordena la ejecución de un action determinado, internamente encapsula el llamado a 
     * filtrado de seguridad mediante Onion.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * $__form = $PHP4E_Dispatcher->buildForm();
	 * $PHP4E_Dispatcher->setAction($__form["action"]);
	 * $PHP4E_Dispatcher->execute();
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return void
     */	
	public function execute(){
		if($this->getWithOnion() == "true"){
			$this->executeWithOnion();
		}else{
			$this->executeWithoutOnion();
		}
	}
	
    /**
     * Método que consulta la restriction asociada a la session de usuario en curso, dicha restriction corresponde al
     * conjunto de privilegios controlados por Onion. Una ejecución de actions sin filtrado de seguridad Onion siempre
     * retornará el valor 'none'. 
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new PHP4E_Dispatcher();
	 * echo $PHP4E_Dispatcher->isUserInRestriction();
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return string
     */		
	public function isUserInRestriction(){
		if($_SESSION["restriction"] != "" || $_SESSION["restriction"] != null){
			return $_SESSION["restriction"];	
		}else{
			return "none";
		}
	}
			
	private function executeWithoutOnion(){
		$__action = self::generateStructure(self::getActionRepository());
		$PHP4E = new PHP4E();
		$PHP4E->import($__action["class"]);
		$Object = new $__action["className"]();

		$Filter = new PHP4E_Filter();
		$Filter->execute(self::getAction(), "entry");
		$Object->$__action["method"]();
		$Filter->execute(self::getAction(), "exit");
		$__action = self::getForward($__action);

		if($__action["forward"]!=""){
			$__request = self::getActionById($__action["forward"]);
			$PHP4E->import($__request["class"]);
			$Object = new $__request["className"]();
			$Object->$__request["method"]();
		}			
	}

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
			$Filter = new PHP4E_Filter();
			$Filter->execute(self::getAction(), "entry");
			$Object->$__action["method"]();
			$Filter->execute(self::getAction(), "exit");				
			$__action = self::getForward($__action);
			
			if($__action["forward"]!=""){
				$__request = self::getActionById($__action["forward"]);
				$PHP4E->import($__request["class"]);
				$Object = new $__request["className"]();
				$Object->$__request["method"]();
			}				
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
