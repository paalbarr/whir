<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Front controller: loads the framework, builds the input, and runs the requested action.
 *
 * The action id is read from the `action` parameter of the request, or from
 * `defaultAction` in `web-inf/action/dispatch_config.xml` when the request has no input.
 */

	ini_set("display_errors", "On");
	// Deprecation notices are not displayed.
	error_reporting(E_ALL ^ E_DEPRECATED);
	
	// Location of the Whir sources.
	define ("WHIR", ".");
	// Framework classes; do not change.
	include_once (WHIR."/src/io_whirize/core/class_Dispatcher.php");
	include_once (WHIR."/src/io_whirize/core/class_Response.php");
	include_once (WHIR."/src/io_whirize/core/class_Request.php");
	include_once (WHIR."/src/io_whirize/core/class_Forward.php");
	include_once (WHIR."/src/io_whirize/core/class_Onion.php");
	include_once (WHIR."/src/io_whirize/core/class_Validator.php");
	include_once (WHIR."/src/io_whirize/core/class_Mutator.php");
	include_once (WHIR."/src/io_whirize/core/class_Properties.php");
	include_once (WHIR."/src/io_whirize/core/class_Logger.php");
	// Composer dependencies.
	include_once ("./vendor/autoload.php");

	session_start();
	// Run the requested action.
	$Dispatcher = new Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
?>
