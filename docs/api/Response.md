# Response

Holds the content an action sends to the client.

***

* Full name: `\Response`
* This class implements:
  `_Response_`

## Methods

### __construct

Creates the response with an optional body.

```php
public __construct(mixed $response = ""): mixed
```

**Parameters:**

| Parameter   | Type      | Description   |
|-------------|-----------|---------------|
| `$response` | **mixed** | Initial body. |

***

### __destruct

Releases the response.

```php
public __destruct(): mixed
```

***

### get

Returns the body.

```php
public get(): mixed
```

```php
$Response = new Response("Hello");
echo $Response->get(); // Hello
```

**Return Value:**

Body.

***

### set

Sets the body.

```php
public set(mixed $response): void
```

```php
$Response = new Response();
$Response->set(json_encode(["ok" => true]));
```

**Parameters:**

| Parameter   | Type      | Description |
|-------------|-----------|-------------|
| `$response` | **mixed** | Body.       |

***

### pull

Writes the body to the output.

```php
public pull(): void
```

```php
$Response = new Response("Hello");
$Response->pull();
```

**Wraps:** echo


***

---

[Documentation index](../DOCUMENTATION.md)
