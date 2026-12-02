<?php

/**
 * RUT.
 * 
 * Valida y formatea RUT en distintos formatos.
 * Esta clase considera que los RUT son manejados como sólo una cadena de texto, es decir, incluye siempre el digito verificador
 *
 * @license http://www.gnu.org/licenses/gpl.html GPL3
 * @author Esteban Martini Muñoz http://emartini.wordpress.com/2009/11/14/clase-para-validar-rut-en-php/
 * @version 1.0
 * @package API
 */

class RUT {

	const FORMATO_CARNET = 1; //Ejemplo 12.345.678-9
	const FORMATO_CARNET_SIN_PUNTOS = 2; //Ejemplo 12345678-9

	/**
	* Remueve caracteres que actuan como separadores dentro del
	* RUT (espacios, puntos, guiones, etc)
	*
	* @access public
	* @param $rut
	* @return string
	*/
	public static function formatoUser($rut) {
		return $rut = preg_replace('/(\.)|(\-)|[ ]|[\,]|[\']/', '', $rut);
	}

	/**
	 * Crea un arreglo asociativo separando el RUT y el dígito verificador.
	 * 
	 * @access public
	 * @param $rut
	 * @return array
	 */
	public static function splitRut($rut) {
		//sacar puntos, guiones, espacios, etc:
		$rut = self :: formatoUser($rut);

		$dv = substr($rut, strlen($rut) - 1);
		$rut = substr($rut, 0, strlen($rut) - 1);

		return ($_rut = array (
			"rut" => $rut,
			"dv" => $dv
		));
	}

	/**
	 * Retorna el RUT sin dígito verificador
	 * 
	 * @access public
	 * @param $rut
	 * @return string
	 */
	public function getRut($rut) {
		$r = self :: splitRut($rut);
		return $r["rut"];
	}

	/**
	 * Retorna el dígito verificador
	 *
	 * @access public
	 * @param $rut
	 * @return string
	 */
	public function getDV($rut) {
		$r = self :: splitRut($rut);
		return $r["dv"];
	}

	/**
	 * Formatea el RUT en el formato específicado, se asume que incluye DV
	 * 
	 * @access public 
	 * @param $rut, $formato
	 * @return string
	 */
	public static function getRutCompleto($rut, $formato = 0) {

		if (strlen($rut) == 0)
			return '';

		$_rut = self :: splitRut($rut);

		if ($formato == self :: FORMATO_CARNET) {
			return number_format($_rut["rut"], 0, '', '.') . "-" . $_rut["dv"];
		} else
			if ($formato == self :: FORMATO_CARNET_SIN_PUNTOS) {
				return $_rut["rut"] . "-" . $_rut["dv"];
			} else {
				return $_rut["rut"] . $_rut["dv"];
			}

	}

	/**
	 * Verifica que el formato del rut sea tipo usuario (123456789)
	 * y tenga un largo entre 6 y 9
	 * 
	 * @access public 
	 * @param $rut
	 * @return boolean
	 */
	public static function verificaFormatoRut($rut) {
		//sacar puntos, guiones, espacios, etc:
		$rut = self :: formatoUser($rut);

		//extraer el rut sin dv:
		$rutt = substr($rut, 0, strlen($rut) - 1);

		return (preg_match('/^[0-9]+$/', $rutt) && preg_match('/([kK0-9])$/', $rut) && strlen($rutt) > 5 && strlen($rutt) < 9);
	}

	/**
	 * Verifica que un RUT tenga un dígito verificador válido
	 * 
	 * @access public 
	 * @param string $rut
	 * @return boolean
	 */
	public function isRut($rut) {
		$_rut = self :: splitRut($rut);
		return (strcasecmp($_rut["dv"], self :: calculaDV($_rut["rut"])) == 0 ? TRUE : FALSE);
	}

	/**
	* Calcula el digito verificador de un RUT
	* @author Luis Dujovne http://www.dcc.uchile.cl/~mortega/microcodigos/validarrut/php.php
	* @access public 
	* @param $entero
	* @return char
	*/
	public function calculaDV($entero) {
		$s = 1;
		for ($m = 0; $entero != 0; $entero /= 10)
			$s = ($s + $entero % 10 * (9 - $m++ % 6)) % 11;
		return chr($s ? $s +47 : 75);
	}
}
?>