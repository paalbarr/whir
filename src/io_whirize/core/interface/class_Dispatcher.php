<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the action dispatcher.
 *
 * @internal
 */
interface _Dispatcher_{
	/**
	 * Collects the request input into one array.
	 *
	 * @return array<string, mixed> Input of the request.
	 */
	public function buildForm();	
	/**
	 * Tells whether the action configuration file exists.
	 *
	 * @return bool True when the file exists.
	 */
	public function existActionSet();
	/**
	 * Runs the current action.
	 *
	 * @return void
	 */
	public function execute();
}
?>
