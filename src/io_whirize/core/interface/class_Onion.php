<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the authorization layer.
 *
 * @internal
 */
interface _Onion_{
	/**
	 * Tells whether the current role must not run an action.
	 *
	 * @param string $action Action id.
	 *
	 * @return bool True when the action is denied.
	 */
	public function isNotExecute($action);
	/**
	 * Returns the role of the current user.
	 *
	 * @return string Role name.
	 */
	public function isUserInRole();
	/**
	 * Returns the roles declared in the configuration.
	 *
	 * @return list<string> Role names.
	 */
	public function getRoles();	
}
?>
