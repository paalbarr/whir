<?php
	/*
	 * Addendum PHP Reflection Annotations
	 * https://github.com/jsuchal/addendum
	 *
	 * Copyright (C) 2006-2009 Jan "johno Suchal <johno@jsmf.net>
	
	 * This library is free software; you can redistribute it and/or
	 * modify it under the terms of the GNU Lesser General Public
	 * License as published by the Free Software Foundation; either
	 * version 2.1 of the License, or (at your option) any later version.
	 
	 * This library is distributed in the hope that it will be useful,
	 * but WITHOUT ANY WARRANTY; without even the implied warranty of
	 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
	 * Lesser General Public License for more details.
	
	 * You should have received a copy of the GNU Lesser General Public
	 * License along with this library; if not, write to the Free Software
	 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
	 *
	 * SPDX-License-Identifier: LGPL-2.1-or-later
	 *
	 * Modified for Whir (https://github.com/paalbarr/whir), 2026: PHP 8 compatibility
	 * (#[\ReturnTypeWillChange] on overridden reflection methods, ErrorException
	 * instead of trigger_error() with E_USER_ERROR) and English documentation.
	 */
	
	/**
	 * Matcher made of other matchers.
	 *
	 * @internal
	 */
	class CompositeMatcher {
		protected $matchers = array();
		private $wasConstructed = false;

		/**
		 * Adds a matcher.
		 *
		 * @param object $matcher Matcher.
		 *
		 * @return void
		 */
		public function add($matcher) {
			$this->matchers[] = $matcher;
		}

		/**
		 * Matches the start of a text, building the matchers on first use.
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value.
		 *
		 * @return int|false Length matched, or false.
		 */
		public function matches($string, &$value) {
			if(!$this->wasConstructed) {
				$this->build();
				$this->wasConstructed = true;
			}
			return $this->match($string, $value);
		}

		/**
		 * Adds the matchers of this composite; overridden by subclasses.
		 *
		 * @return void
		 */
		protected function build() {}
	}

	/**
	 * Matcher that keeps the longest match of its matchers.
	 *
	 * @internal
	 */
	class ParallelMatcher extends CompositeMatcher {
		/**
		 * Returns the longest match among the matchers.
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value.
		 *
		 * @return int|false Length matched, or false.
		 */
		protected function match($string, &$value) {
			$maxLength = false;
			$result = null;
			foreach($this->matchers as $matcher) {
				$length = $matcher->matches($string, $subvalue);
				if($maxLength === false || $length > $maxLength) {
					$maxLength = $length;
					$result = $subvalue;
				}
			}
			$value = $this->process($result);
			return $maxLength;
		}

		/**
		 * Converts the matched value.
		 *
		 * @param mixed $value Matched value.
		 *
		 * @return mixed Converted value.
		 */
		protected function process($value) {
			return $value;
		}
	}

	/**
	 * Matcher that requires its matchers in sequence.
	 *
	 * @internal
	 */
	class SerialMatcher extends CompositeMatcher {
		/**
		 * Matches every matcher in sequence.
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value.
		 *
		 * @return int|false Total length matched, or false.
		 */
		protected function match($string, &$value) {
			$results = array();
			$total_length = 0;
			foreach($this->matchers as $matcher) {
				if(($length = $matcher->matches($string, $result)) === false) return false;
				$total_length += $length;
				$results[] = $result;
				$string = substr($string, $length);
			}
			$value = $this->process($results);
			return $total_length;
		}

		/**
		 * Joins the matched parts.
		 *
		 * @param list<mixed> $results Matched parts.
		 *
		 * @return mixed Joined value.
		 */
		protected function process($results) {
			return implode('', $results);
		}
	}

	/**
	 * Serial matcher that returns one of its parts.
	 *
	 * @internal
	 */
	class SimpleSerialMatcher extends SerialMatcher {
		private $return_part_index;

		/**
		 * Creates the matcher.
		 *
		 * @param int $return_part_index Position of the part to return.
		 */
		public function __construct($return_part_index = 0) {
			$this->return_part_index = $return_part_index;
		}

		/**
		 * Returns one of the matched parts.
		 *
		 * @param list<mixed> $parts Matched parts.
		 *
		 * @return mixed Part at the configured position.
		 */
		public function process($parts) {
			return $parts[$this->return_part_index];
		}
	}

	/**
	 * Matcher for a regular expression at the start of a text.
	 *
	 * @internal
	 */
	class RegexMatcher {
		private $regex;

		/**
		 * Creates the matcher.
		 *
		 * @param string $regex Pattern, without delimiters or anchor.
		 */
		public function __construct($regex) {
			$this->regex = $regex;
		}

		/**
		 * Matches the pattern at the start of a text.
		 *
		 * @wraps preg_match()
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value, or false.
		 *
		 * @return int|false Length matched, or false.
		 */
		public function matches($string, &$value) {
			if(preg_match("/^{$this->regex}/", $string, $matches)) {
				$value = $this->process($matches);
				return strlen($matches[0]);
			}
			$value = false;
			return false;
		}

		/**
		 * Converts the regex matches.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return mixed Whole match.
		 */
		protected function process($matches) {
			return $matches[0];
		}
	}
	
	/**
	 * Finds the annotations of a docblock.
	 *
	 * @internal
	 */
	class AnnotationsMatcher {
		/**
		 * Finds every annotation in a docblock.
		 *
		 * @param string $string      Docblock.
		 * @param mixed  $annotations Receives the parameters grouped by annotation name.
		 *
		 * @return void
		 */
		public function matches($string, &$annotations) {
			$annotations = array();
			$annotation_matcher = new AnnotationMatcher;
			while(true) {
				if(preg_match('/\s(?=@)/', $string, $matches, PREG_OFFSET_CAPTURE)) {
					$offset = $matches[0][1] + 1;
					$string = substr($string, $offset);
				}  else {
					return; // no more annotations
				}
				if(($length = $annotation_matcher->matches($string, $data)) !== false) {
					$string = substr($string, $length);
					list($name, $params) = $data;
					$annotations[$name][] = $params;
				}
			}
		}
	}
	
	/**
	 * Matches one annotation: at sign, name, and parameters.
	 *
	 * @internal
	 */
	class AnnotationMatcher extends SerialMatcher {
		/**
		 * Adds the at sign, name, and parameters matchers.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new RegexMatcher('@'));
			$this->add(new RegexMatcher('[A-Z][a-zA-Z0-9_]*'));
			$this->add(new AnnotationParametersMatcher);
		}

		/**
		 * Returns the name and the parameters.
		 *
		 * @param list<mixed> $results Matched parts.
		 *
		 * @return array{0: string, 1: array<string, mixed>} Name and parameters.
		 */
		protected function process($results) {
			return array($results[1], $results[2]);
		}
	}

	/**
	 * Matcher that returns a fixed value.
	 *
	 * @internal
	 */
	class ConstantMatcher extends RegexMatcher {
		private $constant;

		/**
		 * Creates the matcher.
		 *
		 * @param string $regex    Pattern.
		 * @param mixed  $constant Value returned on match.
		 */
		public function __construct($regex, $constant) {
			parent::__construct($regex);
			$this->constant = $constant;
		}

		/**
		 * Returns the configured value.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return mixed Configured value.
		 */
		protected function process($matches) {
			return $this->constant;
		}
	}

	/**
	 * Matches the parameters of an annotation.
	 *
	 * @internal
	 */
	class AnnotationParametersMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for no parameters, empty parentheses, or a list of values in parentheses.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new ConstantMatcher('', array()));
			$this->add(new ConstantMatcher('\(\)', array()));
			$params_matcher = new SimpleSerialMatcher(1);
			$params_matcher->add(new RegexMatcher('\(\s*'));
			$params_matcher->add(new AnnotationValuesMatcher);
			$params_matcher->add(new RegexMatcher('\s*\)'));
			$this->add($params_matcher);
		}
	}

	/**
	 * Matches the content between the parentheses.
	 *
	 * @internal
	 */
	class AnnotationValuesMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for a single value or a list of key-value pairs.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationTopValueMatcher);
			$this->add(new AnnotationHashMatcher);
		}
	}
	
	/**
	 * Matches the unnamed parameter.
	 *
	 * @internal
	 */
	class AnnotationTopValueMatcher extends AnnotationValueMatcher {
		/**
		 * Stores an unnamed parameter as `value`.
		 *
		 * @param mixed $value Value.
		 *
		 * @return array{value: mixed} Parameters.
		 */
		protected function process($value) {
			return array('value' => $value);
		}
	}

	/**
	 * Matches one value.
	 *
	 * @internal
	 */
	class AnnotationValueMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for a boolean, null, string, number, array, class constant, or nested annotation.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new ConstantMatcher('true', true));
			$this->add(new ConstantMatcher('false', false));
			$this->add(new ConstantMatcher('TRUE', true));
			$this->add(new ConstantMatcher('FALSE', false));
			$this->add(new ConstantMatcher('NULL', null));
			$this->add(new ConstantMatcher('null', null));
			$this->add(new AnnotationStringMatcher);
			$this->add(new AnnotationNumberMatcher);
			$this->add(new AnnotationArrayMatcher);
			$this->add(new AnnotationStaticConstantMatcher);
			$this->add(new NestedAnnotationMatcher);
		}
	}

	/**
	 * Matches the key of a pair.
	 *
	 * @internal
	 */
	class AnnotationKeyMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for a parameter name, a string, or an integer.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new RegexMatcher('[a-zA-Z][a-zA-Z0-9_]*'));
			$this->add(new AnnotationStringMatcher);
			$this->add(new AnnotationIntegerMatcher);
		}
	}

	/**
	 * Matches one key-value pair.
	 *
	 * @internal
	 */
	class AnnotationPairMatcher extends SerialMatcher {
		/**
		 * Adds the matchers for `key = value`.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationKeyMatcher);
			$this->add(new RegexMatcher('\s*=\s*'));
			$this->add(new AnnotationValueMatcher);
		}

		/**
		 * Returns the pair as an array.
		 *
		 * @param list<mixed> $parts Key, separator, and value.
		 *
		 * @return array<string|int, mixed> Pair.
		 */
		protected function process($parts) {
			return array($parts[0] => $parts[2]);
		}
	}

	/**
	 * Matches key-value pairs.
	 *
	 * @internal
	 */
	class AnnotationHashMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for one or more key-value pairs.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationPairMatcher);
			$this->add(new AnnotationMorePairsMatcher);
		}
	}

	/**
	 * Matches a pair followed by more pairs.
	 *
	 * @internal
	 */
	class AnnotationMorePairsMatcher extends SerialMatcher {
		/**
		 * Adds the matchers for a key-value pair followed by more pairs.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationPairMatcher);
			$this->add(new RegexMatcher('\s*,\s*'));
			$this->add(new AnnotationHashMatcher);
		}

		/**
		 * Matches the sequence.
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value.
		 *
		 * @return int|false Length matched, or false.
		 */
		protected function match($string, &$value) {
			$result = parent::match($string, $value);
			return $result;
		}

		/**
		 * Merges the first item with the rest.
		 *
		 * @param list<mixed> $parts Matched parts.
		 *
		 * @return array<string|int, mixed> Merged items.
		 */
		public function process($parts) {
			return array_merge($parts[0], $parts[2]);
		}
	}

	/**
	 * Matches an array in braces.
	 *
	 * @internal
	 */
	class AnnotationArrayMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for `{}` or a list of values in braces.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new ConstantMatcher('{}', array()));
			$values_matcher = new SimpleSerialMatcher(1);
			$values_matcher->add(new RegexMatcher('\s*{\s*'));
			$values_matcher->add(new AnnotationArrayValuesMatcher);
			$values_matcher->add(new RegexMatcher('\s*}\s*'));
			$this->add($values_matcher);
		}
	}

	/**
	 * Matches the content of an array.
	 *
	 * @internal
	 */
	class AnnotationArrayValuesMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for one or more array values.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationArrayValueMatcher);
			$this->add(new AnnotationMoreValuesMatcher);
		}
	}

	/**
	 * Matches an array value followed by more values.
	 *
	 * @internal
	 */
	class AnnotationMoreValuesMatcher extends SimpleSerialMatcher {
		/**
		 * Adds the matchers for an array value followed by more values.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationArrayValueMatcher);
			$this->add(new RegexMatcher('\s*,\s*'));
			$this->add(new AnnotationArrayValuesMatcher);
		}

		/**
		 * Matches the sequence.
		 *
		 * @param string $string Text.
		 * @param mixed  $value  Receives the matched value.
		 *
		 * @return int|false Length matched, or false.
		 */
		protected function match($string, &$value) {
			$result = parent::match($string, $value);
			return $result;
		}

		/**
		 * Merges the first item with the rest.
		 *
		 * @param list<mixed> $parts Matched parts.
		 *
		 * @return array<string|int, mixed> Merged items.
		 */
		public function process($parts) {
			return array_merge($parts[0], $parts[2]);
		}
	}

	/**
	 * Matches one array item.
	 *
	 * @internal
	 */
	class AnnotationArrayValueMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for a value or a key-value pair inside an array.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationValueInArrayMatcher);
			$this->add(new AnnotationPairMatcher);
		}
	}

	/**
	 * Matches a value inside an array.
	 *
	 * @internal
	 */
	class AnnotationValueInArrayMatcher extends AnnotationValueMatcher {
		/**
		 * Wraps a value as a list item.
		 *
		 * @param mixed $value Value.
		 *
		 * @return list<mixed> Item.
		 */
		public function process($value) {
			return array($value);
		}
	}

	/**
	 * Matches a quoted string.
	 *
	 * @internal
	 */
	class AnnotationStringMatcher extends ParallelMatcher {
		/**
		 * Adds the matchers for a single- or double-quoted string.
		 *
		 * @return void
		 */
		protected function build() {
			$this->add(new AnnotationSingleQuotedStringMatcher);
			$this->add(new AnnotationDoubleQuotedStringMatcher);
		}
	}

	/**
	 * Matches a number.
	 *
	 * @internal
	 */
	class AnnotationNumberMatcher extends RegexMatcher {
		/**
		 * Creates the matcher for integers and decimals.
		 */
		public function __construct() {
			parent::__construct("-?[0-9]*\.?[0-9]*");
		}

		/**
		 * Converts the match into a number.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return int|float Number.
		 */
		protected function process($matches) {
			$isFloat = strpos($matches[0], '.') !== false;
			return $isFloat ? (float) $matches[0] : (int) $matches[0];
		}
	}
	
	/**
	 * Matches an integer.
	 *
	 * @internal
	 */
	class AnnotationIntegerMatcher extends RegexMatcher {
		/**
		 * Creates the matcher for integers.
		 */
		public function __construct() {
			parent::__construct("-?[0-9]*");
		}

		/**
		 * Converts the match into an integer.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return int Number.
		 */
		protected function process($matches) {
			return (int) $matches[0];
		}
	}

	/**
	 * Matches a single-quoted string.
	 *
	 * @internal
	 */
	class AnnotationSingleQuotedStringMatcher extends RegexMatcher {
		/**
		 * Creates the matcher for single-quoted strings.
		 */
		public function __construct() {
			parent::__construct("'([^']*)'");
		}

		/**
		 * Returns the string without quotes.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return string String.
		 */
		protected function process($matches) {
			return $matches[1];
		}
	}

	/**
	 * Matches a double-quoted string.
	 *
	 * @internal
	 */
	class AnnotationDoubleQuotedStringMatcher extends RegexMatcher {
		/**
		 * Creates the matcher for double-quoted strings.
		 */
		public function __construct() {
			parent::__construct('"([^"]*)"');
		}

		/**
		 * Returns the string without quotes.
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return string String.
		 */
		protected function process($matches) {
			return $matches[1];
		}
	}

	/**
	 * Matches a class constant.
	 *
	 * @internal
	 */
	class AnnotationStaticConstantMatcher extends RegexMatcher {
		/**
		 * Creates the matcher for class constants (`Class::NAME`).
		 */
		public function __construct() {
			parent::__construct('(\w+::\w+)');
		}

		/**
		 * Returns the value of the constant, with a notice when it is not defined.
		 *
		 * @wraps constant()
		 *
		 * @param list<string> $matches Matches.
		 *
		 * @return mixed Value of the constant, or false.
		 */
		protected function process($matches) {
			$name = $matches[1];
			if(!defined($name)) {
				trigger_error("Constant '$name' used in annotation was not defined.");
				return false;
			}
			return constant($name);
		}
		
	}

	/**
	 * Matches an annotation used as a value.
	 *
	 * @internal
	 */
	class NestedAnnotationMatcher extends AnnotationMatcher {
		/**
		 * Creates the nested annotation.
		 *
		 * @param array<int, mixed> $result Name (position 1) and parameters (position 2).
		 *
		 * @return Annotation|false Annotation, or false.
		 */
		protected function process($result) {
			$builder = new AnnotationsBuilder;
			return $builder->instantiateAnnotation($result[1], $result[2]);
		}
	}	
?>
