<?php

	$PHP4E = new PHP4E();
	$PHP4E->import("lib.crypt_par.src.class_Cast128");		
	
	abstract class OnionMain{
		
		public function encrypt($type="none", $character){
			switch($type){
				case "none":
					$data = $character;
					break;
					
				case "md5":
					$data = md5($character);
					break;
					
				case "128":
	 				$Cast128 = new Cast128();
	 				$Cast128->setkey("Onion is the best!");
	  				$data = $Cast128->encrypt($character);				
					break;	
			}
			
			return $data;
		}
		
	}

?>
