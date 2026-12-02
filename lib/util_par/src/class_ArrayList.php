<?php
	
	/**
	 * ArrayList. This class implement a ArrayList Class like in Java.
	 *
	 * @author Pablo Albarran <pcesar@codeman.cl>
	 * @version 0.1
	 * 
	 */
	 
	class ArrayList {
	        
	    private $arrayList;
	    private $pointer = 0;
	    
	    /**
	     * Constructor for class ArrayList
	     */			
		function __construct($myArray = ""){
			
	    	if (is_array($myArray) == true){
	            $this->arrayList = $myArray;
	    	}
	        else{
	            $this->arrayList = array();
	        }
			
		}
		
	    /**
	     * Destructor for class ArrayList
	     */
		function __destruct(){
			
			return TRUE;
			
		}	    
	
	    /**
	     * Inserts the specified element at the specified position in this list.
	     * 
	     * @access public
	     * @param (integer, object) [$myPosition...][$arrayObject]
	     * @return boolean
	     */	     
	    public function addToPos($index, $obj){        
	        if ($this->isInteger($index)){
	            $this->arrayList[$index] = $obj;
	            return TRUE;
	        }
	        else{
	            return FALSE;
	        }
	    }
	    
	    /**
	     * Appends the specified element to the end of this list.
	     * 
	     * @access public
	     * @param (object) [$object]
	     * @return boolean
	     */	
	    public function add($obj){
	        array_push($this->arrayList, $obj);
	        return TRUE;
	    }
	
	    /**
	     * Appends all of the elements in the specified Array to the end of this list
	     * 
	     * @access public
	     * @param (object) [$arrayObject]
	     * @return boolean
	     */	
	    public function addAll($arr) {
	        $this->arrayList = array_merge($this->arrayList, $arr);
	        return TRUE;
	    }
	
	    /**
	     * Removes all of the elements from this list.
	     * 
	     * @access public
	     * @return boolean
	     **/    
	    public function clear() {
	        $this->arrayList = array();
	        return TRUE;
	    }
	
	    /**
	     * Returns true if this list contains the specified element.
	     * 
	     * @access public
	     * @param (object) [$object]
	     * @return void
	     */	
	    public function contains($obj) {
	        return in_array($obj, $this->arrayList);
	    }
	
	    /**
	     * Returns the element at the specified position in this list.
	     * 
	     * @access public
	     * @param (integer) [$myInteger...]
	     * @return void
	     */	
	    public function get($index) {
	        if ($this->isInteger($index)){
	            return $this->arrayList[$index];
	        }
	        else{
	            return FALSE;
	        }
	    }
	
	    /**
	     * Searches for the first occurence of the given argument. If the element isn´t found, -1 is returned
	     * 
	     * @access public
	     * @param (object) [$myObject...]
	     * @return integer
	     */	
	    public function indexOf($obj) {
	        while (list ($key, $val) = each ($this->arrayList))
	                if ($obj == $val) return $key;
	        return -1;    
	    }
	
	    /**
	     * Tests if this list has no elements.
	     * 
	     * @access public
	     * @return integer
	     */	
	    public function isEmpty() {
	        if (count($this->arrayList) == 0){
	        	 return TRUE;
	        }
	        else{
	        	 return FALSE;
	        }    
	    }
	    
	    /**
	     * Returns the index of the last occurrence of the specified object in this list.
	     * 
	     * @access public
	     * @param (object) [$myObject...]
	     * @return array
	     */	
	    public function lastIndexOf($obj) {
	        return array_search($obj, $this->arrayList);
	    }
	
	    /**
	     * Removes the element at the specified position in this list.
	     * 
	     * @access public
	     * @param (integer) [$myObject...]
	     * @return array
	     */	
	    public function remove($index) {
	        if ($this->isInteger($index)) {
	            $newArrayList = array();
	            
	            for ($i=0; $i < $this->size(); $i++){
	                if ($index != $i){ 
	                	$newArrayList[] = $this->get($i);
	                }
	            }
	                    
	            $this->arrayList = $newArrayList;
	        }
	        else {
	            return FALSE;
	        }
	    }    
	    
	    /**
	     * Removes from this List all of the elements whose index is between fromIndex, inclusive and toIndex, exclusive.
	     * 
	     * @access public
	     * @param (integers[2]) [$fromInteger...][$toInteger...]
	     * @return void
	     */	
	    public function removeRange($fromIndex, $toIndex) {
	        if ($this->isInteger($fromIndex) && $this->isInteger($toIndex)) {
	            
	            $newArrayList = array();
	            
	            for ($i=0; $i < $this->size(); $i++){
	                if ($i < $fromIndex || $i > $toIndex ){
	                	$newArrayList[] = $this->get($i);
	                }
	            }    	
	                    
	            $this->arrayList = $newArrayList;
	                    
	        }
	        else{
	            return FALSE;
	        }
	    }
	
	    /**
	     * Returns the number of elements in this list.
	     * 
	     * @access public
	     * @return integer
	     */
	    public function size() {
	        return count($this->arrayList);
	    }
	
	    /**
	     * Sorts the list in alphabetical order. Keys are not kept in position.
	     * 
	     * @access public
	     * @return void
	     */
	    public function sort() {
	        sort($this->arrayList);
	    }
	
	
	    /**
	     * Returns an array containing all of the elements in this list in the correct order.
	     * 
	     * @access public
	     * @return array
	     */
	    public function toArray() {
	        return $this->arrayList;
	    }
	    
	    /**
	     * Returns true if the list has more elements. Advice : excecute reset method before
	     * using this method
	     * 
	     * @access public
	     * @return boolean
	     */
	    public function hasNext() {
	        $this->pointer++;
	        
	        if ($this->pointer == $this->size()) return FALSE;    
	            else return TRUE;        
	    }
	
	    /**
	     * Set the pointer of the list to the first element
	     * 
	     * @access public
	     * @return void
	     */
	    public function reset() {
	        reset($this->arrayList);
	        $this->pointer=0;
	    }
	
	    /**
	     * Set the pointer of the next element of the list
	     * 
	     * @access public
	     * @return array
	     */
	    public function next() {
	        $cur = current($this->arrayList);
	        next($this->arrayList);
	        return $cur;
	    }
	    
	    /**
	     * Convert a array in a string
	     * 
	     * @access public
	     * @param  array
	     * @return string
	     */	    
		public function sArray($_data){
			foreach($_data as $key => $value){
				$line .= $key.",".$value."#";
			}
			$line = substr($line, 0, strlen($line)-1);
			return $line;
		}
		
	    /**
	     * Convert a string in a array
	     * 
	     * @access public
	     * @param  string
	     * @return array
	     */			
		public function uArray($_data){
			$a_data = explode("#",$_data);
			foreach($a_data as $key => $value){
				$_value = explode(",",$value);
				$_array[$_value[0]] = $_value[1];
			}
			return $_array;
		}
		
	    /**
	     * Simple union between 2 array
	     * 
	     * @access public
	     * @param  array
	     * @return boolean
	     */				
		public function simpleUnion($_data){
			foreach($_data as $key => $value){
				$this->add($value);
			}			
			return TRUE;
		}	    
	
	    /**
	     * Returns true if the parameter holds an integer value
	     * 
	     * @access private
	     * @return boolean
	     */
	    private function isInteger($toCheck) {
	        return eregi("^-?[0-9]+$", $toCheck);
	    }
	}
?>