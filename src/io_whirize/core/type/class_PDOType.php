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

include_once WHIR."/src/io_whirize/core/class_Annotations.php";

/**
 * Describes one input field of an action.
 *
 * It is written as an annotation in the docblock of a property of a PDO class,
 * and read by `Validator` and `Mutator`. The `Validator` class shows a complete
 * PDO class.
 *
 * This docblock must not mention the annotation with its at sign: Addendum reads
 * it when the annotation is created, and would create it again.
 *
 * @api
 */
class PDOType extends Annotation {
   /**
    * Validation type, with an optional maximum length in brackets (`alpha[80]`).
    */
   public $type;
   /**
    * Whether the field must be present and not empty.
    */
   public $required;
   /**
    * Whether the field must be unique; informative, reported by `Validator::getUnique()`.
    */
   public $unique;
   /**
    * Conversion applied by `Mutator`.
    */
   public $mutate;
   /**
    * Readable name of the field.
    */
   public $label;
   /**
    * Message added when validation fails.
    */
   public $alert;
}
?>
