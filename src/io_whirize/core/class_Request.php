<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Request.php");

/**
 * Sends HTTP requests with cURL and inspects the incoming request.
 *
 * Certificate verification is off by default; call `enableSSL()` before
 * `execute()` to verify the server certificate.
 *
 * @api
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
	 * Creates a client for an address.
	 *
	 * @param string $address URL to request.
	 *
	 * @throws Exception When no address is given.
	 */
	function __construct($address = "") {

		if (!isset($address)) {
			throw new Exception("Error: Address not provided.");
		}
		$this->address = $address;

		return TRUE;
	}

	/**
	 * Releases the client.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Sets the URL to request.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setAddress("https://api.example.com/v2/status");
	 * ```
	 *
	 * @param string $address URL.
	 *
	 * @return void
	 */
	public function setAddress($address) {
		$this->address = $address;
	}

	/**
	 * Sets HTTP basic authentication credentials.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setBasicAuthCredentials(getenv("API_USER"), getenv("API_PASSWORD"));
	 * ```
	 *
	 * @param string $username User name.
	 * @param string $password Password.
	 *
	 * @return void
	 */
	public function setBasicAuthCredentials($username, $password) {
		$this->userpwd = $username . ':' . $password;
	}

	/**
	 * Keeps cookies between requests in a file.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->enableCookies("/tmp/cookies.txt");
	 * ```
	 *
	 * @param string $cookie_path Path of the cookie file.
	 *
	 * @return void
	 */
	public function enableCookies($cookie_path) {
		$this->cookiesEnabled = TRUE;
		$this->cookiePath = $cookie_path;
	}

	/**
	 * Stops keeping cookies.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->disableCookies();
	 * ```
	 *
	 * @return void
	 */
	public function disableCookies() {
		$this->cookiesEnabled = FALSE;
		$this->cookiePath = '';
	}

	/**
	 * Turns on verification of the server certificate.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->enableSSL();
	 * $Request->execute();
	 * ```
	 *
	 * @return void
	 */
	public function enableSSL() {
		$this->ssl = TRUE;
	}

	/**
	 * Turns off verification of the server certificate.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->disableSSL();
	 * ```
	 *
	 * @return void
	 */
	public function disableSSL() {
		$this->ssl = FALSE;
	}

	/**
	 * Sets the maximum duration of the request.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setTimeout(30);
	 * ```
	 *
	 * @param int $timeout Seconds.
	 *
	 * @return void
	 */
	public function setTimeout($timeout = 15) {
		$this->timeout = $timeout;
	}

	/**
	 * Returns the maximum duration of the request.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * echo $Request->getTimeout(); // 15
	 * ```
	 *
	 * @return int Seconds.
	 */
	public function getTimeout() {
		return $this->timeout;
	}

	/**
	 * Sets the maximum time to connect.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setConnectTimeout(5);
	 * ```
	 *
	 * @param int $connectTimeout Seconds.
	 *
	 * @return void
	 */
	public function setConnectTimeout($connectTimeout = 10) {
		$this->connectTimeout = $connectTimeout;
	}

	/**
	 * Returns the maximum time to connect.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * echo $Request->getConnectTimeout(); // 10
	 * ```
	 *
	 * @return int Seconds.
	 */
	public function getConnectTimeout() {
		return $this->connectTimeout;
	}

	/**
	 * Sets the HTTP method.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setRequestType("POST");
	 * ```
	 *
	 * @param string $type Method in uppercase, for example `GET` or `POST`.
	 *
	 * @return void
	 */
	public function setRequestType($type) {
		$this->requestType = $type;
	}

	/**
	 * Sets the body sent with `POST`.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setRequestType("POST");
	 * $Request->setPostFields(["name" => "Juan"]);
	 * ```
	 *
	 * @param array<string, mixed>|string $fields Fields or encoded body.
	 *
	 * @return void
	 */
	public function setPostFields($fields = array()) {
		$this->postFields = $fields;
	}

	/**
	 * Sets the request headers.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->setHeaders(["Accept: application/json"]);
	 * ```
	 *
	 * @param list<string> $fields Headers as `Name: value`.
	 *
	 * @return void
	 */
	public function setHeaders($fields = array()) {
		$this->headers = $fields;
	}

	/**
	 * Returns the body of the response.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * $body = $Request->getResponse();
	 * ```
	 *
	 * @return string|null Body, or null before `execute()`.
	 */
	public function getResponse() {
		return $this->responseBody;
	}

	/**
	 * Returns the headers of the response.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * $headers = $Request->getHeader();
	 * ```
	 *
	 * @return string|null Raw headers, or null before `execute()`.
	 */
	public function getHeader() {
		return $this->responseHeader;
	}

	/**
	 * Returns the HTTP status of the response.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * if ($Request->getHttpCode() === 200) {
	 *     // ok
	 * }
	 * ```
	 *
	 * @return int|null Status code, or null before `execute()`.
	 */
	public function getHttpCode() {
		return $this->httpCode;
	}

	/**
	 * Returns how long the request took.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * echo $Request->getLatency(); // 120
	 * ```
	 *
	 * @return float|null Milliseconds, or null before `execute()`.
	 */
	public function getLatency() {
		return $this->latency;
	}

	/**
	 * Returns the cURL error of the request.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * $error = $Request->getError();
	 * ```
	 *
	 * @return string|null Error message, an empty string when there was none, or null before `execute()`.
	 */
	public function getError() {
		return $this->error;
	}

	/**
	 * Tells whether a successful response contains a text.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * $ok = $Request->checkResponseForContent("\"status\":\"up\"");
	 * ```
	 *
	 * @wraps strpos()
	 *
	 * @param string $content Text to search for.
	 *
	 * @return bool True when the status is 200 and the body contains the text.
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
	 * Sends the request and stores the response.
	 *
	 * Redirects are followed, up to five.
	 *
	 * ```php
	 * $Request = new Request("https://api.example.com/status");
	 * $Request->execute();
	 * echo $Request->getHttpCode();
	 * ```
	 *
	 * @wraps curl_exec()
	 *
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
		curl_setopt ($ch, CURLOPT_HTTPHEADER, (array)$this->headers);
		$response = curl_exec($ch);
		$error = curl_error($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
		$time = curl_getinfo($ch, CURLINFO_TOTAL_TIME);

		// Set the header, response, error and http code.
		$this->responseHeader = substr($response, 0, $header_size);
		$this->responseBody = substr($response, $header_size);
		$this->error = $error;
		$this->httpCode = $http_code;

		// Convert the latency to ms.
		$this->latency = round($time * 1000);
	}

	/**
	 * Returns the operation that the method of the incoming request represents.
	 *
	 * ```php
	 * $Request = new Request();
	 * switch ($Request->getRestfulMethod()) {
	 *     case "get":
	 *         // read
	 *         break;
	 *     case "set":
	 *         // create
	 *         break;
	 * }
	 * ```
	 *
	 * @return string `get` (GET), `set` (POST), `update` (PUT), `delete` (DELETE), or `error`.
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
	 * Returns the address of the client of the incoming request.
	 *
	 * `X-Forwarded-For` and `Via` are used first when present. Both headers are set
	 * by the client or a proxy and can be forged.
	 *
	 * ```php
	 * $Request = new Request();
	 * $ip = $Request->getIp();
	 * ```
	 *
	 * @return string Address, or `UNKNOWN`.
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