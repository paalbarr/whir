# 📐 WHR-002 — Whir Coding Standards

| Field | Value |
|-------|-------|
| **Document ID** | WHR-002 |
| **Version** | 0.1 |
| **Status** | Draft |
| **Authors** | Pablo Albarrán |
| **Audience** | Core maintainers, contributors, application developers, AI coding agents |
| **Last Updated** | 2026-12-03 |

---

# 1. Purpose

This document defines the coding rules that are specific to Whir. General PHP practice is not repeated here: formatting follows **PER Coding Style**, and everything else follows the language's own conventions.

When this document conflicts with **WHR-001 — Whir Architecture Specification**, WHR-001 SHALL prevail. Keywords follow RFC 2119.

---

# 2. Native and Strict

## 2.1 Native First

Whir SHALL NOT create or include a class for something PHP already solves. Before writing code, apply in order:

1. **PHP provides it** → use the native function, class, or extension, wrapped in a Whir method when the framework exposes it.
2. **A native class provides most of it** → extend or compose it, adding only what is missing (`File extends SplFileObject` adds only `lock()` and `unlock()`). Extend when Whir only adds methods; compose when native signatures would have to change.
3. **It is an external protocol PHP does not implement** → use the reference library, isolated in `Whir\Wrapper\` and declared in `suggest`. Today: MCP only.
4. **Otherwise** → write it in the core, as small as possible, and document why no native alternative exists.

Reimplementing native behavior SHALL be treated as a defect. The core SHALL have zero Composer dependencies in `require` beyond `php` and `ext-*`.

## 2.2 Strict

- Every file SHALL declare `strict_types=1`.
- Every parameter, return value, and property SHALL declare a type. Dynamic properties are not permitted.
- Metadata SHALL be declared with native attributes. Docblock annotations SHALL NOT be parsed.
- Library code SHALL NOT call `die()` or `exit`; only `bin/whir` ends the process.
- `global`, `$GLOBALS`, `eval()`, `extract()`, variable variables, error suppression (`@`), and `include` of paths built from input are not permitted.
- Secrets and signatures SHALL use `random_bytes()`, `random_int()`, `hash_hmac()`, and `hash_equals()`. TLS verification is never disabled.

## 2.3 Portable

- Code SHALL run unchanged on Linux, macOS, BSD, and Windows, and under any SAPI.
- Paths SHALL be built from `__DIR__` with `/`. Code SHALL NOT assume a case-sensitive file system or Unix permissions, and SHALL NOT write outside `web-inf/cache/` at runtime.
- Behavior that differs by operating system SHALL live in a single Whir method that checks `PHP_OS_FAMILY`. Today: `File::lock()` and `File::unlock()`.
- A SAPI-specific function (`fastcgi_finish_request()`) MAY be used only behind `function_exists()`, with a portable fallback.

---

# 3. Boundaries Inside the Framework

| Element | Only in |
|---|---|
| `$_GET`, `$_POST`, `$_SERVER`, `$_FILES`, `$_COOKIE`, `php://input` | `Dispatcher` |
| `session_start()` | `Dispatcher`, for scope `session` |
| Writes to `$_SESSION` | `$_SESSION['_whir']`, through `Forward` and `Dispatcher::push*` |
| Output to the client | `Response::pull()`, called by `Dispatcher` (WHR-001 §5.6) |
| Exception → HTTP response | `Dispatcher` |
| `echo`, `print`, `var_dump()`, `print_r()` | `Response`, `Logger`, `bin/whir` |
| `Response::debug()` | Application code only; `ci.yml` rejects it in `src/` and `bin/` |

Code that runs in scope `request` SHALL NOT touch `$_SESSION`.

---

# 4. Nomenclature

## 4.1 Whir Notation

The notation tells, by looking at a name, who owns it.

| Notation | Meaning | Names |
|---|---|---|
| `$__name` | Value delivered by the framework to application code | `$__form`, the only parameter of a Form method |
| `_name` | Framework key inside a structure shared with the application | `_forward`, `_error`, `_message` in `$__form`; `_whir` in `$_SESSION`; `_debug` in a JSON response |
| `getManifest_<Key>()` | Accessor for one key of `manifest.json` | `getManifest_Name()`, `getManifest_Version()` |

- The `_` prefix is the framework's namespace. Application code SHALL NOT create variables, keys, or PDO properties that start with `_`.
- A new framework name with `_` SHALL be added to this table and to WHR-001.

## 4.2 Classes

