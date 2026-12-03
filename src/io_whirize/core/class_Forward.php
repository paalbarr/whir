<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Forward.php");

/**
 * Holds the action to run after the current one.
 *
 * The action id is kept in `$_SESSION["forward"]`. When the current action ends,
 * the Dispatcher runs the forwarded action in the same request.
 *
 * Creating a Forward resets the pending forward, so create it after any other
 * framework object that creates one internally, such as `Dispatcher`.
 *
 * @api
 */
class Forward implements _Forward_{
	private $forward;

	/**
	 * Creates the holder and sets the pending forward.
	 *
	 * @param string $forward Action id to forward to; an empty string clears it.
	 */
	function __construct($forward = "") {

		$this->forward = $forward;
		$_SESSION["forward"] = $forward;

		return TRUE;

	}

	/**
	 * Releases the holder.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Returns the pending forward.
	 *
	 * ```php
	 * $Forward = new Forward();
	 * $Forward->set("home");
	 * echo $Forward->get(); // home
	 * ```
	 *
	 * @return string Action id, or an empty string when there is none.
	 */
	public function get() {
		if(isset($_SESSION["forward"])){
			return $_SESSION["forward"];
		}else{
			return "";
		}
	}

	/**
	 * Sets the action to run after the current one.
	 *
	 * ```php
	 * $Forward = new Forward();
	 * $Forward->set("home");
	 * ```
	 *
	 * @param string $forward Action id declared in `dispatch_config.xml`.
	 *
	 * @return void
	 */
	public function set($forward) {
		$this->forward = $forward;
		$_SESSION["forward"] = $this->forward;
	}

	/**
	 * Clears the pending forward.
	 *
	 * ```php
	 * $Forward = new Forward();
	 * $Forward->clean();
	 * ```
	 *
	 * @return void
	 */
	public function clean() {
		$_SESSION["forward"] = null;
	}
}
?>
