<?php
	
	/**
	 * Index. This is the start for core implementation
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */
	session_start(); 	
	ini_set("display_errors", "Off");	
	include_once("./src/core/lib/class_PHP4E.php");
	$PHP4E = new PHP4E();
	
	// here import the PHP Application Resource <PAR> 
	$PHP4E->import_package("lib.util_par"); 
	$PHP4E->import_package("lib.json_par");
	$PHP4E->import_package("lib.schema_par");
	$PHP4E->import_package("lib.debug_par");
	$PHP4E->import_package("lib.html_par");	
	$PHP4E->import_package("lib.paintFace_par");
	$PHP4E->import_package("lib.fastTemplate_par");
	$PHP4E->import_package("lib.office_par");
	$PHP4E->import_package("lib.file_par");
	$PHP4E->import_package("lib.log4p_par");
	
	// persistence
	$PHP4E->import_package("lib.adodb_par");
	$PHP4E->import_package("lib.ezpdo_par");
	
	// security model
	$PHP4E->import_package("lib.onion_par");
	
	// here you can import libs manually
	$PHP4E->import("src.core.lib.class_PHP4E_Exception");
	$PHP4E->import("src.core.lib.class_PHP4E_Dispatcher");
	$PHP4E->import("src.core.lib.class_PHP4E_BusinessExtension");
	$PHP4E->import("src.core.lib.class_PHP4E_Response");
	$PHP4E->import("src.core.lib.class_PHP4E_Forward");
	
	// here start Dispatcher implementation
	$Dispatcher = new PHP4E_Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
	
?>