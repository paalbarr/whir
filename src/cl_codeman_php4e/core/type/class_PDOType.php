<?php

include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_Annotations.php";

class PDOType extends Annotation {
   public $type;
   public $required;
   public $unique;
   public $mutate;
   public $label;
   public $alert;
}
?>
