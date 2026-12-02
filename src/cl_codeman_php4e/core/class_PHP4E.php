<?php
	
	/**
	 * PHP4E. This class contains util methods for develop with php4e
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
	 */
	 
	 class PHP4E{
	 
	    /**
	     * Constructor for class PHP4E
	     */			
		function __construct(){

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
	    /**
	     * Import a specific class to the develop ambient. My path of called, should be conformed with words separated for points
	     * 
	     * @access public
	     * @param string $packagePath
	     * @return void	  
	     */			
		public function import($packagePath){
				
			$a_path = explode(".", $packagePath);
			$lenArray = count($a_path);
			$filename = $a_path[$lenArray-1];
			
			$myPath = self::getPath($packagePath);
			
			$myPath = $myPath.".php";
			
			$isValidateName = self::validateName($filename);
			$isExists = self::validateFile(self::getManifest_Path().$myPath);
			
			$answer = FALSE;
			
			if($isValidateName && $isExists){
				$Object = include_once(self::getManifest_Path().$myPath);
				$answer = TRUE;
			}
			
			return $answer;
					
		}
		
	    /**
	     * Import a specific package <PAR>, you should be configurated correctly the manifest
	     * 
	     * @access public
	     * @param string $packageNamePath
	     * @return void
	     */			
		public function import_package($packageNamePath){
			
			$a_path = explode(".", $packageNamePath);
			$myPath = self::getPath($packageNamePath);
			
			$myPath = ".".$myPath;
			$XML_array = null;
			
			if ( file_exists ($myPath."/meta-info/resource.xml") ){
				
			   	$XML_array = self::readXmlResource($myPath."/meta-info/resource.xml");
			   			
			}else{
				die("ERROR: No exist the resource file or illegal PAR [".$myPath."/meta-info/resource.xml]");
			}	
			
			foreach($XML_array->package as $key => $value){
				self::import($packageNamePath.".src.".$value->name);
			}	
		}
		
		private function getPath($path){
			$a_path = explode(".", $path);
			$myPath = null;
			
			foreach($a_path as $key => $value){
				$myPath = $myPath."/".$value;
			}
			
			return $myPath;			
		}
		
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}
		
		private function validateName($filename){
			
			$anwser = TRUE;
		
	        if (preg_match('/[^a-z0-9\-_.]/i', $filename)) {
	            die("ERROR: Illegal character in filename: '".$filename."'");
	            $anwser = FALSE;
	        }			
	        
	        return $anwser;
		}
		
		private function validateFile($myPath){
			
			$anwser = TRUE;
		
	        if (!is_file($myPath)) {
	            die("ERROR: No exist the file class in this path: '".$myPath."'");
	            $anwser = FALSE;
	        }			
	        
	        return $anwser;
		}
		
	    /**
	     * This method return the manifest file name
	     * 
	     * @access public
	     * @return string
	     */			
		public function getManifest_Name(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->name; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the manifest path
	     * 
	     * @access public
	     * @return string
	     */			
		public function getManifest_Path(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->path; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the host configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */			
		public function getManifest_Host(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->host; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the uri configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */			
		public function getManifest_Uri(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->uri; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the port configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */				
		public function getManifest_Port(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->port; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the date configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */				
		public function getManifest_Date(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->date; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}	
		
	    /**
	     * This method return the version configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */				
		public function getManifest_Version(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->version; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the author configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */				
		public function getManifest_Author(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->author; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}
		
	    /**
	     * This method return the comment configurated in the manifest file
	     * 
	     * @access public
	     * @return string
	     */				
		public function getManifest_Comment(){
			if ( file_exists ("./web-inf/manifest.xml") ){
				$XML_array = self::readXmlResource("./web-inf/manifest.xml");
				$answer = $XML_array->comment; 
			}else{
				die("ERROR: No exist the manifest file [web-inf/manifest.xml]");
			}	
			
			return $answer;		
		}				
					 	
	 }	
	
?>