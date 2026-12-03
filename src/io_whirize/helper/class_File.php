<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Reads and writes a text file.
 *
 * @api
 */
class File {
	private $fileName;
	private $filePath;
	private $fileText;
	
	/**
	 * Creates a handle for a file.
	 *
	 * @param string $f_path Path of the file.
	 * @param string $f_text Text to write with `createFile()` or `saveFile()`.
	 */
	function __construct($f_path, $f_text = "") {
		$this->filePath = $f_path;
		$this->fileText = $f_text;
		
		return TRUE;
	}
	
	/**
	 * Releases the handle.
	 */
	function __destruct() {
		return TRUE;
	}
	
	/**
	 * Sets the path of the file.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->setFilePath("./web-inf/other.txt");
	 * ```
	 *
	 * @param string $f_path Path.
	 *
	 * @return void
	 */
	public function setFilePath($f_path) {
		$this->filePath = $f_path;
	}
	
	/**
	 * Sets the text to write.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->setFileText("Hello\n");
	 * ```
	 *
	 * @param string $f_text Text.
	 *
	 * @return void
	 */
	public function setFileText($f_text) {
		$this->fileText = $f_text;
	}
	
	/**
	 * Writes the text to the file, creating it when it does not exist.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->setFileText("Hello\n");
	 * $File->createFile();
	 * ```
	 *
	 * @wraps fopen(), fwrite()
	 *
	 * @return bool True when written.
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
	 * Returns the content of the file.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $text = $File->readFile();
	 * ```
	 *
	 * @wraps fgets()
	 *
	 * @return string|false|null Content; null when the file is empty; false when it does not exist.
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
	 * Returns the lines of the file.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * foreach ($File->readFileToArray() as $line) {
	 *     echo $line;
	 * }
	 * ```
	 *
	 * @wraps fgets()
	 *
	 * @return list<string>|false Lines, with their line endings; false when the file does not exist.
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
	 * Writes the text at the beginning of an existing file.
	 *
	 * The file is not truncated: when the new text is shorter, the rest of the old
	 * content remains.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->setFileText("Hello\n");
	 * $File->saveFile();
	 * ```
	 *
	 * @wraps fopen(), fwrite()
	 *
	 * @return bool Always true.
	 */
	public function saveFile() {
		$fp = fopen ( $this->filePath, 'r+' );
		fwrite ( $fp, $this->fileText );
		fclose ( $fp );
		return TRUE;
	}
	
	/**
	 * Deletes the file.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->deleteFile();
	 * ```
	 *
	 * @wraps unlink()
	 *
	 * @return bool True when deleted.
	 */
	public function deleteFile() {
		return unlink ($this->filePath);
	}
	
	/**
	 * Tells whether the file has a line equal to a text.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $found = $File->find("Hello\n");
	 * ```
	 *
	 * @wraps file(), in_array()
	 *
	 * @param string $myText Whole line, including its line ending.
	 *
	 * @return bool True when a line matches.
	 */
	public function find($myText) {
		$a_file = file($this->filePath);
		if (in_array ($myText, $a_file)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}
	
	/**
	 * Replaces a text in every line and writes the result to the file.
	 *
	 * ```php
	 * $File = new File("./web-inf/notes.txt");
	 * $File->replace("Hello", "Bye");
	 * ```
	 *
	 * @wraps str_replace()
	 *
	 * @param string $text        Text to search for.
	 * @param string $forThisText Replacement.
	 *
	 * @return bool Result of `saveFile()`.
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