| Element | Rule | Examples |
|---|---|---|
| Class | PascalCase, singular noun, `final` unless built for extension | `Dispatcher`, `Onion`, `Forward` |
| Interface | Class name + `Interface` | `DispatcherInterface`, `ForwardInterface` |
| Trait | Capability it grants | `Annotated` |
| Exception | `Whir\Core\Exception\`, extends `WhirException` | `RuleViolationException` |
| Wrapper | `Whir\Wrapper\<Protocol>` | `Whir\Wrapper\Mcp`, `Whir\Wrapper\Hawk` |
| Application roles | Suffix by role | `ContactoForm`, `ContactoPDO`, `AuditFilter` |

One class, interface, trait, or enum per file; paths follow PSR-4.

## 4.3 Methods

camelCase, verb first, with a fixed meaning per prefix:

| Prefix | Meaning | Examples |
|---|---|---|
| `get` / `set` | Read or replace a value | `Forward::get()`, `Response::set()` |
| `push` / `pop` | Store one string in a slot / read it and empty the slot | `pushError()`, `popMessage()` |
| `pull` | Emit to the client | `Response::pull()` |
| `is` / `has` | Question about state | `isNotExecute()`, `hasAnnotation()` |
| `do` | Run a process on the given data | `doValidate()` |
| `to` | Convert into another representation | `toSchema()` |

`Onion::isUserInRole()` returns the caller's role (`string`), not a boolean. It is kept by continuity of names and SHALL NOT be taken as a model.

Form methods are named after the action they perform (`send`, `create`) and have the signature `method(array $__form): array|Response`.

## 4.4 Variables and Properties

- camelCase, descriptive. Constants in UPPER_CASE.
- Properties that do not change after construction SHALL be `readonly`.
- Public properties only where WHR-001 declares them (`AnnotatedProperty::$name`) or in attributes.
- Static mutable state only for request-scoped caches, which the Dispatcher empties at the end of every call (WHR-001 §5.6.4).

## 4.5 Attributes

- Every Whir attribute SHALL extend `Annotation` and is read through `AnnotatedClass`, `AnnotatedProperty`, or `AnnotatedMethod`.
- Name in PascalCase (`PDOType`); arguments are single lowercase words (`type`, `required`, `unique`, `mutate`, `label`, `alert`).
- `type` and `mutate` values are lowercase identifiers, with the size in brackets when applicable (`alpha[80]`, `orderedphrase`).

## 4.6 Configuration and Rules

| Element | Rule | Examples |
|---|---|---|
| JSON key | camelCase | `defaultAction`, `origins` |
| Action id | camelCase, entity + verb | `contactoEnviar`, `clienteCrear` |
| Rule id | kebab-case, describes the fault | `direct-output`, `scope-mismatch` |
| Environment reference | `${env:NAME}`, NAME in UPPER_CASE | `${env:DATABASE_URL}` |

---

# 5. Errors

- A violation of a framework rule SHALL throw `RuleViolationException` with a rule id from WHR-001 §5.5.3. It SHALL NOT be corrected or ignored silently.
- Adding a rule without adding it to the catalog SHALL be treated as a defect.
- In `production`, a response SHALL NOT include traces, paths, or internal messages; the detail goes to `Logger` at ERROR.
- `bin/whir` returns `0` on success and non-zero on failure, with its message on stderr.

---

# 6. Documentation

Comments and PHPDoc are written in English. PHPDoc is the source of the online reference: it is extracted with **phpDocumentor** and published without manual editing. What is not in the PHPDoc does not exist in the reference.

## 6.1 Public API and Internal Code

Every class, interface, trait, and attribute SHALL declare who it is for:

| Tag | Meaning | In the online reference |
|---|---|---|
| `@api` | Used by application developers: the elements listed as visible in WHR-003 §2 (`Response`, `Forward`, `Properties`, `Request`, `Logger`, `File`, `PDOType`, `Annotation`, `RuleViolationException`, the application-facing methods of `Onion`) | Yes |
| `@internal` | Used only by the framework (`Dispatcher` internals, output guard, configuration cache) | No |

An element without one of these tags SHALL fail the build. A method inherits the tag of its class unless it declares the other one.

## 6.2 Class Docblock

```php
/**
 * Single output point of Whir.
 *
 * Holds the body, the status, the headers, and the debug entries of a call.
 * Only the Dispatcher emits it.
 *
 * @api
 * @see WHR-001 §5.6 Output
 */
