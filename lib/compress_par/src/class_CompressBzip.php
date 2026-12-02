<?php

	$PHP4E = new PHP4E();
	$PHP4E->import("lib.compress_par.src.class_CompressTar");

	/**
	 * CompressBzip. This class compress bzip files
	 * 
	 * @author Pablo Albarran <pcesar@codeman.cl> [based in work of <Devin Doucette>] 
	 * @version 0.1
	 */

	class bzip_file extends CompressTar
	{
		
		public $archive;

	    /**
	     * Constructor for class CompressBzip
	     */	    
	    function __construct($name){
	    	
			$this->options['type'] = "bzip";
			$this->archive($name);
		       		    	
	    }		
		
	    /**
	     * Destructor for class CompressBzip
	     */		    
	    function __destruct(){
	    
	    	return TRUE;
	    	
	    }
	
	    /**
	     * Create a bzip file
	     * 
	     * @access public
	     * @return boolean TRUE
	     */	 	
		public function createBzip()
		{
			if ($this->options['inmemory'] == 0)
			{
				$pwd = getcwd();
				chdir($this->options['basedir']);
				if ($fp = bzopen($this->options['name'], "wb"))
				{
					fseek($this->archive, 0);
					while ($temp = fread($this->archive, 1048576))
						bzwrite($fp, $temp);
					bzclose($fp);
					chdir($pwd);
				}
				else
				{
					$this->error[] = "Could not open {$this->options['name']} for writing.";
					chdir($pwd);
					return 0;
				}
			}
			else
				$this->archive = bzcompress($this->archive, $this->options['level']);
	
			return 1;
		}
	
	    /**
	     * Open archive
	     * 
	     * @access public
	     * @return void
	     */	
		public function openArchive()
		{
			return @bzopen($this->options['name'], "rb");
		}
	}
	
?>
