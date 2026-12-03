# Dispatcher

Runs actions and carries values between requests.

Actions are declared in `web-inf/action/dispatch_config.xml`. The Dispatcher
loads the class of the requested action, runs the `entry` filter, the action
method, and the `exit` filter, and then follows the forward of the action, if
any. With `withOnion` set to `true`, Onion is consulted first.

Values for the next request are kept in single-use slots in `$_SESSION`:
`_error`, `_message`, and `_forward`. A `push` method stores a value and the
matching `pop` method returns it and empties the slot.

***

* Full name: `\Dispatcher`
* This class implements:
  `_Dispatcher_`

## Methods

### __construct

Creates the dispatcher.

```php
public __construct(string $repository = "./web-inf/action/dispatch_config.xml"): mixed
```

Creating a Dispatcher also creates a `Forward`, which resets the pending forward.

**Parameters:**

| Parameter     | Type       | Description                    |
|---------------|------------|--------------------------------|
| `$repository` | **string** | Path of `dispatch_config.xml`. |

***

### __destruct

Releases the dispatcher.

```php
public __destruct(): mixed
```

***

### getDefaultAction

Returns the `defaultAction` element of `dispatch_config.xml`.

```php
public getDefaultAction(): \SimpleXMLElement
```

Action run when the request has no input.
Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getDefaultAction(); // home
```

**Return Value:**

Value of `<defaultAction>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getAuthorizationError

Returns the `authorizationError` element of `dispatch_config.xml`.

```php
public getAuthorizationError(): \SimpleXMLElement
```

Message stored in the `_error` slot when Onion denies an action.
Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getAuthorizationError();
```

**Return Value:**

Value of `<authorizationError>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getAuthorizationAction

Returns the `authorizationAction` element of `dispatch_config.xml`.

```php
public getAuthorizationAction(): \SimpleXMLElement
```

Action run instead of one that Onion denies.
Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getAuthorizationAction(); // denied
```

**Return Value:**

Value of `<authorizationAction>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getAuthenticationForm

Returns the `authenticationForm` element of `dispatch_config.xml`.

```php
public getAuthenticationForm(): \SimpleXMLElement
```

Address the browser is sent to when Onion denies an action to the role `none`. Empty to disable.
Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getAuthenticationForm(); // ./login.html
```

**Return Value:**

Value of `<authenticationForm>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getWithOnion

Returns the `withOnion` element of `dispatch_config.xml`.

```php
public getWithOnion(): \SimpleXMLElement
```

Whether actions are authorized by Onion: `true` or `false`.
Ends the script with a JSON error (`{"code":"1","message":…}`) when `dispatch_config.xml` does not exist.

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getWithOnion(); // true
```

**Return Value:**

Value of `<withOnion>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getAction

Returns the id of the current action.

```php
public getAction(): string|null
```

```php
$Dispatcher = new Dispatcher();
$Dispatcher->setAction("home");
echo $Dispatcher->getAction(); // home
```

**Return Value:**

Action id.

***

### setAction

Sets the id of the action to run.

```php
public setAction(string $action): void
```

```php
$Dispatcher = new Dispatcher();
$Dispatcher->setAction("home");
```

**Parameters:**

| Parameter | Type       | Description                                  |
|-----------|------------|----------------------------------------------|
| `$action` | **string** | Action id declared in `dispatch_config.xml`. |

***

### getActionRepository

Returns the path of the action configuration.

```php
public getActionRepository(): string
```

```php
$Dispatcher = new Dispatcher();
echo $Dispatcher->getActionRepository(); // ./web-inf/action/dispatch_config.xml
```

**Return Value:**

Path of `dispatch_config.xml`.

***

### setActionRepository

Sets the path of the action configuration.

```php
public setActionRepository(string $repository): void
```

```php
$Dispatcher = new Dispatcher();
$Dispatcher->setActionRepository("./web-inf/action/dispatch_config.xml");
```

