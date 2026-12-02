<?php

	/**
	 * File. This class has method for manage of files.
	 *
	 * @author Pablo Albarran <palbarran@codeman.cl>
	 * @version 0.2
	 * 
	 */
	 class File{
	 	
	 	private $fileName;
	 	private $fileText;
	 	
	    /**
	     * Constructor for class File
	     */			
		function __construct($f_path, $f_text=""){
			
			$this->filePath = $f_path;
			$this->fileText = $f_text;
			
			return TRUE;
			
		}
		
	    /**
	     * Destructor for class File
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function setFilePath($f_path){
			$this->filePath = $f_path;
		}
		
		public function setFileText($f_text){
			$this->fileText = $f_text;
		}
		
		/**
		 * Create file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */			
		public function createFile(){
			if ( !file_exists ($this->filePath) ){
	 			$fp = fopen($this->filePath, 'w+');
	 			fwrite ( $fp, $this->fileText );
	 			fclose ( $fp );
	 			return TRUE;
			}
			else{
				return $this->saveFile();
			}
		}
		
		/**
		 * Read file
		 * 
		 * @access public
		 * @return void
		 */			
		public function readFile(){
			$texto = null;
			if ( file_exists ($this->filePath) ){
	 			$fp = fopen($this->filePath, 'r+');
	 			while($linea = fgets ( $fp, 2048)){
	 				$texto.= $linea;
	 			}
	 			fclose ( $fp );
	 			return $texto;
			}
			else{
				return FALSE;
			}
		}	
		
		
		/**
		 * Read file and put in array
		 * 
		 * @access public
		 * @return void
		 */			
		public function readFileToArray(){
			$texto = null;
			if ( file_exists ($this->filePath) ){
	 			$fp = fopen($this->filePath, 'r+');
	 			while($linea = fgets ($fp)){
	 				$_texto[] = $linea;
	 			}
	 			fclose ( $fp );
	 			return $_texto;
			}
			else{
				return FALSE;
			}
		}	
		
		/**
		 * Save file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */		
		public function saveFile(){
	 		$fp = fopen($this->filePath, 'r+');
	 		fwrite ( $fp, $this->fileText );
	 		fclose ( $fp );
	 		return TRUE;			
		}
		
		/**
		 * Delete file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */		
		public function deleteFile(){
			return unlink($this->filePath);
		}
		
		/**
		 * Find text in file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */		
		public function find($myText){
			$a_file = file($this->filePath);
			if(in_array($a_file, $myText)){
				return TRUE;	
			}
			else{
				return FALSE;	
			}
		}
		
		/**
		 * Replace text in file
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */		
		public function replace($text, $forThisText){
			
			$texto = null;
			
			$fp = fopen ( $this->filePath, "r" );
		
		   	while ( $linea = fgets ( $fp, 2048 ) ){
				$linea = str_replace ( $text, $forThisText, $linea );//read and replace
				$texto.= $linea;
		   	}
		
			fclose ( $fp );
			
			$this->fileText = $texto;
			
			return $this->saveFile();	
			
		}	 	
	 		
	 }
	 
?>