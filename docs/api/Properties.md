# Properties

Reads `name=value` settings from a properties file.

***

* Full name: `\Properties`
* This class implements:
  `_Properties_`

## Methods

### __construct

Loads a properties file.

```php
public __construct(string $file = "./web-inf/system.properties"): mixed
```

Each line holds one `name=value` pair. Names and values are trimmed.

**Parameters:**

| Parameter | Type       | Description                  |
|-----------|------------|------------------------------|
| `$file`   | **string** | Path of the properties file. |

**Wraps:** file()


***

### __destruct

Releases the reader.

```php
public __destruct(): mixed
```

***

### get

Returns the value of a property.

```php
public get(string $value): string
```

```php
$Properties = new Properties();
$host = $Properties->get("db.host");
```

**Parameters:**

| Parameter | Type       | Description    |
|-----------|------------|----------------|
| `$value`  | **string** | Property name. |

**Return Value:**

Property value, trimmed.

***

---

[Documentation index](../DOCUMENTATION.md)
