# File

Reads and writes a text file.

***

* Full name: `\File`

## Methods

### __construct

Creates a handle for a file.

```php
public __construct(string $f_path, string $f_text = ""): mixed
```

**Parameters:**

| Parameter | Type       | Description                                        |
|-----------|------------|----------------------------------------------------|
| `$f_path` | **string** | Path of the file.                                  |
| `$f_text` | **string** | Text to write with `createFile()` or `saveFile()`. |

***

### __destruct

Releases the handle.

```php
public __destruct(): mixed
```

***

### setFilePath

Sets the path of the file.

```php
public setFilePath(string $f_path): void
```

```php
$File = new File("./web-inf/notes.txt");
$File->setFilePath("./web-inf/other.txt");
```

**Parameters:**

| Parameter | Type       | Description |
|-----------|------------|-------------|
| `$f_path` | **string** | Path.       |

***

### setFileText

Sets the text to write.

```php
public setFileText(string $f_text): void
```

```php
$File = new File("./web-inf/notes.txt");
$File->setFileText("Hello\n");
```

**Parameters:**

| Parameter | Type       | Description |
|-----------|------------|-------------|
| `$f_text` | **string** | Text.       |

***

### createFile

Writes the text to the file, creating it when it does not exist.

```php
public createFile(): bool
```

```php
$File = new File("./web-inf/notes.txt");
$File->setFileText("Hello\n");
$File->createFile();
```

**Return Value:**

True when written.

**Wraps:** fopen(), fwrite()


***

### readFile

Returns the content of the file.

```php
public readFile(): string|false|null
```

```php
$File = new File("./web-inf/notes.txt");
$text = $File->readFile();
```

**Return Value:**

Content; null when the file is empty; false when it does not exist.

**Wraps:** fgets()


***

### readFileToArray

Returns the lines of the file.

```php
public readFileToArray(): list<string>|false
```

```php
$File = new File("./web-inf/notes.txt");
foreach ($File->readFileToArray() as $line) {
    echo $line;
}
```

**Return Value:**

Lines, with their line endings; false when the file does not exist.

**Wraps:** fgets()


***

### saveFile

Writes the text at the beginning of an existing file.

```php
public saveFile(): bool
```

The file is not truncated: when the new text is shorter, the rest of the old
content remains.

```php
$File = new File("./web-inf/notes.txt");
$File->setFileText("Hello\n");
$File->saveFile();
```

**Return Value:**

Always true.

**Wraps:** fopen(), fwrite()


***

### deleteFile

Deletes the file.

```php
public deleteFile(): bool
```

```php
$File = new File("./web-inf/notes.txt");
$File->deleteFile();
```

**Return Value:**

True when deleted.

**Wraps:** unlink()


***

### find

Tells whether the file has a line equal to a text.

```php
public find(string $myText): bool
```

```php
$File = new File("./web-inf/notes.txt");
$found = $File->find("Hello\n");
```

**Parameters:**

| Parameter | Type       | Description                            |
|-----------|------------|----------------------------------------|
| `$myText` | **string** | Whole line, including its line ending. |

**Return Value:**

True when a line matches.

**Wraps:** file(), in_array()


***

### replace

Replaces a text in every line and writes the result to the file.

```php
public replace(string $text, string $forThisText): bool
```

```php
$File = new File("./web-inf/notes.txt");
$File->replace("Hello", "Bye");
```

**Parameters:**

| Parameter      | Type       | Description         |
|----------------|------------|---------------------|
| `$text`        | **string** | Text to search for. |
| `$forThisText` | **string** | Replacement.        |

**Return Value:**

Result of `saveFile()`.

**Wraps:** str_replace()


***

---

[Documentation index](../DOCUMENTATION.md)
