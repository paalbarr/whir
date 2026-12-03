# Mutator

Normalizes the input of an action according to the `@PDOType` of each field.

Every field present in the input is first cleaned, then converted with the
`mutate` value of its annotation:

| `mutate` | Result |
|---|---|
| `string` | String |
| `integer` | Integer |
| `float` | Float |
| `uppercase`, `lowercase` | Upper or lower case |
| `firstcase` | First letter in upper case |
| `orderedphrase` | Each word capitalized |
| `html` | HTML entities, without `\r\n` |
| `md5` | MD5 hash |

Cleaning removes tags and surrounding spaces, encodes special HTML characters,
removes non-breaking spaces, and escapes quotes, backslashes, and control
characters.

***

* Full name: `\Mutator`
* This class implements:
  `_Mutator_`

## Methods

### __construct

Creates the normalizer for a PDO class and an input.

```php
public __construct(\ReflectionAnnotatedClass $Reflection, array<string,mixed> $_form = ""): mixed
```

**Parameters:**

| Parameter     | Type                          | Description          |
|---------------|-------------------------------|----------------------|
| `$Reflection` | **\ReflectionAnnotatedClass** | PDO class.           |
| `$_form`      | **array<string,mixed>**       | Input of the action. |

***

### __destruct

Releases the normalizer.

```php
public __destruct(): mixed
```

***

### setForm

Sets the input to normalize.

```php
public setForm(array<string,mixed> $_form): void
```

```php
$Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"));
$Mutator->setForm($__form);
```

**Parameters:**

| Parameter | Type                    | Description          |
|-----------|-------------------------|----------------------|
| `$_form`  | **array<string,mixed>** | Input of the action. |

***

### getForm

Returns the input.

```php
public getForm(): array<string,mixed>
```

```php
$Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
$input = $Mutator->getForm();
```

**Return Value:**

Input of the action.

***

### doMutate

Cleans and converts every field of the input declared in the PDO class.

```php
public doMutate(): array<string,mixed>
```

```php
$Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"), $__form);
$__form = $Mutator->doMutate();
```

**Return Value:**

Normalized input.

***

### toArray

Converts a PDO object into an array of its properties.

```php
public toArray(object $pdo): array<string,mixed>
```

```php
$Mutator = new Mutator(new ReflectionAnnotatedClass("ClientePDO"));
$values = $Mutator->toArray($Cliente);
```

**Parameters:**

| Parameter | Type       | Description |
|-----------|------------|-------------|
| `$pdo`    | **object** | PDO object. |

**Return Value:**

Property values.

**Wraps:** get_object_vars()


***

---

[Documentation index](../DOCUMENTATION.md)
