# PDOType

Describes one input field of an action.

It is written as an annotation in the docblock of a property of a PDO class,
and read by `Validator` and `Mutator`. The `Validator` class shows a complete
PDO class.

This docblock must not mention the annotation with its at sign: Addendum reads
it when the annotation is created, and would create it again.

***

* Full name: `\PDOType`
* Parent class: [`\Annotation`](./Annotation.md)

## Properties

### type

Validation type, with an optional maximum length in brackets (`alpha[80]`).

```php
public $type
```

***

### required

Whether the field must be present and not empty.

```php
public $required
```

***

### unique

Whether the field must be unique; informative, reported by `Validator::getUnique()`.

```php
public $unique
```

***

### mutate

Conversion applied by `Mutator`.

```php
public $mutate
```

***

### label

Readable name of the field.

```php
public $label
```

***

### alert

Message added when validation fails.

```php
public $alert
```

***

## Inherited methods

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
