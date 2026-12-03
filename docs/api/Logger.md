# Logger

Writes log messages as configured in a logger file.

The configuration (for example `web-inf/logger.xml`) holds:

| Element | Meaning |
|---|---|
| `mode` | `print` (to the output), `file` (appended to `path`), or `gelf` (sent to Graylog over UDP) |
| `path` | Log file, for mode `file` |
| `transport` | JSON with `host` and `port`, for mode `gelf` |
| `status` | `on` or `off` |
| `level` | `info`, `error`, `debug`, `warning`, or `all` |
| `template` | Line format; the words `date`, `class`, `level`, and `message` are replaced |

***

* Full name: `\Logger`

## Methods

### __construct

Creates a logger for a class.

```php
public __construct(string $registeredClass, string $configFile): mixed
```

**Parameters:**

| Parameter          | Type       | Description                              |
|--------------------|------------|------------------------------------------|
| `$registeredClass` | **string** | Name written as `class` in each message. |
| `$configFile`      | **string** | Path of the logger configuration.        |

***

### __destruct

Releases the logger.

```php
public __destruct(): mixed
```

***

### append

Writes a message when logging is on and its level is enabled.

```php
public append(string $type, string $message = ""): void
```

```php
$Logger = new Logger("HomeForm", "./web-inf/logger.xml");
$Logger->append("info", "Contact form sent.");
```

**Parameters:**

| Parameter  | Type       | Description                                    |
|------------|------------|------------------------------------------------|
| `$type`    | **string** | Level: `info`, `error`, `debug`, or `warning`. |
| `$message` | **string** | Message.                                       |

***

---

[Documentation index](../DOCUMENTATION.md)
