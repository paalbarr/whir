<?php

use Shawm11\Hawk\Client\Client as HawkClient;
use Shawm11\Hawk\Client\ClientException as HawkClientException;

/**
 * Hawk.
 *
 * Clase que encapsula implementación hawk-auth
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>
 * @version 0.1
 * @link https://github.com/shawm11/hawk-auth-php
 */
 
class Hawk{

	private $credentials;

	/**
	 * Constructor recibe como parametro las credenciales como un arreglo JSON clave valor
	 */
	function __construct($credentials){
		
		$this->credentials = array ('credentials' => (array)json_decode($credentials));

		return TRUE;

	}

	function __destruct(){
		return TRUE;
	}
	
	/**
	 * Obtiene una clave de autorización hawk
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $credentials = '{"id":"myid","key":"mykey","algorithm":"sha256"}';
	 * $uri = "http://myuri.io/api/myfunction";
	 * $Hawk = new Hawk($credentials);
	 * $_headers = $Hawk->getAuth($uri);
	 * print_r($_headers);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $uri
	 * @return array
	 */	
	public function getAuth($uri){
		$Client = new HawkClient;
		$_result = null;
		
		echo "<pre>";
		print_r($this->credentials);
		
		try {
			$_result = $Client->header($uri, 'GET', $this->credentials);
		} catch (HawkClientException $e) {
			echo 'ERROR: ' . $e->getMessage();
			return;
		}
		
		$_headers = array ('Authorization: '.$_result['header']);
		return $_headers;
	}
	
}

?>