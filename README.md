<p align="center">
  <img src="docs/assets/whir-icon.svg" alt="Whir" width="72"/>
</p>

<h1 align="center">Whir</h1>

<p align="center">
  <strong>A native PHP framework for web capabilities, REST APIs, and MCP integration</strong>
</p>

<p align="center">
  <a href="#-quick-start">Quick Start</a> •
  <a href="#-documentation">Docs</a> •
  <a href="#-license">License</a>
</p>

<p align="center">
  <a href="https://github.com/paalbarr/whir/tags"><img src="https://img.shields.io/github/v/tag/paalbarr/whir?sort=semver&label=version" alt="Version"/></a>
  <a href="https://github.com/paalbarr/whir/blob/main/composer.json"><img src="https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2Fpaalbarr%2Fwhir%2Fmain%2Fcomposer.json&query=%24.require.php&label=php&color=777BB4&logo=php&logoColor=white" alt="PHP"/></a>
  <a href="https://github.com/paalbarr/whir/blob/main/LICENSE"><img src="https://img.shields.io/github/license/paalbarr/whir" alt="License"/></a>
  <a href="https://github.com/paalbarr/whir/commits/main"><img src="https://img.shields.io/github/last-commit/paalbarr/whir" alt="Last commit"/></a>
  <a href="https://github.com/paalbarr/whir/issues"><img src="https://img.shields.io/github/issues/paalbarr/whir" alt="Issues"/></a>
</p>

---

**Whir** gives a static site dynamic behavior, serves APIs to other systems, and exposes the same actions to AI agents through the Model Context Protocol, with one pipeline for authorization, filtering, and validation.

|                         |                                                                                        |
| ----------------------- | -------------------------------------------------------------------------------------- |
| 🧱 **Native First**     | When PHP already provides a capability, Whir wraps it in a method                      |
| 📝 **Declarative**      | Actions, filters, and roles are declared in configuration files                        |
| 🧅 **Deny by default**  | Onion authorizes every action through explicit role lists                              |
| 🔎 **Typed input**      | PDO classes describe each field; Whir validates and normalizes before the action runs  |
| 🌍 **Portable**         | Any PHP server, on Linux, macOS, BSD, and Windows, or in a container                   |

ℹ️ **Release status:**

Whir is under development, and every release is stable on its own: it can be used as it is. Releases implement the [specification](https://github.com/paalbarr/whir/blob/main/docs/SPECS.md) step by step; the complete specification is reached in **1.0**.

The current release keeps the original design (XML configuration, `io_whirize` classes) and runs on PHP 8.2 to 8.5.

---

# 🚀 Quick Start

### ⚠️ Requirements

- PHP 8.2 or later, with the `curl`, `mbstring`, `session`, `simplexml`, and `xml` extensions
- [Composer](https://getcomposer.org), for the logger and Hawk dependencies

### Installation

Get the latest release.

```bash
curl -fsSL -o whir.tar.gz \
https://github.com/paalbarr/whir/archive/refs/tags/v0.6.tar.gz
tar -xzf whir.tar.gz
mv whir-0.6 whir
cd whir
```

Or if you prefer, you can clone the repository.

```bash
git clone --branch v0.6 https://github.com/paalbarr/whir.git
cd whir
```

Install the dependencies.

```bash
composer install --no-dev
```

---

### Configure

Set the base path of the application in `web-inf/manifest.xml`.

```xml
<path>.</path>
```

Create the class of the default action, `home`, declared in `web-inf/action/dispatch_config.xml`.

```bash
mkdir -p src/cl_codeman_example/form
cat > src/cl_codeman_example/form/class_HomeForm.php <<'PHP'
<?php
class HomeForm {
    public function showPage() {
        (new Response("Hello from Whir"))->pull();
    }
    public function extension() {
    }
}
PHP
```

`showPage` is the action; `extension` is the entry filter declared in `web-inf/action/filter_config.xml`.

---

### Launch

Run it locally with the PHP built-in server.

```bash
php -S 127.0.0.1:8000
```

Open http://127.0.0.1:8000/ in a browser.

> ⚠️ **Whir does not protect its own directories.** `web-inf/`, `src/`, `test/`, and `vendor/` must not be reachable from the web. Before going live, configure your server or container as described in [Detailed installation](https://github.com/paalbarr/whir/blob/main/docs/ARCHITECTURE.md#11-installation-by-environment).

---

## 📚 [Documentation](https://github.com/paalbarr/whir/blob/main/docs/DOCUMENTATION.md)

- **[Specification](https://github.com/paalbarr/whir/blob/main/docs/SPECS.md)**: what Whir is and the rules it follows: scopes, request lifecycle, configuration, Onion, data contract, MCP, and release.
- **[Development](https://github.com/paalbarr/whir/blob/main/docs/DEVELOPMENT.md)**: coding rules specific to Whir: native and portable code, nomenclature, and API documentation.
- **[Architecture](https://github.com/paalbarr/whir/blob/main/docs/ARCHITECTURE.md)**: how Whir is laid out, how a call flows through it, and how to install it on each platform.

---

## 🤝 Community

- [Code of Conduct](https://github.com/paalbarr/whir/blob/main/CODE_OF_CONDUCT.md)
- [Security Policy](https://github.com/paalbarr/whir/blob/main/SECURITY.md): report vulnerabilities privately, never in a public issue.

---

## 📄 License

This project is licensed under the **Apache 2.0**, free for personal and commercial use. See [LICENSE](https://github.com/paalbarr/whir/blob/main/LICENSE) for details.

`src/io_whirize/core/class_Annotations.php` and `src/io_whirize/core/class_Annotation_parser.php` derive from [Addendum](https://github.com/jsuchal/addendum) by Jan Suchal and remain under the [GNU Lesser General Public License 2.1 or later](https://github.com/paalbarr/whir/blob/main/LICENSES/LGPL-2.1-or-later.txt). Every source file states its license in an SPDX header. The Whir icon is the tornado of [Bootstrap Icons](https://icons.getbootstrap.com) (MIT License).
