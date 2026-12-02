<?php
	
	/**
	 * Index. This is the start for core implementation
	 *
	 * @author Pablo Albarran <palbarran@codeman.cl>
	 * @version 0.3.3
	 * 
	 */
	
	ini_set("display_errors", "Off");
	//not display errors for deprecated functions of your PHP version
	error_reporting(E_ALL ^ E_DEPRECATED);
	
	//core, do not change
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Exception.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Dispatcher.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Filter.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Response.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Forward.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Onion.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Validator.php";
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Mutator.php";

	//api, here you can include invocations that you want 
	include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/plugin/class_Log4p.php";
	
	session_start(); 		
	$PHP4E = new PHP4E();
	// here start dispatcher implementation
	$Dispatcher = new PHP4E_Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
?>