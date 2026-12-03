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
	 
	include_once(WHIR."/src/io_whirize/core/class_Annotation_parser.php");
	
	/**
	 * Base class of every annotation.
	 *
	 * An annotation is written in a docblock with its class name after an at sign,
	 * optionally with parameters in parentheses. Each parameter must be a public
	 * property of the annotation class; `value` receives an unnamed parameter.
	 *
	 * @api
	 */
	class Annotation {
		/**
		 * Unnamed parameter of the annotation.
		 */
		public $value;
		private static $creationStack = array();
		
		/**
		 * Creates an annotation from its parameters.
		 *
		 * Called by Addendum while reading a docblock.
		 *
		 * @param array<string, mixed>                                $data   Parameters written in the annotation.
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty|false $target Annotated element, or false when nested.
		 *
		 * @throws ErrorException When the annotation refers to itself, or the Target annotation does not allow the element.
		 */
		public final function __construct($data = array(), $target = false) {
			$reflection = new ReflectionClass($this);
			$class = $reflection->getName();
			if(isset(self::$creationStack[$class])) {
				throw new ErrorException("Circular annotation reference on '$class'", 0, E_USER_ERROR);
				return;
			}
			self::$creationStack[$class] = true;
			foreach($data as $key => $value) {
				if($reflection->hasProperty($key)) {
					$this->$key = $value;
				} else {
					trigger_error("Property '$key' not defined for annotation '$class'");
				}
			}
			$this->checkTargetConstraints($target);
			$this->checkConstraints($target);
			unset(self::$creationStack[$class]);
		}
		
		/**
		 * Checks that the annotation is allowed on the element, when its class has a Target annotation.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty|false $target Annotated element.
		 *
		 * @throws ErrorException When the element is not allowed.
		 *
		 * @return void
		 */
		private function checkTargetConstraints($target) {
			$reflection = new ReflectionAnnotatedClass($this);
			if($reflection->hasAnnotation('Target')) {
				$value = $reflection->getAnnotation('Target')->value;
				$values = is_array($value) ? $value : array($value);
				foreach($values as $value) {
					if($value == 'class' && $target instanceof ReflectionClass) return;
					if($value == 'method' && $target instanceof ReflectionMethod) return;
					if($value == 'property' && $target instanceof ReflectionProperty) return;
					if($value == 'nested' && $target === false) return;
				}
				if($target === false) {
					throw new ErrorException("Annotation '".get_class($this)."' nesting not allowed", 0, E_USER_ERROR);
				} else {
					throw new ErrorException("Annotation '".get_class($this)."' not allowed on ".$this->createName($target), 0, E_USER_ERROR);
				}
			}
		}

		/**
		 * Returns a readable name of an element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $target Element.
		 *
		 * @return string `Class`, `Class::method`, or `Class::$property`.
		 */
		private function createName($target) {
			if($target instanceof ReflectionMethod) {
				return $target->getDeclaringClass()->getName().'::'.$target->getName();
			} elseif($target instanceof ReflectionProperty) {
				return $target->getDeclaringClass()->getName().'::$'.$target->getName();
			} else {
				return $target->getName();
			}
		}
		
		/**
		 * Checks additional constraints; override it in an annotation class.
		 *
		 * ```php
		 * class Length extends Annotation {
		 *     protected function checkConstraints($target) {
		 *         if (!is_int($this->value)) {
		 *             throw new InvalidArgumentException("Length must be an integer.");
		 *         }
		 *     }
		 * }
		 * ```
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty|false $target Annotated element.
		 *
		 * @return void
		 */
		protected function checkConstraints($target) {}
	}

	/**
	 * Holds the annotations of one element.
	 *
	 * @internal
	 */
	class AnnotationsCollection {
		private $annotations;

		/**
		 * Creates the collection.
		 *
		 * @param array<string, list<Annotation>> $annotations Annotations grouped by class.
		 */
		public function __construct($annotations) {
			$this->annotations = $annotations;
		}

		/**
		 * Tells whether the collection has an annotation of a class.
		 *
		 * @param string $class Annotation class.
		 *
		 * @return bool True when present.
		 */
		public function hasAnnotation($class) {
			$class = Addendum::resolveClassName($class);
			return isset($this->annotations[$class]);
		}

		/**
		 * Returns the last annotation of a class.
		 *
		 * @param string $class Annotation class.
		 *
		 * @return Annotation|false Annotation, or false when absent.
		 */
		public function getAnnotation($class) {
			$class = Addendum::resolveClassName($class);
			return isset($this->annotations[$class]) ? end($this->annotations[$class]) : false;
		}

		/**
		 * Returns the last annotation of each class.
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAnnotations() {
			$result = array();
			foreach($this->annotations as $instances) {
				$result[] = end($instances);
			}
			return $result;
		}
		
		/**
		 * Returns every annotation, optionally of one class.
		 *
		 * @param string|false $restriction Annotation class, or false for all.
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAllAnnotations($restriction = false) {
			$restriction = Addendum::resolveClassName($restriction);
			$result = array();
			foreach($this->annotations as $class => $instances) {
				if(!$restriction || $restriction == $class) {
					$result = array_merge($result, $instances);
				}
			}
			return $result;
		}
	}
	
	/**
	 * Restricts the elements an annotation class may be written on.
	 *
	 * Its value is `class`, `method`, `property`, `nested`, or a list of them.
	 *
	 * @internal
	 */
	class Annotation_Target extends Annotation {}
	
	/**
	 * Reads the annotations of an element and creates them.
	 *
	 * @internal
	 */
	class AnnotationsBuilder {
		private static $cache = array();
		
		/**
		 * Reads the annotations of an element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $targetReflection Element.
		 *
		 * @return AnnotationsCollection Annotations of the element.
		 */
		public function build($targetReflection) {
			$data = $this->parse($targetReflection);
			$annotations = array();
			foreach($data as $class => $parameters) {
				foreach($parameters as $params) {
					$annotation = $this->instantiateAnnotation($class, $params, $targetReflection);
					if($annotation !== false) {
						$annotations[get_class($annotation)][] = $annotation;
					}
				}
			}
			return new AnnotationsCollection($annotations);
		}

		/**
		 * Creates an annotation when its class exists, extends Annotation, and is not ignored.
		 *
		 * @param string                                                    $class            Annotation name as written.
		 * @param array<string, mixed>                                      $parameters       Parameters.
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty|false $targetReflection Annotated element.
		 *
		 * @return Annotation|false Annotation, or false when the name is not an annotation.
		 */
		public function instantiateAnnotation($class, $parameters, $targetReflection = false) {
			$class = Addendum::resolveClassName($class);
			if(is_subclass_of($class, 'Annotation') && !Addendum::ignores($class) || $class == 'Annotation') {
				$annotationReflection = new ReflectionClass($class);
				return $annotationReflection->newInstance($parameters, $targetReflection);
			}
			return false;
		}
		
		/**
		 * Parses the docblock of an element, with a cache per element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $reflection Element.
		 *
		 * @return array<string, list<array<string, mixed>>> Parameters grouped by annotation name.
		 */
		private function parse($reflection) {
			$key = $this->createName($reflection);
			if(!isset(self::$cache[$key])) {
				$parser = new AnnotationsMatcher;
				$parser->matches($this->getDocComment($reflection), $data);
				self::$cache[$key] = $data;
			}
			return self::$cache[$key];
		}
		
		/**
		 * Returns the cache key of an element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $target Element.
		 *
		 * @return string `Class`, `Class::method`, or `Class::$property`.
		 */
		private function createName($target) {
			if($target instanceof ReflectionMethod) {
				return $target->getDeclaringClass()->getName().'::'.$target->getName();
			} elseif($target instanceof ReflectionProperty) {
				return $target->getDeclaringClass()->getName().'::$'.$target->getName();
			} else {
				return $target->getName();
			}
		}
		
		/**
		 * Returns the docblock of an element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $reflection Element.
		 *
		 * @return string|false Docblock, or false when there is none.
		 */
		protected function getDocComment($reflection) {
			return Addendum::getDocComment($reflection);
		}
		
		/**
		 * Empties the parse cache.
		 *
		 * @return void
		 */
		public static function clearCache() {
			self::$cache = array();
		}
	}
	
	/**
	 * Reflects a class and gives access to its annotations and to those of its members.
	 *
	 * @api
	 */
	class ReflectionAnnotatedClass extends ReflectionClass {
		private $annotations;
		
		/**
		 * Reflects a class and reads its annotations.
		 *
		 * @param object|string $class Object or class name.
		 */
		public function __construct($class) {
			parent::__construct($class);
			$this->annotations = $this->createAnnotationBuilder()->build($this);
		}
		
		/**
		 * Tells whether the element has an annotation of a class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedClass("ClientePDO");
		 * if ($Element->hasAnnotation("PDOType")) {
		 *     // annotated
		 * }
		 * ```
		 *
		 * @param string $class Annotation class.
		 *
		 * @return bool True when the element has it.
		 */
		public function hasAnnotation($class) {
			return $this->annotations->hasAnnotation($class);
		}
		
		/**
		 * Returns the last annotation of a class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedClass("ClientePDO");
		 * $type = $Element->getAnnotation("PDOType");
		 * ```
		 *
		 * @param string $annotation Annotation class.
		 *
		 * @return Annotation|false Annotation, or false when the element does not have it.
		 */
		public function getAnnotation($annotation) {
			return $this->annotations->getAnnotation($annotation);
		}
		
		/**
		 * Returns the last annotation of each class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedClass("ClientePDO");
		 * $annotations = $Element->getAnnotations();
		 * ```
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAnnotations() {
			return $this->annotations->getAnnotations();
		}
		
		/**
		 * Returns every annotation on the element, optionally of one class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedClass("ClientePDO");
		 * $types = $Element->getAllAnnotations("PDOType");
		 * ```
		 *
		 * @param string|false $restriction Annotation class, or false for all.
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAllAnnotations($restriction = false) {
			return $this->annotations->getAllAnnotations($restriction);
		}
		
		/**
		 * Returns the constructor, with its annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * $Constructor = $Class->getConstructor();
		 * ```
		 *
		 * @return ReflectionAnnotatedMethod|null Constructor, or null when the class has none.
		 */
		#[\ReturnTypeWillChange]
		public function getConstructor() {
			return $this->createReflectionAnnotatedMethod(parent::getConstructor());
		}
		
		/**
		 * Returns a method, with its annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * $Method = $Class->getMethod("get");
		 * ```
		 *
		 * @param string $name Method name.
		 *
		 * @return ReflectionAnnotatedMethod Method.
		 */
		#[\ReturnTypeWillChange]
		public function getMethod($name) {
			return $this->createReflectionAnnotatedMethod(parent::getMethod($name));
		}
		
		/**
		 * Returns the methods, with their annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * foreach ($Class->getMethods() as $Method) {
		 *     echo $Method->getName();
		 * }
		 * ```
		 *
		 * @param int $filter `ReflectionMethod::IS_*` flags, or -1 for all.
		 *
		 * @return list<ReflectionAnnotatedMethod> Methods.
		 */
		#[\ReturnTypeWillChange]
		public function getMethods($filter = -1) {
			$result = array();
			foreach(parent::getMethods($filter) as $method) {
				$result[] = $this->createReflectionAnnotatedMethod($method);
			}
			return $result;
		}
		
		/**
		 * Returns a property, with its annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * $type = $Class->getProperty("correo")->getAnnotation("PDOType");
		 * ```
		 *
		 * @param string $name Property name.
		 *
		 * @return ReflectionAnnotatedProperty Property.
		 */
		#[\ReturnTypeWillChange]
		public function getProperty($name) {
			return $this->createReflectionAnnotatedProperty(parent::getProperty($name));
		}
		
		/**
		 * Returns the properties, with their annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * foreach ($Class->getProperties() as $Property) {
		 *     $type = $Property->getAnnotation("PDOType");
		 * }
		 * ```
		 *
		 * @param int $filter `ReflectionProperty::IS_*` flags, or -1 for all.
		 *
		 * @return list<ReflectionAnnotatedProperty> Properties.
		 */
		#[\ReturnTypeWillChange]
		public function getProperties($filter = -1) {
			$result = array();
			foreach(parent::getProperties($filter) as $property) {
				$result[] = $this->createReflectionAnnotatedProperty($property);
			}
			return $result;
		}
		
		/**
		 * Returns the interfaces, with their annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * $interfaces = $Class->getInterfaces();
		 * ```
		 *
		 * @return list<ReflectionAnnotatedClass> Interfaces.
		 */
		#[\ReturnTypeWillChange]
		public function getInterfaces() {
			$result = array();
			foreach(parent::getInterfaces() as $interface) {
				$result[] = $this->createReflectionAnnotatedClass($interface);
			}
			return $result;
		}
		
		/**
		 * Returns the parent class, with its annotations.
		 *
		 * ```php
		 * $Class = new ReflectionAnnotatedClass("ClientePDO");
		 * $Parent = $Class->getParentClass();
		 * ```
		 *
		 * @return ReflectionAnnotatedClass|false Parent class, or false when there is none.
		 */
		#[\ReturnTypeWillChange]
		public function getParentClass() {
			$class = parent::getParentClass();
			return $this->createReflectionAnnotatedClass($class);
		}
		
		/**
		 * Creates the builder that reads the annotations.
		 *
		 * @return AnnotationsBuilder Builder.
		 */
		protected function createAnnotationBuilder() {
			return new AnnotationsBuilder();
		}
		
		/**
		 * Wraps a reflected class.
		 *
		 * @param ReflectionClass|false $class Class.
		 *
		 * @return ReflectionAnnotatedClass|false Annotated class, or false.
		 */
		private function createReflectionAnnotatedClass($class) {
			return ($class !== false) ? new ReflectionAnnotatedClass($class->getName()) : false;
		}
		
		/**
		 * Wraps a reflected method.
		 *
		 * @param ReflectionMethod|null $method Method.
		 *
		 * @return ReflectionAnnotatedMethod|null Annotated method, or null.
		 */
		private function createReflectionAnnotatedMethod($method) {
			return ($method !== null) ? new ReflectionAnnotatedMethod($this->getName(), $method->getName()) : null;
		}
		
		/**
		 * Wraps a reflected property.
		 *
		 * @param ReflectionProperty|null $property Property.
		 *
		 * @return ReflectionAnnotatedProperty|null Annotated property, or null.
		 */
		private function createReflectionAnnotatedProperty($property) {
			return ($property !== null) ? new ReflectionAnnotatedProperty($this->getName(), $property->getName()) : null;
		}
	}
	
	/**
	 * Reflects a method and gives access to its annotations.
	 *
	 * @api
	 */
	class ReflectionAnnotatedMethod extends ReflectionMethod {
		private $annotations;
		
		/**
		 * Reflects a method and reads its annotations.
		 *
		 * @param object|string $class Object or class name.
		 * @param string        $name  Method name.
		 */
		public function __construct($class, $name) {
			parent::__construct($class, $name);
			$this->annotations = $this->createAnnotationBuilder()->build($this);
		}
		
		/**
		 * Tells whether the element has an annotation of a class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
		 * if ($Element->hasAnnotation("PDOType")) {
		 *     // annotated
		 * }
		 * ```
		 *
		 * @param string $class Annotation class.
		 *
		 * @return bool True when the element has it.
		 */
		public function hasAnnotation($class) {
			return $this->annotations->hasAnnotation($class);
		}
		
		/**
		 * Returns the last annotation of a class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
		 * $type = $Element->getAnnotation("PDOType");
		 * ```
		 *
		 * @param string $annotation Annotation class.
		 *
		 * @return Annotation|false Annotation, or false when the element does not have it.
		 */
		public function getAnnotation($annotation) {
			return $this->annotations->getAnnotation($annotation);
		}
		
		/**
		 * Returns the last annotation of each class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
		 * $annotations = $Element->getAnnotations();
		 * ```
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAnnotations() {
			return $this->annotations->getAnnotations();
		}
		
		/**
		 * Returns every annotation on the element, optionally of one class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
		 * $types = $Element->getAllAnnotations("PDOType");
		 * ```
		 *
		 * @param string|false $restriction Annotation class, or false for all.
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAllAnnotations($restriction = false) {
			return $this->annotations->getAllAnnotations($restriction);
		}
		
		/**
		 * Returns the class that declares the method, with its annotations.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
		 * $Class = $Element->getDeclaringClass();
		 * ```
		 *
		 * @return ReflectionAnnotatedClass Class.
		 */
		#[\ReturnTypeWillChange]
		public function getDeclaringClass() {
			$class = parent::getDeclaringClass();
			return new ReflectionAnnotatedClass($class->getName());
		}
		
		/**
		 * Creates the builder that reads the annotations.
		 *
		 * @return AnnotationsBuilder Builder.
		 */
		protected function createAnnotationBuilder() {
			return new AnnotationsBuilder();
		}
	}
	
	/**
	 * Reflects a property and gives access to its annotations.
	 *
	 * @api
	 */
	class ReflectionAnnotatedProperty extends ReflectionProperty {
		private $annotations;
		
		/**
		 * Reflects a property and reads its annotations.
		 *
		 * @param object|string $class Object or class name.
		 * @param string        $name  Property name.
		 */
		public function __construct($class, $name) {
			parent::__construct($class, $name);
			$this->annotations = $this->createAnnotationBuilder()->build($this);
		}
		
		/**
		 * Tells whether the element has an annotation of a class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
		 * if ($Element->hasAnnotation("PDOType")) {
		 *     // annotated
		 * }
		 * ```
		 *
		 * @param string $class Annotation class.
		 *
		 * @return bool True when the element has it.
		 */
		public function hasAnnotation($class) {
			return $this->annotations->hasAnnotation($class);
		}
		
		/**
		 * Returns the last annotation of a class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
		 * $type = $Element->getAnnotation("PDOType");
		 * ```
		 *
		 * @param string $annotation Annotation class.
		 *
		 * @return Annotation|false Annotation, or false when the element does not have it.
		 */
		public function getAnnotation($annotation) {
			return $this->annotations->getAnnotation($annotation);
		}
		
		/**
		 * Returns the last annotation of each class on the element.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
		 * $annotations = $Element->getAnnotations();
		 * ```
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAnnotations() {
			return $this->annotations->getAnnotations();
		}
		
		/**
		 * Returns every annotation on the element, optionally of one class.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
		 * $types = $Element->getAllAnnotations("PDOType");
		 * ```
		 *
		 * @param string|false $restriction Annotation class, or false for all.
		 *
		 * @return list<Annotation> Annotations.
		 */
		public function getAllAnnotations($restriction = false) {
			return $this->annotations->getAllAnnotations($restriction);
		}
		
		/**
		 * Returns the class that declares the property, with its annotations.
		 *
		 * ```php
		 * $Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
		 * $Class = $Element->getDeclaringClass();
		 * ```
		 *
		 * @return ReflectionAnnotatedClass Class.
		 */
		#[\ReturnTypeWillChange]
		public function getDeclaringClass() {
			$class = parent::getDeclaringClass();
			return new ReflectionAnnotatedClass($class->getName());
		}
		
		/**
		 * Creates the builder that reads the annotations.
		 *
		 * @return AnnotationsBuilder Builder.
		 */
		protected function createAnnotationBuilder() {
			return new AnnotationsBuilder();
		}
	}
	
	/**
	 * Global settings and helpers of the annotation reader.
	 *
	 * @internal
	 */
	class Addendum {
		private static $rawMode;
		private static $ignore;
		private static $classnames = array();
		private static $annotations = false;
		
		/**
		 * Returns the docblock of an element.
		 *
		 * @param ReflectionClass|ReflectionMethod|ReflectionProperty $reflection Element.
		 *
		 * @return string|false Docblock, or false when there is none.
		 */
		public static function getDocComment($reflection) {
			if(self::checkRawDocCommentParsingNeeded()) {
				$docComment = new DocComment();
				return $docComment->get($reflection);
			} else {
				return $reflection->getDocComment();
			}
		}
		
		/**
		 * Tells whether docblocks must be read from the source because PHP discards them.
		 *
		 * This method must keep a docblock: its own docblock is how the check is made.
		 *
		 * @return bool True when PHP does not keep docblocks.
		 */
		private static function checkRawDocCommentParsingNeeded() {
			if(self::$rawMode === null) {
				$reflection = new ReflectionClass('Addendum');
				$method = $reflection->getMethod('checkRawDocCommentParsingNeeded');
				self::setRawMode($method->getDocComment() === false);
			}
			return self::$rawMode;
		}
		
		/**
		 * Turns reading docblocks from the source on or off.
		 *
		 * @param bool $enabled True to read them from the source.
		 *
		 * @return void
		 */
		public static function setRawMode($enabled = true) {
			if($enabled) {
				require_once(dirname(__FILE__).'/annotations/doc_comment.php');
			}
			self::$rawMode = $enabled;
		}
		
		/**
		 * Stops ignoring every annotation class.
		 *
		 * @return void
		 */
		public static function resetIgnoredAnnotations() {
			self::$ignore = array();
		}
		
		/**
		 * Tells whether an annotation class is ignored.
		 *
		 * @param string $class Annotation class.
		 *
		 * @return bool True when ignored.
		 */
		public static function ignores($class) {
			return isset(self::$ignore[$class]);
		}
		
		/**
		 * Ignores the annotation classes given as arguments.
		 *
		 * @return void
		 */
		public static function ignore() {
			foreach(func_get_args() as $class) {
				self::$ignore[$class] = true;
			}
		}

		/**
		 * Returns the declared annotation class that a written name refers to.
		 *
		 * A name also matches classes that end in `_<name>`, such as `Annotation_Target` for `Target`.
		 *
		 * @param string|false $class Name as written.
		 *
		 * @throws ErrorException When more than one class matches.
		 *
		 * @return string|false Class name; the name itself when nothing matches.
		 */
		public static function resolveClassName($class) {
			if(isset(self::$classnames[$class])) return self::$classnames[$class];
			$matching = array();
			foreach(self::getDeclaredAnnotations() as $declared) {
				if($declared == $class) {
					$matching[] = $declared;
				} else {
					$pos = strrpos($declared, "_$class");
					if($pos !== false && ($pos + strlen($class) == strlen($declared) - 1)) {
						$matching[] = $declared;
					}
				}
			}
			$result = null;
			switch(count($matching)) {
				case 0: $result = $class; break;
				case 1: $result = $matching[0]; break;
				default: throw new ErrorException("Cannot resolve class name for '$class'. Possible matches: " . join(', ', $matching), 0, E_USER_ERROR);
			}
			self::$classnames[$class] = $result;
			return $result;
		}

		/**
		 * Returns the declared annotation classes.
		 *
		 * @return list<string> Class names.
		 */
		private static function getDeclaredAnnotations() {
			if(!self::$annotations) {
				self::$annotations = array();
				foreach(get_declared_classes() as $class) {
					if(is_subclass_of($class, 'Annotation') || $class == 'Annotation') self::$annotations[] = $class;
				}
			}
			return self::$annotations;
		}

		
	}
?>
