<?php

	/**
	 * Index. This is the start for core implementation
	 *
 	 * @license http://www.gnu.org/licenses/gpl.html GPL3
     * @author Pablo Albarran <palbarran@codeman.cl>
     * @version 0.5
	 */

	ini_set("display_errors", "On");
	//not display errors for deprecated functions of your old PHP version
	error_reporting(E_ALL ^ E_DEPRECATED);
	
	//whir phar file localization
	define ("WHIR", ".");
	//core, please do not change
	include_once (WHIR."/src/io_whirize/core/class_Dispatcher.php");
	include_once (WHIR."/src/io_whirize/core/class_Response.php");
	include_once (WHIR."/src/io_whirize/core/class_Request.php");
	include_once (WHIR."/src/io_whirize/core/class_Forward.php");
	include_once (WHIR."/src/io_whirize/core/class_Onion.php");
	include_once (WHIR."/src/io_whirize/core/class_Validator.php");
	include_once (WHIR."/src/io_whirize/core/class_Mutator.php");
	include_once (WHIR."/src/io_whirize/core/class_Properties.php");
	include_once (WHIR."/src/io_whirize/core/class_Logger.php");
	//dependencies
	include_once ("./vendor/autoload.php");

	session_start();
	// here start dispatcher implementation
	$Dispatcher = new Dispatcher();
	$__form = $Dispatcher->buildForm();
	$Dispatcher->setAction($__form["action"]);
	$Dispatcher->execute();
?>
