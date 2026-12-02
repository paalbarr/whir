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
	    private $_char;
	    private $password;
	    private $size;
		
	    /**
	     * Constructor for class Password
	     */			
		function __construct($size){
			
	        if($chararray == NULL){
	            $this->_char = array('_','-','!','?','#','@'); // special chars
	            for($i=48; $i<58; $i++){
	                array_push($this->_char, chr($i)); // 0-9
	            }
	            for($i=65; $i<91; $i++){
	                array_push($this->_char, chr($i)); // A-Z
	            }    
	            for($i=97; $i<122; $i++){
	                array_push($this->_char, chr($i)); // a-z
	            }    
	            shuffle($this->_char);
	        }
	        
	        $this->size = $size;
	        
	        return TRUE;
			
		}
		
	    /**
	     * Destructor for class Password
	     */
		function __destruct(){
			
			return TRUE;
			
		}	    

	    public function getPassword()
	    {
	        $this->w = NULL;
	        $this->setl();
	
	        for($i=0; $i<$this->size; $i++){
	            $charnum = rand(0, count($this->_char));
	            $this->password .= $this->_char[$charnum];
	        }
	
	        return $this->password;
	    }

	}

?> 