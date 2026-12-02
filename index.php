<?php
	
	/**
	 * Index. This is the start for core implementation
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */
	session_start(); 	
	ini_set("display_errors", "On");	
	include_once("./src/cl_codeman_php4e/core/class_PHP4E.php");
	$PHP4E = new PHP4E();
	
	// here import the PHP Application Resource <PAR> 
	$PHP4E->import_package("lib.util_par"); 
	$PHP4E->import_package("lib.json_par");
	$PHP4E->import_package("lib.schema_par");
	$PHP4E->import_package("lib.debug_par");
	$PHP4E->import_package("lib.html4_par");	
	$PHP4E->import_package("lib.fastTemplate_par");
	$PHP4E->import_package("lib.file_par");
	$PHP4E->import_package("lib.log4p_par");
	
	// here you can import libs manually
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Exception");
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Dispatcher");
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Filter");
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Response");
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Forward");
	
	// here start dispatcher implementation
	$Dispatcher = new PHP4E_Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
	
?>