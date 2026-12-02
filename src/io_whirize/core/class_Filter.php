<?php
include_once("phar://./lib/whir.phar/src/io_whirize/core/interface/class_Filter.php");

/**
 * Filter
 * 
 * Clase que implementa filtrado de actions en ejecución permitiendo intervenir el flujo según la
 * configuración establecida en archivo filter_config.
 *  
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version 0.2
 */
class Filter implements _Filter_{
	
	private $extetionRepository;
	
    /**
 	 * El contructor acepta como parametro opcional el path de ubicación para el archivo de configuración filter_config.
     */			
	function __construct($path="./web-inf/action/filter_config.xml"){
		
		$this->extentionRepository = $path;

    	return TRUE;
	}

	function __destruct(){
		return TRUE;	
	}
	
    /**
     * Método que retorna el path de ubicación para la configuración de filtrado.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Filter = new Filter();
	 * print_r($Filter->getExtentionRespository());
	 * ?>
	 * </code>
     * 
     * @access public
     * @return string
     */			
	public function getExtentionRepository(){
		return $this->extentionRepository;
	}		
	
    /**
     * Método que permite modificar el path de ubicación para la configuración de filtrado.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Filter = new Filter();
	 * $Filter->setExtentionRespository("./my/path");
	 * print_r($Filter->getExtentionRespository());
	 * ?>
	 * </code>
     * 
     * @access public
     * @param $path
     * @return void
     */			
	public function setExtentionRepository($path){
		$this->extentionRepository = $path;
	}

    /**
     * Método que verifica la existencia del path indicado para la configuración de filtrado.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Filter = new Filter();
	 * echo $Filter->existFilterSet();
	 * ?>
	 * </code>
     * 
     * @access public
     * @return boolean
     */		
	public function existFilterSet(){
		if(is_file(self::getExtentionRepository())){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}
	
    /**
     * Método que transforma un action y su tipo en un objeto en ejecución dada la configuración indica en
     * archivo filter_config.
     * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $Filter = new Filter();
	 * $Filter->execute("login", "entry");
	 * ?>
	 * </code>
     * 
     * @access public
     * @param $action, $type
     * @return void
     */			
	public function execute($action, $type){
		$__extention = self::generateStructure($action, $type);
		$Whir = new Whir();
		if($__extention["class"]!=""){
			$Whir->import($__extention["class"]);
			
			$className = null;
			$className = (string)$__extention["className"];
			$Object = new $className();			
			$method=null;
			$method = (string)$__extention["method"];
			$Object->$method();
		}		
	}		
	
	private function generateStructure($forAction, $type){
		$a_form = null;
		if(self::existFilterSet(self::getExtentionRepository())){
			$a_extention = self::getExtentionByAction($forAction, $type);
			if(is_array($a_extention)){
				return $a_extention;
			}
		}else{
			die("ERROR: No exist the xml file in this path: ".self::getExtentionRepository());	
		}			
	}
	
	private function getExtentionByAction($forAction, $type){
		$a_data = null;	
		$a_data_tmp = null;	
		$a_data_final = null;		
		$XML_array = self::readXmlResource(self::getExtentionRepository());
		
		foreach ($XML_array as $extention): 
		    $a_data[] = array('for'=>(string)$extention['for'],'type'=>(string)$extention['type'],'class'=>(string)$extention['class'],'className'=>(string)$extention['className'],'method'=>(string)$extention['method']);
		endforeach;	
		
		if($a_data != null ){
			foreach($a_data as $key => $value){
				if($value["for"] == $forAction && $value["type"] == $type){
					$a_data_final["id"] = $value["for"];
					$a_data_final["class"] = $value["class"];
					$a_data_final["className"] = $value["className"];
					$a_data_final["method"] = $value["method"];
					}
				}
			}
				
			return $a_data_final;			
		}
		
		private function readXmlResource($path){
			$xml = simplexml_load_file($path);
			return $xml;			
		}		
	
	}
?>
