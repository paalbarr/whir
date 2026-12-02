<?php

	/**
	 * ArrayToXml. Associative array to xml transformation class
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> [based in work of <Johnny Brochard>] 
 	 * @version 0.1
	 */
	
	class ArrayToXml{
	
	    private $XMLArray;
	    private $arrayOK;
	    private $XMLFile;
	    private $fileOK;
	    private $doc;
	
	    /**
	     * Constructor for class ArrayToXml
	     */			
		function __construct(){
			
	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class ArrayToXml
	     */
		function __destruct(){
			
			return TRUE;
			
		}
	
	    /**
	     * Setteur setXMLFile
	     * @access public
	     * @param string $XMLFile
	     * @return bool
	     */
	    public function setXMLFile($XMLFile){
	        if (file_exists($XMLFile)){
	            $this->XMLFile = $XMLFile;
	            $this->fileOK = TRUE;
	        }else{
	            $this->fileOK = FALSE;
	        }
	        return $this->fileOK;
	    }
	    
	    public function getXMLFile(){
	       	return $this->XMLFile;
	    }	    
	
	    /**
	     * Save array
	     * 
	     * @access public
	     * @param (string) [$myXmlString...]
	     * @return boolean
	     */
	    public function saveArray($XMLFile, $rootName = "", $encoding = "utf-8"){
	    	
	        global $debug;
	        $this->doc = new domdocument("1.0", $encoding);
	        $arr = array();
	        if (count($this->XMLArray) > 1){
	            if ($rootName != ""){
	                $root = $this->doc->createElement($rootName);
	            }else{
	                $root = $this->doc->createElement("root");
	                $rootName = "root";
	            }
	            $arr = $this->XMLArray;
	        }else{
	            $key = key($this->XMLArray);
	            $val = $this->XMLArray[$key];
	
	            if (!is_int($key)){
	                $root = $this->doc->createElement($key);
	                $rootName = $key;
	            }else{
	                if ($rootName != ""){
	                    $root = $this->doc->createElement($rootName);
	                }else{
	                    $root = $this->doc->createElement("root");
	                    $rootName = "root";
	                }
	            }
	            $arr = $this->XMLArray[$key];
	        }
	        
	        $root = $this->doc->appendchild($root);
	    
	        $this->addArray($arr, $root, $rootName);        
	        
	        if ($this->doc->save($XMLFile) == 0){
	            return FALSE;
	        }else{
	            return TRUE;
	        }
	    }
	
	    /**
	     * Add array recursive function
	     * 
	     * @access public
	     * @param (array, integer, string) [$arrayObject...][$myInteger][$myString]
	     * @return void
	     */
	    public function addArray($arr, &$n, $name=""){
	    	
	        foreach ($arr as $key => $val){
	            if (is_int($key)){
	                if (strlen($name)>1){
	                    $newKey = substr($name, 0, strlen($name)-1);
	                }else{
	                    $newKey="item";
	                }
	            }else{
	                $newKey = $key;
	            }
	
	            $node = $this->doc->createElement($newKey);
	            if (is_array($val)){
	                $this->addArray($arr[$key], $node, $key);
	            }else{
	                $nodeText = $this->doc->createTextNode($val);
	                $node->appendChild($nodeText);
	            }
	            $n->appendChild($node);
	        }
	    }
	
	    
	    /**
	     * Setteur set a array
	     * 
	     * @access public
	     * @param (array) [$myXmlArray]
	     * @return boolean
	     */
	    public function setArray($XMLArray){
	        if (is_array($XMLArray) && count($XMLArray) != 0){
	            $this->XMLArray = $XMLArray;
	            $this->arrayOK = 1;
	        }else{
	            $this->arrayOK = 2;
	        }
	        return $this->arrayOK;
	    }
	
	}

?> 
