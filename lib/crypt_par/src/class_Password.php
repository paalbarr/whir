<?php

	/**
	 * Password. This class generate a secure password.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */

	class Password
	{
	    private $wc;
	    private $w;
	    private $l;
	    private $minl;
	    private $maxl;
		
	    /**
	     * Constructor for class Password
	     */			
		function __construct($min, $max, $chararray=NULL){
			
	        if($chararray == NULL){
	            $this->wc = array('_','-'); // special chars
	            for($i=48; $i<58; $i++){
	                array_push($this->wc, chr($i)); // 0-9
	            }
	            for($i=65; $i<91; $i++){
	                array_push($this->wc, chr($i)); // A-Z
	            }    
	            for($i=97; $i<122; $i++){
	                array_push($this->wc, chr($i)); // a-z
	            }    
	            shuffle($this->wc);
	        }
	        else{ 
	        	$this->wc = $chararray; 
	        }
	
	        $this->minl = $min;
	        $this->maxl = $max;
	        
	        return TRUE;
			
		}
		
	    /**
	     * Destructor for class Password
	     */
		function __destruct(){
			
			return TRUE;
			
		}	    
	    
	    public function setl(){ 
	    	$this->l = rand($this->minl, $this->maxl); 
	    }
	
	    public function setMin($min){ 
	    	$this->minl = $min; 
	    }
	
	    public function setMax($max){ 
	    	$this->maxl = $max; 
	    }

	    public function getw()
	    {
	        $this->w = NULL;
	        $this->setl();
	
	        for($i=0; $i<$this->l; $i++){
	            $charnum = rand(0, count($this->wc));
	            $this->w .= $this->wc[$charnum];
	        }
	
	        return $this->w;
	    }
	
	    /** 
	     * Convert all applicable characters to HTML entities
	     * 
	     * @access public
	     * @return string
	     */		
	    public function getwww(){
	        return (htmlentities($this->getw()));
	    }
	}

?> 