# Whir

Loads application classes and reads the application manifest.

Class paths use dots instead of slashes and no extension, relative to the
`path` element of `web-inf/manifest.xml`: `src.app.form.class_HomeForm`
loads `<path>/src/app/form/class_HomeForm.php`.

***

* Full name: `\Whir`

## Methods

### __construct

Creates the loader.

```php
public __construct(): mixed
```

***

### __destruct

Releases the loader.

```php
public __destruct(): mixed
```

***

### import

Includes an application class file from its dotted path.

```php
public import(string $path): bool
```

Ends the script with an error message when the file name has characters other
than letters, digits, `-`, `_`, or `.`, or when the file does not exist.

```php
$Whir = new Whir();
$Whir->import("src.app.form.class_HomeForm");
$Form = new HomeForm();
```

**Parameters:**

| Parameter | Type       | Description                                       |
|-----------|------------|---------------------------------------------------|
| `$path`   | **string** | Dotted path of the class file, without extension. |

**Return Value:**

True when the file was included.

**Wraps:** include_once


***

### getManifest_Name

Returns the `name` element of `web-inf/manifest.xml`.

```php
public getManifest_Name(): \SimpleXMLElement
```

Name of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Name(); // whir
```

**Return Value:**

Value of `<name>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Path

Returns the `path` element of `web-inf/manifest.xml`.

```php
public getManifest_Path(): \SimpleXMLElement
```

Base path used by `import()` to locate class files.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Path(); // .
```

**Return Value:**

Value of `<path>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Host

Returns the `host` element of `web-inf/manifest.xml`.

```php
public getManifest_Host(): \SimpleXMLElement
```

Host where the application runs.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Host(); // localhost
```

**Return Value:**

Value of `<host>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Uri

Returns the `uri` element of `web-inf/manifest.xml`.

```php
public getManifest_Uri(): \SimpleXMLElement
```

Base URI of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Uri(); // /
```

**Return Value:**

Value of `<uri>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Port

Returns the `port` element of `web-inf/manifest.xml`.

```php
public getManifest_Port(): \SimpleXMLElement
```

Port where the application listens.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Port(); // 80
```

**Return Value:**

Value of `<port>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Date

Returns the `date` element of `web-inf/manifest.xml`.

```php
public getManifest_Date(): \SimpleXMLElement
```

Release date of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Date(); // 03/12/2026
```

**Return Value:**

Value of `<date>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Version

Returns the `version` element of `web-inf/manifest.xml`.

```php
public getManifest_Version(): \SimpleXMLElement
```

Version of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Version(); // 0.6
```

**Return Value:**

Value of `<version>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Author

Returns the `author` element of `web-inf/manifest.xml`.

```php
public getManifest_Author(): \SimpleXMLElement
```

Author of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Author(); // Pablo Albarrán
```

**Return Value:**

Value of `<author>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

### getManifest_Comment

Returns the `comment` element of `web-inf/manifest.xml`.

```php
public getManifest_Comment(): \SimpleXMLElement
```

Free-text description of the application.
Ends the script with an error message when the manifest does not exist.

```php
$Whir = new Whir();
echo $Whir->getManifest_Comment(); // My application
```

**Return Value:**

Value of `<comment>`; cast it with `(string)`.

**Wraps:** simplexml_load_file()


***

---

[Documentation index](../DOCUMENTATION.md)
