# ReflectionAnnotatedProperty

Reflects a property and gives access to its annotations.

***

* Full name: `\ReflectionAnnotatedProperty`
* Parent class: [`ReflectionProperty`](https://www.php.net/manual/en/class.reflectionproperty.php)

## Methods

### __construct

Reflects a property and reads its annotations.

```php
public __construct(object|string $class, string $name): mixed
```

**Parameters:**

| Parameter | Type               | Description           |
|-----------|--------------------|-----------------------|
| `$class`  | **object\|string** | Object or class name. |
| `$name`   | **string**         | Property name.        |

***

### hasAnnotation

Tells whether the element has an annotation of a class.

```php
public hasAnnotation(string $class): bool
```

```php
$Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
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
$Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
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
$Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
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
$Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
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

Returns the class that declares the property, with its annotations.

```php
public getDeclaringClass(): \ReflectionAnnotatedClass
```

```php
$Element = new ReflectionAnnotatedProperty("ClientePDO", "correo");
$Class = $Element->getDeclaringClass();
```

**Return Value:**

Class.

***

---

[Documentation index](../DOCUMENTATION.md)
