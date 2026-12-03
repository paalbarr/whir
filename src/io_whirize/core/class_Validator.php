<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Validator.php");
include_once (WHIR."/src/io_whirize/helper/class_XmlToArray.php");
include_once (WHIR."/src/io_whirize/core/class_Annotations.php");

/**
 * Validates the input of an action against the `@PDOType` of each field.
 *
 * The `type` of the annotation selects the rule; a size in brackets sets the
 * maximum length (`alpha[80]`):
 *
 * | `type` | Accepts |
 * |---|---|
 * | `alpha` | Letters, Spanish accented letters, spaces, and `.,;:_()&*$-+/` |
 * | `alphanumeric` | The same, plus digits |
 * | `numeric` | Non-negative integers without leading zeros |
 * | `nozero` | Positive integers |
 * | `email` | E-mail addresses |
 * | `date` | `d/m/yyyy` |
 * | `password` | Letters, digits, spaces, and `.,;_@` |
 * | `url` | `http`, `https`, or `ftp` addresses |
 * | `year` | Any value |
 *
 * A field with an unknown `type` is not validated. An empty field is validated only
 * when the annotation has `required=true`. The alert of every field that fails
 * is added to the result.
 *
 * ```php
 * class ClientePDO {
 *     // The annotation goes in the docblock of each property:
 *     // @PDOType(type='email', required=true, mutate='lowercase', label='Correo', alert='Correo inválido. ')
 *     public $correo;
 * }
 *
 * $PDO = new ReflectionAnnotatedClass("ClientePDO");
 * $errors = (new Validator($PDO, $__form))->doValidate();
 * if ($errors === false) {
 *     $__form = (new Mutator($PDO, $__form))->doMutate();
 * }
 * ```
 *
 * @api
 */
class Validator implements _Validator_{
	
	/**
	 * Pattern of the type `alpha`.
	 */
	public static $alpha = '|^[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]+(\s*[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]*)*[a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\-\+\/]+$|';
	/**
	 * Pattern of the type `alphanumeric`.
	 */
	public static $alphanumeric = '|^[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]+(\s*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\\-\+\/]*)*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;:_\(\)\&\*\$\-\+\/]+$|';
	/**
	 * Pattern of the type `numeric`.
	 */
	public static $numeric = '^([1-9]\d*|0)$^';
	/**
	 * Pattern of the type `email`.
	 */
	public static $email = '/^[^0-9][a-zA-Z0-9_.]+([.][a-zA-Z0-9_.]+)*[@][a-zA-Z0-9_\-]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/';
	/**
	 * Pattern of the type `date`.
	 */
	public static $date = '/^\d{1,2}\/\d{1,2}\/\d{4}$/';
	/**
	 * Pattern of the type `password`.
	 */
	public static $password = '|^[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]+(\s*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]*)*[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ.,;_@]+$|';
	/**
	 * Pattern of the type `nozero`.
	 */
	public static $nozero = '^([1-9]\d*)$^';
	/**
	 * Pattern of the type `url`.
	 */
	public static $url = '/^(http|https|ftp):\/\/([A-Z0-9][A-Z0-9_-]*(?:\.[A-Z0-9][A-Z0-9_-]*)+):?(\d+)?\/?/i';
	
	private $Reflection;
	private $_form;
	private $message;

    /**
	 * Creates the validator for a PDO class and an input.
	 *
	 * @param ReflectionAnnotatedClass|null $Reflection PDO class.
	 * @param array<string, mixed>|null     $_form      Input of the action.
	 */
	function __construct($Reflection=null, $_form=null) {
		$this->Reflection = $Reflection;
		$this->_form = $_form;
		return TRUE;
	}

	/**
	 * Releases the validator.
	 */
	function __destruct() {
		return TRUE;
	}

