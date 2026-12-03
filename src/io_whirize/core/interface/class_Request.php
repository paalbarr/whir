<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the HTTP client and request inspector.
 *
 * @internal
 */
interface _Request_{
	/**
	 * Sends the configured HTTP request.
	 *
	 * @return void
	 */
	public function execute();
	/**
	 * Returns the HTTP method of the incoming request.
	 *
	 * @return string Method in lowercase.
	 */
	public function getRestfulMethod();
	/**
	 * Returns the IP address of the client.
	 *
	 * @return string IP address.
	 */
	public function getIp();
}
?>