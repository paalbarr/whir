<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the response holder.
 *
 * @internal
 */
interface _Response_{
	/**
	 * Returns the body.
	 *
	 * @return mixed Body.
	 */
	public function get();
	/**
	 * Sets the body.
	 *
	 * @param mixed $response Body.
	 *
	 * @return void
	 */
	public function set($response);
	/**
	 * Writes the body to the output.
	 *
	 * @return void
	 */
	public function pull();	
}
?>