    /**
	 * Validates every field declared in the PDO class.
	 *
	 * ```php
	 * $Validator = new Validator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
	 * $errors = $Validator->doValidate();
	 * if ($errors) {
	 *     (new Dispatcher())->pushError($errors);
	 * }
	 * ```
	 *
	 * @return string|false Alerts of the fields that failed, concatenated; false when every field is valid.
	 */
	public function doValidate(){
		foreach($this->Reflection->getProperties() as $key => $Propertie){	
			$_array = $Propertie->getAllAnnotations();
			$ValidatorType = $_array[0];
			
			if(isset($this->_form[$Propertie->name]) && $this->_form[$Propertie->name]!=null && $this->_form[$Propertie->name]!="" && strlen($this->_form[$Propertie->name])>0){
				$this->isValidate($ValidatorType, $this->_form[$Propertie->name]);
			}
			elseif($ValidatorType->required){
				$this->isValidate($ValidatorType, "");
			}
		}
		
		if($this->message==null){
			$this->message=FALSE;
		}
		
		return $this->message;
	}

    /**
	 * Returns the fields whose annotation has `unique=true`.
	 *
	 * Uniqueness is not verified: the list is for the application to check.
	 *
	 * ```php
	 * $Validator = new Validator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
	 * $unique = $Validator->getUnique(); // ["nombre"]
	 * ```
	 *
	 * @return list<string>|null Field names, or null when no field is unique.
	 */
	public function getUnique(){
		$_unique = null;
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
	 * Tells whether two PDO objects hold the same values.
	 *
	 * Only the properties that are set in `$pivot` are compared. The PDO class must
	 * have a `get()` method that returns its properties.
	 *
	 * ```php
	 * $Validator = new Validator();
	 * $same = $Validator->areEqual($ClienteA, $ClienteB);
	 * ```
	 *
	 * @param object $pivot    Reference object.
	 * @param object $compared Object to compare.
	 *
	 * @return bool True when at least one property is set and every set property is equal.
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
	
	/**
	 * Applies the rule of a field according to its `type`.
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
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
				
				
			case "year":
				if (($value > date("Y")) && ($value < 1900)) {
				    $this->addMessage($ValidatorType->alert);
				}
				break;
			
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$alpha`, or is longer than the size.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType  $ValidatorType Annotation of the field.
	 * @param string   $value         Value.
	 * @param int|null $lenght        Maximum length, or null for none.
	 *
	 * @return void
	 */
	private function isAlpha($ValidatorType, $value, $lenght){
		
		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$alpha, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$alpha, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$alphanumeric`, or is longer than the size.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType  $ValidatorType Annotation of the field.
	 * @param string   $value         Value.
	 * @param int|null $lenght        Maximum length, or null for none.
	 *
	 * @return void
	 */
	private function isAlphaNumeric($ValidatorType, $value, $lenght){
		
		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$alphanumeric, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$alphanumeric, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$numeric`, or is longer than the size.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType  $ValidatorType Annotation of the field.
	 * @param string   $value         Value.
	 * @param int|null $lenght        Maximum length, or null for none.
	 *
	 * @return void
	 */
	private function isNumeric($ValidatorType, $value, $lenght){

		if($lenght!=NULL){
			if(strlen($value) > $lenght || !preg_match(self::$numeric, trim($value))) {
		    	$this->addMessage($ValidatorType->alert);
			}
		}elseif (!preg_match(self::$numeric, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$email`.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
	private function isEmail($ValidatorType, $value){

		if (!preg_match(self::$email, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$date`.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
	private function isDate($ValidatorType, $value){

		if (!preg_match(self::$date, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value is longer than 7 characters and does not match `$password`.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
	private function isPassword($ValidatorType, $value){

		if (!preg_match(self::$password, trim($value)) && strlen($value) > 7) {//8 minimum
		    $this->addMessage($ValidatorType->alert);
		}
	}

	/**
	 * Adds the alert of a field when its value does not match `$nozero`.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
	private function isNoZero($ValidatorType, $value){

		if (!preg_match(self::$nozero, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Adds the alert of a field when its value does not match `$url`.
	 *
	 * @wraps preg_match()
	 *
	 * @param PDOType $ValidatorType Annotation of the field.
	 * @param string  $value         Value.
	 *
	 * @return void
	 */
	private function isUrl($ValidatorType, $value){

		if (!preg_match(self::$url, trim($value))) {
		    $this->addMessage($ValidatorType->alert);
		}
	}
	
	/**
	 * Appends an alert to the result.
	 *
	 * @param string $message Alert.
	 *
	 * @return void
	 */
	private function addMessage($message){
		$this->message .= $message;
	}
	
}
?>