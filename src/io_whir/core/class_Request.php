<?php
include_once ("./interface/class_Request.php");

/**
 * Request
 * 
 * Simple implementacion de Request basada texto, permitiendo sobreescribir los valores 
 * recepcionados desde el cliente frente a una invocación HTTP
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>  
 * @version 0.2
 */
class Request implements _Request_ {
	private $request;
	private $rawRequest;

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
	 * Retorna el valor raw dispuesto en el objeto Request
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("Hello World!");
	 * rawRequest = $Request->getRaw();
	 * print_r(rawRequest);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string	  
	 */
	public function getRaw() {
		return $this->rawRequest;
	}

	/**
	 * Modificar valor raw almacenado en objeto Request.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("Hello World!");
	 * $Request->setRaw($Request->getRaw()." and Girls!");
	 * $rawRequest = $Request->getRaw();
	 * print_r($rawRequest);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $response
	 * @return void	  
	 */
	public function setRaw($rawRequest) {
		$this->rawRequest = $rawRequest;
	}

	/**
	 * Devuelve método CRUD asociado a metodo de invocacion HTTP de REST dada una peticion en curso.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request();
	 * $method = $Request->getRestfulMethod();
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