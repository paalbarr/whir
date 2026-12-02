<?php
include_once ("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Properties.php");

/**
 * Properties
 * 
 * Clase que permite obtener el valor de una propiedad almacenada en un archivo .properties
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>   
 * @version 0.1
 */
class Properties implements _Properties_{
	
	private $file;

	/**
	 * El contructor acepta como parametro opcional un valor correspondiente al path del archivo que contiene las propiedades a obtener. 
	 * Por defecto el archivo .properties se ubica en: ./web-inf/system.properties
	 */	
	function __construct($file="./web-inf/system.properties"){
		$this->file = file($file); 
		$_file = null;   
		foreach($this->file as $key => $value){
			$_value = explode("=", $value);
			$_file[trim($_value[0])] = $_value[1];
		}
		$this->file = $_file;
    	return TRUE;
	}

	function __destruct(){	
		return TRUE;	
	}
	
	/**
	 * Retorna el valor de una propiedad solicitada
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Properties = new Properties();
	 * echo $Properties->get("MY_NAME");
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */	
	public function get($value){
		return trim($this->file[$value]);
	}
}
?>