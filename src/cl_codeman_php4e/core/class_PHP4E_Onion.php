<?php

include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_XmlToArray.php";

/**
 * PHP4E_Onion
 * 
 * Clase que controla la ejecución de actions dentro de la aplicación dado un rol determinado.
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.3
 * @package Core
 */

class PHP4E_Onion {
	
	private $onionRepository;

	/**
	 * El contructor acepta como parametro opcional el path de ubicación para
	 * el archivo de configuración onion_config
	 */
	function __construct($repository="./web-inf/action/onion_config.xml") {
		$this->onionRepository = $repository;
		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Verifica la posibilidad de ejecución de un action determinado dado el rol actualmente utilizado
	 * en sesión.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Onion = new PHP4E_Onion();
	 * echo $PHP4E_Onion->isNotExecute($action);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $path
	 * @return boolean	  
	 */
	public function isNotExecute($action){
		
		$XmlToArray = new XmlToArray();
		$_arr = (array)$XmlToArray->getArrayFromFile($this->onionRepository);
		
		$truth = TRUE;
		$key = array_search($action, explode(":", $_arr[$this->isUserInRole()]));
		if($key === FALSE){
			$truth = FALSE;
		}

		return $truth;
	}

    /**
     * Método que consulta el rol asociada a la session de usuario en curso, dicho rol corresponde al
     * conjunto de privilegios controlados por Onion. Una ejecución de actions sin filtrado de seguridad 
     * Onion siempre retornará el valor 'none'. 
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Onion = new $PHP4E_Onion();
	 * echo $PHP4E_Onion->isUserInRole();
	 * ?>
	 * </code> 
     * 
     * @access public
     * @return string
     */		
	public function isUserInRole(){
		if(isset($_SESSION["role"]) && ($_SESSION["role"] != "" || $_SESSION["role"] != null)){
			return $_SESSION["role"];	
		}else{
			return "none";
		}
	}

}
?>