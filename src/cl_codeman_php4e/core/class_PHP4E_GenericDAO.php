<?php
include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/api/class_ReadBean.php";
include_once "phar://./lib/php4e.phar/src/cl_codeman_php4e/core/class_PHP4E_Properties.php";

/**
 * PHP4E_GenericDAO
 * 
 * Clase que permite implementar de forma genérica un DAO para el almacenamiento de objetos PDO. Su funcionamiento está dado por la existencia del archivo 
 * ./web-inf/system.properties con los valores: DB_TYPE, DB_HOST, DB_NAME, DB_USER, DB_PASSWORD
 * 
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Pablo Albarran <palbarran@codeman.cl>   
 * @version 0.2
 * @package Core
 */
 
class PHP4E_GenericDAO {

	private $PHP4E_Properties;
	private $dns;

	function __construct() {
		$this->PHP4E_Properties = new PHP4E_Properties();
		$this->dns = $this->PHP4E_Properties->get("DB_TYPE") . ':host=' . $this->PHP4E_Properties->get("DB_HOST") . ';dbname=' . $this->PHP4E_Properties->get("DB_NAME") . '';
		return TRUE;
	}

	function __destruct() {
		return TRUE;
	}

	/**
	 * Almacena un objeto PDO
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new $PHP4E_Dispatcher();
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $id = $dao->save($dao->setPDO($pdo, $PHP4E_Dispatcher->buildForm()));
	 * if($id===FALSE){
	 * 	echo "No se almaceno nada!";
	 * }else{
	 *	echo $id;
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo
	 * @return void	  
	 */
	public function save($pdo) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			$object = R :: dispense(strtolower(get_class($pdo)));

			//set data
			foreach ($pdo->get() as $attr => $value) {
				$object-> $attr = $pdo-> $attr;
			}
			
			print_r($object);
			
