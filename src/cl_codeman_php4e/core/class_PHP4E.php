<?php

/**
 * PHP4E
 * 
 * Clase que contiene métodos utilitarios para el desarrollo con PHP4E, permite el acceso a los datos 
 * almacenados en documento manifest.xml como tambien importar clases al ambiente de desarrollo.
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.2
 * @package Core
 */

class PHP4E {

	function __construct() {
		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Importa una clase específica contenida dentro de la estructura de proyecto al ambiente de desarrollo. 
	 * El path es conformado por una ruta de archivos concatenados por punto, considerando como lugar de partida
	 * el directorio base indicado en el archivo Manifest bajo el tag <path>. No se debe indicar la extension php
	 * al archivo solicitado.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $PHP4E->import(src.este.es.el.path.archivo); //path base concatenado como src/este/es/el/path/archivo.php
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $path
	 * @return boolean	  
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

	private function getPath($path) {
		$a_path = explode(".", $path);
		$myPath = null;

		foreach ($a_path as $key => $value) {
			$myPath = $myPath . "/" . $value;
		}

		return $myPath;
	}

	private function readXmlResource($path) {
		$xml = simplexml_load_file($path);
		return $xml;
	}

	private function validateName($filename) {

		$anwser = TRUE;

		if (preg_match('/[^a-z0-9\-_.]/i', $filename)) {
			die("ERROR: Illegal character in filename: '" . $filename . "'");
			$anwser = FALSE;
		}

		return $anwser;
	}

	private function validateFile($myPath) {

		$anwser = TRUE;

		if (!is_file($myPath)) {
			die("ERROR: No exist the file class in this path: '" . $myPath . "'");
			$anwser = FALSE;
		}

		return $anwser;
	}

	/**
	 * Retorna el nombre de la aplicación descrito en el archivo Manifest.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appName = $PHP4E->getManifest_Name();
	 * echo $appName;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorn el path configurado en el archivo Manifest. Este path permite el funcionamiento del framework, puesto
	 * que indica el lugar donde esta realizado su montaje.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appPath = $PHP4E->getManifest_Path();
	 * echo $appPath;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna el host configurado en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appHost = $PHP4E->getManifest_Host();
	 * echo $appHost;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna la uri configurada en el Manifest, que corresponde al segmento de ejecución indicado después del
	 * host al conformar la url de ejecución del proyecto.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appUri = $PHP4E->getManifest_Uri();
	 * echo $appUri;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna el puerto configurado en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appPort = $PHP4E->getManifest_Port();
	 * echo $appPort;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna la fecha de release indicada en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appDateRelease = $PHP4E->getManifest_Date();
	 * echo $appDateRelease;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna la version indicada en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appVersion = $PHP4E->getManifest_Version();
	 * echo $appVersion;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna el autor o equipo de desarrollo a cargo de la implementación del proycto indicado en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appAuthor = $PHP4E->getManifest_Author();
	 * echo $appAuthor;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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
	 * Retorna los comentarios de release indicados en el Manifest
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E = new PHP4E();
	 * $appCommentRelease = $PHP4E->getManifest_Comment();
	 * echo $appCommentRelease;
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return string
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