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
include_once (WHIR."/src/io_whirize/core/interface/class_Mutator.php");
include_once (WHIR."/src/io_whirize/helper/class_XmlToArray.php");
include_once (WHIR."/src/io_whirize/core/class_Annotations.php");

/**
 * Normalizes the input of an action according to the `@PDOType` of each field.
 *
 * Every field present in the input is first cleaned, then converted with the
 * `mutate` value of its annotation:
 *
 * | `mutate` | Result |
 * |---|---|
 * | `string` | String |
 * | `integer` | Integer |
 * | `float` | Float |
 * | `uppercase`, `lowercase` | Upper or lower case |
 * | `firstcase` | First letter in upper case |
 * | `orderedphrase` | Each word capitalized |
 * | `html` | HTML entities, without `\r\n` |
 * | `md5` | MD5 hash |
 *
 * Cleaning removes tags and surrounding spaces, encodes special HTML characters,
 * removes non-breaking spaces, and escapes quotes, backslashes, and control
 * characters.
 *
 * @api
 */
class Mutator implements _Mutator_{
	
	private $Reflection;
	private $_form;
	private $message;

    /**
	 * Creates the normalizer for a PDO class and an input.
	 *
	 * @param ReflectionAnnotatedClass $Reflection PDO class.
	 * @param array<string, mixed>     $_form      Input of the action.
	 */
	function __construct($Reflection, $_form = "") {
		$this->Reflection = $Reflection;
		$this->_form = $_form;
		return TRUE;
	}

	/**
	 * Releases the normalizer.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Sets the input to normalize.
	 *
	 * ```php
	 * $Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"));
	 * $Mutator->setForm($__form);
	 * ```
	 *
	 * @param array<string, mixed> $_form Input of the action.
	 *
	 * @return void
	 */
	public function setForm($_form){
		$this->_form = $_form;
	}
	
	/**
	 * Returns the input.
	 *
	 * ```php
	 * $Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
	 * $input = $Mutator->getForm();
	 * ```
	 *
	 * @return array<string, mixed> Input of the action.
	 */
	public function getForm(){
		return $this->_form;
	}	

    /**
	 * Cleans and converts every field of the input declared in the PDO class.
	 *
	 * ```php
	 * $Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
	 * $__form = $Mutator->doMutate();
	 * ```
	 *
	 * @return array<string, mixed> Normalized input.
	 */
	public function doMutate(){
		foreach($this->Reflection->getProperties() as $key => $Propertie){	
			$_array = $Propertie->getAllAnnotations();
			$MutatorType = $_array[0];
			if(isset($this->_form[$Propertie->name])){
				$this->_form[$Propertie->name] = $this->mutate($MutatorType, $this->clean($this->_form[$Propertie->name]));
			}
		}
		
		return $this->_form;
	}

	/**
	 * Converts a PDO object into an array of its properties.
	 *
	 * ```php
	 * $Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"));
	 * $values = $Mutator->toArray($Cliente);
	 * ```
	 *
	 * @wraps get_object_vars()
	 *
	 * @param object $pdo PDO object.
	 *
	 * @return array<string, mixed> Property values.
	 */
	public function toArray($pdo){
		$_form = (array)get_object_vars($pdo);
		if(count($_form)>0){
			foreach ($_form as $attr => $value) {
				$_form[$attr] = $pdo->$attr;					
			}
		}	
		
		return $_form;		
	}
	
	/**
	 * Converts a value according to the `mutate` of its annotation.
	 *
	 * @param PDOType $MutatorType Annotation of the field.
	 * @param mixed   $value       Cleaned value.
	 *
	 * @return mixed Converted value; unchanged for an unknown `mutate`.
	 */
	private function mutate($MutatorType, $value){
		switch($MutatorType->mutate){
			case "string":
				return (string)strval($value); 
				break;	
				
			case "integer":
				return (int)intval($value); 
				break;	
				
			case "float":
				return floatval($value); 
				break;			
			
			case "uppercase":
				return (string)strval(strtoupper($value)); 
				break;
			
			case "lowercase":
				return (string)strval(strtolower($value));
				break;
			
			case "firstcase":
				return (string)strval(ucfirst($value));
				break;
			
			case "orderedphrase":
				return (string)strval(ucwords(strtolower($value)));
				break;

				
 			case "html":
				return (string)str_replace("\r\n",'', htmlentities($value, ENT_QUOTES, "UTF-8"));
				break;
				
			case "md5":
				return (string)md5($value);
				break;				
				
			default:
				return $value;
				break;
			
		}
	}
	
	/**
	 * Escapes a value as `mysql_real_escape_string()` did.
	 *
	 * Backslashes, NUL, `\n`, `\r`, single and double quotes, and `\x1a` are preceded by a backslash.
	 *
	 * @wraps strtr()
	 *
	 * @param string $char Value.
	 *
	 * @return string Escaped value.
	 */
	private function escape($char) {
		return strtr($char, array("\\" => "\\\\", "\0" => "\\0", "\n" => "\\n", "\r" => "\\r", "'" => "\\'", '"' => '\\"', "\x1a" => "\\Z"));
	}

	/**
	 * Cleans a value before it is converted.
	 *
	 * @wraps strip_tags(), htmlspecialchars()
	 *
	 * @param string $char Value.
	 *
	 * @return string Cleaned and escaped value.
	 */
	private function clean($char) {  
		$char = htmlspecialchars(trim(addslashes(stripslashes(strip_tags($char)))));  
		$char = str_replace(chr(160),'',$char);  
		return $this->escape($char);  
	} 
	
}
?>