# Forward

Holds the action to run after the current one.

The action id is kept in `$_SESSION["forward"]`. When the current action ends,
the Dispatcher runs the forwarded action in the same request.

Creating a Forward resets the pending forward, so create it after any other
framework object that creates one internally, such as `Dispatcher`.

***

* Full name: `\Forward`
* This class implements:
  `_Forward_`

## Methods

### __construct

Creates the holder and sets the pending forward.

```php
public __construct(string $forward = ""): mixed
```

**Parameters:**

| Parameter  | Type       | Description                                         |
|------------|------------|-----------------------------------------------------|
| `$forward` | **string** | Action id to forward to; an empty string clears it. |

***

### __destruct

Releases the holder.

```php
public __destruct(): mixed
```

***

### get

Returns the pending forward.

```php
public get(): string
```

```php
$Forward = new Forward();
$Forward->set("home");
echo $Forward->get(); // home
```

**Return Value:**

Action id, or an empty string when there is none.

***

### set

Sets the action to run after the current one.

```php
public set(string $forward): void
```

```php
$Forward = new Forward();
$Forward->set("home");
```

**Parameters:**

| Parameter  | Type       | Description                                  |
|------------|------------|----------------------------------------------|
| `$forward` | **string** | Action id declared in `dispatch_config.xml`. |

***

### clean

Clears the pending forward.

```php
public clean(): void
```

```php
$Forward = new Forward();
$Forward->clean();
```

***

---

[Documentation index](../DOCUMENTATION.md)
