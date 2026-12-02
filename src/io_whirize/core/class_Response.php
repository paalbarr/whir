<?php
include_once ("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Response.php");

/**
 * Response
 * 
 * Simple implementación de Response mediante texto, enmascara la ejecución <echo> del contenido almacenado 
 * en atributo $response.
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>  
 * @version 0.2
 */
class Response implements _Response_ {
	private $response;

	/**
	 * El contructor acepta como parametro un valor cualquiera, tratado como texto, que se asignará al atributo $response. 
	 * Parametro de caracterer opcional.
	 */
	function __construct($response = "") {

		$this->response = $response;

		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Retorna el valor dispuesto en el objeto Response
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Response = new Response("Hello World!");
	 * $response = $Response->getResponse();
	 * print_r($response);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function get() {
		return $this->response;
	}

	/**
	 * Modificar valor almacenado en objeto Response.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Response = new Response("Hello World!");
	 * $Response->set($Response->get()." and Girls!");
	 * $response = $Response->get();
	 * print_r($response);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $response
	 * @return void	  
	 */
	public function set($response) {
		$this->response = $response;
	}

	/**
	 * Ejecuta response hacia browser.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Response = new Response("Hello World!");
	 * $Response->set($Response->get()." and Girls!");
	 * $Response->pull();
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return void	  
	 */
	public function pull() {
		echo $this->response;
	}
}
?>