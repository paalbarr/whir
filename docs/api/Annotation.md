# Annotation

Base class of every annotation.

An annotation is written in a docblock with its class name after an at sign,
optionally with parameters in parentheses. Each parameter must be a public
property of the annotation class; `value` receives an unnamed parameter.

***

* Full name: `\Annotation`

## Properties

### value

Unnamed parameter of the annotation.

```php
public $value
```

***

## Methods

### __construct

Creates an annotation from its parameters.

```php
final public __construct(array<string,mixed> $data = array(), \ReflectionClass|\ReflectionMethod|\ReflectionProperty|false $target = false): mixed
```

Called by Addendum while reading a docblock.

* This method is **final**.
**Parameters:**

| Parameter | Type                                                                | Description                              |
|-----------|---------------------------------------------------------------------|------------------------------------------|
| `$data`   | **array<string,mixed>**                                             | Parameters written in the annotation.    |
| `$target` | **\ReflectionClass\|\ReflectionMethod\|\ReflectionProperty\|false** | Annotated element, or false when nested. |

**Throws:**

When the annotation refers to itself, or the Target annotation does not allow the element.
- [`ErrorException`](https://www.php.net/manual/en/class.errorexception.php)

***

---

[Documentation index](../DOCUMENTATION.md)
