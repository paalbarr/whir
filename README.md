# Whir

[![Version](https://img.shields.io/github/v/tag/paalbarr/whir?sort=semver&label=version)](https://github.com/paalbarr/whir/tags)
[![PHP](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2Fpaalbarr%2Fwhir%2Fmain%2Fcomposer.json&query=%24.require.php&label=php&color=777BB4&logo=php&logoColor=white)](https://github.com/paalbarr/whir/blob/main/composer.json)
[![License](https://img.shields.io/github/license/paalbarr/whir)](https://github.com/paalbarr/whir/blob/main/LICENSE)
[![Last commit](https://img.shields.io/github/last-commit/paalbarr/whir)](https://github.com/paalbarr/whir/commits/main)
[![Issues](https://img.shields.io/github/issues/paalbarr/whir)](https://github.com/paalbarr/whir/issues)

**A native PHP framework for web capabilities, REST APIs, and MCP integration.**

Whir gives a static site dynamic behavior, serves APIs to other systems, and exposes the same actions to AI agents through the Model Context Protocol, with one pipeline for authorization, filtering, and validation. Its core has no Composer dependencies: when PHP already provides a capability, Whir wraps it in a method.

## [Documentation](https://github.com/paalbarr/whir/blob/main/docs/DOCUMENTATION.md)

- **[Specification](https://github.com/paalbarr/whir/blob/main/docs/SPECS.md)** — what Whir is and the rules it follows: scopes, request lifecycle, configuration, Onion, data contract, MCP, and release.
- **[Development](https://github.com/paalbarr/whir/blob/main/docs/DEVELOPMENT.md)** — coding rules specific to Whir: native and portable code, nomenclature, and API documentation.
- **[Architecture](https://github.com/paalbarr/whir/blob/main/docs/ARCHITECTURE.md)** — how Whir is laid out, how a call flows through it, and how to install it on each platform.

Installing Whir is basically copying its directory to the server and letting the web server write to `web-inf/cache/`. Whir does not protect its own directories: for each platform, see [Detailed installation](https://github.com/paalbarr/whir/blob/main/docs/ARCHITECTURE.md#11-installation-by-environment).

> **Status:** under development. The public API is not stable until 1.0. The code in this repository is still the original 0.5 design (XML configuration, `io_whirize` classes), running on PHP 8.2–8.5; the documentation describes the architecture the next releases implement.

## What It Does

| Scope | Channel | Behavior |
|---|---|---|
| `session` | Web | Receives a form, runs the action, and forwards the browser to a page of the site ([flow](docs/ARCHITECTURE.md#5-flow-of-a-session-action-web)) |
| `request` | REST API | JSON in, JSON out, stateless; optionally exposed as an MCP tool ([flow](docs/ARCHITECTURE.md#4-flow-of-a-request-action-api), [MCP](docs/ARCHITECTURE.md#6-mcp-flow)) |

- **Declarative.** Actions, filters, roles, and settings live in JSON files under `web-inf/`, validated and cached by `bin/whir config:cache` ([configuration](docs/SPECS.md#6-configuration-architecture)).
- **Deny by default.** Onion authorizes every action through explicit role lists, with native JWT (HS256/RS256) ([Onion](docs/SPECS.md#7-security-architecture-onion)).
- **Typed input.** PDO classes describe each field with the `#[PDOType]` attribute; Whir validates and normalizes before the action runs ([data contract](docs/SPECS.md#8-data-contract)).
- **Portable.** Any PHP server and SAPI, on Linux, macOS, BSD, and Windows, or in a container.

## Example

`web-inf/action/dispatch_config.json`

```json
{
  "id": "contactoEnviar",
  "class": "App\\Form\\ContactoForm",
  "method": "send",
  "http": "POST /contacto",
  "scope": "session",
  "pdo": "App\\Pdo\\ContactoPDO",
  "forward": { "success": "/gracias.html", "error": "/contacto.html" }
}
```

`app/Form/ContactoForm.php`

```php
<?php

declare(strict_types=1);

namespace App\Form;

final class ContactoForm
{
    public function send(array $__form): array
    {
        // $__form is already authorized, validated, and normalized.
        return ['sent' => true];
    }
}
```

## Requirements

- PHP: the oldest branch that still receives security fixes, or later ([WHR-001 §11.1](docs/SPECS.md#111-php-support-policy))
- Extensions: `curl`, `mbstring` (plus the ones bundled with PHP); `openssl` for RS256
- Optional: Composer, only for plugins or MCP support

## Community

- [Code of Conduct](CODE_OF_CONDUCT.md)
- [Security Policy](SECURITY.md) — report vulnerabilities privately, never in a public issue

## License

Whir is distributed under the [Apache License 2.0](LICENSE).

`src/io_whirize/core/class_Annotations.php` and `src/io_whirize/core/class_Annotation_parser.php` derive from [Addendum](https://github.com/jsuchal/addendum) by Jan Suchal and remain under the [GNU Lesser General Public License 2.1 or later](LICENSES/LGPL-2.1-or-later.txt). Every source file states its license in an SPDX header.

Copyright © 2006–2026 Pablo Albarrán Arriagada.