final class Response
```

- **Summary:** one sentence, ending with a period. It is the text shown in indexes and search results.
- **Description:** what the class is for and its limits. Markdown is allowed.
- **`@see`:** the WHR section that defines it.

## 6.3 Method Docblock

```php
/**
 * Sets a response header.
 *
 * Replaces any header of the same name set earlier in this call.
 * Headers are sent only when the Dispatcher emits the response.
 *
 * ```php
 * $response = new Response();
 * $response->setHeader('Cache-Control', 'no-store');
 * ```
 *
 * @wraps header() when the response is emitted
 *
 * @param string $name  Header name, without the colon.
 * @param string $value Header value.
 *
 * @throws RuleViolationException rule `response-type-invalid` if `Content-Type` does not match the scope of the action.
 *
 * @see WHR-001 §5.6.1
 */
public function setHeader(string $name, string $value): void
```

| Element | Rule |
|---|---|
| Summary | One sentence in the third person, starting with a verb: *Returns…*, *Sets…*, *Validates…* |
| Description | Behavior, limits, and side effects the signature does not show |
| Example | Required in every `@api` method. A fenced `php` block in the description, short enough to copy |
| `@wraps` | Required when the method wraps a native primitive; names the primitive |
| `@param` | Every parameter, with the type of the signature (more precise if useful, e.g. `list<string>`) and a description |
| `@return` | Required unless the method returns `void`; type plus what the value means |
| `@throws` | Every exception that can leave the method; for `RuleViolationException`, the rule ids |
| `@see` | The WHR section, when there is one |
| `@deprecated` | Replacement and reason |

Properties and constants of `@api` classes carry a one-sentence summary.

## 6.4 Attributes

An attribute documents every argument in its constructor docblock, with the accepted values:

```php
/**
 * Describes one input field of an action.
 *
 * @api
 * @see WHR-001 §8.1
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class PDOType extends Annotation
{
    /**
     * @param string      $type     Validation type, e.g. `email`, `alpha[80]` (WHR-001 §8.3).
     * @param bool        $required Whether the field must be present and not empty.
     * @param bool        $unique   Informative; Whir does not verify it (WHR-001 §8.1.1).
     * @param string|null $mutate   Normalization applied after validation, e.g. `orderedphrase`.
     * @param string      $label    Human-readable field name, used in errors.
     * @param string      $alert    Message shown when validation fails.
     */
    public function __construct(...)
```

## 6.5 Generation

- The reference is generated as Markdown by phpDocumentor, with a Markdown template, into `docs/api/` and `docs/DOCUMENTATION.md` (WHR-001 §12.3.5). It is a development tool, not a dependency of Whir.
- Its configuration, `phpdoc.dist.xml`, extracts only `src/` and only elements tagged `@api`.
- Changes to the template go in `.phpdoc/template/`, which overrides its files; today it adds the rendering of `@wraps`.
- Contributors do not generate it: `docs.yml` does it after every merge and opens a pull request with the result.
- Any phpDocumentor warning, a missing summary, an undocumented parameter, or an `@api` method without an example SHALL fail `ci.yml`.

## 6.6 Comments and File Headers

- Comments inside a method explain *why*, never *what*.
- Every PHP file SHALL start with this header, right after `<?php`:

```php
/*
 * This file is part of Whir: https://github.com/paalbarr/whir
 *
 * SPDX-License-Identifier: Apache-2.0
 */
```

- Authorship is recorded by Git, not in file headers.
- A file derived from third-party code SHALL keep the original copyright and license notice, add its SPDX identifier, and state what was changed and when.
- A file inspired by a third-party design SHALL say so in its header, stating that the code is original (`AnnotatedClass` and Addendum).

---

# 7. Logging

Format: `[LEVEL] [Component] Message.` The component is the short class name of the origin.

```text
[INFO]  [Dispatcher] Action clienteCrear completed in 12 ms.
[ERROR] [Onion] Token rejected: unknown key id.
```

| Level | Alias accepted by `Logger::append()` |
|---|---|
| TRACE | — |
| DEBUG | `debug` |
| INFO | `info` |
| WARN | `warning` |
| ERROR | `error` |
| FATAL | — |

Messages SHALL NOT include secrets, tokens, or full request bodies. A remote sink SHALL NOT delay a response.

---

# 8. Validation

A contribution SHALL NOT be merged unless `ci.yml` passes on every supported PHP version, on Linux and Windows:

- `php -l`, PHP-CS-Fixer (PER), PHPStan level 8, PHPUnit with `E_ALL` (a deprecation fails the build);
- `bin/whir config:cache` on the example application;
- phpDocumentor without warnings (§6.5);
- no `Response::debug()` in `src/` or `bin/`.

Every behavior change SHALL update its tests in the same pull request, and the pull request SHALL carry a release-notes label (WHR-001 §12.3.6).
