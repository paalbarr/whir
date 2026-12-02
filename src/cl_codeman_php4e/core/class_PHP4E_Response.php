<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import("src.cl_codeman_php4e.interface.class_Response");

	/**
	 * PHP4E_Response
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package PHP4E Core
	 */

	class PHP4E_Response implements Response
	{
		private $response;
		
	    /**
	     * Constructor for class PHP4E_Response
	     */			
		function __construct($response=""){
			
			$this->response = $response;

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E_Response
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function getResponse(){
			return $this->response;	
		}
		
		public function setResponse($response){
			$this->response = $response;	
		}
		
		public function doResponse(){
			echo $this->response;	
		}		
	}
?>