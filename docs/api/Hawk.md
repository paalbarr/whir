# Hawk

Builds Hawk authorization headers for outgoing requests.

Uses the `shawm11/hawk-auth` package.

***

* Full name: `\Hawk`

## Methods

### __construct

Creates the header builder with Hawk credentials.

```php
public __construct(string $credentials): mixed
```

Read the credentials from the environment, never from a versioned file.

**Parameters:**

| Parameter      | Type       | Description                             |
|----------------|------------|-----------------------------------------|
| `$credentials` | **string** | JSON with `id`, `key`, and `algorithm`. |

***

### __destruct

Releases the header builder.

```php
public __destruct(): mixed
```

***

### getAuth

Builds the `Authorization` header of a `GET` request.

```php
public getAuth(string $uri): list<string>|null
```

On a Hawk error, the message is written to the output and nothing is returned.

```php
$Hawk = new Hawk(json_encode([
    "id" => getenv("HAWK_ID"),
    "key" => getenv("HAWK_KEY"),
    "algorithm" => "sha256",
]));
$Request = new Request("https://api.example.com/items");
$Request->setHeaders($Hawk->getAuth("https://api.example.com/items"));
$Request->execute();
```

**Parameters:**

| Parameter | Type       | Description         |
|-----------|------------|---------------------|
| `$uri`    | **string** | URL of the request. |

**Return Value:**

Header as `Authorization: Hawk …`, or null on error.

**Wraps:** Shawm11\Hawk\Client\Client::header()


***

---

[Documentation index](../DOCUMENTATION.md)
