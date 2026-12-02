<?php

	/**
	 * Network. This class contain methods for networking.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */
	 
	 class Network{
	 	
	    /**
	     * Constructor for class Network
	     */			
		function __construct(){
			
			return TRUE;
			
		}
		
	    /**
	     * Destructor for class Network
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		/**
		 * Get client IP
		 * 
		 * @access public
		 * @return string [$clientIp]
		 */					
		public function getIp()
		{
			if ( isset ( $_SERVER ['HTTP_X_FORWARDED_FOR'] ) ) 
			{	
				$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];	
			}	
				elseif ( isset ( $_SERVER['HTTP_VIA'] ) ) 
				{	
					$ip = $_SERVER['HTTP_VIA'];	
				}
	
				elseif ( isset ( $_SERVER['REMOTE_ADDR'] ) ) 
				{	
					$ip = $_SERVER['REMOTE_ADDR'];	
				}
	
			else
			{	
				$ip = "DESCONOCIDA";
			}
	
			return $ip;
		}		
		
	 }
?>