			$id = R :: store($object);
			R :: close();
			return $id;

		} catch (Exception $e) {
			echo $e;
			R :: close();
			return FALSE;
		}

	}
	
	/**
	 * Actualiza un objeto PDO
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new $PHP4E_Dispatcher();
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $id = $dao->update($dao->setPDO($pdo, $PHP4E_Dispatcher->buildForm()));
	 * if($id===FALSE){
	 * 	echo "No se actualizo nada!";
	 * }else{
	 *	echo $id;
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $id
	 * @return void	  
	 */
	public function update($pdo, $id) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			$object = R :: dispense(strtolower(get_class($pdo)));

			//set data
			foreach ($pdo->get() as $attr => $value) {
				$object-> $attr = $pdo-> $attr;
			}
			
			$object->id = $id;
			
			R :: store($object);
			R :: close();
			return $id;

		} catch (Exception $e) {
			R :: close();
			return FALSE;
		}

	}
	
	/**
	 * Elimina un objeto PDO por su identificador
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new $PHP4E_Dispatcher();
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $_form = $PHP4E_Dispatcher->buildForm();
	 * if($dao->delete($pdo, $_form["id"])){
	 * 	echo "Objeto eliminado!";
	 * }else{
	 *	echo "Objeto no eliminado!";
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $id
	 * @return boolean	  
	 */
	public function delete($pdo, $id) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			$object = R::load(strtolower(get_class($pdo)),$id);
			R::trash($object);
			R :: close();
			return TRUE;

		} catch (Exception $e) {
			R :: close();
			return FALSE;
		}
		
	}
	
	/**
	 * Elimina un objeto PDO de forma blanda
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new $PHP4E_Dispatcher();
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $_form = $PHP4E_Dispatcher->buildForm();
	 * if($dao->delete($dao->setPDO($pdo, $_form))){
	 * 	echo "Objeto eliminado!";
	 * }else{
	 *	echo "Objeto no eliminado!";
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $id
	 * @return boolean	  
	 */
	public function deleteBy($pdo) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." AND ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			$query = substr($query, 0, strlen($query)-4);	
			
 			$header = 'DELETE FROM '.strtolower(get_class($pdo)).' WHERE '; 

    		$result = R::getAll($header.$query, $_value);	
			
			$result = R::convertToBeans(strtolower(get_class($pdo)), $result);

			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}
	
	/**
	 * Obtiene un objeto PDO
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $PHP4E_Dispatcher = new $PHP4E_Dispatcher();
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $_form = $PHP4E_Dispatcher->buildForm();
	 * $object = $dao->get($pdo, $_form["id"]);
	 * if($id===FALSE){
	 * 	echo "No se pudo obtener el objeto!";
	 * }else{
	 *	echo "<pre>";
	 *  print_r($object);
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $id
	 * @return void	  
	 */
	public function get($pdo, $id) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			$object = R::load(strtolower(get_class($pdo)),$id);
			R :: close();
			return $object;

		} catch (Exception $e) {
			R :: close();
			return FALSE;
		}

	}
	
	/**
	 * Obtiene todos los objetos almacenados por tipo
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $_result = $dao->getAll($pdo);
	 * if($id===FALSE){
	 * 	echo "No se pudo obtener la colección de datos!";
	 * }else{
	 *	echo "<pre>";
	 *  print_r($_result);
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo
	 * @return void	  
	 */
	public function getAll($pdo){
		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			$all = R::findAll(strtolower(get_class($pdo)));
			R :: close();
			return $all;

		} catch (Exception $e) {
			R :: close();
			return FALSE;
		}		
	}
	
	/**
	 * Obtiene todos los objetos almacenados cuyos atributos seteados coincidan con los valores almacenados. Puede ser indicado de
	 * forma opcional el atributo de orden
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $pdo->name = 'Pablo';
	 * $dao = new PHP4E_GenericDAO();
	 * $_result = $dao->getBy($pdo);
	 * if($id===FALSE){
	 * 	echo "No se pudo obtener una colección de datos!";
	 * }else{
	 *	echo "<pre>";
	 *  print_r($_result);
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo
	 * @return void	  
	 */
	public function getBy($pdo, $order="") {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." AND ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			if($order!=""){
				$order = " ORDER BY ".$order;
			}else{
				$order = " ORDER BY id";
			}
		
			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query.$order;		

			$result = R::find(strtolower(get_class($pdo)), $query, $_value);			
				
			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}

	/**
	 * Busca todos los objetos almacenados cuyos atributos seteados coincidan de alguna forma con los valores almacenados. Puede ser indicado de
	 * forma opcional el atributo de orden
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $pdo->name = 'Pablo';
	 * $dao = new PHP4E_GenericDAO();
	 * $_result = $dao->find($pdo, 'name');
	 * if($id===FALSE){
	 * 	echo "No se pudo obtener una colección de datos!";
	 * }else{
	 *	echo "<pre>";
	 *  print_r($_result);
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo
	 * @return void	  
	 */
	public function find($pdo, $order="") {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." OR ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			if($order!=""){
				$order = " ORDER BY ".$order;
			}else{
				$order = " ORDER BY id";
			}
						
			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query.$order;	

			$result = R::find(strtolower(get_class($pdo)), $query, $_value);			
				
			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}
	
	public function getByLimit($pdo, $limit, $order="") {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." AND ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			if($order!=""){
				$order = " ORDER BY ".$order;
			}else{
				$order = " ORDER BY id";
			}

			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query.$order." DESC LIMIT ".$limit;		

			$result = R::find(strtolower(get_class($pdo)), $query, $_value);			
				
			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}
	
	public function getByLimitDesc($pdo, $limit, $order="") {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." AND ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			if($order!=""){
				$order = " ORDER BY ".$order;
			}else{
				$order = " ORDER BY id";
			}
			
			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query.$order." DESC LIMIT ".$limit;	

			$result = R::find(strtolower(get_class($pdo)), $query, $_value);			
				
			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}	

	/**
	 * Verifica la existencia de un objeto en base a un conjunto de atributos indicados como unicos
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $pdo->name = 'Pablo';
	 * $_unique = array('name');
	 * $dao = new PHP4E_GenericDAO();
	 * $_result = $dao->getBy($pdo, $_unique);
	 * if($id===FALSE){
	 * 	echo "Objeto no existe!";
	 * }else{
	 *	echo "Objeto existe!";
	 * }
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $_unique
	 * @return void	  
	 */
	public function isExist($pdo, $_unique) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($_unique as $key => $attr) {
				$query .= $attr." = :".$attr." AND ";
				$_value[":".$attr] = $pdo->$attr;
			}
			
			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query." ORDER BY id";		
			
			$result = R::find(strtolower(get_class($pdo)), $query, $_value);	
			
			$truth = FALSE;
			if(count($result)!=0){
				$truth = TRUE;
			}		
				
			R :: close();
			return $truth;

		} catch (Exception $e) {
			R :: close();
			return FALSE;
		}

	}
	
	public function countBy($pdo) {

		try {
			R :: setup($this->dns, $this->PHP4E_Properties->get("DB_USER"), $this->PHP4E_Properties->get("DB_PASSWORD"));
			
			//get data
			$q = "";
			foreach ($pdo->get() as $attr => $value) {
				if($pdo->$attr!=null && $pdo->$attr!="" && strlen($pdo->$attr)>0){
					$query .= $attr." = :".$attr." AND ";
					$_value[":".$attr] = $pdo->$attr;					
				}
			}
			
			$query = substr($query, 0, strlen($query)-4);
			$query = " ".$query." ORDER BY id";		
			
 			$header = 'SELECT COUNT(*) AS total FROM '.strtolower(get_class($pdo)).' WHERE '; 

    		$result = R::getAll($header.$query, $_value);	
			
			$result = R::convertToBeans(strtolower(get_class($pdo)), $result);

			R :: close();
			return $result;

		} catch (Exception $e) {
			R :: close();
		}

	}	
	
	/**
	 * Asigna los valores enviados en un arreglo hacia un objeto PDO determinado
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $_form = array('name'=>'Pablo', 'last_name'=>'Albarran');
	 * $dao = new PHP4E_GenericDAO();
	 * $pdo = $dao->setPDO($pdo, $_form);
	 * echo "<pre>";
	 * print_r($pdo);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $_form
	 * @return object	  
	 */
	public function setPDO($pdo, $_form){
		foreach($pdo->get() as $attr => $value){
			if($_form[$attr]!=null || $_form[$attr] != "" || strlen($_form[$attr])!=0 ){
				$pdo->$attr = $_form[$attr];
			}else{
				$pdo->$attr = null;
			}
		}
		return $pdo;
	}

	/**
	 * Asigna los valores de un ReadBean Object hacia un objeto PDO determinado
	 * 
	 * Ejemplo:
	 * <code>
	 * <?php
	 * $pdo = new ClientPDO();
	 * $dao = new PHP4E_GenericDAO();
	 * $pdo = $dao->setPDO($pdo, $dao->get($pdo, "1"));
	 * echo "<pre>";
	 * print_r($pdo);
	 * ?>
	 * </code>
	 * 
	 * @access public
	 * @param $pdo, $object
	 * @return object	  
	 */	
	public function setPDO_Object($pdo, $object){
		foreach($pdo->get() as $attr => $value){
			if($object->$attr!=null || $object->$attr != "" || strlen($object->$attr)!=0 ){
				$pdo->$attr = $object->$attr;
			}else{
				$pdo->$attr = "";
			}
		}
		return $pdo;
	}	
	
}
?>
