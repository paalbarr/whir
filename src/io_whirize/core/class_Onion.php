<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Onion.php");
include_once (WHIR."/src/io_whirize/helper/class_XmlToArray.php");

/**
 * Decides which actions a role may not run.
 *
 * `onion_config.xml` holds one element per role. Its content lists, separated by
 * `:`, the actions that role must not run; `*` denies every action. The role of
 * the current user is read from `$_SESSION["role"]`, and is `none` when absent.
 *
 * @api
 */
class Onion implements _Onion_{
	
	private $onionRepository;

	/**
	 * Creates the authorization layer.
	 *
	 * @param string $repository Path of `onion_config.xml`.
	 */
	function __construct($repository="./web-inf/action/onion_config.xml") {
		$this->onionRepository = $repository;
		return TRUE;
	}

	/**
	 * Releases the authorization layer.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Tells whether the current role must not run an action.
	 *
	 * ```php
	 * $Onion = new Onion();
	 * if ($Onion->isNotExecute("report")) {
	 *     // the current role cannot run "report"
	 * }
	 * ```
	 *
	 * @param string $action Action id.
	 *
	 * @return bool True when the action is listed for the role, or the role lists `*`.
	 */
	public function isNotExecute($action){
		
		$XmlToArray = new XmlToArray();
		$_arr = (array)$XmlToArray->getArrayFromFile($this->onionRepository);
		$__arr = explode(":", isset($_arr[$this->isUserInRole()]) ? $_arr[$this->isUserInRole()] : "");
		
		$truth = TRUE;
		if(count($__arr)==1 && $__arr[0] == "*"){
			$truth = TRUE;
		}else{
			$key = array_search($action, $__arr);
			if($key === FALSE){
				$truth = FALSE;
			}
		}		

		return $truth;
	}

    /**
	 * Returns the role of the current user.
	 *
	 * ```php
	 * $_SESSION["role"] = "admin";
	 * $Onion = new Onion();
	 * echo $Onion->isUserInRole(); // admin
	 * ```
	 *
	 * @return string Value of `$_SESSION["role"]`, or `none`.
	 */
	public function isUserInRole(){
		if(isset($_SESSION["role"]) && ($_SESSION["role"] != "" || $_SESSION["role"] != null)){
			return $_SESSION["role"];	
		}else{
			return "none";
		}
	}
	
	/**
	 * Returns the roles declared in `onion_config.xml`.
	 *
	 * ```php
	 * $Onion = new Onion();
	 * $roles = $Onion->getRoles(); // ["none", "admin"]
	 * ```
	 *
	 * @return list<string> Role names.
	 */
	public function getRoles(){
		$XmlToArray = new XmlToArray();
		$_arr = (array)$XmlToArray->getArrayFromFile($this->onionRepository);
		
		return array_keys($_arr);	
	}

}
?>