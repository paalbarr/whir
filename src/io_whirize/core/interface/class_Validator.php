<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the input validator.
 *
 * @internal
 */
interface _Validator_{
	/**
	 * Validates the input.
	 *
	 * @return string|false Concatenated alert messages, or false when the input is valid.
	 */
	public function doValidate();	
	/**
	 * Tells whether two PDO objects hold the same values.
	 *
	 * @param object $pivot    Reference object.
	 * @param object $compared Object to compare.
	 *
	 * @return bool True when every value is equal.
	 */
	public function areEqual($pivot, $compared);
}
?>
