<?php

	/**
	 * HtmlPage. This class generate the basic structure for a html document.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.2
	 */
	
	class HtmlPage{
		
	    public $pageTitle;   
	    public $styleClasses;   
	    public $javaScriptFiles; 
	    public $iconHref; 
	    public $borders;   
	    public $bgcolorBody;  
	    public $bgimage;   
	    public $leftmarginBody;  
	    public $topmarginBody;
	    public $marginwidthBody;  
	    public $marginheightBody; 
	    public $themeName;
	    public $html;

	    /**
	     * Constructor for class HtmlPage
	     */	 	    
	    function __construct($pageTitle, $styleClasses, $javaScriptFiles, $iconHref){
	    	
	    	$this->pageTitle = $pageTitle;   
	    	$this->styleClasses = $styleClasses;   
	    	$this->javaScriptFiles = $javaScriptFiles;  
	    	$this->iconHref = $iconHref;
	    	$this->borders = FALSE;   
	    	$this->bgcolorBody = '#FFFFFF';  
	    	$this->bgimage = FALSE;   
	    	$this->leftmarginBody = 0;  
	    	$this->topmarginBody = 0;
	    	$this->marginwidthBody = 0;  
	    	$this->marginheightBody = 0; 
	    	$this->themeName = FALSE;
	    	$this->html = FALSE;
	    		    	
	    }

	    /**
	     * Destructor for class HtmlPage
	     */	    
	    function __destruct(){
	    	
	    	return TRUE;
	    	
	    }
	
	    /**
	     * Open html
	     * 
	     * @access public
	     * @return boolean TRUE
	     */					 
		public function getOpenHtml(){
			
		    $code = "<html><head><title>".$this->pageTitle."</title><meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1'>";
		    $code .= '<link rel="icon" href="'.$this->iconHref.'" type="image/gif">';
	  		$code .= '<link rel="shortcut icon" href="'.$this->iconHref.'">';
	        
	       	if($this->styleClasses)
	       	{
	           foreach($this->styleClasses as $key => $data){
	            	$code .= '<link href="'.$data["path"].'" rel="stylesheet" type="text/css"';
	            	if($data["extra"]!=""){
	            		$code .= ' '.$data["extra"].'>';
	            	}
	            	else{
	            		$code .= '>';	
	            	}
	            }
	       	}	        
	       
	       	if($this->javaScriptFiles)
	       	{
	           for($nextScriptFile = 0, $numberOfScripts = count( $this->javaScriptFiles ) ; $nextScriptFile < $numberOfScripts ; $nextScriptFile++ )
	            {
	                $code .= "<script language='JavaScript' src='".$this->javaScriptFiles[$nextScriptFile]."'></script>";
	            }
	       	}
		  	$code .= "</head>";

			$this->html = $code;
			
			return TRUE;
		}
		
	    /**
	     * Generate css
	     * 
	     * @access public
	     * @return boolean TRUE
	     */					 
		public function generateStyleClasses(){
	        
	       	if($this->styleClasses)
	       	{
	           foreach($this->styleClasses as $key => $data){
	            	$code .= '<link href="'.$data["path"].'" rel="stylesheet" type="text/css"';
	            	if($data["extra"]!=""){
	            		$code .= ' '.$data["extra"].'>';
	            	}
	            	else{
	            		$code .= '>';	
	            	}
	            }
	       	}	
	       	
	       	$this->html = $code;
	       	
	       	return TRUE;
		}
	       	
	    /**
	     * Generate js
	     * 
	     * @access public
	     * @return boolean TRUE
	     */	       	
		public function generateJavaScriptFiles(){	       	        
	       
	       	if($this->javaScriptFiles)
	       	{
	           for($nextScriptFile = 0, $numberOfScripts = count( $this->javaScriptFiles ) ; $nextScriptFile < $numberOfScripts ; $nextScriptFile++ )
	            {
	                $code .= "<script language='JavaScript' src='".$this->javaScriptFiles[$nextScriptFile]."' defer='defer'></script>";
	            }
	       	}

			$this->html = $code;
			
			return TRUE;
		}		
		
	
		/**
		 * Close html
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */	
		public function getCloseHtml(){
			
			$this->html = '</html>';
			
			return TRUE;
		}
	
		/**
		 * Open body
		 * 
		 * @access public
		 * @return boolean TRUE
		 */	
		public function getOpenBody(){
			
	    	$code = "<body";
	    	
	        if ($this->bgcolorBody){ 
	        	$code .=" bgcolor='".$this->bgcolorBody."'";
	        }
	        
	        if ($this->bgimage){ 
	        	$code .=" background='".$this->bgimage."'";
	        }
	        	       
	        $code .=" leftmargin='".$this->leftmarginBody."'";
	        $code .=" topmargin='".$this->topmarginBody."'";
	        $code .=" marginwidth='".$this->marginwidthBody."'";
	        $code .=" marginheight='".$this->marginheightBody."'";
			$code .= ">";
			
			$this->html = $code;
			
			return TRUE;
		}
	
		/**
		 * Close body tag
		 * 
		 * @access public
		 * @return boolean TRUE  
		 */	
		public function getCloseBody(){
			
			$this->html = "</body>";
			
			return TRUE;
		}
	
		/**
		 * Execute a JScript
		 * 
		 * @access public
		 * @param (strings[3]) [$myStrings]
		 * @return boolean TRUE  
		 */	
		public function executeJavaScript($function, $language, $type){
			
	    	$code = "<script language=\"$language\" type=\"$type\">\n";
	    	$code .= $function;
	    	$code .= "</script>\n";
	    	
	    	$this->html = $code;
	    	
	    	return TRUE;
		}
		
	    /**
	     * Start the code compression
	     * 
	     * @access public
	     * @return void 
	     */			
		public function gzipHead()
		{
			ob_start();	
			
			return true;
		}
		
	    /**
	     * End the code compression
	     * 
	     * @access public
	     * @return void 
	     */			
		public function gzipFoot()
		{
			$cntacmp = ob_get_contents();
			ob_end_clean();
			$cntacmp = str_replace ( "\N", ' ', $cntacmp );
			$cntacmp = ereg_replace ( '[[:space:]]+', ' ', $cntacmp );
			ob_start ( "ob_gzHandler" );
			echo $cntacmp;
			ob_end_flush();	
			
			return true;			
		}
		
		public function compressHttp($_html){
			$_html = str_replace ( "\N", ' ', $_html );
			$_html = ereg_replace ( '[[:space:]]+', ' ', $_html );
			
			return $_html;
		}	
	}
?>