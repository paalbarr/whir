<?php
include_once ("./interface/class_Forward.php");

/**
 * PHP4E_Forward
 * 
 * Clase que permite sobre escribir el forward configurado en archivo dispatch_config para un action determinado.
 * El forward debe corresponder a un action existente dentro de dispatch_config.
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>   
 * @version 0.2
 * @package Core
 */
 
class PHP4E_Forward implements Forward {
	private $forward;

	/**
	 * El contructor acepta como parametro un valor correspondiente al nombre de un action. 
	 * Parametro de caracter opcional.
	 */
	function __construct($forward = "") {

		$this->forward = $forward;
		$_SESSION["forward"] = $forward;

		return TRUE;

	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Retorna el action dispuesto como forward
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Forward = new PHP4E_Forward("login");
	 * $forward = $PHP4E_Forward->get();
	 * print_r($forward);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function get() {
		if(isset($_SESSION["forward"])){
			return $_SESSION["forward"];
		}else{
			return "";
		}
	}

	/**
	 * Modifica el action dispuesto como forward
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Forward = new PHP4E_Forward();
	 * $PHP4E_Forward->set("login");
	 * print_r($PHP4E_Forward->get());
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $forward
	 * @return void	  
	 */
	public function set($forward) {
		$this->forward = $forward;
		$_SESSION["forward"] = $this->forward;
	}

	/**
	 * Limpia el forward almacenado apuntando su contenido a null
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Forward = new PHP4E_Forward();
	 * $PHP4E_Forward->set("login");
	 * print_r($PHP4E_Forward->get());
	 * $PHP4E_Forward->clean();
	 * print_r($PHP4E_Forward->get());
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return void	  
	 */
	public function clean() {
		$_SESSION["forward"] = null;
	}
}
?>
