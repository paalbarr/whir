<?php

	/**
	 * Index. This is the start for core implementation
	 *
	 * @author Pablo Albarran <palbarran@codeman.cl>
	 * @version 0.4.1
	 * 
	 */
	
	ini_set("display_errors", "Off");
	//not display errors for deprecated functions of your PHP version
	error_reporting(E_ALL ^ E_DEPRECATED);
	
	//core, please do not change
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Dispatcher.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Response.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Request.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Forward.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Onion.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Validator.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Mutator.php";
	include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Properties.php";

	//plugin, here you can include invocations that you want 
	include_once "phar://./lib/whir.phar/src/io_whirize/plugin/class_Log4p.php";
	
	session_start(); 		
	// here start dispatcher implementation
	$Dispatcher = new Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
?>