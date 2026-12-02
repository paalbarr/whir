<?php
include_once (WHIR."/src/io_whirize/core/interface/class_Request.php");

/**
 * Request
 *
 * Simple implementacion de Request basada en cURL
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>
 * @version 0.2
 */
class Request implements _Request_{

	private $address;
	private $userAgent = 'Mozilla/5.0 (compatible; PHP Request library)';
	private $connectTimeout = 10;
	private $timeout = 15;
	private $cookiesEnabled = FALSE;
	private $cookiePath;
	private $ssl = FALSE;
	private $requestType;
	private $postFields;
	private $userpwd;
	private $latency;
	private $responseBody;
	private $responseHeader;
	private $httpCode;
	private $error;
	private $headers;

	/**
	 * El contructor acepta como parametro del tipo URL que se asignará al atributo $address.
	 * Parametro de caracterer opcional.
	 */
	function __construct($address = "") {

		if (!isset($address)) {
			throw new Exception("Error: Address not provided.");
		}
		$this->address = $address;

		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Modifica el valor address dispuesto en el objeto Request
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("http://myurl.io");
	 * $Request->setAddress("http://myurl.io/new");
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $address
	 * @return void
	 */
	public function setAddress($address) {
		$this->address = $address;
	}

	/**
	 * Modifica las credenciales registradas para el objeto Request
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("http://myurl.io");
	 * $Request->setBasicAuthCredentials("myuser", "mypwd");
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $address $password
	 * @return void
	 */
	public function setBasicAuthCredentials($username, $password) {
		$this->userpwd = $username . ':' . $password;
	}

	/**
	 * Habilita el uso de cookies registrando el path de almacenamiento
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("http://myurl.io");
	 * $Request->enableCookies("/my/path");
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $cookie_path
	 * @return void
	 */
	public function enableCookies($cookie_path) {
		$this->cookiesEnabled = TRUE;
		$this->cookiePath = $cookie_path;
	}

	/**
	 * Deshabilita el uso de cookies, elimina el path de almacenamiento
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("http://myurl.io");
	 * $Request->disableCookies();
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return void
	 */
	public function disableCookies() {
		$this->cookiesEnabled = FALSE;
		$this->cookiePath = '';
	}

	/**
	 * Habilita el uso de ssl para invocaciones HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->enableSSL();
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return void
	 */
	public function enableSSL() {
		$this->ssl = TRUE;
	}

	/**
	 * Deshabilita el uso de ssl para invocaciones HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->disableSSL();
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return void
	 */
	public function disableSSL() {
		$this->ssl = FALSE;
	}

	/**
	 * Modifica el tiempo de espera para peticiones HTTP, parametro opcional, por defecto
	 * en 15 milisegundos
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->setTimeout(10);
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $timeout
	 * @return void
	 */
	public function setTimeout($timeout = 15) {
		$this->timeout = $timeout;
	}

	/**
	 * Proporciona el valor actual registrado para tiempo de espera en peticiones HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $timeout = $Request->getTimeout();
	 * print_r($timeout);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return integer
	 */
	public function getTimeout() {
		return $this->timeout;
	}

	/**
	 * Modifica el tiempo de conexion para peticiones HTTP, parametro opcional, por defecto
	 * en 10 milisegundos
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->setConnectTimeout(20);
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $connectTimeout
	 * @return void
	 */
	public function setConnectTimeout($connectTimeout = 10) {
		$this->connectTimeout = $connectTimeout;
	}

	/**
	 * Proporciona el valor actual registrado para tiempo de conexion en peticiones HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $connectTimeout = $Request->getConnectTimeout();
	 * print_r($connectTimeout);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return integer
	 */
	public function getConnectTimeout() {
		return $this->connectTimeout;
	}

	/**
	 * Modifica el tipo de petición HTTP (POST, GET, PUT, etc)
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->setRequestType("POST");
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $type
	 * @return void
	 */
	public function setRequestType($type) {
		$this->requestType = $type;
	}

	/**
	 * Registra los valores que serán enviados en petición HTTP mediante Query-String
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $_data = array("myvalue1"=>"1", "myvalue2"=>"2");
	 * $Request->setPostFields($_data);
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $fields
	 * @return void
	 */
	public function setPostFields($fields = array()) {
		$this->postFields = $fields;
	}

	/**
	 * Registra los valores de cabecera en petición HTTP mediante un arreglo simple
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $_headers = array("Authorization: FFG12RGG432FKMM4422LL9");
	 * $Request->setHeaders($_data);
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $fields
	 * @return void
	 */
	public function setHeaders($fields = array()) {
		$this->headers = $fields;
	}

	/**
	 * Devuelve el body capturado como retorno a la petición HTTP ejecutada
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * $response = $Request->getResponse();
	 * print_r($response);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return string
	 */
	public function getResponse() {
		return $this->responseBody;
	}

	/**
	 * Devuelve la cabecera capturada como retorno a la petición HTTP ejecutada
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $header = $Request->getHeader();
	 * print_r($header);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return string
	 */
	public function getHeader() {
		return $this->responseHeader;
	}

	/**
	 * Proporciona el HTTP status enviado dentro del response recepcionado basado en codigos w3c
	 * http://www.w3.org/Protocols/rfc2616/rfc2616-sec10.html
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * $httpCode = $Request->getHttpCode();
	 * print_r($httpCode);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return integer
	 */
	public function getHttpCode() {
		return $this->httpCode;
	}

	/**
	 * Devuelve el valor en milisegundos del tiempo que demora en ejecutar una petición HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * $latency = $Request->getLatency();
	 * print_r($latency);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return integer
	 */
	public function getLatency() {
		return $this->latency;
	}

	/**
	 * Devuelve cualquier error sucedido durante la ejecución cURL de la petición HTTP
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * $latency = $Request->getError();
	 * print_r($latency);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return integer
	 */
	public function getError() {
		return $this->error;
	}

	/**
	 * Verifica si la respuesta HTTP resultante de la petición corresponde a un valor 200 OK
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * $value = $Request->checkResponseForContent($Request->getResponse());
	 * print_r($value);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $content
	 * @return boolean
	 */
	public function checkResponseForContent($content = '') {
		if ($this->httpCode == 200 && !empty($this->responseBody)) {
			if (strpos($this->responseBody, $content) !== FALSE) {
				return TRUE;
			}
		}
		return FALSE;
	}

	/**
	 * Ejecuta una petición HTTP mediante una invocación cURL
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request("https://myurl.io");
	 * $Request->execute();
	 * print_r($Request);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return void
	 */
	public function execute() {
		// Set a default latency value.
		$latency = 0;

		// Set up cURL options.
		$ch = curl_init();
		// If there are basic authentication credentials, use them.
		if (isset($this->userpwd)) {
			curl_setopt($ch, CURLOPT_USERPWD, $this->userpwd);
		}
		// If cookies are enabled, use them.
		if ($this->cookiesEnabled) {
			curl_setopt($ch, CURLOPT_COOKIEJAR, $this->cookiePath);
			curl_setopt($ch, CURLOPT_COOKIEFILE, $this->cookiePath);
		}
		// Send a custom request if set (instead of standard GET).
		if (isset($this->requestType)) {
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $this->requestType);
			// If POST fields are given, and this is a POST request, add fields.
			if ($this->requestType == 'POST' && isset($this->postFields)) {
				curl_setopt($ch, CURLOPT_POSTFIELDS, $this->postFields);
			}
		}
		// Don't print the response; return it from curl_exec().
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_URL, $this->address);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $this->connectTimeout);
		curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
		// Follow redirects (maximum of 5).
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
		// SSL support.
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->ssl);
		// Set a custom UA string so people can identify our requests.
		curl_setopt($ch, CURLOPT_USERAGENT, $this->userAgent);
		// Output the header in the response.
		curl_setopt($ch, CURLOPT_HEADER, TRUE);
		curl_setopt ($ch, CURLOPT_HTTPHEADER, $this->headers);
		$response = curl_exec($ch);
		$error = curl_error($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
		$time = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
		curl_close($ch);

		// Set the header, response, error and http code.
		$this->responseHeader = substr($response, 0, $header_size);
		$this->responseBody = substr($response, $header_size);
		$this->error = $error;
		$this->httpCode = $http_code;

		// Convert the latency to ms.
		$this->latency = round($time * 1000);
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

	/**
	 * Devuelve IP asociada a petición REQUEST invocada por cliente
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Request = new Request();
	 * $ip = $Request->getIp();
	 * print_r($method);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return string
	 */
	public function getIp(){
		if ( isset ( $_SERVER ['HTTP_X_FORWARDED_FOR'] ) ) {
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}elseif ( isset ( $_SERVER['HTTP_VIA'] ) ) {
			$ip = $_SERVER['HTTP_VIA'];
		}elseif ( isset ( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = $_SERVER['REMOTE_ADDR'];
		}else{
			$ip = "UNKNOWN";
		}
		return $ip;
	}
}
?>