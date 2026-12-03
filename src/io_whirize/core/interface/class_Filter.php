<?php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
/**
 * Contract of the filter runner.
 *
 * @internal
 */
interface _Filter_{
	/**
	 * Tells whether the filter configuration file exists.
	 *
	 * @return bool True when the file exists.
	 */
	public function existFilterSet();
	/**
	 * Runs the filter configured for an action and a moment.
	 *
	 * @param string $forAction Action id.
	 * @param string $type      Moment: `entry` or `exit`.
	 *
	 * @return void
	 */
	public function execute($forAction, $type);	
}
?>
