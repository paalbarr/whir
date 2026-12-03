# ReflectionAnnotatedClass

Reflects a class and gives access to its annotations and to those of its members.

***

* Full name: `\ReflectionAnnotatedClass`
* Parent class: [`ReflectionClass`](https://www.php.net/manual/en/class.reflectionclass.php)

## Methods

### __construct

Reflects a class and reads its annotations.

```php
public __construct(object|string $class): mixed
```

**Parameters:**

| Parameter | Type               | Description           |
|-----------|--------------------|-----------------------|
| `$class`  | **object\|string** | Object or class name. |

***

### hasAnnotation

Tells whether the element has an annotation of a class.

```php
public hasAnnotation(string $class): bool
```

```php
$Element = new ReflectionAnnotatedClass("ClientePDO");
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
$Element = new ReflectionAnnotatedClass("ClientePDO");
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
$Element = new ReflectionAnnotatedClass("ClientePDO");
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
$Element = new ReflectionAnnotatedClass("ClientePDO");
$types = $Element->getAllAnnotations("PDOType");
```

**Parameters:**

| Parameter      | Type              | Description                         |
|----------------|-------------------|-------------------------------------|
| `$restriction` | **string\|false** | Annotation class, or false for all. |

**Return Value:**

Annotations.

***

### getConstructor

Returns the constructor, with its annotations.

```php
public getConstructor(): \ReflectionAnnotatedMethod|null
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
$Constructor = $Class->getConstructor();
```

**Return Value:**

Constructor, or null when the class has none.

***

### getMethod

Returns a method, with its annotations.

```php
public getMethod(string $name): \ReflectionAnnotatedMethod
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
$Method = $Class->getMethod("get");
```

**Parameters:**

| Parameter | Type       | Description  |
|-----------|------------|--------------|
| `$name`   | **string** | Method name. |

**Return Value:**

Method.

***

### getMethods

Returns the methods, with their annotations.

```php
public getMethods(int $filter = -1): list<\ReflectionAnnotatedMethod>
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
foreach ($Class->getMethods() as $Method) {
    echo $Method->getName();
}
```

**Parameters:**

| Parameter | Type    | Description                                    |
|-----------|---------|------------------------------------------------|
| `$filter` | **int** | `ReflectionMethod::IS_*` flags, or -1 for all. |

**Return Value:**

Methods.

***

### getProperty

Returns a property, with its annotations.

```php
public getProperty(string $name): \ReflectionAnnotatedProperty
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
$type = $Class->getProperty("correo")->getAnnotation("PDOType");
```

**Parameters:**

| Parameter | Type       | Description    |
|-----------|------------|----------------|
| `$name`   | **string** | Property name. |

**Return Value:**

Property.

***

### getProperties

Returns the properties, with their annotations.

```php
public getProperties(int $filter = -1): list<\ReflectionAnnotatedProperty>
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
foreach ($Class->getProperties() as $Property) {
    $type = $Property->getAnnotation("PDOType");
}
```

**Parameters:**

| Parameter | Type    | Description                                      |
|-----------|---------|--------------------------------------------------|
| `$filter` | **int** | `ReflectionProperty::IS_*` flags, or -1 for all. |

**Return Value:**

Properties.

***

### getInterfaces

Returns the interfaces, with their annotations.

```php
public getInterfaces(): list<\ReflectionAnnotatedClass>
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
$interfaces = $Class->getInterfaces();
```

**Return Value:**

Interfaces.

***

### getParentClass

Returns the parent class, with its annotations.

```php
public getParentClass(): \ReflectionAnnotatedClass|false
```

```php
$Class = new ReflectionAnnotatedClass("ClientePDO");
$Parent = $Class->getParentClass();
```

**Return Value:**

Parent class, or false when there is none.

***

---

[Documentation index](../DOCUMENTATION.md)
