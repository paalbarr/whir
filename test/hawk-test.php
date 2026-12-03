<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Manual check of Hawk: sends a signed GET request.
 *
 * Credentials and address are read from the environment:
 * `HAWK_ID`, `HAWK_KEY`, and `HAWK_URI`.
 */

define ("WHIR", "../.");
include_once (WHIR."/src/io_whirize/core/class_Request.php");
include_once (WHIR."/src/io_whirize/wrapper/class_Hawk.php");
// Composer dependencies.
include_once (".././vendor/autoload.php");

echo "<pre>";

$credentials = json_encode(array("id" => getenv("HAWK_ID"), "key" => getenv("HAWK_KEY"), "algorithm" => "sha256"));
$uri = getenv("HAWK_URI");
$Hawk = new Hawk($credentials);
$_autorization = $Hawk->getAuth($uri);
print_r($_autorization);

$Request = new Request($uri);
$Request->setHeaders($_autorization);
$Request->execute();
$response = $Request->getResponse();
print_r($response);

?>
