<?php

include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_XmlToArray.php";
include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_Annotations.php";

/**
 * PHP4E_Mutator
 * 
 * Clase que permite transformar los valores de un objeto a partir de sus anotaciones
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.1
 * @package Core
 */

class PHP4E_Mutator {
	
	private $Reflection;
	private $_form;
	private $message;

    /**
 	 * El contructor acepta como parametro obligatorios el objeto Reflection con las annotations de validación y un array de la estructura: array("nombre_atributo"=>"valor")
     */		
	function __construct($Reflection, $_form) {
		$this->Reflection = $Reflection;
		$this->_form = $_form;
		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

    /**
     * Método que permite transformar una serie de datos mediate el llamado de annotations. Retorna un objeto con los nuevos valores
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Dispatcher = new PHP4E_Dispatcher();
	 * $Reflection = new ReflectionAnnotatedClass('Client');//clase que contiene las annotations
	 * $Mutator = new PHP4E_Mutator($Reflection, $Dispatcher->buildForm());
	 * echo "<pre>";
	 * print_r($Mutator->doMutate());
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return string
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

			case "rut":
				$Rut = new RUT();
				return (string)strval($Rut->getRutCompleto($Rut->formatoUser($value), 2));
				break;
				
 			case "html":
				return (string)str_replace("\r\n",'', htmlentities($value, ENT_QUOTES, "UTF-8"));
				break;
				
			default:
				return $value;
				break;
			
		}
	}
	
	private function clean($char) {  
		$char = htmlspecialchars(trim(addslashes(stripslashes(strip_tags($char)))));  
		$char = str_replace(chr(160),'',$char);  
		return mysql_real_escape_string($char);  
	} 
	
}
?>