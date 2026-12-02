<?php
include_once("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Dispatcher.php");
include_once("phar://./lib/whir.phar/src/io_whirize/core/class_Whir.php");
include_once("phar://./lib/whir.phar/src/io_whirize/core/class_Filter.php");
include_once("phar://./lib/whir.phar/src/io_whirize/core/class_Onion.php");

/**
 * Dispatcher
 * 
 * Clase que implementa la ejecución de actions y control de variables transferidas dentro del flujo de ejecución.
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.2
 */
class Dispatcher implements _Dispatcher_{
	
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
		$this->forward = new Forward();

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
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getDefaultAction());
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
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist dispatch_config.xml file");
			die(json_encode($_error));
		}	
		
		return $answer;	
	}
	
    /**
     * Método que retorna el mensaje de error configurado para ser entregado ante un error de autorización
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getAuthorizationError());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */		
	public function getAuthorizationError(){
		if ( file_exists ($this->getActionRepository()) ){
			$XML_array = self::readXmlResource($this->getActionRepository());
			$answer = $XML_array->authorizationError;
		}else{
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist dispatch_config.xml file");
			die(json_encode($_error));
		}	
		
		return $answer;	
	}
	
    /**
     * Método que retorna el action configurado para atender problemas de autorización
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getAuthorizationAction());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */		
	public function getAuthorizationAction(){
		if ( file_exists ($this->getActionRepository()) ){
			$XML_array = self::readXmlResource($this->getActionRepository());
			$answer = $XML_array->authorizationAction;
		}else{
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist dispatch_config.xml file");
			die(json_encode($_error));
		}	
		
		return $answer;	
	}
	
    /**
     * Método que retorna el path relativo del formulario que implementa la atenticación de usuario
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getAuthenticationForm());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */		
	public function getAuthenticationForm(){
		if ( file_exists ($this->getActionRepository()) ){
			$XML_array = self::readXmlResource($this->getActionRepository());
			$answer = $XML_array->authenticationForm;
		}else{
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist dispatch_config.xml file");
			die(json_encode($_error));
		}	
		
		return $answer;	
	}
	
    /**
     * Método que permita saber si la ejecución está subyugada al monitoreo de seguridad efectuado por Onion
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getWithOnion());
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
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist dispatch_config.xml file");
			die(json_encode($_error));
		}	
		
		return $answer;	
	}		
	
    /**
     * Método que permite obtener el action contenido actualmente 
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getAction());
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
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->setAction("login");
	 * print_r($Dispatcher->getAction());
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
	 * $Dispatcher = new Dispatcher();
	 * print_r($Dispatcher->getActionRepository());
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
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->setActionRepository("./my/new/path");
	 * print_r($Dispatcher->getActionRepository());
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
	 * $Dispatcher = new Dispatcher();
	 * $__form = $Dispatcher->buildForm;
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
	 * $Dispatcher = new Dispatcher();
	 * if($Dispatcher->existActionSet()){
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
	 * $Dispatcher = new Dispatcher();
	 * $__form = $Dispatcher->buildForm();
	 * $Dispatcher->setAction($__form["action"]);
	 * $Dispatcher->execute();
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
     * Método que obtiene toda la información configurada para un action id
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $__form = $Dispatcher->buildForm();
	 * echo "<pre>";
	 * print_r($Dispatcher->getActionById($__form["action"]));
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return array
     */		
	public function getActionById($actionId){
		$a_data = null;	
		$a_data_tmp = null;	
		$a_data_final = null;		
		$XML_array = self::readXmlResource(self::getActionRepository());
		
		foreach ($XML_array as $action): 
		    $a_data[] = array('id'=>(string)$action['id'],'class'=>(string)$action['class'],'className'=>(string)$action['className'],'method'=>(string)$action['method'],'forward'=>(string)$action['forward'],'alias'=>(string)$action['alias']);
		endforeach;	
		
		foreach($a_data as $key => $value){
			if($value["id"] == $actionId){
				$a_data_final["id"] = $value["id"];
				$a_data_final["class"] = $value["class"];
				$a_data_final["className"] = $value["className"];
				$a_data_final["method"] = $value["method"];
				$a_data_final["forward"] = $value["forward"];
				$a_data_final["alias"] = $value["alias"];
			}
		}
			
		return $a_data_final;			
	}
	
    /**
     * Método que permite escribir información de un error de aplicación en session
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $error = "Archivo no válido";
	 * $Dispatcher->pushError($error);
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return void
     */		
	public function pushError($error){
		$_SESSION["_error"]=$error;			
	}

    /**
     * Método que permite obtener la información de un error de aplicación almacenado en session. El uso de este metodo quita la información almacenada.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $error = $Dispatcher->popError();
	 * echo $error;
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return object
     */		
	public function popError(){		
		if(isset($_SESSION["_error"])){
			$error = $_SESSION["_error"];
			$_SESSION["_error"] = null;	
		}else{
			$error = "";
		}
		return $error;		
	}

    /**
     * Método que permite escribir información de un mensaje usuario de aplicación en session
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $message = "Cliente creado correctamente";
	 * $Dispatcher->pushMessage($message);
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return void
     */		
	public function pushMessage($message){
		$_SESSION["_message"]=$message;			
	}

    /**
     * Método que permite obtener la información de un mensaje usuario de aplicación almacenado en session. El uso de este metodo quita la información almacenada.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $message = $Dispatcher->popMessage();
	 * echo $message;
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return object
     */		
	public function popMessage(){
		if(isset($_SESSION["_message"])){
			$message = $_SESSION["_message"];
			$_SESSION["_message"] = null;	
		}else{
			$message = "";
		}
		return $message;			
	}
	
    /**
     * Método que permite escribir información anexa al forward normal ya configurado por dispatch_config
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $forward = "&id=1#detail";
	 * $Dispatcher->pushForward($forward);
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return void
     */		
	public function pushForward($forward){
		$_SESSION["_forward"]=$forward;			
	}
	
    /**
     * Método que permite obtener la información anexa al forward en ejecución. El uso de este metodo quita la información almacenada.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $forward = $Dispatcher->popForward();
	 * echo $forward;
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return object
     */		
	public function popForward(){
		if(isset($_SESSION["_forward"])){
			$forward = $_SESSION["_forward"];
			$_SESSION["_forward"] = null;
		}else{
			$forward = "";
		}	
		return $forward;		
	}	
			
	private function executeWithoutOnion(){
		$__action = self::generateStructure(self::getActionRepository());
		$Whir = new Whir();
		$Whir->import((string)$__action["class"]);
		$className = null;
		$className = (string)$__action["className"];
		$Object = new $className();
		$Filter = new Filter();
		$Filter->execute(self::getAction(), "entry");
		$method=null;
		$method = (string)$__action["method"];
		$Object->$method();
		$Filter->execute(self::getAction(), "exit");
		$__action = self::getForward($__action);

		$forward = $this->popForward();
		if($__action["forward"]!="" && $forward!=null && $forward!="" && strlen($forward)>0){
			header("Location: ./?action=".$__action["forward"].$forward);
		}elseif($__action["forward"]!=""){
			$__request = self::getActionById($__action["forward"]);
			$Whir->import((string)$__request["class"]);
			$className = null;
			$className = (string)$__request["className"];
			$Object = new $className();
			$method=null;
			$method = (string)$__request["method"];
			$Object->$method();
		}			
	}

	private function executeWithOnion(){
		$Onion = new Onion();
		$__answer = $Onion->isNotExecute(self::getAction());
		if($__answer && $Onion->isUserInRole() == 'none' && strlen($this->getAuthenticationForm())>0){
			header("Location: ".$this->getAuthenticationForm());
		}elseif($__answer){
			$this->setAction($this->getAuthorizationAction());
			$this->pushError($this->getAuthorizationError());			
		}
		
		$__action = self::generateStructure(self::getActionRepository());
		$Whir = new Whir();
		$Whir->import((string)$__action["class"]);
		$className = null;
		$className = (string)$__action["className"];
		$Object = new $className();
		$Filter = new Filter();
		$Filter->execute(self::getAction(), "entry");
		$method=null;
		$method = (string)$__action["method"];		
		$Object->$method();
		$Filter->execute(self::getAction(), "exit");				
		$__action = self::getForward($__action);
		
		$forward = $this->popForward();
		if($__action["forward"]!="" && $forward!=null && $forward!="" && strlen($forward)>0){
			header("Location: ./?action=".$__action["forward"].$forward);
		}elseif($__action["forward"]!=""){
			$__request = self::getActionById($__action["forward"]);
			$Whir->import((string)$__request["class"]);
			$className = null;
			$className = (string)$__request["className"];
			$Object = new $className();
			$method=null;
			$method = (string)$__request["method"];
			$Object->$method();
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
				$_error= array ("code"=>"1", "message"=>"FATAL: No exist this action id: ".self::getAction());
				die(json_encode($_error));				
			}
		}else{
			$_error= array ("code"=>"1", "message"=>"FATAL: No exist the xml file in this path: ".$xmlActionPath);
			die(json_encode($_error));				
		}			
	}
	
	private function getForward($__action){

		if($this->forward->get() != ""){
			$__action["forward"] = $this->forward->get();
				$this->forward->clean();
			}	
			
			return $__action;
		}
		
	private function readXmlResource($path){
		$xml = simplexml_load_file($path);
		return $xml;			
	}		
	
}
?>
