# Validator

Validates the input of an action against the `@PDOType` of each field.

The `type` of the annotation selects the rule; a size in brackets sets the
maximum length (`alpha[80]`):

| `type` | Accepts |
|---|---|
| `alpha` | Letters, Spanish accented letters, spaces, and `.,;:_()&*$-+/` |
| `alphanumeric` | The same, plus digits |
| `numeric` | Non-negative integers without leading zeros |
| `nozero` | Positive integers |
| `email` | E-mail addresses |
| `date` | `d/m/yyyy` |
| `password` | Letters, digits, spaces, and `.,;_@` |
| `url` | `http`, `https`, or `ftp` addresses |
| `year` | Any value |

A field with an unknown `type` is not validated. An empty field is validated only
when the annotation has `required=true`. The alert of every field that fails
is added to the result.

```php
class ClientePDO {
    // The annotation goes in the docblock of each property:
    // @PDOType(type='email', required=true, mutate='lowercase', label='Correo', alert='Correo inválido. ')
    public $correo;
}

$PDO = new ReflectionAnnotatedClass("ClientePDO");
$errors = (new Validator($PDO, $__form))->doValidate();
if ($errors === false) {
    $__form = (new Mutator($PDO, $__form))->doMutate();
}
```

***

* Full name: `\Validator`
* This class implements:
  `_Validator_`

## Properties

### alpha

Pattern of the type `alpha`.

```php
public static $alpha
```

* This property is **static**.

***

### alphanumeric

Pattern of the type `alphanumeric`.

```php
public static $alphanumeric
```

* This property is **static**.

***

### numeric

Pattern of the type `numeric`.

```php
public static $numeric
```

* This property is **static**.

***

### email

Pattern of the type `email`.

```php
public static $email
```

* This property is **static**.

***

### date

Pattern of the type `date`.

```php
public static $date
```

* This property is **static**.

***

### password

Pattern of the type `password`.

```php
public static $password
```

* This property is **static**.

***

### nozero

Pattern of the type `nozero`.

```php
public static $nozero
```

* This property is **static**.

***

### url

Pattern of the type `url`.

```php
public static $url
```

* This property is **static**.

***

## Methods

### __construct

Creates the validator for a PDO class and an input.

```php
public __construct(\ReflectionAnnotatedClass|null $Reflection = null, array<string,mixed>|null $_form = null): mixed
```

**Parameters:**

| Parameter     | Type                                | Description          |
|---------------|-------------------------------------|----------------------|
| `$Reflection` | **\ReflectionAnnotatedClass\|null** | PDO class.           |
| `$_form`      | **array<string,mixed>\|null**       | Input of the action. |

***

### __destruct

Releases the validator.

```php
public __destruct(): mixed
```

***

### doValidate

Validates every field declared in the PDO class.

```php
public doValidate(): string|false
```

```php
$Validator = new Validator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
$errors = $Validator->doValidate();
if ($errors) {
    (new Dispatcher())->pushError($errors);
}
```

**Return Value:**

Alerts of the fields that failed, concatenated; false when every field is valid.

***

### getUnique

Returns the fields whose annotation has `unique=true`.

```php
public getUnique(): list<string>|null
```

Uniqueness is not verified: the list is for the application to check.

```php
$Validator = new Validator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
$unique = $Validator->getUnique(); // ["nombre"]
```

**Return Value:**

Field names, or null when no field is unique.

***

### areEqual

Tells whether two PDO objects hold the same values.

```php
public areEqual(object $pivot, object $compared): bool
```

Only the properties that are set in `$pivot` are compared. The PDO class must
have a `get()` method that returns its properties.

```php
$Validator = new Validator();
$same = $Validator->areEqual($ClienteA, $ClienteB);
```

**Parameters:**

| Parameter   | Type       | Description        |
|-------------|------------|--------------------|
| `$pivot`    | **object** | Reference object.  |
| `$compared` | **object** | Object to compare. |

**Return Value:**

True when at least one property is set and every set property is equal.

***

---

[Documentation index](../DOCUMENTATION.md)
