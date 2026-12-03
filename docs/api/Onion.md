# Onion

Decides which actions a role may not run.

`onion_config.xml` holds one element per role. Its content lists, separated by
`:`, the actions that role must not run; `*` denies every action. The role of
the current user is read from `$_SESSION["role"]`, and is `none` when absent.

***

* Full name: `\Onion`
* This class implements:
  `_Onion_`

## Methods

### __construct

Creates the authorization layer.

```php
public __construct(string $repository = "./web-inf/action/onion_config.xml"): mixed
```

**Parameters:**

| Parameter     | Type       | Description                 |
|---------------|------------|-----------------------------|
| `$repository` | **string** | Path of `onion_config.xml`. |

***

### __destruct

Releases the authorization layer.

```php
public __destruct(): mixed
```

***

### isNotExecute

Tells whether the current role must not run an action.

```php
public isNotExecute(string $action): bool
```

```php
$Onion = new Onion();
if ($Onion->isNotExecute("report")) {
    // the current role cannot run "report"
}
```

**Parameters:**

| Parameter | Type       | Description |
|-----------|------------|-------------|
| `$action` | **string** | Action id.  |

**Return Value:**

True when the action is listed for the role, or the role lists `*`.

***

### isUserInRole

Returns the role of the current user.

```php
public isUserInRole(): string
```

```php
$_SESSION["role"] = "admin";
$Onion = new Onion();
echo $Onion->isUserInRole(); // admin
```

**Return Value:**

Value of `$_SESSION["role"]`, or `none`.

***

### getRoles

Returns the roles declared in `onion_config.xml`.

```php
public getRoles(): list<string>
```

```php
$Onion = new Onion();
$roles = $Onion->getRoles(); // ["none", "admin"]
```

**Return Value:**

Role names.

***

---

[Documentation index](../DOCUMENTATION.md)
