<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * Loads XML from files and converts XML strings into arrays.
 *
 * @internal
 */
class XmlToArray {
	private $xml;
	
	/**
	 * Creates the converter.
	 *
	 * @param string $xml XML for `createArrayFromString()`.
	 */
	function __construct($xml = "") {
		$this->xml = $xml;
	}
	/**
	 * Releases the converter.
	 */
	function __destruct() {
		return TRUE;
	}
	/**
	 * Converts the parser values from a position into a nested array.
	 *
	 * @param array<int, array<string, mixed>> $values Values from `xml_parse_into_struct()`.
	 * @param int                              $i      Position; advanced while reading.
	 *
	 * @return array<string, mixed> Elements below the position.
	 */
	private function structToArray($values, &$i) {
		$child = array ();
		if (isset ( $values [$i] ['value'] ))
			array_push ( $child, $values [$i] ['value'] );
		
		while ( $i ++ < count ( $values ) ) {
			switch ($values [$i] ['type']) {
				case 'cdata' :
					array_push ( $child, $values [$i] ['value'] );
					break;
				
				case 'complete' :
					$name = $values [$i] ['tag'];
					if (! empty ( $name )) {
						$child [$name] = (isset ( $values [$i] ['value'] ) && $values [$i] ['value']) ? ($values [$i] ['value']) : '';
						if (isset ( $values [$i] ['attributes'] )) {
							$child [$name] = $values [$i] ['attributes'];
						}
					}
					break;
				
				case 'open' :
					$name = $values [$i] ['tag'];
					$size = isset ( $child [$name] ) ? sizeof ( $child [$name] ) : 0;
					$child [$name] [$size] = $this->structToArray ( $values, $i );
					break;
				
				case 'close' :
					return $child;
			}
		}
		return $child;
	}
	
	/**
	 * Converts the XML given to the constructor into an array.
	 *
	 * @wraps xml_parse_into_struct()
	 *
	 * @return array<string, mixed> Root element and its children.
	 */
	public function createArrayFromString() {
		$myXml = $this->xml;
		$values = array ();
		$index = array ();
		$array = array ();
		$parser = xml_parser_create ();
		xml_parser_set_option ( $parser, XML_OPTION_SKIP_WHITE, 1 );
		xml_parser_set_option ( $parser, XML_OPTION_CASE_FOLDING, 0 );
		xml_parse_into_struct ( $parser, $myXml, $values, $index );
		$i = 0;
		$name = $values [$i] ['tag'];
		$array [$name] = isset ( $values [$i] ['attributes'] ) ? $values [$i] ['attributes'] : '';
		$array [$name] = $this->structToArray ( $values, $i );
		
		return $array;
	}
	
	/**
	 * Loads an XML file.
	 *
	 * @wraps simplexml_load_file()
	 *
	 * @param string $filePath Path of the XML file.
	 *
	 * @return SimpleXMLElement|false Parsed document, or false when the file does not exist.
	 */
	public function getArrayFromFile($filePath) {
		$xml = null;
		if (file_exists ( $filePath )) {
			$xml = simplexml_load_file ( $filePath );
			return $xml;
		} else {
			return FALSE;
		}
	}
}
?>