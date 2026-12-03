<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once(WHIR."/src/io_whirize/core/interface/class_Dispatcher.php");
include_once(WHIR."/src/io_whirize/core/class_Whir.php");
include_once(WHIR."/src/io_whirize/core/class_Filter.php");
include_once(WHIR."/src/io_whirize/core/class_Onion.php");

/**
 * Runs actions and carries values between requests.
 *
 * Actions are declared in `web-inf/action/dispatch_config.xml`. The Dispatcher
 * loads the class of the requested action, runs the `entry` filter, the action
 * method, and the `exit` filter, and then follows the forward of the action, if
 * any. With `withOnion` set to `true`, Onion is consulted first.
 *
 * Values for the next request are kept in single-use slots in `$_SESSION`:
 * `_error`, `_message`, and `_forward`. A `push` method stores a value and the
 * matching `pop` method returns it and empties the slot.
 *
 * @api
 */
class Dispatcher implements _Dispatcher_{
	
	private $defaultAction;
	private $withOnion;
	private $action;
	private $actionRepository;
	private $forward;
	
    /**
	 * Creates the dispatcher.
	 *
	 * Creating a Dispatcher also creates a `Forward`, which resets the pending forward.
	 *
	 * @param string $repository Path of `dispatch_config.xml`.
	 */
	function __construct($repository="./web-inf/action/dispatch_config.xml"){
		
		$this->actionRepository = $repository;
		$this->forward = new Forward();

    	return TRUE;
		
	}
	
	/**
	 * Releases the dispatcher.
	 */
	function __destruct(){
		return TRUE;
	}

    /**
	 * Returns the `defaultAction` element of `dispatch_config.xml`.
	 *
	 * Action run when the request has no input.
	 * Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getDefaultAction(); // home
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<defaultAction>`; cast it with `(string)`.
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
	 * Returns the `authorizationError` element of `dispatch_config.xml`.
	 *
	 * Message stored in the `_error` slot when Onion denies an action.
	 * Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getAuthorizationError();
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<authorizationError>`; cast it with `(string)`.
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
	 * Returns the `authorizationAction` element of `dispatch_config.xml`.
	 *
	 * Action run instead of one that Onion denies.
	 * Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getAuthorizationAction(); // denied
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<authorizationAction>`; cast it with `(string)`.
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
	 * Returns the `authenticationForm` element of `dispatch_config.xml`.
	 *
	 * Address the browser is sent to when Onion denies an action to the role `none`. Empty to disable.
	 * Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getAuthenticationForm(); // ./login.html
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<authenticationForm>`; cast it with `(string)`.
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
	 * Returns the `withOnion` element of `dispatch_config.xml`.
	 *
	 * Whether actions are authorized by Onion: `true` or `false`.
	 * Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getWithOnion(); // true
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<withOnion>`; cast it with `(string)`.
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
	 * Returns the id of the current action.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->setAction("home");
	 * echo $Dispatcher->getAction(); // home
	 * ```
	 *
	 * @return string|null Action id.
	 */
	public function getAction(){
		return $this->action;
	}
	
    /**
	 * Sets the id of the action to run.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->setAction("home");
	 * ```
	 *
	 * @param string $action Action id declared in `dispatch_config.xml`.
	 *
	 * @return void
	 */
	public function setAction($action){
		$this->action = $action;
	}
	
    /**
	 * Returns the path of the action configuration.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * echo $Dispatcher->getActionRepository(); // ./web-inf/action/dispatch_config.xml
	 * ```
	 *
	 * @return string Path of `dispatch_config.xml`.
	 */
	public function getActionRepository(){
		return $this->actionRepository;
	}		
	
    /**
	 * Sets the path of the action configuration.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->setActionRepository("./web-inf/action/dispatch_config.xml");
	 * ```
	 *
	 * @param string $repository Path of `dispatch_config.xml`.
	 *
	 * @return void
	 */
	public function setActionRepository($repository){
		$this->actionRepository = $repository;
	}
	
