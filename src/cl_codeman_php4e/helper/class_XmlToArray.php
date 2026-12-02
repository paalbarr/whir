<?php

/**
 * XmlToArray
 * 
 * Clase que lee un archivo XML o XML-String y lo lleva a una estructura array.
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.1
 * @package API
 */

class XmlToArray{
    
    private $xml;
    
    /**
     * Constructor recibe como parametro opcional un XML-String
     */			
	function __construct($xml=""){
		
    	$this->xml = $xml;
		
	}

	function __destruct(){
		return TRUE;	
	}	    
    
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
     * Método que retorna un array desde un XML-String, utiliza el valor 
     * almacenado en el atributo $xml indicado al construir el objeto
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
     * Método que retorna un array desde un archivo XML, se indica el PATH de ubicación
     * como parámetro obligatorio. ATENCION: Si archivo no es cargado retorna FALSE, corroborar 
     * valor de retorno mediante operador '==='
     * 
     * @access public
     * @param $filePath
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