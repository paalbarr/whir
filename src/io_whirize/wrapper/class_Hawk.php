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
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

use Shawm11\Hawk\Client\Client as HawkClient;
use Shawm11\Hawk\Client\ClientException as HawkClientException;

/**
 * Builds Hawk authorization headers for outgoing requests.
 *
 * Uses the `shawm11/hawk-auth` package.
 *
 * @api
 */
class Hawk{

	private $credentials;

	/**
	 * Creates the header builder with Hawk credentials.
	 *
	 * Read the credentials from the environment, never from a versioned file.
	 *
	 * @param string $credentials JSON with `id`, `key`, and `algorithm`.
	 */
	function __construct($credentials){
		
		$this->credentials = array ('credentials' => (array)json_decode($credentials));

		return TRUE;

	}

	/**
	 * Releases the header builder.
	 */
	function __destruct(){
		return TRUE;
	}
	
	/**
	 * Builds the `Authorization` header of a `GET` request.
	 *
	 * On a Hawk error, the message is written to the output and nothing is returned.
	 *
	 * ```php
	 * $Hawk = new Hawk(json_encode([
	 *     "id" => getenv("HAWK_ID"),
	 *     "key" => getenv("HAWK_KEY"),
	 *     "algorithm" => "sha256",
	 * ]));
	 * $Request = new Request("https://api.example.com/items");
	 * $Request->setHeaders($Hawk->getAuth("https://api.example.com/items"));
	 * $Request->execute();
	 * ```
	 *
	 * @wraps Shawm11\Hawk\Client\Client::header()
	 *
	 * @param string $uri URL of the request.
	 *
	 * @return list<string>|null Header as `Authorization: Hawk …`, or null on error.
	 */
	public function getAuth($uri){
		$Client = new HawkClient;
		$_result = null;
		
		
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