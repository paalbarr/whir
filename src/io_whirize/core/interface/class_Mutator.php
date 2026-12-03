<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the input normalizer.
 *
 * @internal
 */
interface _Mutator_{
	/**
	 * Normalizes the input.
	 *
	 * @return array<string, mixed> Normalized input.
	 */
	public function doMutate();
	/**
	 * Converts a PDO object into an array.
	 *
	 * @param object $pdo PDO object.
	 *
	 * @return array<string, mixed> Property values.
	 */
	public function toArray($pdo);
}
?>
