<?php

	/**
	 * HtmlObject. This class generate html objects
	 * 
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 */
	
	class HtmlObject{
		
	    public $html;
	    public $clasS;
  	
	    
	    /**
	     * Constructor for class HtmlObject
	     */	    
	    function __construct(){
	    	
		    $this->html = FALSE;
		    $this->clasS = FALSE;
		       		    	
	    }

	    /**
	     * Destructor for class HtmlObject
	     */		    
	    function __destruct(){
	    
	    	return TRUE;
	    	
	    }	

	    /**
	     * Create button
	     * 
	     * @access public
	     * @param (strings[8]) [$myStrings...]
	     * @return boolean TRUE
	     */	      
	    public function createButton($text, $type = -1, $name = -1, $value = -1, $action = -1, $nameAction = -1, $disabled, $class = -1, $id = -1){
	    	
	        $options = "";
	        
	        if ($type != -1){
	            $options = " type =\"$type\"";
	        }
	        else{
	            $options = " type =\"button\"";
	        }
	
	        if ($name != -1){
	            $options .= " name =\"$name\"";
	        }
	            
	        if ($value != -1){
	            $options .= " value =\"$value\"";
	        }
	        
	        if ($id != -1){
	            $options .= " id =\"$id\"";
	        }	        
	
	        switch ($action) {
	            case 'onBlur' :
	                $options .= " onBlur =\"$nameAction\"";
	                break ;
	            case 'onClick' :
	                $options .= " onClick =\"$nameAction\"";
	                break ;
	            case 'onDblClick' :
	                $options .= " onDblClick =\"$nameAction\"";
	                break ;
	            case 'onFocus' :
	                $options .= " onFocus =\"$nameAction\"";
	                break ;
	            case 'onMouseDown' :
	                $options .= " onMouseDown =\"$nameAction\"";
	                break ;
	            case 'onMouseUp' :
	                $options .= " onMouseUp =\"$nameAction\"";
	                break ;
	            case 'onMouseOver' :
	                $options .= " onMouseOver =\"$nameAction\"";
	                break ;
	            case 'onMouseMove' :
	                $options .= " onMouseMove =\"$nameAction\"";
	                break ;
	            case 'onMouseOut' :
	                $options .= " onMouseOut =\"$nameAction\"";
	                break ;
	            case 'onKeyPress' :
	                $options .= " onKeyPress =\"$nameAction\"";
	                break ;
	            case 'onKeyDown' :
	                $options .= " onKeyDown =\"$nameAction\"";
	                break;
	            case 'onKeyUp' :
	                $options .= " onKeyUp =\"$nameAction\"";
	                break;
	        }
	        
	        if ($disabled == TRUE){
	            $options .= " disabled";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	
	        $this->html = "<button" . $options . ">$text</button>\n";
	        
	        return TRUE;
	    }

	    /**
	     * Create a image
	     * 
	     * @access public
	     * @param (string, integer[7]) [$myString][$myIntegers...]
	     * @return boolean TRUE
	     */     
	    public function createImage($url, $border = -1, $width = -1, $height = -1, $title = -1, $map = -1,  $id = -1, $name = -1, $class = -1){
	    	
	        $options = "" ;
	        if ($width != -1)
	            $options = " width =\"$width\"";
	        if ($height != -1)
	            $options .= " height =\"$height\"";
	        if ($border != -1)
	            $options .= " border =\"$border\"";
	        if ($title != -1)
	            $options .= " title =\"$title\"";
	        if ($map != -1)
	            $options .= " usemap =\"#$map\"";
	        if ($id != -1)
	            $options .= " id =\"$id\"";	            
	        if ($name != -1)
	            $options .= " name =\"$name\"";
	        if ($class != -1)
	            $options .= " class =\"$class\"";
	
	        $this->html = "<img src =\"$url\"" . $options . ">";
	        
	        return TRUE;
	    } 
	    
	   /**
	     * The select tag specifies a simple or multiple line selection box field within the form that contains it. The user can select one or more lines if the attribute MULTIPLE is specified. The NAME attribute is a required field and is used to identify the data for the field. The SIZE attribute specifies the number of lines of selections that are to be displayed
	     *
	     * @access public
	     * @param (string[2], integer[2]. string[2]) [$myStrings][$myIntegers...][$myStrings]
	     * @return boolean TRUE
	     */      
	    public function createSelect($text = array(), $name = -1, $selected = -1, $id = -1, $multiple = -1, $class = -1, $disabled=FALSE, $onChange=""){
	    	
	        $options = "";
	        $attrSelected = "";
	        if(!is_array($text)){
	        	$Array = new ArrayList();
	        	$text = $Array->uArray($text);
	        }
	        
	        if ($name != -1){
	            $options = " name =\"$name\"";
	        }

	        if ($id != -1){	        	
	            $options .= " id =\"$id\"";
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
	
	        $this->html = "<select" . $options . ">\n";
	
	        foreach($text as $i => $value) {
	            $attrSelected = "";
	            
	            if ($i == ($selected)){
	                $attrSelected = " selected";
	            }
	            	
	            $this->html .= "  <option" . $attrSelected . " value=\"$i\">$text[$i]</option>\n";
	        } 
	
	        $this->html .=  "</select>\n";
	        
	        return TRUE;
	    }
	    
	    /**
	     * the input tag must be between to form tags and it must contain the type, text, password, checkbox, radio submit, reset, file, hidden, image or button
	     *
	     * @access public
	     * @param (string[3], integer[3]. string[3]) [$myStrings][$myIntegers...][$myStrings]
	     * @return boolean TRUE
	     */ 
	    public function createInput($type = -1, $name = -1, $value = -1, $size = -1, $maxLength = -1, $checked, $title = -1, $id = -1, $class = -1, $disabled){
	    	
	        $options = "";
	        if ($type != -1){
	            $options = " type =\"$type\"";
	        }
	        
	        if ($name != -1){
	            $options .= " name =\"$name\"";
	        }
	        
	        if ($value != -1){
	            $options .= " value =\"$value\"";
	        }
	        
	        if ($size != -1){
	            $options .= " size =\"$size\"";
	        }
	        
	        if ($maxLength != -1){
	            $options .= " maxlength =\"$maxLength\"";
	        }
	        
	        if ($checked == TRUE){
	            $options .= " checked";
	        }
	        
	        if ($title != -1){
	            $options .= " title =\"$title\"";
	        }    
	            
	        if ($id != -1){
	            $options .= " id =\"$id\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	        
	        if ($disabled == TRUE){
	            $options .= " disabled";
	        } 	        
			unset($disabled);
	        $this->html = "<input" . $options . ">";
	        
	        return TRUE;
	    } 
	    
	    /**
	     * The text area tag specifies a multiple line text area field within the form that contains it. The NAME attribute is a required field and is used to identify the data for the field. The COLS attribute specifies the width in characters of the text area. The ROWS attribute specifies the number of lines the text area contains. The content is used as an initial value for the field. The field can be scrolled beyond the COLS and ROWS size to allow for larger amounts of text to be entered. The wrap attribute can have values of OFF, SOFT and HARD
	     *
	     * @access public
	     * @param (string[2], integer[2], string[2]) [$myStrings][$myIntegers...][$myStrings]
	     * @return boolean TRUE
	     */ 
	    function createTextArea($text, $id = -1, $name = -1, $cols = -1, $rows = -1, $wrap = -1, $class = -1, $disabled){
	    	
	        $options = "";
	        if ($id != -1){
	            $options = " id =\"$id\"";
	        }	        
	        
	        if ($name != -1){
	            $options .= " name =\"$name\"";
	        }
	        
	        if ($cols != -1){
	            $options .= " cols =\"$cols\"";
	        }    
	            
	        if ($rows != -1){
	            $options .= " rows =\"$rows\"";
	        }    
	            
	        if ($wrap != -1){
	            $options .= " wrap =\"$wrap\"";
	        }    
	            
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }    
	        
	        if ($disabled == TRUE){
	            $options .= " disabled";
	        } 	        
			unset($disabled);	        
	        $this->html = "<textarea " . $options . ">$text</textarea>\n";
	        
	        return TRUE;
	    } 	    	    
	       
	    /**
	     * Create a simple link
	     * 
	     * @access public
	     * @param (string[2], integer) [$myStrings...][$myInteger]
	     * @return boolean TRUE
	     */    
	    public function createSimpleLink($url, $text, $class = -1){
	    	
	        $optionClasse = "";
	        
	        if ($class != -1){
	        
	            $optionClasse = " class =\"$class\"";
	            
	        }
	
	        $this->html = "<a href =\"$url\"" . "$optionClasse>$text</a>";
	        
	        return TRUE;
	    } 
	    
	    /**
	     * Create a link. The <A HREF> tag is used to link pages together It must contain both parameteres
	     * 
	     * @access public
	     * @param (string[2], integer[2]) [$myStrings...][$myIntegers...]
	     * @return boolean TRUE
	     */     
	    public function createLink($url, $txtLinks, $action = -1, $id = -1, $class = -1){
	    	
	        $optionclasse = "";
	        
	        if($class != -1){
	            $optionclasse = " class=\"$class\"";
	        }
	        
	        if($action != -1){
	        	$this->html = "<a href=\"$url\" " . $action . $optionclasse . ">$txtLinks</a>";
	        }
	        else{
	            $this->html = "<a href=\"$url\" " . $optionclasse . ">$txtLinks</a>";
	        }
	        
	        return TRUE;
	    }
    
	    /**
	     * Create a link start. The <A HREF> tag is used to link pages together It must contain both parameteres
	     * 
	     * @access public
	     * @param (string, integer[2]) [$myString][$myIntegers...]
	     * @return boolean TRUE
	     */ 	    
	    public function createLinkStart($url, $action = -1, $class = -1){

	        $optionclasse = "" ;
	        
	        if($class != -1){
	            $optionclasse = " class=\"$class\"";
	        }
	        
	        if($action != -1){
	        	$this->html = "<a href=\"$url\" " . $action . $optionclasse .">";
	        }
	        else{
	            $this->html = "<a href=\"$url\" " . $optionclasse . ">";
	        }
	        
	        return TRUE;
	    }	        
    
	}    

?>