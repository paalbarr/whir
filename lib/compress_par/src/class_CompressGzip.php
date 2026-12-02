<?php

	$PHP4E = new PHP4E();
	$PHP4E->import("lib.compress_par.src.class_CompressTar");

	/**
	 * CompressGzip. This class compress gzip files
	 * 
	 * @author Pablo Albarran <pcesar@codeman.cl> [based in work of <Devin Doucette>] 
	 * @version 0.1
	 */
	
	class CompressGzip extends CompressTar
	{
		
		public $archive;

	    /**
	     * Constructor for class CompressGzip
	     */	    
	    function __construct($name){
	    	
			$this->options['type'] = "gzip";
			$this->archive($name);
		       		    	
	    }		
		
	    /**
	     * Destructor for class CompressZip
	     */		    
	    function __destruct(){
	    
	    	return TRUE;
	    	
	    }
	    
	    /**
	     * Create a gzip file
	     * 
	     * @access public
	     * @return boolean TRUE
	     */	    
		public function createGzip()
		{
			if ($this->options['inmemory'] == 0)
			{
				$pwd = getcwd();
				chdir($this->options['basedir']);
				if ($fp = gzopen($this->options['name'], "wb{$this->options['level']}"))
				{
					fseek($this->archive, 0);
					while ($temp = fread($this->archive, 1048576))
						gzwrite($fp, $temp);
					gzclose($fp);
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
				$this->archive = gzencode($this->archive, $this->options['level']);
	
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
			return @gzopen($this->options['name'], "rb");
		}
	}
	
?>