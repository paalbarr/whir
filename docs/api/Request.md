# Request

Sends HTTP requests with cURL and inspects the incoming request.

Certificate verification is off by default; call `enableSSL()` before
`execute()` to verify the server certificate.

***

* Full name: `\Request`
* This class implements:
  `_Request_`

## Methods

### __construct

Creates a client for an address.

```php
public __construct(string $address = ""): mixed
```

**Parameters:**

| Parameter  | Type       | Description     |
|------------|------------|-----------------|
| `$address` | **string** | URL to request. |

**Throws:**

When no address is given.
- [`Exception`](https://www.php.net/manual/en/class.exception.php)

***

### __destruct

Releases the client.

```php
public __destruct(): mixed
```

***

### setAddress

Sets the URL to request.

```php
public setAddress(string $address): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setAddress("https://api.example.com/v2/status");
```

**Parameters:**

| Parameter  | Type       | Description |
|------------|------------|-------------|
| `$address` | **string** | URL.        |

***

### setBasicAuthCredentials

Sets HTTP basic authentication credentials.

```php
public setBasicAuthCredentials(string $username, string $password): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setBasicAuthCredentials(getenv("API_USER"), getenv("API_PASSWORD"));
```

**Parameters:**

| Parameter   | Type       | Description |
|-------------|------------|-------------|
| `$username` | **string** | User name.  |
| `$password` | **string** | Password.   |

***

### enableCookies

Keeps cookies between requests in a file.

```php
public enableCookies(string $cookie_path): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->enableCookies("/tmp/cookies.txt");
```

**Parameters:**

| Parameter      | Type       | Description              |
|----------------|------------|--------------------------|
| `$cookie_path` | **string** | Path of the cookie file. |

***

### disableCookies

Stops keeping cookies.

```php
public disableCookies(): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->disableCookies();
```

***

### enableSSL

Turns on verification of the server certificate.

```php
public enableSSL(): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->enableSSL();
$Request->execute();
```

***

### disableSSL

Turns off verification of the server certificate.

```php
public disableSSL(): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->disableSSL();
```

***

### setTimeout

Sets the maximum duration of the request.

```php
public setTimeout(int $timeout = 15): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setTimeout(30);
```

**Parameters:**

| Parameter  | Type    | Description |
|------------|---------|-------------|
| `$timeout` | **int** | Seconds.    |

***

### getTimeout

Returns the maximum duration of the request.

```php
public getTimeout(): int
```

```php
$Request = new Request("https://api.example.com/status");
echo $Request->getTimeout(); // 15
```

**Return Value:**

Seconds.

***

### setConnectTimeout

Sets the maximum time to connect.

```php
public setConnectTimeout(int $connectTimeout = 10): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setConnectTimeout(5);
```

**Parameters:**

| Parameter         | Type    | Description |
|-------------------|---------|-------------|
| `$connectTimeout` | **int** | Seconds.    |

***

### getConnectTimeout

Returns the maximum time to connect.

```php
public getConnectTimeout(): int
```

```php
$Request = new Request("https://api.example.com/status");
echo $Request->getConnectTimeout(); // 10
```

**Return Value:**

Seconds.

***

### setRequestType

Sets the HTTP method.

```php
public setRequestType(string $type): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setRequestType("POST");
```

**Parameters:**

| Parameter | Type       | Description                                       |
|-----------|------------|---------------------------------------------------|
| `$type`   | **string** | Method in uppercase, for example `GET` or `POST`. |

***

### setPostFields

Sets the body sent with `POST`.

```php
public setPostFields(array<string,mixed>|string $fields = array()): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setRequestType("POST");
$Request->setPostFields(["name" => "Juan"]);
```

**Parameters:**

| Parameter | Type                            | Description             |
|-----------|---------------------------------|-------------------------|
| `$fields` | **array<string,mixed>\|string** | Fields or encoded body. |

***

### setHeaders

Sets the request headers.

```php
public setHeaders(list<string> $fields = array()): void
```

```php
$Request = new Request("https://api.example.com/status");
$Request->setHeaders(["Accept: application/json"]);
```

**Parameters:**

| Parameter | Type             | Description               |
|-----------|------------------|---------------------------|
| `$fields` | **list<string>** | Headers as `Name: value`. |

***

### getResponse

Returns the body of the response.

```php
public getResponse(): string|null
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
$body = $Request->getResponse();
```

**Return Value:**

Body, or null before `execute()`.

***

### getHeader

Returns the headers of the response.

```php
public getHeader(): string|null
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
$headers = $Request->getHeader();
```

**Return Value:**

Raw headers, or null before `execute()`.

***

### getHttpCode

Returns the HTTP status of the response.

```php
public getHttpCode(): int|null
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
if ($Request->getHttpCode() === 200) {
    // ok
}
```

**Return Value:**

Status code, or null before `execute()`.

***

### getLatency

Returns how long the request took.

```php
public getLatency(): float|null
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
echo $Request->getLatency(); // 120
```

**Return Value:**

Milliseconds, or null before `execute()`.

***

### getError

Returns the cURL error of the request.

```php
public getError(): string|null
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
$error = $Request->getError();
```

**Return Value:**

Error message, an empty string when there was none, or null before `execute()`.

***

### checkResponseForContent

Tells whether a successful response contains a text.

```php
public checkResponseForContent(string $content = ''): bool
```

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
$ok = $Request->checkResponseForContent("\"status\":\"up\"");
```

**Parameters:**

| Parameter  | Type       | Description         |
|------------|------------|---------------------|
| `$content` | **string** | Text to search for. |

**Return Value:**

True when the status is 200 and the body contains the text.

**Wraps:** strpos()


***

### execute

Sends the request and stores the response.

```php
public execute(): void
```

Redirects are followed, up to five.

```php
$Request = new Request("https://api.example.com/status");
$Request->execute();
echo $Request->getHttpCode();
```

**Wraps:** curl_exec()


***

### getRestfulMethod

Returns the operation that the method of the incoming request represents.

```php
public getRestfulMethod(): string
```

```php
$Request = new Request();
switch ($Request->getRestfulMethod()) {
    case "get":
        // read
        break;
    case "set":
        // create
        break;
}
```

**Return Value:**

`get` (GET), `set` (POST), `update` (PUT), `delete` (DELETE), or `error`.

***

### getIp

Returns the address of the client of the incoming request.

```php
public getIp(): string
```

`X-Forwarded-For` and `Via` are used first when present. Both headers are set
by the client or a proxy and can be forged.

```php
$Request = new Request();
$ip = $Request->getIp();
```

**Return Value:**

Address, or `UNKNOWN`.

***

---

[Documentation index](../DOCUMENTATION.md)
