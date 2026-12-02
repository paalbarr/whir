<?php

include_once ("./interface/class_Request.php");

/**
 * PHP4E_Request
 * 
 * Simple implementación de Request mediante texto, permite sobreescribir los valores recepcionados desde el cliente 
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>  
 * @version 0.1
 */
class PHP4E_Request implements Request {
	private $request;

	/**
	 * El contructor acepta como parametro un valor cualquiera, que se asignará al atributo $request. 
	 * Parametro de caracterer opcional.
	 */
	function __construct($request = "") {

		$this->request = $request;

		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Retorna el valor dispuesto en el objeto PHP4E_Request
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Request = new PHP4E_Request("Hello World!");
	 * $request = $PHP4E_Request->getRequest();
	 * print_r($request);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function getRequest() {
		return $this->request;
	}

	/**
	 * Modificar valor almacenado en objeto PHP4E_Request.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Request = new PHP4E_Request("Hello World!");
	 * $PHP4E_Request->setRequest($PHP4E_Request->getRequest()." and Girls!");
	 * $request = $PHP4E_Request->getRequest();
	 * print_r($request);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $response
	 * @return void	  
	 */
	public function setRequest($request) {
		$this->request = $request;
	}

	/**
	 * Devuelve método CRUD asociado a metodo de invocacion HTTP de REST.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Request = new PHP4E_Request();
	 * $method = $PHP4E_Request->getRestfulMethod();
	 * print_r($method);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function getRestfulMethod() {
		$method = null;
		switch ($_SERVER['REQUEST_METHOD']){
			case 'GET':
				$method = 'get';
				break;
				
			case 'POST':
				$method = 'set';
				break;
				
			case 'PUT':
				$method = 'update';
				break;
				
			case 'DELETE':
				$method = 'delete';
				break;
				
			default:
				$method = 'error';
				break;					
			
		}
		
		return $method;
		
	}
}
?>