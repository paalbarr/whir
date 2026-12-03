# Whir

[![Version](https://img.shields.io/badge/version-0.5-blue)](#)
[![PHP](https://img.shields.io/badge/php-8.2%20%7C%208.3%20%7C%208.4%20%7C%208.5-777BB4?logo=php&logoColor=white)](docs/SPECS.md#111-php-support-policy)
[![License](https://img.shields.io/badge/license-Apache--2.0-green)](LICENSE)
[![Status](https://img.shields.io/badge/status-in%20development-orange)](#)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen)](CODE_OF_CONDUCT.md)

**A native PHP framework for web capabilities, REST APIs, and MCP integration.**

Whir gives a static site dynamic behavior, serves APIs to other systems, and exposes the same actions to AI agents through the Model Context Protocol, with one pipeline for authorization, filtering, and validation. Its core has no Composer dependencies: when PHP already provides a capability, Whir wraps it in a method.

**[Documentation](docs/DOCUMENTATION.md)** · **[Specification](docs/SPECS.md)** · **[Coding Standards](docs/DEVELOPMENT.md)** · **[Architecture](docs/ARCHITECTURE.md)** · **[Installation](docs/ARCHITECTURE.md#11-installation-by-environment)** · **[Security](SECURITY.md)** · **[Code of Conduct](CODE_OF_CONDUCT.md)** · **[License](LICENSE)**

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

## Installation

Copy the directory to the server and grant the web server user write permission on `web-inf/cache/`.

> ⚠️ **Whir does not protect its own directories.** `web-inf/`, `src/`, `app/`, `bin/`, and `vendor/` must not be reachable from the web. Configure your server or container as described in [WHR-003 §11](docs/ARCHITECTURE.md#11-installation-by-environment) and run [its check](docs/ARCHITECTURE.md#117-check) before going live.

## Documentation

| Document | Content |
|---|---|
| [WHR-001 — Architecture Specification](docs/SPECS.md) | What Whir is and the rules it follows: scopes, lifecycle, configuration, Onion, data contract, MCP, release |
| [WHR-002 — Coding Standards](docs/DEVELOPMENT.md) | Coding rules specific to Whir: native and portable code, nomenclature, API documentation |
| [WHR-003 — Architecture Model Explained](docs/ARCHITECTURE.md) | How Whir is laid out and how a call flows; installation for each environment |
| [API reference](docs/DOCUMENTATION.md) | Every public class and method, generated from the source code |

## Community

- [Code of Conduct](CODE_OF_CONDUCT.md)
- [Security Policy](SECURITY.md) — report vulnerabilities privately, never in a public issue

## License

Whir is distributed under the [Apache License 2.0](LICENSE).

`src/io_whirize/core/class_Annotations.php` and `src/io_whirize/core/class_Annotation_parser.php` derive from [Addendum](https://github.com/jsuchal/addendum) by Jan Suchal and remain under the [GNU Lesser General Public License 2.1 or later](LICENSES/LGPL-2.1-or-later.txt). Every source file states its license in an SPDX header.

Copyright © 2006–2026 Pablo Albarrán Arriagada.
