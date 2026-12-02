<?php

/**
 * ArrayList
 * 
 * Implementación de clase para el manejo de arreglos inspirada en ArrayList de Java.
 *
 * @author Pablo Albarran <palbarran@codeman.cl>
 * @version 0.2
 * @package Api
 */
 
class ArrayList {
        
    private $arrayList;
    private $pointer = 0;
    
    /**
     * El constructor acepta como parametro opcional un array.
     */			
	function __construct($array = ""){	
    	if (is_array($array) == true){
            $this->arrayList = $array;
    	}
        else{
            $this->arrayList = array();
        }
	}

	function __destruct(){
		return TRUE;	
	}	    

	/**
	 * Inserta un elemento en una posición específica.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->addToPos(2, "Hello World!");
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $position, $obj
	 * @return boolean	  
	 */
    public function addToPos($position, $obj){        
        if ($this->isInteger($position)){
            $this->arrayList[$position] = $obj;
            return TRUE;
        }
        else{
            return FALSE;
        }
    }
    
    /**
     * Agrega un elemento al final de la lista.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->add("Hello World!");
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return boolean	  
	 */
    public function add($obj){
        array_push($this->arrayList, $obj);
        return TRUE;
    }

    /**
     * Agrega todos los elementos de un array al final de la lista en curso.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $rra = array("X", "Y", "Z");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->addAll($rra);
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return boolean	  
	 */
    public function addAll($arr) {
        $this->arrayList = array_merge($this->arrayList, $arr);
        return TRUE;
    }

    /**
     * Remueve todos los elementos de la lista.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * $ArrayList->clear();
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @return boolean	  
	 */  
    public function clear() {
        $this->arrayList = array();
        return TRUE;
    }

    /**
     * Indica si la lista contiene un elemento especifico.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return boolean	  
	 */
    public function contains($obj) {
        return in_array($obj, $this->arrayList);
    }

    /**
     * Retorna el elemento de una posición específica.
     * 
     * @access public
     * @param (integer [$position])
     * @return void
     */	
    public function get($position) {
        if ($this->isInteger($position)){
            return $this->arrayList[$position];
        }
        else{
            return FALSE;
        }
    }

    /**
     * Busca la existencia de un elemento específico y retorna su posición, si no encuentra valores retorna -1
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->indexOf("C");
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return integer	  
	 */
    public function indexOf($obj) {
        while (list ($key, $val) = each ($this->arrayList))
                if ($obj == $val) return $key;
        return -1;    
    }

    /**
     * Prueba si la lista tiene elementos.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->isEmpty();
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return boolean	  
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
     * Retorna la posición del ultimo elemento encontrado en un lista específica.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C", "B");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->lastIndexOf("B");
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $obj
	 * @return integer	  
	 */
    public function lastIndexOf($obj) {
        return array_search($obj, $this->arrayList);
    }

    /**
     * Remueve un elemento dado un posición específica.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * $ArrayList->remove(1);
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $position
	 * @return boolean	  
	 */
    public function remove($position) {
        if ($this->isInteger($position)) {
            $newArrayList = array();
            
            for ($i=0; $i < $this->size(); $i++){
                if ($position != $i){ 
                	$newArrayList[] = $this->get($i);
                }
            }
                    
            $this->arrayList = $newArrayList;
            return TRUE;
        }
        else {
            return FALSE;
        }
    }    
    
    /**
     * Remueve todos los valores entre un rango de posiciones.
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $arr = array("A", "B", "C");
	 * $ArrayList = new ArrayList($arr);
	 * echo $ArrayList->removeRange(0, 1);
	 * print_r($ArrayList);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $from, $to
	 * @return boolean	  
	 */
    public function removeRange($from, $to) {
        if ($this->isInteger($from) && $this->isInteger($to)) {
            
            $newArrayList = array();
            
            for ($i=0; $i < $this->size(); $i++){
                if ($i < $from || $i > $to ){
                	$newArrayList[] = $this->get($i);
                }
            }    	
                    
            $this->arrayList = $newArrayList;
            return TRUE;        
        }
        else{
            return FALSE;
        }
    }

    /**
     * Retorna el numero de elementos de la lista.
     * 
     * @access public
     * @return integer
     */
    public function size() {
        return count($this->arrayList);
    }

    /**
     * Ordena alfabeticamente la lista.
     * 
     * @access public
     * @return void
     */
    public function sort() {
        sort($this->arrayList);
    }


    /**
     * Retorna un array con todos los valores contenidos en la lista.
     * 
     * @access public
     * @return array
     */
    public function toArray() {
        return $this->arrayList;
    }
    
    /**
     * Retorna si la lista contiene elementos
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
     * Regresa el puntero que recorre la lista al valor inicial 0.
     * 
     * @access public
     * @return void
     */
    public function reset() {
        reset($this->arrayList);
        $this->pointer=0;
    }

    /**
     * Cambia el valor del puntero al siguiente elemento.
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
     * Convierte un array en string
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
     * Convierte un string en array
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
     * Union simple de 2 array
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
     * Verifica que un valor sea del tipo integer
     * 
     * @access private
     * @return boolean
     */
    private function isInteger($toCheck) {
        return eregi("^-?[0-9]+$", $toCheck);
    }
}
?>