**Parameters:**

| Parameter     | Type       | Description                    |
|---------------|------------|--------------------------------|
| `$repository` | **string** | Path of `dispatch_config.xml`. |

***

### buildForm

Collects `$_POST` and `$_GET` into one array.

```php
public buildForm(): array<string,mixed>
```

`$_GET` values replace `$_POST` values with the same name. When the request has
no input, the result holds only `action`, set to the default action, or to
`none` when there is no default action.

```php
$Dispatcher = new Dispatcher();
$__form = $Dispatcher->buildForm();
$Dispatcher->setAction($__form["action"]);
```

**Return Value:**

Input of the request.

***

### existActionSet

Tells whether the action configuration file exists.

```php
public existActionSet(): bool
```

```php
$Dispatcher = new Dispatcher();
if (!$Dispatcher->existActionSet()) {
    // dispatch_config.xml is missing
}
```

**Return Value:**

True when the file exists.

**Wraps:** is_file()


***

### execute

Runs the current action, with or without Onion according to `withOnion`.

```php
public execute(): void
```

```php
$Dispatcher = new Dispatcher();
$__form = $Dispatcher->buildForm();
$Dispatcher->setAction($__form["action"]);
$Dispatcher->execute();
```

***

### getActionById

Returns the declaration of an action.

```php
public getActionById(string $actionId): array<string,string>|null
```

```php
$Dispatcher = new Dispatcher();
$action = $Dispatcher->getActionById("home");
echo $action["className"]; // HomeForm
```

**Parameters:**

| Parameter   | Type       | Description |
|-------------|------------|-------------|
| `$actionId` | **string** | Action id.  |

**Return Value:**

Keys `id`, `class`, `className`, `method`, `forward`, and `alias`; null when the action is not declared.

***

### pushError

Stores a value in the `_error` slot for the next request.

```php
public pushError(mixed $error): void
```

```php
$Dispatcher = new Dispatcher();
$Dispatcher->pushError("Invalid e-mail address.");
```

**Parameters:**

| Parameter | Type      | Description     |
|-----------|-----------|-----------------|
| `$error`  | **mixed** | Value to store. |

***

### popError

Returns the value of the `_error` slot and empties it.

```php
public popError(): mixed
```

```php
$Dispatcher = new Dispatcher();
$error = $Dispatcher->popError();
```

**Return Value:**

Stored value, or an empty string when the slot is empty.

***

### pushMessage

Stores a value in the `_message` slot for the next request.

```php
public pushMessage(mixed $message): void
```

```php
$Dispatcher = new Dispatcher();
$Dispatcher->pushMessage("Saved.");
```

**Parameters:**

| Parameter  | Type      | Description     |
|------------|-----------|-----------------|
| `$message` | **mixed** | Value to store. |

***

### popMessage

Returns the value of the `_message` slot and empties it.

```php
public popMessage(): mixed
```

```php
$Dispatcher = new Dispatcher();
$message = $Dispatcher->popMessage();
```

**Return Value:**

Stored value, or an empty string when the slot is empty.

***

### pushForward

Stores a query string to append to the forward redirect.

```php
public pushForward(string $forward): void
```

When the current action declares a `forward`, a non-empty value turns the
forward into a redirect to `./?action=<forward><value>`.

```php
$Dispatcher = new Dispatcher();
$Dispatcher->pushForward("&id=7"); // redirects to ./?action=<forward>&id=7
```

**Parameters:**

| Parameter  | Type       | Description                      |
|------------|------------|----------------------------------|
| `$forward` | **string** | Query string, starting with `&`. |

***

### popForward

Returns the value of the `_forward` slot and empties it.

```php
public popForward(): mixed
```

```php
$Dispatcher = new Dispatcher();
$forward = $Dispatcher->popForward();
```

**Return Value:**

Stored value, or an empty string when the slot is empty.

***

---

[Documentation index](../DOCUMENTATION.md)