    /**
	 * Collects `$_POST` and `$_GET` into one array.
	 *
	 * `$_GET` values replace `$_POST` values with the same name. When the request has
	 * no input, the result holds only `action`, set to the default action, or to
	 * `none` when there is no default action.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $__form = $Dispatcher->buildForm();
	 * $Dispatcher->setAction($__form["action"]);
	 * ```
	 *
	 * @return array<string, mixed> Input of the request.
	 */
	public function buildForm(){
		
		$__form = array();
		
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
	 * Tells whether the action configuration file exists.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * if (!$Dispatcher->existActionSet()) {
	 *     // dispatch_config.xml is missing
	 * }
	 * ```
	 *
	 * @wraps is_file()
	 *
	 * @return bool True when the file exists.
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
	 * Runs the current action, with or without Onion according to `withOnion`.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $__form = $Dispatcher->buildForm();
	 * $Dispatcher->setAction($__form["action"]);
	 * $Dispatcher->execute();
	 * ```
	 *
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
	 * Returns the declaration of an action.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $action = $Dispatcher->getActionById("home");
	 * echo $action["className"]; // HomeForm
	 * ```
	 *
	 * @param string $actionId Action id.
	 *
	 * @return array<string, string>|null Keys `id`, `class`, `className`, `method`, `forward`, and `alias`; null when the action is not declared.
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
	 * Stores a value in the `_error` slot for the next request.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->pushError("Invalid e-mail address.");
	 * ```
	 *
	 * @param mixed $error Value to store.
	 *
	 * @return void
	 */
	public function pushError($error){
		$_SESSION["_error"]=$error;			
	}

    /**
	 * Returns the value of the `_error` slot and empties it.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $error = $Dispatcher->popError();
	 * ```
	 *
	 * @return mixed Stored value, or an empty string when the slot is empty.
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
	 * Stores a value in the `_message` slot for the next request.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->pushMessage("Saved.");
	 * ```
	 *
	 * @param mixed $message Value to store.
	 *
	 * @return void
	 */
	public function pushMessage($message){
		$_SESSION["_message"]=$message;			
	}

    /**
	 * Returns the value of the `_message` slot and empties it.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $message = $Dispatcher->popMessage();
	 * ```
	 *
	 * @return mixed Stored value, or an empty string when the slot is empty.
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
	 * Stores a query string to append to the forward redirect.
	 *
	 * When the current action declares a `forward`, a non-empty value turns the
	 * forward into a redirect to `./?action=<forward><value>`.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $Dispatcher->pushForward("&id=7"); // redirects to ./?action=<forward>&id=7
	 * ```
	 *
	 * @param string $forward Query string, starting with `&`.
	 *
	 * @return void
	 */
	public function pushForward($forward){
		$_SESSION["_forward"]=$forward;			
	}
	
    /**
	 * Returns the value of the `_forward` slot and empties it.
	 *
	 * ```php
	 * $Dispatcher = new Dispatcher();
	 * $forward = $Dispatcher->popForward();
	 * ```
	 *
	 * @return mixed Stored value, or an empty string when the slot is empty.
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
			
	/**
	 * Runs the current action without authorization.
	 *
	 * Runs the `entry` filter, the action method, and the `exit` filter. Then it
	 * follows the forward: a redirect when `_forward` holds a query string, otherwise
	 * the forwarded action runs in the same request.
	 *
	 * @wraps header()
	 *
	 * @return void
	 */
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

	/**
	 * Runs the current action after asking Onion.
	 *
	 * When Onion denies the action, the role `none` is sent to the authentication
	 * form, if one is declared; any other role gets the authorization action instead,
	 * with the authorization error in the `_error` slot. Then it runs as
	 * `executeWithoutOnion()` does.
	 *
	 * @wraps header()
	 *
	 * @return void
	 */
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
	
	/**
	 * Returns the declaration of the current action.
	 *
	 * Ends the script with a JSON error when the configuration file does not exist
	 * or the action is not declared.
	 *
	 * @param string $xmlActionPath Path of `dispatch_config.xml`.
	 *
	 * @return array<string, string> Keys `id`, `class`, `className`, `method`, `forward`, and `alias`.
	 */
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
	
	/**
	 * Replaces the forward of an action with the pending `Forward`, if any.
	 *
	 * @param array<string, string> $__action Action declaration.
	 *
	 * @return array<string, string> Action declaration with its final `forward`.
	 */
	private function getForward($__action){

		if($this->forward->get() != ""){
			$__action["forward"] = $this->forward->get();
				$this->forward->clean();
			}	
			
			return $__action;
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
