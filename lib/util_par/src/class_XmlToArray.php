<?php

	/**
	 * XmlToArray. This class convert a XML file in array.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl> [based in work of <MA Razzaque Rupom>] 
	 * @version 0.1
	 * 
	 * @example 
	 * 
	 * $XmlObj    = new XmlToArray($xml_data);//how string
	 * $arrayData = $xmlObj->createArrayFromString();
	 */
	
	class XmlToArray{
	    
	    private $xml;
	    
	    /**
	     * Constructor for class XmlToArray
	     */			
		function __construct($xml=""){
			
	    	$this->xml = $xml;
			
		}
		
	    /**
	     * Destructor for class XmlToArray
	     */
		function __destruct(){
			
			return TRUE;
			
		}	    
	    
	    /**
	     * This is adds the contents of the return xml into the array for easier processing.
	     * Recursive, Static
	     * 
	     * @access public
	     * @param (object, integer) [$arrayObject...][$myInteger]
	     * @return array
	     */
		private function structToArray($values, &$i){
	        $child = array();
	        if (isset($values[$i]['value'])) array_push($child, $values[$i]['value']);
	        
	        while ($i++ < count($values)) {
	            switch ($values[$i]['type']) {
	                case 'cdata':
	                array_push($child, $values[$i]['value']);
	                break;
	                
	                case 'complete':
	                    $name = $values[$i]['tag'];
	                    if(!empty($name)){
	                    $child[$name]= ($values[$i]['value'])?($values[$i]['value']):'';
	                    if(isset($values[$i]['attributes'])) {                    
	                        $child[$name] = $values[$i]['attributes'];
	                    }
	                }    
	              break;
	                
	                case 'open':
	                    $name = $values[$i]['tag'];
	                    $size = isset($child[$name]) ? sizeof($child[$name]) : 0;
	                    $child[$name][$size] = $this->structToArray($values, $i);
	                break;
	                
	                case 'close':
	                return $child;

	            }
	        }
	        return $child;
	    }
	    
	    /**
	     * This is adds the contents of the return xml into the array for easier processing.
	     * 
	     * @access public
	     * @return array
	     */
	    public function createArrayFromString(){
	    	
	        $myXml    = $this->xml;
	        $values = array();
	        $index  = array();
	        $array  = array();
	        $parser = xml_parser_create();
	        xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1);
	        xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0);
	        xml_parse_into_struct($parser, $myXml, $values, $index);
	        xml_parser_free($parser);
	        $i = 0;
	        $name = $values[$i]['tag'];
	        $array[$name] = isset($values[$i]['attributes']) ? $values[$i]['attributes'] : '';
	        $array[$name] = $this->structToArray($values, $i);
	        
	        return $array;
	        
	    }
	    
	    /**
	     * This method permit to get array from xml file.
	     * 
	     * @access public
	     * @return array
	     */	    
	    public function getArrayFromFile($filePath){
			$xml = null;
			if ( file_exists ($filePath) ){
			   	$xml = simplexml_load_file($filePath);		
	 		   	return $xml;
			}
			else{
				return FALSE;
			}	    	
	    }
		
	}	

?> 
