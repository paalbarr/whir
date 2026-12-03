<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the forward holder.
 *
 * @internal
 */
interface _Forward_{
	/**
	 * Sets the action to run after the current one.
	 *
	 * @param string $forward Action id.
	 *
	 * @return void
	 */
	public function set($forward);
	/**
	 * Clears the pending forward.
	 *
	 * @return void
	 */
	public function clean();
	/**
	 * Returns the pending forward.
	 *
	 * @return string Action id, or an empty string.
	 */
	public function get();	
}
?>
