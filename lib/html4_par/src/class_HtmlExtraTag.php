<?php

	/**
	 * HtmlExtraTag. This class generate the extra html objects and tags
	 * 
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 */
	
	class HtmlExtraTag{
		
	    public $html;
	    public $clasS;
	    private $closeDiv;
	    private $closeDl;
	    private $closeFieldSet;    	
	    
	    /**
	     * Constructor for class HtmlExtraTag
	     */	    
	    function __construct(){
	    	
		    $this->html = FALSE;
		    $this->clasS = FALSE;
		    $this->closeDiv = '</div>\n';
		    $this->closeDl = '</dl>\n';
		    $this->closeFieldSet = '</fieldset>\n';	    		    	
	    }

	    /**
	     * Destructor for class HtmlExtraTag
	     */		    
	    function __destruct(){
	    
	    	return TRUE;
	    	
	    }	    
	    
	    /**
	     * Create noscript tag
	     * 
	     * @access public
	     * @param (string) [$myString...]
	     * @return boolean TRUE
	     */	    
	    public function createNoScript($text){
	    	
	        $this->html = "<noscript>$text</noscript>\n";
	        
	        return TRUE;
	    }
	    
		/**
	     * The small text tag defines text that should be displayed in a smaller font than usual
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */    
	    public function createSmall($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<small" . $options . ">$text</small>";
	        
	        return TRUE;
	    }

		/**
	     * The strikethrough tag defines text that should be shown with a horizontal line through it
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */      
	    public function createStrike($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<strike" . $options . ">$text</strike>";
	        
	        return TRUE;
	    }

		/**
	     * The subscript tag defines text that should be displayed in a smaller font than usual, lower on the line than usual
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */      
	    public function createSub($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<sub" . $options . ">$text</sub>";
	        
	        return TRUE;
	    } 

		/**
	     * The superscript tag defines text that should be displayed in a smaller font than usual higher on the line than usual
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */      
	    public function createSup($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<sup" . $options . ">$text</sup>";
	        
	        return TRUE;
	    } 
   
		/**
	     * The underlined tag defines text that should be shown with a line underneath it
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */      
	    public function createUnderline($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<u" . $options . ">$text</u>";
	        
	        return TRUE;
	    } 
    
		/**
	     * The teletype tag defines text that should be shown in a fixed width font
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */     
	    public function createTeleType($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<tt" . $options . ">$text</tt>";
	        
	        return TRUE;
	    } 
    	 
		/**
	     * The ordered list tag introduces an ordered (numbered) list, which is made up of List Item (LI) tags the type of bullets are 1, a, i, A, I
	     * 
	     * @access public
	     * @param (integer[4], array) [$myIntegers...][$myArray]
	     * @return boolean TRUE
	     */	    
	    public function createOl($type = -1, $text = array(), $start = -1, $value = -1, $class = -1){
	
	        $options = "";
	        
	        if ($type != -1)
	            $options = " type =\"$type\"";
	            
	        if ($start != -1)
	            $options .= " start =\"$start\"";
	            
	        if ($value != -1)
	            $options .= " value =\"$value\"";
	            
	        if ($class != -1)
	            $options .= " class =\"$class\"";
	
	        $this->html = "<ol" . $options . ">\n";
	
	        for($i = 0 ; $i < sizeof($text) ; $i++){
	        	$this->html .= "  <li>$text[$i]\n";
	        }
	
	        $this->html = "</ol>\n";
	        
	        return TRUE;
	    } 
   
		/**
	     * The abbreviation tag defines an abbreviation. It is typically displayed just like normal text, but is used by automatic indexers
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */     
	    public function createAbbr($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<abbr" . $options . ">$text</abbr>";
	        
	        return TRUE;
	    } 
    
		/**
	     * The acronym tag defines an acronym. It is typically displayed just like normal text, but is used by automatic indexers
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */    
	    public function createAcronym($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<acronym" . $options . ">$text</acronym>";
	        
	        return TRUE;
	    }
    
		/**
	     * The address tag defines text that gives an address or other contact information. It is typically displayed in italics, slightly indented, and is used by automatic indexers
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */     
	    public function createAddress($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<address" . $options . ">$text</address>";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The big text tag defines text that should be displayed in a larger font than usual
	     *
	     * @access public
	     * @param (string, integer) [$mytext][$myInteger]
	     * @return boolean TRUE
	     */    
	    public function createBig($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<big" . $options . ">$text</big>";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The blink tag highlights the text by having it blink on and off
	     *
	     * @access public
	     * @param (string, integer) [$mytext][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createBlink($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<blink" . $options . ">$text</blink>";
	        
	        return TRUE;
	        
	    }	        	    	    	    	
		
	    /**
	     * The au tag defines text that names the author of a document. It is typically displayed just like normal text, but is used by automatic indexers
	     * 
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */	 
	    public function createAu($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<au" . $options . ">$text</au>";
	        
	        return TRUE;
	    } 

	    /**
	     * The author tag defines text that names the author of a document. It is typically displayed just like normal text, but is used by automatic indexers
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */	 
	    public function createAuthor($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<author" . $options . ">$text</author>";
	        
	        return TRUE;
	    }
    
	    /**
	     * The deleted text tag marks text that has been deleted, for example in a group authoring situation or a legal document
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createDel($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<del" . $options . ">$text</del>";
	        
	        return TRUE;
	    } 
        
	    /**
	     * The center tag defines text that should be centered
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */  
	    public function createCenter($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<center" . $options . ">$text</center>";
	        
	        return TRUE;
	    }
    
	    /**
	     * The citation tag defines text that cites a book or other work -- most browsers will display it in italics
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */ 
	    public function createCite($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<cite" . $options . ">$text</cite>";
	        
	        return TRUE;
	    } 
	    
	    /**
	     * The definition tag defines text that defines a term -- many browsers will display it in italics, though others will ignore it. It can be nested with other idiomatic or typographic tags but some browsers will respect only the innermost tag
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */	    
	    public function createDfn($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<dfn" . $options . ">".$text."</dfn>";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The embed element is used to embed a plugin into a document. The OBJECT tag can also be used to embed objects the loop parametre will be false if anything is set the play parametre will be false if anything is set the different quality are : Low, Auto Low, Auto High, High the scale parametre are : Default(show all), No border, Exact fit
	     *
	     * @access public
	     * @param (string, integer[6]) [$myString][$myIntegers]
	     * @return boolean TRUE
	     */	  
	    public function createEmbed($url, $width = -1, $height = -1, $loop = -1, $play = -1, $quality = -1, $scale = -1){
	    	
	        $options = "";
	        
	        if ($width != -1){
	            $options = " width =\"$width\"";
	        }
	        
	        if ($height != -1){
	            $options .= " height =\"$height\"";
	        }    
	        
	        if ($loop != -1){
	            $options .= " loop =\"$loop\"";
	        }    
	        
	        if ($play != -1){
	            $options .= " play =\"$play\"";
	        }    
	            
	        if ($quality != -1){
	            $options .= " quality =\"$quality\"";
	        }    
	            
	        if ($scale != -1){
	            $options .= " scale =\"$scale\"";
	        }
	
	        $this->html = "<embed src =\"$url\"".$options.">\n";
	      
	        return TRUE;
	    }
	    
  	    /**
	     * The inserted text tag marks text that has been inserted, for example in a group authoring situation or a legal document
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
		public function createIns($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }    
	       
	        $this->html = "<ins" . $options . ">$text</ins>";
	        
	        return TRUE;
	    }
	    
	    
	    /**
	     * The keyboard tag defines text that should be shown in a fixed width font. It can be nested with other idiomatic or typographic tags but some browsers will respect only the innermost tag
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    
	    public function createKbd($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html =  "<kbd" . $options . ">$text</kbd>";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The no break tag defines a block of text which will have no line breaks except those explicitly requested with BR or suggested with WOBR
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    
	    public function createNoBr($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	
	        $this->html = "<nobr" . $options . ">$text</nobr>";
	        
	        return TRUE;
	    } 
	    
	    /**
	     * Method to invert a text with the prams. rtl : right to left ltr : left to right
	     *
	     * @access public
	     * @param (string[4]) [$myStrings]
	     * @return boolean TRUE
	     */
	    public function createBdo($text, $direction = -1, $lang = -1, $class = -1){
	    	
	        $options = "";
	        
	        if ($direction != -1){
	            $options = " dir =\"$direction\"";
	        }
	        
	        if ($lang != -1){
	            $options .= " lang =\"$lang\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	
	        $this->html = "<bdo" . $options . ">$text</bdo>\n";
	        
	        return TRUE;
	    }

	    /**
	     * This element defines a table caption. The <caption> tag must be inserted immediately after the <table> tag. You can specify only one caption pertable. Usually the caption will be centered above the table.
	     *
	     * @access public
	     * @param (string[2]) [$myString]
	     * @return boolean TRUE
	     */
	    public function createCaption($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<caption" . $options . ">$text</caption>\n";
	        
	        return TRUE;
	    } 
    
	    /**
	     * Defines the attribute values for one or more columns in a table. You can only use this element inside a colgroup. Use this element when you want to specify different attribute values to a column inside a colgroup. Without a col element a column will inherit all its attribute values from the column group.
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createColGroup($span = -1, $width = array()){
	    	
	        $options = "";
	        
	        if ($span != -1){
	            $options = " span =\"$span\"";
	        }
	
	        $html = "<colgroup" . $options . ">\n" ;
	
	        for($i = 0 ; $i < sizeof($width) ; $i++){
	       		$html .=  "    <col width =\"$width[$i]\"></col>\n";
	        }
	
	        $html .= "</colgroup>\n";
	        
	        $this->html = $html;
	        
	        return TRUE;
	    } 
    
	    /**
	     * The <dd> tag defines the description of a term in a definition list.
	     *
	     * @access public
	     * @param (string) [$myString]
	     * @return boolean TRUE
	     */
	    public function createDd($text){
	    	
	        $this->html = "        <dd>$text</dd>\n";
	        
	        return TRUE;
	    }
    
	    /**
	     * The <dt> tag defines the start of a term in a definition list.
	     *
	     * @access public
	     * @param (string) [$myString]
	     * @return boolean TRUE
	     */
	    public function createDt($text){
	    	
	        $this->html = "    <dt>$text</dt>\n";
	        
	        return TRUE;
	    } 	    
    
	    /**
	     * The <dl> tag defines a definition list.
	     *
	     * @access public
	     * @param (string) [$myString]
	     * @return boolean TRUE
	     */
	    public function createDlStart($compact = -1){
	    	
	        $options = "";
	        
	        if ($compact != -1){
	            $options = " compact";
	        }
	
	        $this->html = "<dl" . $options . ">\n";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The fieldset element draws a box around its containing elements.
	     *
	     * @access public
	     * @param (string) [$myString]
	     * @return boolean TRUE
	     */
	    public function createFieldSetStart($class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<fieldset" . $options . ">\n";
	        
	        return TRUE;
	    } 
    
	    /**
	     * The method create a <pre> tag.
	     *
	     * @access public
	     * @param (string[2], integer) [$myStrings][$myInteger]
	     * @return boolean TRUE
	     */    
	    public function createPre($text, $class = -1, $width = -1){
	    	
	        $options = "";
	        
	        if ($width != -1){
	            $options = " width =\"$width\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	
	        $this->html = "<pre" . $options . ">$text</pre>\n";
	        
	        return TRUE;
	    }
    
	    /**
	     * The <q> tag defines the start of a short quotation.
	     *
	     * @access public
	     * @param (string[2]) [$myStrings]
	     * @return boolean TRUE
	     */  
	    public function createQ($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<q" . $options . ">$text</q>\n";
	        
	        return TRUE;
	    }
    
	    /**
	     * The strikethrough tag defines text that should be shown with a horizontal line through it
	     *
	     * @access public
	     * @param (string[2]) [$myStrings]
	     * @return boolean TRUE
	     */ 
	    public function createS($text, $class = -1){
	    	
	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<s" . $options . ">$text</s>\n";
	        
	        return TRUE;
	    }
    
	    /**
	     * Defines a variable
	     *
	     * @access public
	     * @param (string[2]) [$myStrings]
	     * @return boolean TRUE
	     */ 
	    public function createVar($text, $class = -1){
	    	
	        $options = "";
	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	
	        $this->html = "<var" . $options . ">$text</var>\n";
	        	    
	        return TRUE;
	    }
	    
	    /**
	     * The Java applet tag runs a Java applet referred to by a URL. applet-content consists of optional PARAM tags, ordinary text and markup to be displayed by browsers that cannot run Java applets, and a TEXTFLOW tag if no ordinary text and markup is included WARNING does not work with all the browser...
	     *
	     * @access public
	     * @param (string[3], interger[2], string[4]) [$myStrings][$myInteger][$myStrings]
	     * @return boolean TRUE
	     */ 
	    public function Applet($code = -1, $name = -1, $codeBase = -1, $width = -1, $height = -1, $title = -1, $param = array(), $paramData = array(), $class = -1){
	    	
	        $options = "";
	        
	        if ($code != -1){
	            $options = " code =\"$code\"";
	        }
	        
	        if ($name != -1){
	            $options .= " name =\"$name\"";
	        }    
	            
	        if ($codeBase != -1){
	            $options .= " codebase =\"$codeBase\"";
	        }    
	            
	        if ($width != -1){
	            $options .= " width =\"$width\"";
	        }    
	            
	        if ($height != -1){
	            $options .= " height =\"$height\"";
	        }    
	            
	        if ($title != -1){
	            $options .= " title =\"$title\"";
	        }
	            
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }    
	
	        $this->html = "<applet" . $options . ">\n";
	
	        for($i = 0 ; $i < sizeof($param) ; $i++){
	       		$this->html .= "  <param name =" . $param[$i] . " value =" . $paramData[$i] . ">\n";
	        }
	
	        $this->html .= "</applet>\n";
	        
	        return TRUE;
	    }
	    
	    /**
	     * The background sound tag identifies a .wav, .au, or .mid resource that will be played when the page is opened. The optional LOOP attribute will cause the resource to be played n times. LOOP="INFINITE" will cause the resource to be played continuously as long as the page is open WARNING works only with Internet Explorer
	     *
	     * @access public
	     * @param (string[2]) [$myStrings]
	     * @return boolean TRUE
	     */
	    public function BgSound($url = -1, $loop = -1){
	    	
	        $options = "" ;
	        
	        if ($url != -1){
	            $options = " src =\"$url\"";
	        }
	        
	        if ($loop != -1){
	            $options .= " loop =\"$loop\"";
	        }
	
	        $this->html = "<bgsound" . $options . ">";
	        
	        return TRUE;
	    } 	     	    	    	    		 	    		
	}
?>
