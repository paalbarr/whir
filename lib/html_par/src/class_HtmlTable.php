<?php

	/**
	 * HtmlTable. This class generate table
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 */

	class HtmlTable{
		
		private $html;
		private $tblEnd;
		private $tblEndLine;
		private $tblEndCell;
		
	    /**
	     * Constructor for class HtmlTable
	     */
	    function __construct(){

		    $this->html = FALSE;
		    $this->tblEnd = "</table>\n";
		    $this->tblEndLine = "</tr>\n";
		    $this->tblEndCell = "</td>\n";
	    }

	    /**
	     * Destructor for class HtmlTable
	     */
	    function __destruct(){

	    	return TRUE;

	    }	
	    
	    public function getHtml(){
	    	return $this->html;	
	    }	
	    
	    public function setHtml($html){
	    	$this->html = $html;	
	    }
	    
	    public function getTblEnd(){
	    	return $this->tblEnd;	
	    }	
	    
	    public function setTblEnd($html){
	    	$this->tblEnd = $html;	
	    }
	    
	    public function getTblEndLine(){
	    	return $this->tblEndLine;	
	    }	
	    
	    public function setTblEndLine($html){
	    	$this->tblEndLine = $html;	
	    }
	    
	    public function getTblEndCell(){
	    	return $this->tblEndCell;	
	    }	
	    
	    public function setTblEndCell($html){
	    	$this->tblEndCell = $html;	
	    }	    	    	    
	    
	    public function addHtml($html){
	    	$this->html .= $html;	
	    }	    
    
	    /**
	     * TblStart
	     *
	     * @access public
	     * @param (strings[7]) [$myStrings...]
	     * @return boolean TRUE
	     */    
	    public function TblStart ($id="listBar", $bordure = "1", $width = -1, $height = -1, $espCell = "2",
	        $rempCell = "4", $bordercolor = -1, $class = -1)
	    {
	        $optionClasse = "" ;
	        $optionWidth = "" ;
	        $optionHeight = "" ;
	        $optionId = "" ;
	        if ($bordercolor != -1)
	            $optionClasse .= " bordercolor =\"$bordercolor\"" ;
	        if ($class != -1)
	            $optionClasse .= " class =\"$class\"" ;
	        if ($width != -1)
	            $optionWidth = " width =\"$width\"" ;
	        if ($height != -1)
	            $optionHeight = " height =\"$height\"" ;
	        if ($id != -1)
	            $optionId = " id =\"$id\"" ;	            
	
	        $this->addHtml("<table border =\"$bordure\"" . " cellspacing =\"$espCell\" cellpadding =\"$rempCell\" "
	         . $optionWidth . $optionHeight . $optionClasse . $optionId . ">\n");
	         
	    } 
	    
	    /**
	     * TblStartLine
	     *
	     * @access public
	     * @param (strings[4]) [$myStrings...]
	     * @return boolean TRUE
	     */ 
	    public function TblStartLine($id = -1, $align = -1, $bg = -1, $action = -1, $class = -1)
	    {
	        $optionClasse = "" ;
	        switch ($align) {
	            case "bottom" :
	                $optionClasse .= " valign =\"$align\"" ;
	                break ;
	            case "top" :
	                $optionClasse .= " valign =\"$align\"" ;
	                break ;
	            case "left" :
	                $optionClasse .= " align =\"$align\"" ;
	                break ;
	            case "right" :
	                $optionClasse .= " align =\"$align\"" ;
	                break ;
	            case "center" :
	                $optionClasse .= " align =\"$align\"" ;
	                break ;
	        }
	        // choose between the background image or color
	        if ($bg != -1)
	        {
	            if ($bg[0] != "#")
	                $optionClasse .= " background =\"$bg\"" ;
	            else
	                $optionClasse .= " bgcolor =\"$bg\"" ;
	        }
	        if ($class != -1){
	            $optionClasse .= " class =\"$class\"" ;
	        }
	        
	        if ($id != -1){
	        	$optionClasse .= " id =\"$id\"" ;
	        }
	
	        if($action != -1){
	            $this->addHtml("<tr" . $optionClasse . " " . $action . ">\n");
	        }
	        else{
	        	$this->addHtml("<tr" . $optionClasse . ">\n");
	        }
	                
	    }
	    
	    /**
	     * TblEntete
	     *
	     * @access public
	     * @param (strings[4]) [$myStrings...]
	     * @return boolean TRUE
	     */ 
	    public function TblEntete($content, $bg = -1, $nbLig = 1, $nbCol = 1)
	    {
	        if ($bg != -1){
	            $optionClasse = " background =\"$bg\"" ;
	        }
	        
	        $this->addHtml("<th" . $optionClasse . " rowspan =\"$nbLig\" colspan =\"$nbCol\">$content</th>\n");
	        
	    }
	    
	    /**
	     * TblStartCell
	     *
	     * @access public
	     * @param (strings[7]) [$myStrings...]
	     * @return boolean TRUE
	     */ 
	    public function TblStartCell($width = -1, $height = -1, $bg = -1, $align = -1, $nbLig = -1, $nbCol = -1, $class = -1)
	    {
	        $optionClasse = "" ;
	        if ($width != -1)
	            $optionClasse = " width =\"$width\"" ;
	        if ($height != -1)
	            $optionClasse .= " height =\"$height\"" ;
	        // choose between the background image or color
	        if ($bg != -1) {
	            if ($bg[0] != "#")
	                $optionClasse .= " background =\"$bg\"" ;
	            else
	                $optionClasse .= " bgcolor =\"$bg\"" ;
	        } 
	
	        if ($align != -1) {
	            switch ($align) {
	                case "center" :
	                    $optionClasse .= " align =\"$align\"" ;
	                    break ;
	                case "bottom" :
	                    $optionClasse .= " valign =\"$align\"" ;
	                    break ;
	                case "top" :
	                    $optionClasse .= " valign =\"$align\"" ;
	                    break ;
	                case "left" :
	                    $optionClasse .= " align =\"$align\"" ;
	                    break ;
	                case "right" :
	                    $optionClasse .= " align =\"$align\"" ;
	            } 
	        } 
	        if ($nbLig != -1)
	            $optionClasse .= " rowspan =\"$nbLig\"" ;
	        if ($nbCol != -1)
	            $optionClasse .= " colspan =\"$nbCol\"" ;
	        if ($class != -1)
	            $optionClasse .= " class =\"$class\"" ;
	       	$this->addHtml("<td" . $optionClasse . ">");
	       	
	    } 

	    /**
	     * TblCell
	     *
	     * @access public
	     * @param (strings[8]) [$myStrings...]
	     * @return boolean TRUE
	     */ 
	    public function TblCell($contenu, $width = -1, $height = -1, $bg = -1, $align = -1, $nbLig = -1, $nbCol = -1, $class = -1, $onClick = -1, $style = -1)
	    {
	        $options = "" ;
	        $optionClasse = "" ;
	        // choose between the background image or color
	        if ($bg != -1) {
	            if ($bg[0] != "#")
	                $optionClasse .= " background =\"$bg\"" ;
	            else
	                $optionClasse .= " bgcolor =\"$bg\"" ;
	        } 
	
	        switch ($align) {
	            case "bottom" :
	                $options .= " valign =\"$align\"" ;
	                break ;
	            case "top" :
	                $options .= " valign =\"$align\"" ;
	                break ;
	            case "left" :
	                $options .= " align =\"$align\"" ;
	                break ;
	            case "right" :
	                $options .= " align =\"$align\"" ;
	                break ;
	            case "center" :
	                $options .= " align =\"$align\"" ;
	                break ;
	        }
	        if ($width != -1)
	            $options .= " width =\"$width\"" ;
	        if ($height != -1)
	            $options .= " height =\"$height\"" ;
	        if ($class != -1)
	            $options .= " class =\"$class\"" ;
	        if ($onClick != -1)
	            $options .= " onClick =\"$onClick\"" ;
	        if ($style != -1)
	            $options .= " style =\"$style\"" ;   	                        
	        if ($nbLig != -1)
	            $options .= " rowspan =\"$nbLig\"" ;
	        if ($nbCol != -1)
	            $options .= " colspan =\"$nbCol\"" ;
	
	        $this->addHtml("   <td$options>$contenu</td>\n");
	        
	    }	
    
	}

?>