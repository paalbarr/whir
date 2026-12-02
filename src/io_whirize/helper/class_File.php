<?php

/**
 * File. This class has method for manage of files.
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>
 * @version 0.2
 */
class File {
	private $fileName;
	private $fileText;
	
	/**
	 * El constructor posee 2 parámetros de entrada, path de ubicación de archivo y contenido, este ultimo opcional.
	 */
	function __construct($f_path, $f_text = "") {
		$this->filePath = $f_path;
		$this->fileText = $f_text;
		
		return TRUE;
	}
	
	function __destruct() {
		return TRUE;
	}
	
	/**
	 * Método que permite modificar el path registrado para el archivo.
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File();
	 * $File->setFilePath("/my/path/file.txt");
	 * print_r($File);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $f_path
	 * @return void
	 */	
	public function setFilePath($f_path) {
		$this->filePath = $f_path;
	}
	
	/**
	 * Método que permite modificar el contenido del archivo de trabajo.
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File();
	 * $File->setFileText("this is my content");
	 * print_r($File);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @param $f_text
	 * @return void
	 */	
	public function setFileText($f_text) {
		$this->fileText = $f_text;
	}
	
	/**
	 * Método que crea el archivo registrado en los atributos del objeto, valida su existencia realizando la apertura como w+ o r+ segun corresponda.
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File();
	 * $File->setFileText("this is my content");
	 * $File->createFile();
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return bolean
	 */	
	public function createFile() {
		if (! file_exists ( $this->filePath )) {
			$fp = fopen ( $this->filePath, 'w+' );
			fwrite ( $fp, $this->fileText );
			fclose ( $fp );
			return TRUE;
		} else {
			return $this->saveFile();
		}
	}
	
	/**
	 * Método que lee y retorna el contenido del archivo registrado en los atributos del objeto.
	 * ATENCION: Si archivo no es cargado retorna FALSE, corroborar valor de retorno mediante operador '==='
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * $data = $File->readFile();
	 * print_r($data);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return string
	 */	
	public function readFile() {
		$texto = null;
		if (file_exists ( $this->filePath )) {
			$fp = fopen ( $this->filePath, 'r+' );
			while ( $linea = fgets ( $fp, 2048 ) ) {
				$texto .= $linea;
			}
			fclose ( $fp );
			return $texto;
		} else {
			return FALSE;
		}
	}
	
	/**
	 * Método que lee y retorna un arreglo con el contenido del archivo registrado en los atributos del objeto.
	 * ATENCION: Si archivo no es cargado retorna FALSE, corroborar valor de retorno mediante operador '==='
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * $_data = $File->readFileToArray();
	 * print_r($_data);
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return array
	 */	
	public function readFileToArray() {
		$texto = null;
		if (file_exists ( $this->filePath )) {
			$fp = fopen ( $this->filePath, 'r+' );
			while ( $linea = fgets ( $fp ) ) {
				$_texto [] = $linea;
			}
			fclose ( $fp );
			return $_texto;
		} else {
			return FALSE;
		}
	}
	
	/**
	 * Método que almacena la información registrada en el atributo $fileText en modalidad 'r+'
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * $File->setFileText("Hello folks!");
	 * $File->saveFile();
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return boolean
	 */	
	public function saveFile() {
		$fp = fopen ( $this->filePath, 'r+' );
		fwrite ( $fp, $this->fileText );
		fclose ( $fp );
		return TRUE;
	}
	
	/**
	 * Elimina el archivo a partir del path registrado en el objeto por atributo $filePath.
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * $File->deleteFile();
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return boolean
	 */	
	public function deleteFile() {
		return unlink ($this->filePath);
	}
	
	/**
	 * Busca un contenido dentro del archivo de trabajo 
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * print_r($File->find("hello"));
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return boolean
	 */	
	public function find($myText) {
		$a_file = file($this->filePath);
		if (in_array ($a_file, $myText)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
	
	/**
	 * Reemplaza contenido dentro del archivo de trabajo 
	 *
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $File = new File("/my/path/file.txt");
	 * print_r($File->replace("hello", "hi"));
	 * ?>
	 * </code>
	 *
	 * @access public
	 * @return boolean
	 */	
	public function replace($text, $forThisText) {
		$texto = null;
		
		$fp = fopen ( $this->filePath, "r" );
		
		while ( $linea = fgets ( $fp, 2048 ) ) {
			$linea = str_replace ( $text, $forThisText, $linea ); // read and replace
			$texto .= $linea;
		}
		
		fclose ( $fp );
		
		$this->fileText = $texto;
		
		return $this->saveFile();
	}
}
?>