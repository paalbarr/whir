<?php
	
	$PHP4E = new PHP4E();
	$PHP4E->import("src.cl_codeman_php4e.interface.class_Forward");

	/**
	 * PHP4E_Forward
	 *  
	 * @author Pablo Albarran <pcesar@codeman.cl> 
 	 * @version 0.1
 	 * @package PHP4E Core
	 */

	class PHP4E_Forward implements Forward
	{
		private $forward;
		
	    /**
	     * Constructor for class PHP4E_Forward
	     */			
		function __construct($forward=""){
			
			$this->forward = $forward;
			$_SESSION["forward"] = $forward;

	    	return TRUE;
			
		}
		
	    /**
	     * Destructor for class PHP4E_Forward
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function getForward(){
			return $this->forward; 	
		}
		
		public function setForward($forward){
			$this->forward = $forward;	
		}	
		
		public function __forward(){
			return $_SESSION["forward"]; 	
		}		
		
		public function doForward($forward){
			self::setForward($forward);
			$_SESSION["forward"] = self::getForward(); 	
		}
		
		public function cleanForward(){
			$_SESSION["forward"] = ""; 	
		}
	}
?>
