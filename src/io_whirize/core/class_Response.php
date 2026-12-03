<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Response.php");

/**
 * Holds the content an action sends to the client.
 *
 * @api
 */
class Response implements _Response_ {
	private $response;

	/**
	 * Creates the response with an optional body.
	 *
	 * @param mixed $response Initial body.
	 */
	function __construct($response = "") {

		$this->response = $response;

		return TRUE;
	}

	/**
	 * Releases the response.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Returns the body.
	 *
	 * ```php
	 * $Response = new Response("Hello");
	 * echo $Response->get(); // Hello
	 * ```
	 *
	 * @return mixed Body.
	 */
	public function get() {
		return $this->response;
	}

	/**
	 * Sets the body.
	 *
	 * ```php
	 * $Response = new Response();
	 * $Response->set(json_encode(["ok" => true]));
	 * ```
	 *
	 * @param mixed $response Body.
	 *
	 * @return void
	 */
	public function set($response) {
		$this->response = $response;
	}

	/**
	 * Writes the body to the output.
	 *
	 * ```php
	 * $Response = new Response("Hello");
	 * $Response->pull();
	 * ```
	 *
	 * @wraps echo
	 *
	 * @return void
	 */
	public function pull() {
		echo $this->response;
	}
}
?>