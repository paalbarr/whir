<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
include_once (WHIR."/src/io_whirize/core/interface/class_Properties.php");

/**
 * Reads `name=value` settings from a properties file.
 *
 * @api
 */
class Properties implements _Properties_{
	
	private $file;

	/**
	 * Loads a properties file.
	 *
	 * Each line holds one `name=value` pair. Names and values are trimmed.
	 *
	 * @wraps file()
	 *
	 * @param string $file Path of the properties file.
	 */
	function __construct($file="./web-inf/system.properties"){
		$this->file = file($file); 
		$_file = null;   
		foreach($this->file as $key => $value){
			$_value = explode("=", $value);
			$_file[trim($_value[0])] = $_value[1];
		}
		$this->file = $_file;
    	return TRUE;
	}

	/**
	 * Releases the reader.
	 */
	function __destruct(){	
		return TRUE;	
	}
	
	/**
	 * Returns the value of a property.
	 *
	 * ```php
	 * $Properties = new Properties();
	 * $host = $Properties->get("db.host");
	 * ```
	 *
	 * @param string $value Property name.
	 *
	 * @return string Property value, trimmed.
	 */
	public function get($value){
		return trim($this->file[$value]);
	}
}
?>