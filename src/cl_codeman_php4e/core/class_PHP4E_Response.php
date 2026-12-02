<?php

include_once ("./interface/class_Response.php");

/**
 * PHP4E_Response
 * 
 * Simple implementación de Response mediante texto, enmascara la ejecución <echo> del contenido almacenado 
 * en atributo $response.
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>  
 * @version 0.2
 * @package Core
 */

class PHP4E_Response implements Response {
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
	 * Retorna el valor dispuesto en el objeto PHP4E_Response
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Response = new PHP4E_Response("Hello World!");
	 * $response = $PHP4E_Response->getResponse();
	 * print_r($response);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function getResponse() {
		return $this->response;
	}

	/**
	 * Modificar valor almacenado en objeto PHP4E_Response.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Response = new PHP4E_Response("Hello World!");
	 * $PHP4E_Response->setResponse($PHP4E_Response->getResponse()." and Girls!");
	 * $response = $PHP4E_Response->getResponse();
	 * print_r($response);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $response
	 * @return void	  
	 */
	public function setResponse($response) {
		$this->response = $response;
	}

	/**
	 * Ejecuta response hacia browser.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Response = new PHP4E_Response("Hello World!");
	 * $PHP4E_Response->setResponse($PHP4E_Response->getResponse()." and Girls!");
	 * $PHP4E_Response->doResponse();
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return void	  
	 */
	public function doResponse() {
		echo $this->response;
	}
}
?>