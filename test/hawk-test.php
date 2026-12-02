<?php

define ("WHIR", "../.");
include_once (WHIR."/src/io_whirize/core/class_Request.php");
include_once (WHIR."/src/io_whirize/wrapper/class_Hawk.php");
//dependencies
include_once (".././vendor/autoload.php");

echo "<pre>";

$credentials = '{"id":"simon-test","key":"SIMONHACEUNTESTCONFRACTTAL","algorithm":"sha256"}';
$uri = "https://app.fracttal.com/api/costs_center";
$Hawk = new Hawk($credentials);
$_autorization = $Hawk->getAuth($uri);
print_r($_autorization);

$Request = new Request($uri);
$Request->setHeaders($_autorization);
$Request->execute();
$response = $Request->getResponse();
print_r($response);

?>
