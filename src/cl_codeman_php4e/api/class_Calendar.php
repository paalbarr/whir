<?php

	/**
	 * Calendar. This package manage date formats.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */
	 
	 class Calendar{
	 	
	    /**
	     * Constructor for class Date
	     */			
		function __construct(){
			
			return TRUE;
			
		}
		
	    /**
	     * Destructor for class Date
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
	    /**
	     * Get date in long english format
	     * 
	     * @access public
	     * @return date
	     */			
		public function getTextDateEng(){
		
			$myDate = date ( "l dS of F Y" );	
			
			return $myDate;
		}
		
	    /**
	     * Get date in long spanish format
	     * 
	     * @access public
	     * @return date
	     */			
		public function getTextDateEsp(){
			
			$today = $this->getServerDayEsp();
			$number = date ( "d" );
			$month = $this->getServerMonthEsp();
			$year = date ( "Y" );
				
			return $today.", ".$number." de ".$month." ".$year;
		}
		
	    /**
	     * Get server day in spanish
	     * 
	     * @access public
	     * @return date
	     */			
		public function getServerDayEsp(){
			$day[] = array ("Lunes", "Monday");
			$day[] = array ("Martes", "Tuesday");
			$day[] = array ("Mi&eacute;rcoles", "Wednesday");
			$day[] = array ("Jueves", "Thursday");
			$day[] = array ("Viernes", "Friday");
			$day[] = array ("S&aacute;bado", "Saturday");
			$day[] = array ("Domingo", "Sunday");	
			
			$today = date ( "l" );
			
			for ( $indice = 0, $total = count($day); $indice < $total; $indice++ ){
				if ( strcmp ( $day[$indice][1], $today ) == 0 ){
					$myDay = $day[$indice][0];
				}
			}
			
			return $myDay;
		}
		
	    /**
	     * Get server month in spanish
	     * 
	     * @access public
	     * @return date
	     */			
		public function getServerMonthEsp(){
			$month[] = array ("Enero", "January");
			$month[] = array ("Febrero", "February");
			$month[] = array ("Marzo", "March");
			$month[] = array ("Abril", "April");
			$month[] = array ("Mayo", "May");
			$month[] = array ("Junio", "June");
			$month[] = array ("Julio", "July");
			$month[] = array ("Agosto", "August");
			$month[] = array ("Septiembre", "September");
			$month[] = array ("Octubre", "October");
			$month[] = array ("Noviembre", "November");
			$month[] = array ("Diciembre", "December");	
			
			$thisMonth = date ( "F" );
			
			for ( $indice = 0, $total = count($month); $indice < $total; $indice++ ){
				if ( strcmp ( $month[$indice][1], $thisMonth ) == 0 ){
					$myMonth = $month[$indice][0];
				}
			}
			
			return $myMonth;
		}	
		
	    /**
	     * Get server month in spanish
	     * 
	     * @access public
	     * @return date
	     */			
		public function timeToFormat($time, $format){
			$month[] = array ("Enero", "January");
			$month[] = array ("Febrero", "February");
			$month[] = array ("Marzo", "March");
			$month[] = array ("Abril", "April");
			$month[] = array ("Mayo", "May");
			$month[] = array ("Junio", "June");
			$month[] = array ("Julio", "July");
			$month[] = array ("Agosto", "August");
			$month[] = array ("Septiembre", "September");
			$month[] = array ("Octubre", "October");
			$month[] = array ("Noviembre", "November");
			$month[] = array ("Diciembre", "December");	
			
			$thisMonth = date ( "F" );
			
			for ( $indice = 0, $total = count($month); $indice < $total; $indice++ ){
				if ( strcmp ( $month[$indice][1], $thisMonth ) == 0 ){
					$myMonth = $month[$indice][0];
				}
			}
			
			return $myMonth;
		}	
		
	 }
?>
