<?php
/**
 * WikiDocTask
 * 
 * Clase que permite exportar la informacion contenida en un archivo phpdocumentor 'structure.xml' en archivos
 * con sintaxis wiki
 * 
 * @license http://www.gnu.org/licenses/gpl-2.0.html GPL2
 * @author Pablo Albarran <palbarran@codeman.cl> 
 * @version alpha 0.2
 * @package phing
 */
require_once "phing/Task.php";
class WikiDocTask extends Task {
	private $filename = null;
	public function setFilename($str) {
		$this->filename = $str;
	}
	public function init() {
		// nothing to do here
	}
	public function main() {
		
		// dest dir is the same for filename
		$_array = explode ( "/", $this->filename );
		$__array = array_pop ( $_array );
		$dir = implode ( "/", $_array );
		
		if (file_exists ( $this->filename )) {
			$XML_array = self::readXmlResource ( $this->filename );
			foreach ( $XML_array as $key => $value ) {
				if ($value->class->name != null && $value->class->name != "") {
					$output .= "======" . $value->class->name . "======" . "\n";
					$output .= $this->getDocBlock ( $value->class->docblock ) . "\n";
					$output .= $this->getMethod ( $value->class ) . "\n";
					
					// write file
					$this->writeFile ( $output, $dir . '/' . $value->class->name . '.txt' );
					$output = null;
				}
			}
		}
	}
	private function writeFile($str, $name) {
		$fp = fopen ( $name, 'w' );
		fwrite ( $fp, $str );
		fclose ( $fp );
	}
	private function getDocBlock($XML_array) {
		$index = 0;
		$output = null;
		foreach ( ( array ) $XML_array as $key => $value ) {
			if ($index == 2) { // general description
				$output .= $value . "\n";
			}
			if ($index == 3) {
				foreach ( ( array ) $value as $_key => $_value ) {
					foreach ( ( array ) $_value as $__key => $__value ) {
						$table .= "^" . $__value ["name"];
						$row .= "|" . $__value ["description"];
					}
				}
				$table .= "^" . "\n";
				$row .= "|" . "\n";
				
				$output .= $table . $row;
			}
			$index ++;
		}
		
		return $output;
	}
	private function getMethod($XML_array) {
		$index = 0;
		$output = null;
		$methods = null;
		foreach ( ( array ) $XML_array as $key => $value ) {
			
			if ($index == 7 || $index == 5 || $index == 6) { // methods
				foreach ( ( array ) $value as $_key => $_value ) {
					$_index = 0;
					
					foreach ( ( array ) $_value as $__key => $__value ) {
						
						if ($_value ["visibility"] == "public") { // only public content

							// title
							if ($_index == 1 && $__value != "" && $__value != null && $__value != "private" && $__value != "__destruct") { // private and __destruct are keywords
								$methods .= "=====" . $__value . "=====" . "\n";
							}
							
							if ($_index == 3) {
								$__index = 0;
								foreach ( ( array ) $__value as $___key => $___value ) {
									if ($__index == 1) { // description
										$_desc = ( array ) $___value;
										$description = $_desc [0] . "\n";
									}
									if ($__index == 2) { // example
										$_exam = ( array ) $___value;
										$example = $_exam [0] . "\n";
										$example = str_replace ( "<pre><code>", "<code php>", $example );
										$example = str_replace ( "</code></pre>", "</code>", $example );
									}
									if ($__index == 3) {
										foreach ( ( array ) $___value as $____key => $____value ) {
											foreach ( ( array ) $____value as $_____key => $_____value ) {
												if (is_array ( $_____value )) {
													$table .= "^" . $_____value ["name"];
												}
												if (is_array ( $_____value ) && $_____value ["description"] != "" && $_____value ["description"] != null) {
													$row .= "|" . $_____value ["description"];
												}
												if (is_array ( $_____value ) && $_____value ["type"] != "" && $_____value ["type"] != null) {
													$row .= "|" . $_____value ["type"];
												}
												if (is_array ( $_____value ) && $_____value ["variable"] != "" && $_____value ["variable"] != null) {
													$row .= "|" . $_____value ["variable"];
												}
											}
										}
										
										$table .= "^" . "\n";
										$row .= "|" . "\n";
									}
									
									$methods .= $table . $row . $description . $example;
									
									// reset all appends
									$table = "";
									$row = "";
									$description = "";
									$example = "";
									$__index ++;
								}
							}
							
							$_index ++;
						}
					}
				}
			}
			
			$output .= $methods;
			
			$index ++;
		}
		
		return $output;
	}
	private function readXmlResource($path) {
		$xml = simplexml_load_file ( $path, 'SimpleXMLElement', LIBXML_NOCDATA );
		return $xml;
	}
}

?>