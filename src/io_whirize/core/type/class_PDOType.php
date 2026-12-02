<?php

include_once "phar://./lib/whir.phar/src/io_whirize/core/class_Annotations.php";

class PDOType extends Annotation {
   public $type;
   public $required;
   public $unique;
   public $mutate;
   public $label;
   public $alert;
}
?>
