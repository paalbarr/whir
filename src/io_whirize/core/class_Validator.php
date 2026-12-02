<?php
include_once ("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Validator.php");
include_once ("phar://./lib/whir.phar/src/io_whirize/helper/class_XmlToArray.php");
include_once ("phar://./lib/whir.phar/src/io_whirize/core/class_Annotations.php");
include_once ("phar://./lib/whir.phar/src/io_whirize/localization/class_RUT.php");

/**
 * Validator
 * 
 * Clase que permite validar la definición de datos de un objeto a partir de sus anotaciones
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.2
 */
class Validator implements _Validator_{
	
	public static $alpha = '|^[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]+(\s*[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]*)*[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\-\+\/]+$|';
	public static $alphanumeric = '|^[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]+(\s*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]*)*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\-\+\/]+$|';
	public static $numeric = '^([1-9]\d*|0)$^';
	public static $email = '/^[^0-9][a-zA-Z0-9_.]+([.][a-zA-Z0-9_.]+)*[@][a-zA-Z0-9_\-]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/';
	public static $date = '/^\d{1,2}\/\d{1,2}\/\d{4}$/';
	public static $password = '|^[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]+(\s*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]*)*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]+$|';
	public static $nozero = '^([1-9]\d*)$^';
	public static $url = '/^(http|https|ftp):\/\/([A-Z0-9][A-Z0-9_-]*(?:\.[A-Z0-9][A-Z0-9_-]*)+):?(\d+)?\/?/i';
	
	private $Reflection;
	private $_form;
	private $message;

    /**
 	 * El contructor acepta como parametro opcionales el objeto Reflection con las annotations de validación y un array de la estructura: array("nombre_atributo"=>"valor")
     */		
	function __construct($Reflection=null, $_form=null) {
		$this->Reflection = $Reflection;
		$this->_form = $_form;
		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

    /**
     * Método que permite validar una serie de datos mediate el llamado de annotations. Retorna un objeto json con los mensajes a desplegar
     * al usuario o null en caso de pasar todas las validaciones
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $Reflection = new ReflectionAnnotatedClass('Client');//clase que contiene las annotations
	 * $Validator = new Validator($Reflection, $Dispatcher->buildForm());
	 * echo "<pre>";
	 * print_r($Validator->doValidate());
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return string
     */	
	public function doValidate(){
		foreach($this->Reflection->getProperties() as $key => $Propertie){	
			$_array = $Propertie->getAllAnnotations();
			$ValidatorType = $_array[0];
			
			if(isset($this->_form[$Propertie->name]) && $this->_form[$Propertie->name]!=null && $this->_form[$Propertie->name]!="" && strlen($this->_form[$Propertie->name])>0){
				$this->isValidate($ValidatorType, $this->_form[$Propertie->name]);
			}
			elseif($ValidatorType->required){
				$this->isValidate($ValidatorType, $this->_form[$Propertie->name]);
			}
		}
		
		if($this->message==null){
			$this->message=FALSE;
		}
		
		return $this->message;
	}

    /**
     * Método que retorna un array con los atributos especificados como unique=TRUE
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new Dispatcher();
	 * $Reflection = new ReflectionAnnotatedClass('Client');//clase que contiene las annotations
	 * $Validator = new Validator($Reflection, $Dispatcher->buildForm());
	 * echo "<pre>";
	 * print_r($Validator->getUnique());
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return object
     */		
	public function getUnique(){
		foreach($this->Reflection->getProperties() as $key => $Propertie){	
			$_array = $Propertie->getAllAnnotations();
			$ValidatorType = $_array[0];
			
			if($ValidatorType->unique){
				$_unique[] = $Propertie->name;
			}
		}
		
		return $_unique;		
	}

	/**
	 * Método que compara los atributos seteados de un objeto pivote. Ambos objectos a comparar son del tipo PDO
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Pivot = new Client();//clase PDO
	 * $Pivot->name = "Juan";
	 * $Compared = new Client();//clase PDO
	 * $Pivot->name = "Pablo";
	 * $Validator = new Validator();
	 * echo "Igualdad: ".$Validator->areEqual($Pivot, $Compared);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return boolean
	 */	
	public function areEqual($pivot, $compared){
		$elements = 0;
		$equals = 0;
		$truth = FALSE;
		foreach ($pivot->get() as $attr => $value) {
			if($pivot->$attr!=null && $pivot->$attr!="" && strlen($pivot->$attr)>0){
				if($pivot->$attr==$compared->$attr){
					$equals++;
				}								
				$elements++;
			}
		}
		
		if($elements>0 && $equals>0 && $elements==$equals){
			$truth = TRUE;
		}
		return $truth;
	}
	
	private function isValidate($ValidatorType, $value){
		$_type = explode("[", $ValidatorType->type);
		$type = $_type[0];
		count($_type) > 1 ? $lenght=(int)trim($_type[1], ']') : $lenght=NULL;
		
		switch($type){
			case "alpha":
				$this->isAlpha($ValidatorType, $value, $lenght);
				break;
			
			case "alphanumeric":
				$this->isAlphaNumeric($ValidatorType, $value, $lenght);
				break;
			
			case "numeric":
				$this->isNumeric($ValidatorType, $value, $lenght);
				break;
			
			case "email":
				$this->isEmail($ValidatorType, $value);
				break;
				
			case "date":
				$this->isDate($ValidatorType, $value);
				break;
				
			case "password":
				$this->isPassword($ValidatorType, $value);
				break;
				
			case "nozero":
				$this->isNoZero($ValidatorType, $value);
				break;
				
			case "url":
				$this->isUrl($ValidatorType, $value);
				break;
				
			case "rut":
				$this->isRut($ValidatorType, $value);
				break;
				
			case "year":
				if (($value > date("Y")) && ($value < 1900)) {
				    $this->addMessage($ValidatorType->alert);
				}
				break;
			
		}
	}
	
	private function isAlpha($ValidatorType, $value, $lenght){
		
		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$alpha, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$alpha, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isAlphaNumeric($ValidatorType, $value, $lenght){
		
		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$alphanumeric, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$alphanumeric, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isNumeric($ValidatorType, $value, $lenght){

		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$numeric, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$numeric, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isEmail($ValidatorType, $value){

		if (!preg_match(self::$email, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isDate($ValidatorType, $value){

		if (!preg_match(self::$date, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isPassword($ValidatorType, $value){

		if (!preg_match(self::$password, trim($value)) && strlen($value) > 7) {//8 minimum
		    $this->addMessage($ValidatorType->alert);
		}
	}

	private function isNoZero($ValidatorType, $value){

		if (!preg_match(self::$nozero, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isUrl($ValidatorType, $value){

		if (!preg_match(self::$url, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	private function isRut($ValidatorType, $value){
		
		$Rut = new RUT();
		if (!$Rut->isRut($value)) {
			$this->addMessage($ValidatorType->alert);
		}	
	}
	
	private function addMessage($message){
		$this->message .= $message;
	}
	
}
?>