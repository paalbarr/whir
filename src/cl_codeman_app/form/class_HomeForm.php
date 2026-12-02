<?php

	$PHP4E = new PHP4E();
	$PHP4E->import("src.cl_codeman_php4e.core.class_PHP4E_Response");	

	class HomeForm{
		
	    /**
	     * Constructor for class HomeForm
	     */			
		function __construct(){

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class HomeForm
	     */
		function __destruct(){
			
			return TRUE;
			
		}	
		
		public function showPage(){
			
			$PHP4E_Response = new PHP4E_Response("Hello World!");
			$PHP4E_Response->doResponse();
			
		}	
		
		public function extention(){
			
			$PHP4E_Response = new PHP4E_Response("Hello Extention!");
			$PHP4E_Response->doResponse();
			
		}	
		
	}
?>
