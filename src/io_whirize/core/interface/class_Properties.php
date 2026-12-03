<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the properties reader.
 *
 * @internal
 */
interface _Properties_{
	/**
	 * Returns the value of a property.
	 *
	 * @param string $value Property name.
	 *
	 * @return string Property value.
	 */
	public function get($value);
}
?>