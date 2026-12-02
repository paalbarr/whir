<?php

	/**
	 * Dir. This class create a tree of directories and remove them
	 *
	 * @author Pablo Albarran <palbarran@codeman.cl>
	 * @version 0.1
	 * 
	 */

	class Dir {
	
		private $arrayPath;
		private $perms;
		private $owner;
		private $group;
		
	    /**
	     * Constructor for class Dir
	     */			
		function __construct($a_path, $d_perms="0755", $d_owner="root", $d_group="root"){
			
			$this->arrayPath = $a_path;
			$this->perms = $d_perms;
			$this->owner = $d_owner;
			$this->group = $d_group;
			
			return TRUE;
			
		}
		
	    /**
	     * Destructor for class Dir
	     */
		function __destruct(){
			
			return TRUE;
			
		}
		
		public function setArrayPath($a_path){
			$this->arrayPath = $a_path;
		}
		
		public function setPerms($d_perms){
			$this->perms = $d_perms;
		}
		
		public function setOwner($d_owner){
			$this->owner = $d_owner;
		}
		
		public function setGroup($d_group){
			$this->group = $d_group;
		}		
		
		/**
		 * Create directories tree
		 * 
		 * @access public
		 * @return boolean TRUE 
		 */			
		public function createDir(){
			
			$rootDir = null;
			
			for($index = 0; $index < count($this->arrayPath); $index++){
				
				if(is_array($this->arrayPath[$index])){
					$this->createChilds($this->arrayPath[$index],$rootDir);
				}else{
					if(!is_dir($this->arrayPath[$index])){
						$rootDir = $this->arrayPath[$index];
						mkdir($this->arrayPath[$index],$this->perms);
						chown($this->arrayPath[$index],$this->owner);	
						chgrp($this->arrayPath[$index],$this->group);
						chmod($this->arrayPath[$index],$this->perms);
					}
				}
				
			}
			
			return TRUE;
				
		}
		
		
		/**
		 * Delete directories tree
		 * 
		 * @access public
		 * @return void 
		 */			
		public function rmDir(){
			
			$dirname = $this->arrayPath[0];
			
		    if (!file_exists($dirname)) 
		    {
		        return FALSE;
		    }

		    if (is_file($dirname)) 
		    {
		        return unlink($dirname);
		    }
		 		    
		    $dir = dir($dirname);
		    while (false !== $entry = $dir->read()) 
		    {
		        if ($entry == '.' || $entry == '..') 
		        {
		            continue;
		        }
		 
		        $this->rmDir("$dirname/$entry");
		    }
		 
		    $dir->close();
		    
		    return rmdir($dirname);	
		    			
		}	
		
		/**
		 * Get the directory tree
		 * 
		 * @access public
		 * @return void 
		 */			
		public function getTree(){
			
			$a_files = scandir($this->arrayPath[0]);
			
			for($index = 0; $index < 2; $index++){
				array_shift($a_files);
			}
			
			$a_files = array_reverse($a_files);
			
			foreach($a_files as $key => $data){
				$a_tree[] = $data;
				if(is_array($this->getChildTree($this->arrayPath[0]."/".$data))){
					$a_tree[] = $this->getChildTree($this->arrayPath[0]."/".$data);	
				}
			}
			
			return $a_tree;		
		}
		
		/**
		 * Get the directories and files of directory
		 * 
		 * @access public
		 * @return array [$myFiles] 
		 */			
		function getDirectoryFiles (){
			
		    $handle = opendir ( $this->arrayPath[0] );
		
			while ( $file = readdir ( $handle ) ) {
		
				$myFiles[] = array("$file");
				
		    }
			closedir ( $handle );
			
			return $myFiles;			
		}		
		
		private function getChildTree($childPath){
			
			$a_tree = null;
			
			$a_files = scandir($childPath);
			
			for($index = 0; $index < 2; $index++){
				array_shift($a_files);
			}
			
			$a_files = array_reverse($a_files);
			
			if(is_array($a_files)){
				foreach($a_files as $key => $data){
					$a_tree[] = $data;	
					if(is_array($this->getChildTree($childPath."/".$data))){
						$a_tree[] =	$this->getChildTree($childPath."/".$data);
					}
				}
			}
			
			return $a_tree;	
		}
		
		private function createChilds($a_child, $rootDir){
			
			$rootDirChild = null;
			
			if(is_dir($rootDir)){
				
				for($index=0; $index < count($a_child); $index++){
					
					if(is_array($a_child[$index])){
						$this->createChilds($a_child[$index], $rootDir."/".$rootDirChild);
					}else{
						if(!is_dir($rootDir."/".$a_child[$index])){
							$rootDirChild = $a_child[$index];
							mkdir($rootDir."/".$a_child[$index], $this->perms);
							chown($rootDir."/".$a_child[$index], $this->owner);	
							chgrp($rootDir."/".$a_child[$index], $this->group);		
							chmod($rootDir."/".$a_child[$index], $this->perms);
						}				
					}
				}
				
				return TRUE;
					
			}else{
				return FALSE;	
			}	
				
		}		
	
	}

?> 