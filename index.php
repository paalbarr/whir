<?php
	
	/**
	 * Index. This is the start for core implementation
	 *
	 * @author Pablo Albarran <palbarran@codeman.cl>
	 * @version 0.3
	 * 
	 */
	
	//core
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Exception.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Dispatcher.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Filter.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Response.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Forward.php";
	include "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Onion.php";
	
	session_start(); 		
	
	$PHP4E = new PHP4E();

	// here start dispatcher implementation
	$Dispatcher = new PHP4E_Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
	
?>