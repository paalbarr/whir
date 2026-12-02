<?php
/*
 * Created on Nov 14, 2012
 *
 * This is a example class
 */
 
 	 class HomeForm{
	 
	    /**
	     * Constructor for class
	     */			
		function __construct(){

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class
	     */
		function __destruct(){
			
			return TRUE;
			
		}
 
 		public function showPage(){
 			$PHP4E_Response = new PHP4E_Response();
 			$PHP4E_Response->setResponse("IN: Hello World!<br/>");
 			$PHP4E_Response->doResponse();
 		}
 		
 		public function extension(){
 			$PHP4E_Response = new PHP4E_Response();
 			$PHP4E_Response->setResponse("OUT: Chao!<br/>");
 			$PHP4E_Response->doResponse();
 		}
 	
 	}
 		
?>
