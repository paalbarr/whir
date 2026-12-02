<?php

	/**
	 * HtmlBasicTag. This class generate basic html objects and tags
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 */

	class HtmlBasicTag{

	    public $html;
	    public $clasS;
	    public $closeForm;
	    public $closeFont;
	    public $closeFrameSet;

	    /**
	     * Constructor for class HtmlBasicTag
	     */
	    function __construct(){

		    $this->html = FALSE;
		    $this->clasS = FALSE;
		    $this->closeForm = "</form>\n";
		    $this->closeLink = "</a>";
		    $this->closeFont = "</font>\n";
		    $this->closeFrameSet = "</frameset>\n";
		    $this->closeDiv = "</div>\n";
	    }

	    /**
	     * Destructor for class HtmlBasicTag
	     */
	    function __destruct(){

	    	return TRUE;

	    }

	    /**
	     * Open form
	     *
	     * @access public
	     * @param array $form
	     * @return boolean
	     */
	    public function openForm($form){
	        $openForm = '<form';

	        if(IsSet($form['name']))    $openForm.= ' name="'.$form['name'].'"';
	        if(IsSet($form['action']))  $openForm.= ' action="'.$form['action'].'"';
	        if(IsSet($form['method']))  $openForm.= ' method="'.$form['method'].'"';
	        if(IsSet($form['target']))  $openForm.= ' target="'.$form['target'].'"';
	        if(IsSet($form['enctype'])) $openForm.= ' enctype="'.$form['enctype'].'"';
	        if(IsSet($form['class'])) $openForm.= ' class="'.$form['class'].'"';

	        $openForm.= '>';

	        $this->html = $openForm;

	        return TRUE;
	    }

	    /**
	     * Create span
	     *
	     * @access public
	     * @param (strings[3]) [$myStrings...]
	     * @return boolean TRUE
	     */
	    public function createSpan($text, $id = -1, $style = -1, $class = -1){

	        $options = "" ;
	        if ($style != -1)
	            $options = " style =\"$style\"";
	        if ($class != -1)
	            $options .= " class =\"$class\"";
	        if ($id != -1)
	            $options .= " id =\"$id\"";	            

	        $this->html = "<span" . $options . ">$text</span>\n";

	        return TRUE;
	    }

	    /**
	     * Create blockquote
	     *
	     * @access public
	     * @param (strings[2]) [$myStrings...]
	     * @return boolean TRUE
	     */
	    public function createBlockQuote($text, $class = -1){

	        $options = "";
	        if ($class != -1)
	            $options = " class =\"$class\"";

	        $this->html = "<blockquote" . $options . ">\n<p>$text</p>\n</blockquote>\n";

	        return TRUE;
	    }

	    /**
	     * Create sample tag
	     *
	     * @access public
	     * @param (strings[8]) [$myStrings...]
	     * @return boolean TRUE
	     */
	    public function createSample($text, $class = -1){

	        $options = "";
	        if ($class != -1)
	            $options = " class =\"$class\"";

	        $this->html = "<samp" . $options . ">$text</samp>\n";

	        return TRUE;
	    }

	    /**
	     * Create label tag
	     *
	     * @access public
	     * @param (strings[3]) [$myStrings...]
	     * @return boolean TRUE
	     */
	   public function createLabel($text, $for, $class = -1){
	        $options = "";	        
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }        

	        $this->html = "<label for=\"$for\" " . $options . ">$text</label>\n";

	        return TRUE;
	    }

	    /**
	     * Create legend tag
	     *
	     * @access public
	     * @param (strings[3]) [$myStrings...]
	     * @return boolean TRUE
	     */
	    public function createLegend($text, $align = -1, $class = -1, $id = -1){

	        $options = "" ;
	        if ($align != -1){
	            $options = " align =\"$align\"";
	        }

	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }
	        
	        if ($id != -1){
	            $options .= " id =\"$id\"";
	        }	        

	        $this->html = "<legend" . $options . ">$text</legend>\n";

	        return TRUE;
	    }

	    /**
	     * Create paragraph tag
	     *
	     * @access public
	     * @param (string[2]) [$myStrings...]
	     * @return boolean TRUE
	     */
	    public function createParagraph($text, $class = -1, $align = -1){

	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }
	        
	        if ($align != -1){
	            $options = " align =\"$align\"";
	        }	        

	        $this->html = "<p" . $options . ">$text</p>\n";

	        return TRUE;
	    }



	    /**
	     * Create a comment. The comment tag includes the actual comment text
	     *
	     * @access public
	     * @param (string) [$myString]
	     * @return boolean TRUE
	     */
	    public function createComment($text){

	        $this->html = "<!-- $text -->\n";

	        return TRUE;

	    }

		/**
	     * Create a bold text
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createBold($text, $class = -1){

	        $optionclasse = "";

	        if($class != -1){
	            $optionclasse = " class=\"$class\"";
	        }

	        $this->html = "<b " . $optionclasse . ">$text</b>" ;

	        return TRUE;
	    }

		/**
	     * To do a line return
	     *
	     * @access public
	     * @param (integer) [$myInteger]
	     * @return boolean TRUE
	     */
	    public function createBr($nbr = -1){

	        if($nbr != -1){
	                for($i = 0 ; $i < $nbr; $i++){
	                	$this->html .= "<br>";
	                }
	        }
	        else{
	            $this->html = "<br>";
	        }

	        return TRUE;
	    }

		/**
	     * The horizontal rule tag causes a horizontal line to be drawn across the screen. There is no </HR> tag
	     *
	     * @access public
	     * @param (integer[6]) [$myIntegers...]
	     * @return boolean TRUE
	     */
	    public function createHr($align = -1, $width = -1, $size = -1, $shade = -1, $color = -1, $class = -1){

	        $options = "" ;
	        if ($align != -1)
	            $options = "align =\"$align\"" ;
	        if ($size != -1)
	            $options .= " size =\"$size\"" ;
	        if ($width != -1)
	            $options .= " width =\"$width\"" ;
	        if ($shade == 1)
	            $options .= " noshade" ;
	        if ($color != -1)
	            $options .= " color =\"$color\"" ;
	        if ($class != -1)
	            $options .= " class =\"$class\"" ;

	        echo "<hr " . $options . ">\n" ;
	    }

		/**
	     * The italic tag defines text that should be shown in italics
	     *
	     * @access public
	     * @param (string) [$myString...]
	     * @return boolean TRUE
	     */
	    public function createItalic($text){

	        $this->html = "<i>$text</i>";

	        return TRUE;
	    }

		/**
	     * The unordered list tag introduces an unordered (bulleted) list, which is made up of List Item (LI) tags
	     *
	     * @access public
	     * @param (integer[3], array) [$myIntegers...][$myArray]
	     * @return boolean TRUE
	     */
	    public function createUl($type = -1, $text = array(), $value = -1, $class = -1){

	        $options = "";

	        if ($type != -1)
	            $options = " type =\"$type\"";

	        if ($value != -1)
	            $options .= " value =\"$value\"";

	        if ($class != -1)
	            $options .= " class =\"$class\"";

	        $this->html = "<ul" . $options . ">\n";

	        for($i = 0 ; $i < sizeof($text) ; $i++){
	        	$this->html .= "  <li>$text[$i]\n";
	        }

	        $this->html .= "</ul>\n";

	        return TRUE;
	    }

		/**
	     * The strong tag defines text that should be strongly emphasized -- most browsers will display it in boldface
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createStrong($text, $class = -1){

	        $options = "";
	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }

	        $this->html = "<strong" . $options . ">$text</strong>";

	        return TRUE;
	    }

		/**
	     * The meta tag, which is only valid in a HEAD section, declares HTTP meta name/value pairs that are associated with the HTML document. These are used to extend the HTTP header information returned by the HTTP server. The support of the meta information is HTTP server specific. If a name attribute is not specified the HTTP-EQUIV attribute is used as the name. This tag can also be used to trigger client side behaviour
	     *
	     * @access public
	     * @param (array[2], integer[5]) [$myArrays...][$myIntegers...]
	     * @return boolean TRUE
	     */
	    public function createMeta($author = -1, $keywords = array(), $descr = -1, $lang = -1, $robots = -1, $reply = -1, $httpequiv = array()){

	        $text = "";

	        if ($author != -1)
	            $this->html .= "<meta name =\"author\" content =\"$author\">\n";

	        if ($descr != -1)
	            $this->html .= "<meta name =\"description\" content =\"$descr\">\n";

	        if ($lang != -1)
	            $this->html .= "<meta name =\"language\" content =\"$lang\">\n";

	        if ($robots != -1)
	            $this->html .= "<meta name =\"robots\" content =\"$robots\">\n";

	        if ($reply != -1)
	            $this->html .= "<meta name =\"reply-to\" content =\"$reply\">\n";

	        if ($httpequiv[0] != -1)
	            $this->html .= "<meta http-equiv =\"refresh\" content =\"$httpequiv[0] ;  url = $httpequiv[1]\">\n";

	        if (sizeof($keywords) != 0) {

	            for($i = 0 ; $i < sizeof($keywords) ; $i++){
	            	$text .= $keywords[$i] . " ";
	            }

	            $this->html .= "<meta name =\"keywords\" content =\"$text\">\n";
	        }

	        return TRUE;
	    }

		/**
	     * These escape sequences are used to enter characters such as <, >, &, and " into HTML documents
	     *
	     * @access public
	     * @param (integer) [$myInteger]
	     * @return boolean TRUE
	     */
	    public function createSpace($nbr = -1){

	        if($nbr != -1){
	            for($i = 0 ; $i < $nbr; $i++){
	            	$this->html .= "&nbsp;";
	            }
	       	}
	        else{
	            $this->html = "&nbsp;";
	        }

	        return TRUE;
	    }

	    /**
	     * The font tag defines text with a smaller or larger font than usual. The normal font size corresponds to 3; smaller values of number will produce a smaller font, and larger values of number will produce a larger font the diferent fonts are : Times, Arial, Courier, Verdana, Geneva and Georgia
	     *
	     * @access public
	     * @param (string[3], integer) [$myStrings][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createFont($text, $face = -1, $color = -1, $size = -1, $class = -1){

	        $options = "";

	        if ($face != -1) {
	            switch ($face) {
	                case "Times" :
	                    $options = " face =\"Times New Roman, Times, serif\"";
	                    break;
	                case "Arial" :
	                    $options = " face =\"Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Courier" :
	                    $options = " face =\"Courier New, Courier, mono\"";
	                    break;
	                case "Georgia" :
	                    $options = " face =\"Georgia, Times New Roman, Times, serif\"";
	                    break;
	                case "Verdana" :
	                    $options = " face =\"Verdana, Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Geneva" :
	                    $options = " face =\"Geneva, Arial, Helvetica, sans-serif\"";
	                    break ;
	            }
	        }

	        if ($color != -1){
	            $options .= " color =\"$color\"";
	        }

	        if ($size != -1){
	            $options .= " size =\"$size\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }	        

	        $this->html = "<font" . $options . ">$text</font>";

	        return TRUE;
	    }

	    /**
	     * The FontStart tag defines text with a smaller or larger font than usual. The normal font size corresponds to 3; smaller values of number will produce a smaller font, and larger values of number will produce a larger font the diferent fonts are : Times, Arial, Courier, Verdana, Geneva and Georgia you can pass the text after the FrontStart tag.
	     *
	     * @access public
	     * @param (string[2], integer) [$myStrings][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createFontStart($face = -1, $color = -1, $size = -1, $class = -1){

	        $options = "";

	        if ($face != -1) {
	            switch ($face) {
	                case "Times" :
	                    $options = " face =\"Times New Roman, Times, serif\"";
	                    break;
	                case "Arial" :
	                    $options = " face =\"Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Courier" :
	                    $options = " face =\"Courier New, Courier, mono\"";
	                    break;
	                case "Georgia" :
	                    $options = " face =\"Georgia, Times New Roman, Times, serif\"";
	                    break;
	                case "Verdana" :
	                    $options = " face =\"Verdana, Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Geneva" :
	                    $options = " face =\"Geneva, Arial, Helvetica, sans-serif\"";
	                    break;
	            }
	        }

	        if ($color != -1){
	            $options .= " color =\"$color\"";
	        }

	        if ($size != -1){
	            $options .= " size =\"$size\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }	        

	        $this->html = "<font" . $options . ">";

	        return TRUE;
	    }

    	/**
     	 * The base font tag defines the base that relative FONT changes are based on. (Default is 3.) WARNING this tag as to be put in the head section
     	 *
	     * @access public
	     * @param (string, integer[3]) [$myString][$myIntegers]
	     * @return boolean TRUE
     	 */
    	public function createBaseFont($text, $face = -1, $color = -1, $size = -1){

        	$options = "";

        	if ($face != -1) {
            	switch ($face) {
                	case "Times" :
                    	$options = " face =\"Times New Roman, Times, serif\"";
                    	break;
	                case "Arial" :
	                    $options = " face =\"Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Courier" :
	                    $options = " face =\"Courier New, Courier, mono\"";
	                    break;
	                case "Georgia" :
	                    $options = " face =\"Georgia, Times New Roman, Times, serif\"";
	                    break;
	                case "Verdana" :
	                    $options = " face =\"Verdana, Arial, Helvetica, sans-serif\"";
	                    break;
	                case "Geneva" :
	                    $options = " face =\"Geneva, Arial, Helvetica, sans-serif\"";
	                    break;
	            }
	        }

	        if ($color != -1){
	            $options .= " color =\"$color\"";
	        }

	        if ($size != -1){
	            $options .= " size =\"$size\"";
	        }

	        $this->html = "<basefont" . $options . ">$text\n";

	        return TRUE;
    	}

	    /**
	     * The heading tag defines a level heading. It is typically shown in a very large bold font with several blank lines around it
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createH($text, $size = -1){

	        $attrSize = "";

	        if ($size != -1){
	            $attrSize = $size;
	        }

	        $this->html = "<H$attrSize>$text</H$attrSize>";

	        return TRUE;
	    }

	    /**
	     * The map tag defines a client side image map It gives a name to a collection of AREA tags that are superimposed over an inline image to connect user clicks with URLs the different shape for the area are : rect, circle, poly and the target are : _self, _blank, _parent, _top
	     *
	     * @access public
	     * @param (string[7], integer) [$myStrings][$myInteger][$myStrings]
	     * @return boolean TRUE
	     */
	    public function createMap($name, $shape = -1, $coords = -1, $url = -1, $alt = -1, $title = -1, $target = -1, $class = -1){

	        $options = "";
	        if ($shape != -1)
	            $options = " shape =\"$shape\"";
	        if ($coords != -1)
	            $options .= " coords =\"$coords\"";
	        if ($url != -1)
	            $options .= " href =\"$url\"";
	        if ($alt != -1)
	            $options .= " alt =\"$alt\"";
	        if ($title != -1)
	            $options .= " title =\"$title\"";
	        if ($target != -1)
	            $options .= " target =\"$target\"";
	        if ($class != -1)
	            $options .= " class =\"$class\"";

	        $this->html = "<map name =\"$name\">\n";

	        $this->html .= "  <area" . $options . ">";

	        $this->html .= "</map>\n";

	        return TRUE;
	    }

	    /**
	     * The base tag, which is valid only in the HEAD section, defines the base address of an HTML document, which is used to determine the full address of relative URL"s that appear in the document. The typical use for this is to move an HTML document to another site without moving all the images and related documents with it: the base URL can be set to the directory where those images and documents remain. The "default target" will become the target for all links unless specified explicitly the different target are : _parent, _top, _self, _blank
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createBase($url, $target = -1)
	    {
	        $options = "";
	        if ($target != -1){
	            $options = " targets =\"$target\"";
	        }

	        $this->html = "<base href =\"$url\"" . $options . ">\n";

	        return TRUE;
	    }

	    /**
	     * The code tag defines text that should be shown in a fixed width font. It can be nested with other idiomatic or typographic tags but some browsers will respect only the innermost tag. Many browsers use the same font for the KBD, SAMP, TT and CODE tags. For many lines of fixed width text, with the line breaks and other whitespace specified by the page author, use the PRE tag
	     *
	     * @access public
	     * @param (string, integer) [$myString][$myInteger]
	     * @return boolean TRUE
	     */
	    public function createCode($text, $class = -1){

	        $options = "";

	        if ($class != -1){
	            $options = " class =\"$class\"";
	        }

	        $this->html = "<code" . $options . ">$text</code>";

	        return TRUE;
	    }

	    /**
	     * The NOFRAMES tag specifies HTML that can be used by browsers that do not support frames. Everything between the start and end tag is ignored by browsers that understand frames should be put before the <body> tag
	     *
	     * @access public
	     * @return boolean TRUE
	     */
	    public function createNoFrame(){

	        $this->html = "<noframe>\n";

	        return TRUE;
	    }

	    /**
	     * Method to close the <NOFRAME> tag should be put after the closed </body> tag
	     *
	     * @access public
	     * @return boolean TRUE
	     */
	    public function createNoFrameEnd(){

	        $this->html = "</noframe>\n";

	        return TRUE;
	    }

	    /**
	     * Method to open a div tag to align or put classes
	     *
	     * @access public
	     * @param (string[2]) [$myStrings]
	     * @return boolean TRUE
	     */

	    public function createDiv($align = -1, $display = -1, $id = -1, $class = -1){

	        $options = "" ;

	        if ($align != -1){
	            $options .= " align =\"$align\"";
	        }

	        if ($display != -1){
	            $options .= " display =\"$display\"";
	        }
	        
	        if ($id != -1){
	            $options .= " id =\"$id\"";
	        }
	        
	        if ($class != -1){
	            $options .= " class =\"$class\"";
	        }	        	        

	        $this->html = "<div" . $options . ">\n";
	        return TRUE;
	    }

	    /**
	     * Define the Frame and frameset tag to create multiple pages the scrolling  param must 'YES', 'NO', 'AUTO'
	     *
	     * @access public
	     * @param (strings[2], integer[6], string[2]) [$myStrings][$myIntegers][$myStrings]
	     * @return boolean TRUE
	     */
	    public function createIframe($url, $align = -1, $frameborder = -1, $width = -1, $height = -1, $longdesc = -1, $marginheight = -1, $marginwidth = -1, $name = -1, $scroll = -1){

	     	$options = "" ;

		    if($align != -1){
		       $options = " align =\"$align\"";
		    }

		    if($frameborder != -1){
		       $options .= " frameborder =\"$frameborder\"";
		    }

		    if($width != -1){
		       $options .= " width =\"$width\"";
		    }

		    if($height != -1){
		       $options .= " height =\"$height\"";
		    }

		    if($longdesc != -1){
		       $options .= " longdesc =\"$longdesc\"";
	    	}

		    if($marginheight != -1){
		       $options .= " marginheight =\"$marginheight\"";
		    }

		    if($marginwidth != -1){
		       $options .= " marginwidth =\"$marginwidth\"";
		    }

		    if($name != -1){
		       $options .= " name =\"$name\"";
		    }

		    if($scroll != -1){
		       $options .= " scrolling =\"$scroll\"";
		    }

			$this->html = "<iframe src=\"$url\"" . $options . "></iframe>\n" ;

	    }

	    /**
	     * The framesetCols tag define a new set of frame sort by collone
	     *
	     * @access public
	     * @param (integer) [$myInteger]
	     * @return boolean TRUE
	     */
	    public function createFrameSetCols($cols = array()){

			if($cols != -1){

		    	$code = "<frameset cols =\"";

		        for($i=0 ; $i<sizeof($cols) ; $i++){

		        	if($i == sizeof($cols)-1){
		            	$code .= $cols[$i];
		        	}
		            else{
		                $code .= $cols[$i] . ", ";
		            }
		        }

				$code .= "\">\n";

	    	}

	    	$this->html = $code;

	    	return TRUE;

	    }

	    /**
	     * The framesetrows tag define a new set of frame sort by rows
	     *
	     * @access public
	     * @param (integer) [$myInteger]
	     * @return boolean TRUE
	     */
	    public function createFrameSetRows($rows = array()){

		     if($rows != -1)
		     {
		        $code = "<frameset rows =\"";
		        for($i=0 ; $i<sizeof($rows) ; $i++){

					if($i == sizeof($rows)-1){
		            	$code .= $rows[$i];
					}
		            else{
		                $code .= $rows[$i] . ", " ;
		            }
		        }

		        $code .= "\">\n" ;

		     }

		     $this->html =$code;

		     return TRUE;
	    }

	    /**
	     * The frame tag to define the page to load
	     *
	     * @access public
	     * @param (string[4],integer[4]) [$myStrings][$myIntegers]
	     * @return boolean TRUE
	     */
	    public function createFrame($url, $name = -1, $noresize = -1, $scrolling = -1, $frameborder = -1, $longdesc = -1,$marginheight = -1, $marginwidth = -1){

		    $options = "";

		    if($name != -1){
		       $options = " name =\"$name\"";
		    }

		    if($noresize != -1){
		       $options .= " noresize";
		    }

		    if($scrolling != -1){
		       $options .= " scrolling =\"$scrolling\"";
		    }

		    if($frameborder != -1){
		       $options .= " frameborder =\"$frameborder\"";
		    }

		    if($longdesc != -1){
		       $options .= " longdesc =\"$longdesc\"";
		    }

		    if($marginheight != -1){
		       $options .= " marginheight =\"$marginheight\"";
		    }

		    if($marginwidth != -1){
		       $options .= " marginwidth =\"$marginwidth\"";
		    }

			$this->html = "<frame src =\"$url\"" . $options . ">\n";

			return TRUE;
	    }

}
