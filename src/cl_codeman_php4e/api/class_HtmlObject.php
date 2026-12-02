<?php
class HtmlObject{
    
    function __construct(){
		return TRUE; 		    	
    }
    
    function __destruct(){
    	return TRUE;
    }		

    public function getSelect($text = array(), $name = -1, $selected = -1, $id = -1, $multiple = -1, $class = -1, $disabled=FALSE, $onChange="", $required=FALSE, $autofocus=FALSE){
    	
    	$_html = "";
        $options = "";
        $attrSelected = "";

        if ($id != -1){	        	
            $options .= " id=$id";
        }

        if ($name != -1){
            $options = " name=$name";
        }
        
        if ($multiple != -1){
            $options .= " multiple";
        } 	        
        
        if ($class != -1){
            $options .= " class =\"$class\"";
        }
        
        if ($onChange != ""){
            $options .= " onChange =\"$onChange\"";
        } 	          
        
        if ($disabled == TRUE){
            $options .= " disabled";
        }
        
        if ($required == TRUE){
            $options .= " required";
        } 
        
        if ($autofocus == TRUE){
            $options .= " autofocus";
        } 	        	              

        $_html = "<select" . $options . ">\n";

        foreach($text as $i => $value) {
            $attrSelected = "";
            
            if ($i == ($selected)){
                $attrSelected = " selected";
            }
            	
            $_html .= "  <option" . $attrSelected . " value=\"$i\">$text[$i]</option>\n";
        } 

        $_html .=  "</select>\n";
        
		return $_html;
    }	
					 
	public function getCSS($_css){
		$html = ""; 
		
		foreach($_css as $key => $data){
		    $html .= '<link href="'.$data["path"].'" rel="stylesheet" type="text/css"';
			if($data["extra"]!=""){
				$html .= ' '.$data["extra"].'>';
			}
			else{
				$html .= '>';	
			}
		}
		
		return $html;
	}
       	      	
	public function getJS($_js){	 
		$html = "";   
	        
	    foreach($_js as $key => $value){
	    	$html .= "<script src='".$value."'></script>";
	    }    
       	
		return $html;
	}		

}
?>