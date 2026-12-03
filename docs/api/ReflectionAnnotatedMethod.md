# ReflectionAnnotatedMethod

Reflects a method and gives access to its annotations.

***

* Full name: `\ReflectionAnnotatedMethod`
* Parent class: [`ReflectionMethod`](https://www.php.net/manual/en/class.reflectionmethod.php)

## Methods

### __construct

Reflects a method and reads its annotations.

```php
public __construct(object|string $class, string $name): mixed
```

**Parameters:**

| Parameter | Type               | Description           |
|-----------|--------------------|-----------------------|
| `$class`  | **object\|string** | Object or class name. |
| `$name`   | **string**         | Method name.          |

***

### hasAnnotation

Tells whether the element has an annotation of a class.

```php
public hasAnnotation(string $class): bool
```

```php
$Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
if ($Element->hasAnnotation("PDOType")) {
    // annotated
}
```

**Parameters:**

| Parameter | Type       | Description       |
|-----------|------------|-------------------|
| `$class`  | **string** | Annotation class. |

**Return Value:**

True when the element has it.

***

### getAnnotation

Returns the last annotation of a class on the element.

```php
public getAnnotation(string $annotation): \Annotation|false
```

```php
$Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
$type = $Element->getAnnotation("PDOType");
```

**Parameters:**

| Parameter     | Type       | Description       |
|---------------|------------|-------------------|
| `$annotation` | **string** | Annotation class. |

**Return Value:**

Annotation, or false when the element does not have it.

***

### getAnnotations

Returns the last annotation of each class on the element.

```php
public getAnnotations(): list<\Annotation>
```

```php
$Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
$annotations = $Element->getAnnotations();
```

**Return Value:**

Annotations.

***

### getAllAnnotations

Returns every annotation on the element, optionally of one class.

```php
public getAllAnnotations(string|false $restriction = false): list<\Annotation>
```

```php
$Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
$types = $Element->getAllAnnotations("PDOType");
```

**Parameters:**

| Parameter      | Type              | Description                         |
|----------------|-------------------|-------------------------------------|
| `$restriction` | **string\|false** | Annotation class, or false for all. |

**Return Value:**

Annotations.

***

### getDeclaringClass

Returns the class that declares the method, with its annotations.

```php
public getDeclaringClass(): \ReflectionAnnotatedClass
```

```php
$Element = new ReflectionAnnotatedMethod("ClientePDO", "get");
$Class = $Element->getDeclaringClass();
```

**Return Value:**

Class.

***

---

[Documentation index](../DOCUMENTATION.md)
