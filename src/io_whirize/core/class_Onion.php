<?php
include_once ("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Onion.php");
include_once ("phar://./lib/whir.phar/src/io_whirize/helper/class_XmlToArray.php");

/**
 * Onion
 * 
 * Clase que controla la ejecución de actions dentro de la aplicación dado un rol determinado.
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.3
 */
class Onion implements _Onion_{
	
	private $onionRepository;

	/**
	 * El contructor acepta como parametro opcional el path de ubicación para
	 * el archivo de configuración onion_config.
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
	 * $Onion = new Onion();
	 * echo $Onion->isNotExecute($action);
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
		$__arr = explode(":", $_arr[$this->isUserInRole()]);
		
		$truth = TRUE;
		if(count($__arr)==1 && $__arr[0] == "*"){
			$truth = TRUE;
		}else{
			$key = array_search($action, $__arr);
			if($key === FALSE){
				$truth = FALSE;
			}
		}		

		return $truth;
	}

    /**
     * Método que consulta el rol asociada a la session de usuario en curso, dicho rol corresponde al
     * conjunto de privilegios controlados por Onion. Una ejecución de action sin filtrado de seguridad 
     * Onion siempre retornará el valor 'none'. 
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Onion = new $Onion();
	 * echo $Onion->isUserInRole();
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
	
	/**
	 * Método que retorna los roles descritos en el archivo de configuración Onion.
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Onion = new $Onion();
	 * print_r ($Onion->getRoles());
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return array
	 */	
	public function getRoles(){
		$XmlToArray = new XmlToArray();
		$_arr = (array)$XmlToArray->getArrayFromFile($this->onionRepository);
		
		return explode(":", $_arr);	
	}

}
?>