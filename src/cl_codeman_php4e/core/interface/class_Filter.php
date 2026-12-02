<?php

	interface Filter{
		
		public function existFilterSet();
		
		public function execute($forAction, $type);
			
	}

?>
