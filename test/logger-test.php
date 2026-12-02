<?php

define ("WHIR", "../.");
include_once (WHIR."/src/io_whirize/core/class_Logger.php");
//dependencies
include_once (".././vendor/autoload.php");

$Logger = new Logger("MyClass", ".././web-inf/logger.xml");

$Logger->append("info", "myMessage is this");

?>
