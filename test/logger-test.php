<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Manual check of Logger: writes one message with the configuration in `web-inf/logger.xml`.
 */

define ("WHIR", "../.");
include_once (WHIR."/src/io_whirize/core/class_Logger.php");
// Composer dependencies.
include_once (".././vendor/autoload.php");

$Logger = new Logger("MyClass", ".././web-inf/logger.xml");

$Logger->append("info", "myMessage is this");

?>
