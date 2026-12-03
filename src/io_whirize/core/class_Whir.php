<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Loads application classes and reads the application manifest.
 *
 * Class paths use dots instead of slashes and no extension, relative to the
 * `path` element of `web-inf/manifest.xml`: `src.app.form.class_HomeForm`
 * loads `<path>/src/app/form/class_HomeForm.php`.
 *
 * @api
 */
class Whir {

	/**
	 * Creates the loader.
	 */
	function __construct() {
		return TRUE;
	}

	/**
	 * Releases the loader.
	 */
	function __destruct() {
		return TRUE;
	}

	/**
	 * Includes an application class file from its dotted path.
	 *
	 * Ends the script with an error message when the file name has characters other
	 * than letters, digits, `-`, `_`, or `.`, or when the file does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * $Whir->import("src.app.form.class_HomeForm");
	 * $Form = new HomeForm();
	 * ```
	 *
	 * @wraps include_once
	 *
	 * @param string $path Dotted path of the class file, without extension.
	 *
	 * @return bool True when the file was included.
	 */
	public function import($path) {

		$a_path = explode(".", $path);
		$lenArray = count($a_path);
		$filename = $a_path[$lenArray -1];

		$myPath = self :: getPath($path);

		$myPath = $myPath . ".php";

		$isValidateName = self :: validateName($filename);
		$isExists = self :: validateFile(self :: getManifest_Path() . $myPath);

		$answer = FALSE;

		if ($isValidateName && $isExists) {
			$Object = include_once (self :: getManifest_Path() . $myPath);
			$answer = TRUE;
		}

		return $answer;

	}

	/**
	 * Converts a dotted path into a file path.
	 *
	 * @param string $path Dotted path.
	 *
	 * @return string File path that starts with `/`, without extension.
	 */
	private function getPath($path) {
		$a_path = explode(".", $path);
		$myPath = null;

		foreach ($a_path as $key => $value) {
			$myPath = $myPath . "/" . $value;
		}

		return $myPath;
	}

	/**
	 * Loads an XML file.
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @param string $path Path of the XML file.
	 *
	 * @return SimpleXMLElement|false Parsed document, or false on failure.
	 */
	private function readXmlResource($path) {
		$xml = simplexml_load_file($path);
		return $xml;
	}

	/**
	 * Checks that a file name has only letters, digits, `-`, `_`, or `.`.
	 *
	 * Ends the script with an error message when it does not.
	 *
	 * @wraps preg_match()
	 *
	 * @param string $filename File name.
	 *
	 * @return bool True when the name is valid.
	 */
	private function validateName($filename) {

		$anwser = TRUE;

		if (preg_match('/[^a-z0-9\-_.]/i', $filename)) {
			die("ERROR: Illegal character in filename: '" . $filename . "'");
			$anwser = FALSE;
		}

		return $anwser;
	}

	/**
	 * Checks that a class file exists.
	 *
	 * Ends the script with an error message when it does not.
	 *
	 * @wraps is_file()
	 *
	 * @param string $myPath Path of the file.
	 *
	 * @return bool True when the file exists.
	 */
	private function validateFile($myPath) {

		$anwser = TRUE;

		if (!is_file($myPath)) {
			die("ERROR: No exist the file class in this path: '" . $myPath . "'");
			$anwser = FALSE;
		}

		return $anwser;
	}

	/**
	 * Returns the `name` element of `web-inf/manifest.xml`.
	 *
	 * Name of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Name(); // whir
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<name>`; cast it with `(string)`.
	 */
	public function getManifest_Name() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->name;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `path` element of `web-inf/manifest.xml`.
	 *
	 * Base path used by `import()` to locate class files.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Path(); // .
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<path>`; cast it with `(string)`.
	 */
	public function getManifest_Path() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->path;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `host` element of `web-inf/manifest.xml`.
	 *
	 * Host where the application runs.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Host(); // localhost
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<host>`; cast it with `(string)`.
	 */
	public function getManifest_Host() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->host;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `uri` element of `web-inf/manifest.xml`.
	 *
	 * Base URI of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Uri(); // /
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<uri>`; cast it with `(string)`.
	 */
	public function getManifest_Uri() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->uri;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `port` element of `web-inf/manifest.xml`.
	 *
	 * Port where the application listens.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Port(); // 80
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<port>`; cast it with `(string)`.
	 */
	public function getManifest_Port() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->port;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `date` element of `web-inf/manifest.xml`.
	 *
	 * Release date of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Date(); // 03/12/2026
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<date>`; cast it with `(string)`.
	 */
	public function getManifest_Date() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->date;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `version` element of `web-inf/manifest.xml`.
	 *
	 * Version of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Version(); // 0.6
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<version>`; cast it with `(string)`.
	 */
	public function getManifest_Version() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->version;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `author` element of `web-inf/manifest.xml`.
	 *
	 * Author of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Author(); // Pablo Albarrán
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<author>`; cast it with `(string)`.
	 */
	public function getManifest_Author() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->author;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

	/**
	 * Returns the `comment` element of `web-inf/manifest.xml`.
	 *
	 * Free-text description of the application.
	 * Ends the script with an error message when the manifest does not exist.
	 *
	 * ```php
	 * $Whir = new Whir();
	 * echo $Whir->getManifest_Comment(); // My application
	 * ```
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @return SimpleXMLElement Value of `<comment>`; cast it with `(string)`.
	 */
	public function getManifest_Comment() {
		if (file_exists("./web-inf/manifest.xml")) {
			$XML_array = self :: readXmlResource("./web-inf/manifest.xml");
			$answer = $XML_array->comment;
		} else {
			die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
		}

		return $answer;
	}

}
?>