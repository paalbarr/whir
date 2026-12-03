# 📘 WHR-001 — Whir Architecture Specification

| Field | Value |
|-------|-------|
| **Document ID** | WHR-001 |
| **Version** | 0.1 |
| **Status** | Draft |
| **Authors** | Pablo Albarrán |
| **Audience** | Core maintainers, application developers, contributors, AI coding agents |
| **License** | Apache-2.0 |
| **Last Updated** | 2026-12-03 |

---

## Abstract

**Whir** is an open-source PHP framework for building web capabilities, APIs, and AI integrations quickly. Every action declares its scope. A **web** action adds dynamic behavior to a static site: it receives a form, does its work, and forwards the browser to a page of the site. An **API** action serves other systems over HTTP and, with the same rules, AI agents through the Model Context Protocol (MCP).

Whir began in 2006 as part of an engineering thesis. It was written to solve a personal need: a small, declarative framework with role-based access control and metadata-driven validation. It is now a public project that keeps that identity and its own vocabulary of classes, methods, and configuration files.

The architecture rests on one rule: **when PHP already provides a capability, Whir wraps it in a method; it does not reimplement it and it does not install a library for it.** The result is a framework with no Composer dependencies in its core, installable by copying a directory, and runnable on any PHP server on Unix-like or Windows systems.

This document is the normative, single source of truth for any implementation of Whir — human- or AI-built. Where implementation and specification disagree, **the specification prevails**.

---

# 1. Introduction

**Purpose & Scope.** This document defines the responsibilities, constraints, interfaces, lifecycle, and behavioral contracts of every architectural component of Whir: the Dispatcher and request lifecycle, configuration and its integrity model, Onion authorization, the data contract (PDOType, AnnotatedClass, Validator, Mutator), class construction, the MCP integration, portability, and the versioning and support policy. It does **not** prescribe internal algorithms or source-tree layout, except where those choices affect a public contract.

**Audience.** Readers should have working knowledge of PHP 8, HTTP, JSON, and REST APIs. Knowledge of MCP is required only for §10.

## 1.1 Goals

| # | Goal | Requirement |
|---|------|-------------|
| 1 | **Explicit scope** | Every action SHALL declare its scope: `session` (web) or `request` (API). An API action declared once SHALL be callable over HTTP and, when MCP is enabled, as an MCP tool, with identical authorization, filtering, and validation. |
| 2 | **Native first** | The core SHALL have zero Composer dependencies. Every capability PHP provides natively SHALL be used through a Whir method, not through a third-party library. |
| 3 | **Continuity** | Public class, method, and configuration file names SHALL remain stable. A public name changes only with a major version (§12.1). |
| 4 | **Zero-configuration install** | Installing Whir SHALL require only copying its directory and granting write permission to `web-inf/cache/`. No process manager, scheduler, or extension beyond those listed in §11.2 SHALL be required. |
| 5 | **Deny by default** | No action SHALL execute unless a role explicitly grants it. |

## 1.2 Non-Goals

Whir is a framework for **web capabilities, APIs, and integrations**. It SHALL NOT access databases and SHALL NOT render HTML. It SHALL NOT provide an ORM, a data-access layer, a template engine, session storage or handlers, secret management (§6.5), an asset pipeline, a job queue, or an HTTP server.

Applications that need any of these SHALL select their own library and add it as a plugin through Composer (§9.1). Whir neither prescribes nor wraps that choice.

## 1.3 Terminology

| Term | Definition |
|------|------------|
| **Action** | A named unit of work declared in `dispatch_config.json`: a class, a method, a scope, and optional HTTP route, PDO, forward, and MCP metadata. |
| **Scope** | Declares the channel of an action and where its data lives: `request` (API, nothing stored) or `session` (web, data stored in the native session). See §5.1. |
| **Forward** | The page of the site a `session` action sends the browser to, together with the data the Form produced for it (§5.3). Inspired by Struts. |
| **Form** | The application class that implements one or more actions. It is built with `new` and its methods receive only `$__form`. |
| **PDO** | A plain PHP class that describes the input of an action through `#[PDOType]` attributes. Not related to PHP's database extension. |
| **Role** | A named set of actions granted by Onion. |
| **Identity** | The subject and roles of the caller, established by Onion before authorization. |
| **Filter** | An application class invoked at a defined point of the request lifecycle (`entry` or `exit`). |
| **Configuration cache** | `web-inf/cache/whir.php`, the validated, generated form of all configuration files. |
| **Tool** | An action exposed through MCP. |
| **Native primitive** | A function, class, or extension shipped with PHP. |
| **Plugin** | Any Composer package an application adds to its own environment (database access, templating, queues, SDKs). Plugins belong to the application, not to Whir. |

## 1.4 Conventions

Keywords **MUST / MUST NOT / SHALL / SHALL NOT / SHOULD / SHOULD NOT / MAY** follow RFC 2119. Unless stated otherwise, every requirement in this Specification is mandatory. This Specification describes Whir in its complete form; the order in which releases implement it is outside its scope.

---

# 2. Whir Vision

## 2.1 Problem Statement

Small and medium APIs written in PHP usually end up in one of two places: a full-stack framework that brings hundreds of dependencies for a handful of endpoints, or ad-hoc scripts with no consistent authorization or validation. Static sites, which any PHP hosting can serve, still depend on external services for simple dynamic features such as a contact form. And a third need has appeared since 2025: exposing the same operations to AI agents through MCP, which today means writing and securing every operation twice.

## 2.2 Vision & Design Philosophy

Whir aims to be the smallest framework that gives a static site dynamic behavior, and gives an API declarative routing, role-based authorization, and metadata-driven validation — exposing every API action to AI agents without a second implementation. It is anchored by two statements:

> **If PHP already does it, Whir wraps it. Whir never rewrites what the language provides.**

> **Every action declares its scope. Every caller within that scope obeys the same rules.**

A Whir class is therefore a transparent interface over the language: a reader of `Request::execute()` knows that cURL is underneath and nothing else.

## 2.3 Project Objectives

| Objective | Requirement |
|---|---|
| Transparency | Every Whir method SHALL document the native primitive it wraps. |
| Portability | Whir SHALL run unmodified on Unix-like and Windows systems, under any PHP SAPI. |
| Predictable performance | No configuration file SHALL be read, parsed, or hashed on the transactional path of a request. |
| Security by construction | Authorization SHALL be explicit per action; no inheritance, no wildcards, no implicit grants. |
| AI-Driven Development | Contracts SHALL be explicit and machine-readable, so that humans and AI coding agents can implement against them. |

## 2.4 What Whir Is / Is Not

**Is:** a declarative framework for web actions and APIs: request dispatch, authorization, input validation and normalization, form handling with forward for static sites, structured responses, logging, an outbound HTTP client, and optional MCP exposure.

**Is not:** a full-stack web framework, an HTML renderer, an application server, a dependency-injection container, an ORM, or an MCP protocol implementation. Whir integrates the official MCP SDK instead of implementing the protocol.

---

# 3. Architectural Principles

These principles are normative and take precedence over any conflicting implementation detail.

| Principle | Statement |
|---|---|
| **Native First** | If PHP provides a primitive, Whir SHALL wrap it in a method. A Composer dependency is permitted only for a capability PHP does not provide and that is an external protocol (currently: MCP). |
| **Wrap, Don't Rewrite** | Whir classes MAY extend or compose native classes (e.g. `File extends SplFileObject`) but SHALL NOT reimplement behavior those classes already provide. |
| **Continuity of Names** | Public class, method, and configuration names SHALL remain stable. A name changes only with a major version (§12.1). |
| **Deny by Default** | An action that no role grants SHALL NOT execute, even if its class and method exist. |
| **Explicit Roles** | Each role SHALL list every action it grants. Role inheritance and wildcards SHALL NOT exist. |
| **Identity Is Not Policy** | Tokens carry identity (subject, roles, validity). Permissions live only in Onion's configuration. |
| **Configuration Off the Hot Path** | Configuration SHALL be validated and hashed by a command, never inside the request/response cycle of a transaction. |
| **One Pipeline** | Every call SHALL traverse the same authorization, filter, and validation steps. HTTP and MCP calls to an API action are indistinguishable for Onion, Filter, and Validator. |
| **Explicit State** | Whir SHALL NOT wrap or emulate PHP sessions. The Dispatcher starts the native session only for an action with scope `session`; every other action runs without a session. Whir writes only under `$_SESSION['_whir']`, and that data lives for one request. |
| **Single Output** | Whir SHALL NOT render HTML and provides no templates or views. Every byte of output SHALL leave through `Response::pull()`, called by the Dispatcher. Application code SHALL NOT write to the output or send headers directly (§5.6). |
| **Clean Slate** | When a call ends, the Dispatcher SHALL empty every request-scoped state of the framework, so that nothing survives into the next call (§5.6.4). |
| **Portability** | No component SHALL depend on a specific operating system, web server, or SAPI. Where behavior differs by OS, a single Whir method SHALL hide the difference. |
| **Supported PHP Only** | Whir SHALL support only PHP branches that receive security fixes from the PHP project (§11.1). |

---

# 4. Overall Architecture

```
     Browser (static site) · HTTP client           AI agent (MCP client)
                         │                                  │
                 index.php                     POST /mcp  or  bin/whir mcp:serve
                         │                                  │
                         ▼                                  ▼
                    Dispatcher  ◄──────────────────  Mcp (wrapper, optional)
                         │
        ┌────────────────┼──────────────────────┬─────────────────┐
        ▼                ▼                      ▼                 ▼
      Onion           Filter          Validator · Mutator      Response
   (identity +     (entry / exit)      over Annotated*/PDOType
   authorization)
                         │
                         ▼
                  Form::method($__form)           ← application code
                         │
     Whir (config cache, autoload) · Logger · Request · Properties · File
```

## 4.1 Components

| Component | Responsibility | Native primitives wrapped | Constraint |
|---|---|---|---|
| **Dispatcher** | Resolves the action, starts the session for `session` actions, runs the lifecycle (§5), emits the response or the forward | `$_SERVER`, `php://input`, `json_decode`, `preg_match`, `session_start` | Contains no business logic |
| **Forward** | Destination of a `session` action and the slots it carries to the next page | `$_SESSION`, `json_encode` | Available only in scope `session`; slots hold strings |
| **Onion** | Establishes identity and decides whether an action may execute | `hash_hmac`, `hash_equals`, `openssl_verify`, `base64_encode` | Sole authority on permissions |
| **Filter** | Invokes application filters at `entry` and `exit` | — | Filters cannot bypass Onion |
| **Validator** | Validates `$__form` against a PDO; generates JSON Schema | `filter_var`, `DateTime::createFromFormat`, `checkdate`, `mb_strlen`, `preg_match` | Runs on every call, even when the client validated |
| **Mutator** | Normalizes values declared by `mutate` | `mb_convert_case`, `mb_strtoupper`, `intval`, `floatval`, `htmlspecialchars` | Casting only; never escapes for SQL |
| **PDOType** | Attribute describing one input field | `#[Attribute]` | Fields: `type`, `required`, `unique`, `mutate`, `label`, `alert`; `unique` is informative (§8.1.1) |
| **AnnotatedClass** | Reads Whir annotations (native attributes) | `ReflectionClass::getAttributes`, `ReflectionAttribute::newInstance` | Compose native reflection (§8.2) |
| **Response** | Single output point: status, headers, body, and debug entries | `http_response_code`, `header`, `json_encode`, `ob_start`, `headers_sent` | Emitted only by the Dispatcher with `pull()`; errors as `application/problem+json` (RFC 9457) |
| **Request** | Outbound HTTP client | ext-curl | TLS verification always on |
| **Logger** | Writes log entries | `file_put_contents`, `error_log`, `syslog`, `stream_socket_client` | Never blocks a response on a remote sink |
| **Whir** | Configuration cache, manifest, autoload | `spl_autoload_register`, `var_export` | Single entry for configuration access |
| **Properties** | Application key/value settings | `json_decode`, `getenv` | Read-only at runtime |
| **File** | File access with portable locking | `SplFileObject`, `flock`, `fopen` mode `x` | Adds only `lock()` and `unlock()` |
| **Hawk** (wrapper) | Hawk client authorization header | `hash_hmac`, `random_bytes` | Client side only |
| **Mcp** (wrapper) | Exposes actions as MCP tools | — (uses `mcp/sdk`) | Optional; the only component with Composer dependencies |

## 4.2 Responsibility Matrix

| Component | Owns state | Reads configuration | Visible to application code |
|---|:---:|:---:|:---:|
| Dispatcher | No | Yes | Indirectly |
| Onion | No | Yes | Yes (`getSubject()`, `isUserInRole()`) |
| Filter | No | Yes | Yes (filters are application classes) |
| Validator / Mutator | No | No (reads PDO attributes) | Yes |
| Whir | Configuration cache | Generates it | Yes |
| Mcp | No | Yes | No |

**Constraints:** application code never writes the configuration cache; no component other than Whir reads configuration files; no component other than Onion decides permissions.

---

# 5. Request Lifecycle

## 5.1 Scopes

Every action SHALL declare `scope`. There is no default: `config:cache` SHALL reject an action without it. An action belongs to exactly one channel.

| | `scope: "request"` | `scope: "session"` |
|---|---|---|
| Channel | API over HTTP, and MCP if the action declares `mcp` | Web: a browser on the site |
| State | Nothing is stored | Data is stored in `$_SESSION['_whir']` for one request |
| Session | Never started | Started by the Dispatcher when the action runs |
| Input | JSON; anything else → 415 | HTML form (`application/x-www-form-urlencoded`, `multipart/form-data`) or JSON |
| Output | JSON with HTTP status codes | `303 See Other` to the `forward` destination if declared; otherwise JSON for the page's `fetch()` |
| Forward and `push*`/`pop*` | Not available: `config:cache` rejects `forward`, and calling them throws `RuleViolationException` with rule `scope-mismatch` | Available (§5.3) |
| Identity for Onion | Bearer token | Bearer token or `$_SESSION['role']` (§7.2) |
| MCP tool | Yes, if it declares `mcp` | No: `config:cache` rejects `mcp` |

## 5.2 Execution Path

Every call follows one execution path:

```mermaid
flowchart LR
    A[Load configuration cache] --> B[Resolve action]
    B --> C{Scope session?}
    C -->|Yes| D[Start session]
    C -->|No| E[Build $__form]
    D --> E
    E --> F[Onion::identify]
    F --> G[Onion::isNotExecute]
    G --> H[Filter entry]
    H --> I[Validator]
    I --> J[Mutator]
    J --> K[Form::method]
    K --> L[Filter exit]
    L --> M[Response or Forward]
    M --> N[Reset]
    N -.->|after the response| O[Configuration watch]
```

| Step | Owner | Behavior | Failure |
|---|---|---|---|
| 1. Load configuration | Whir | `include web-inf/cache/whir.php` | Absent in production → 503, logged as FATAL |
| 2. Resolve action | Dispatcher | Matches `http` route (method + path), else `?action=` | Unknown action → 404; known path with another method → 405 with `Allow` |
| 2a. Start session | Dispatcher | Scope `session` only: verifies `Origin` on state-changing methods (§5.4), then `session_start()` | Origin not allowed → 403 |
| 3. Build `$__form` | Dispatcher | Merges route parameters, query string, and body. In scope `session`, also moves the slots left by the previous request into `$__form` (§5.3.2) | Malformed body → 400; unsupported media type → 415 |
| 4. Identify | Onion | Resolves subject and roles (§7.2) | Invalid token → role `none` |
| 5. Authorize | Onion | Denies unless a role of the caller grants the action | Role `none` → 401; otherwise → 403 |
| 6. Entry filters | Filter | Runs `entry` filters for the action and for `*` | A filter MAY return a Response to stop the call |
| 7. Validate | Validator | If the action declares `pdo` | → 422 with errors per field |
| 8. Normalize | Mutator | Applies `mutate` per field | — |
| 9. Execute | Form | `method(array $__form): array\|Response`, inside the output guard (§5.6.2) | Uncaught exception → 500, detail hidden in production |
| 10. Exit filters | Filter | Runs `exit` filters for the action and for `*` | — |
| 11. Respond | Response / Forward | Emitted with `Response::pull()`. Scope `request`: array → JSON 200; `Response` → as built. Scope `session` with `forward`: 303 to `forward.success`, or to `forward.error` when validation failed or the Form pushed an error | — |
| 12. Reset | Dispatcher | Empties every request-scoped state (§5.6.4), including slots that were not consumed | — |
| 13. Watch | Whir | Deferred configuration check (§6.4) | Never affects the response |

In scope `session`, failures in steps 5 and 7 SHALL also be delivered through `forward.error` when the action declares `forward`, with the errors pushed as a JSON string with `pushError()` (§5.3.2), so that a browser without JavaScript always returns to a page of the site.

## 5.3 Forward

Forward follows the Struts model that inspired it: the Form handles the submitted form, does its work, and the browser must then go somewhere else, carrying what the Form produced — which may include HTML.

```json
{ "id": "contactoEnviar", "class": "App\\Form\\ContactoForm", "method": "send",
  "http": "POST /contacto", "scope": "session", "pdo": "App\\Pdo\\ContactoPDO",
  "forward": { "success": "/gracias.html", "error": "/contacto.html" } }
```

### 5.3.1 Destination

- `forward.success` and `forward.error` SHALL be paths of the site. Forward SHALL NOT execute another action.
- `Forward::set(string $forward)` replaces the destination for the current request; `Forward::get()` returns it and `Forward::clean()` discards it.
- The Dispatcher uses, in order: the destination set with `Forward::set()`; otherwise `forward.error` if validation failed, authorization failed, or the Form pushed an error; otherwise `forward.success`.

### 5.3.2 Slots

Each `push` stores **one string** in a slot, replacing any previous value; each `pop` returns it and empties the slot, or returns `""` if it is empty.

| Methods | Slot | Content | Key in `$__form` of the next request |
|---|---|---|---|
| `pushForward()` / `popForward()` | `forward` | Data for the destination | `_forward` |
| `pushError()` / `popError()` | `error` | Error for the destination | `_error` |
| `pushMessage()` / `popMessage()` | `message` | Message or HTML for the destination | `_message` |

- Slots SHALL hold strings only; a `push` with any other type SHALL throw `RuleViolationException` with rule `slot-not-string`. Structured content SHALL be sent as a JSON string; the destination decodes it and the page binds it to its elements with its own JavaScript.
- When validation or authorization fails in a `session` action with `forward`, the Dispatcher SHALL push the errors with `pushError()` as a JSON object keyed by field, using the same convention.
- Whir SHALL store the slots under a single key, `$_SESSION['_whir']`, and SHALL NOT write anywhere else in the session.
- Slots travel only through the session. The destination URL SHALL NOT carry slot data, so that it does not reach browser history, server logs, or the `Referer` header.

**Delivery through `$__form`.** In the next request of the same session, `buildForm()` SHALL move every non-empty slot into `$__form` under its key (`_forward`, `_error`, `_message`) and empty the slot. The Form of the destination action therefore receives them like any other value, consistent with §9; the `pop*` methods remain available to read a slot directly.

**Reserved keys.** `_forward`, `_error`, and `_message` can only originate from the session. If any of them arrives in the route, query string, or body, `buildForm()` SHALL throw `RuleViolationException` with rule `reserved-key` (§5.5). PDO classes SHALL NOT declare properties with these names.

### 5.3.3 Reading from a Static Page

A static page cannot read the session. It retrieves the slots with `fetch()` from an action declared by the application, with scope `session` and without `forward`, whose Form receives them in `$__form` and returns them as JSON. Whir SHALL NOT provide hidden endpoints for this.

HTML produced by a Form for its destination SHALL escape any value that comes from the user; the page inserts it as received.

```mermaid
sequenceDiagram
    participant B as Browser
    participant W as Whir
    B->>W: POST /contacto from the form
    W->>W: ContactoForm::send($__form) calls pushMessage(json_encode(...))
    W-->>B: 303 /gracias.html
    B->>W: fetch GET /contacto/resultado (scope session, no forward)
    W-->>B: JSON with $__form _message and _error
    B->>B: Binding in the page's JavaScript
```

## 5.4 Origin Check

Because the Dispatcher starts the session, Whir SHALL protect it against cross-site requests. For an action with scope `session` and method `POST`, `PUT`, `PATCH`, or `DELETE`, the Dispatcher SHALL compare the `Origin` header (or, if absent, the origin of `Referer`) with `manifest.web.origins`, and throw `RuleViolationException` with rule `origin-not-allowed` if it does not match or both headers are missing.

`config:cache` SHALL reject a configuration that declares any `session` action and no `web.origins`.

## 5.5 Rule Violations

Every rule that Whir enforces SHALL be reported with a single exception class, `Whir\Core\Exception\RuleViolationException`, which extends `WhirException`. This covers the whole framework: the request, the application code, the configuration files, and the PDO classes. Whir SHALL NOT silently correct, discard, or ignore a violation.

The exception SHALL carry:

| Property | Content | Example |
|---|---|---|
| `rule` | Stable identifier of the rule (§5.5.3) | `route-duplicate` |
| `origin` | Who caused it: `client`, `application`, or `configuration` | `configuration` |
| `severity` | `error`, `warning`, or `alert` | `error` |
| `section` | Section of this Specification that defines the rule | `WHR-001 §6.2` |
| `subject` | The offending element. For configuration, a JSON Pointer (RFC 6901) prefixed by the file name | `dispatch_config.json#/actions/3/http` |

Its message SHALL follow the format `Rule <rule> violated: <description> (<section>) at <subject>.`, for example:

```text
Rule route-duplicate violated: "POST /clientes" is already declared by action clienteCrear (WHR-001 §6.2) at dispatch_config.json#/actions/3/http.
```

### 5.5.1 Severity

| Severity | Effect |
|---|---|
| `error` | Thrown. Stops the request, or makes `config:cache` exit non-zero |
| `warning` | Not thrown. Reported by `config:cache` (the cache is generated) or, at runtime, logged at WARN |
| `alert` | Not thrown. Logged at ERROR by the deferred watch (§6.4); never affects a response |

`config:cache` SHALL validate every file completely and report **every** violation it finds, each with its subject, before exiting. It SHALL NOT stop at the first one.

### 5.5.2 Responses

| `origin` | HTTP response | Detail in production | Log level |
|---|---|---|---|
| `client` | Status of the rule, `application/problem+json` | Visible: the fault is in the caller's request | WARN |
| `application` | 500, `application/problem+json` | Hidden; generic message | ERROR |
| `configuration` | 503 at runtime; non-zero exit in `config:cache` | Hidden in production; visible in development | FATAL |

In the problem response, `type` SHALL be `urn:whir:rule:<rule>`, so that clients can identify the rule without parsing the message. In a `session` action with `forward`, a `client` violation SHALL be delivered through `forward.error` instead, as any other error (§5.2).

### 5.5.3 Catalog

**Request** — raised while handling a call.

| Rule | Origin | Raised by | Status | Section |
|---|---|---|---|---|
| `body-malformed` | client | `buildForm()` | 400 | §5.2 |
| `media-type-unsupported` | client | `buildForm()` | 415 | §5.1 |
| `reserved-key` | client | `buildForm()` | 400 | §5.3.2 |
| `origin-not-allowed` | client | Dispatcher | 403 | §5.4 |
| `scope-mismatch` | application | `Forward`, `push*`, `pop*` in scope `request` | 500 | §5.1 |
| `slot-not-string` | application | `push*` | 500 | §5.3.2 |
| `result-invalid` | application | Dispatcher, when a Form returns anything but `array` or `Response` | 500 | §5.2 |
| `direct-output` | application | Output guard | 500 | §5.6.2 |
| `direct-header` | application | Output guard | 500 | §5.6.2 |
| `output-before-dispatch` | application | `Response::pull()` | 500 | §5.6.2 |
| `response-type-invalid` | application | `Response::pull()` | 500 | §5.6.1 |
| `debug-in-production` | application | `Response::debug()` (severity `warning`) | — | §5.6.3 |

**Runtime configuration** — raised at bootstrap or when a setting is read.

| Rule | Raised by | Status | Section |
|---|---|---|---|
| `cache-missing` | Whir, in `production` | 503 | §6.3 |
| `cache-not-writable` | Whir, when `development` cannot write `web-inf/cache/` | 503 | §11.4 |
| `env-undefined` | Whir, when a `${env:NAME}` reference has no value | 503 | §6.1 |
| `mcp-sdk-missing` | Mcp, when `mcp.enabled` is true and the SDK is not installed | 503 | §10 |
| `config-drift` | Deferred watch, in `production` (severity `alert`) | — | §6.4 |

**All configuration files** — raised by `config:cache`.

| Rule | Severity | Detects | Section |
|---|---|---|---|
| `config-file-missing` | error | A required file of §6.1 does not exist | §6.1 |
| `json-malformed` | error | The file is not valid JSON | §6.2 |
| `key-missing` | error | A required key is absent | §6.2 |
| `key-unknown` | warning | A key the structural rules do not define | §13 |
| `type-invalid` | error | A value has the wrong JSON type | §6.2 |
| `value-invalid` | error | A value is outside its allowed set (e.g. `mode`, filter `type`, HTTP method) | §6.2 |
| `env-reference-invalid` | error | A `${env:…}` reference is malformed | §6.1 |
| `unknown-reference` | error | A class, method, PDO, action, or role referenced does not exist | §6.2 |

**`dispatch_config.json`**

| Rule | Detects | Section |
|---|---|---|
| `action-duplicate` | Two actions with the same `id` | §6.2 |
| `route-invalid` | `http` is not `METHOD /path`, or a path parameter is malformed | §5.2 |
| `route-duplicate` | Two actions with the same method and path | §6.2 |
| `scope-missing` | An action without `scope` | §5.1 |
| `forward-in-request` | `forward` in a `request` action | §5.1 |
| `forward-path-invalid` | A `forward` destination that is not a path of the site | §5.3.1 |
| `mcp-in-session` | `mcp` in a `session` action | §5.1, §10 |
| `mcp-description-missing` | An `mcp` block without `description` | §10 |
| `constructor-arguments` | A Form or Filter whose constructor has required parameters | §9 |
| `origins-missing` | `session` actions exist and `manifest.web.origins` is not declared | §5.4 |

**`onion_config.json`**

| Rule | Detects | Section |
|---|---|---|
| `action-not-granted` | An action that no role grants | §7.1 |
| `role-none-missing` | The role `none` is not declared | §7.1 |
| `key-algorithm-unsupported` | A key with an algorithm other than HS256 or RS256 | §7.3 |
| `key-material-missing` | An HS key without `secret`, or an RS key without `jwks` | §7.3 |

**PDO classes** — inspected through AnnotatedClass for every action that declares `pdo`.

| Rule | Detects | Section |
|---|---|---|
| `reserved-property` | A property named `_forward`, `_error`, or `_message` | §5.3.2 |
| `pdo-type-unknown` | A `type` not listed in §8.3 | §8.3 |
| `mutate-unknown` | A `mutate` value Mutator does not define | §8.3 |

Every new rule SHALL be added to this catalog, with its identifier, origin, severity, and section, in the same change that introduces it. Identifiers SHALL NOT be reused or renamed once released.

### 5.5.4 Not Violations

The following are expected outcomes, not rule violations, and SHALL NOT raise `RuleViolationException`:

| Situation | Outcome | Section |
|---|---|---|
| Unknown action or route | 404 | §5.2 |
| Known path with another HTTP method | 405 with `Allow` | §5.2 |
| Missing, invalid, or expired token | Role `none`, then Onion's decision | §7.3 |
| Action not granted to the caller's role | 401 or 403 from Onion | §7.1 |
| Input that fails a PDOType rule | 422 from Validator | §8.3 |
| A PHP attribute that does not extend `Annotation` | Not read by AnnotatedClass; it belongs to another library | §8.2 |

## 5.6 Output

### 5.6.1 Response

`Response` is the only way output leaves Whir. It holds the body, the status, the headers, and the debug entries.

| Method | Behavior |
|---|---|
| `get()` | Returns the body |
| `set($response)` | Sets the body |
| `pull()` | Emits status, headers, body, and debug entries. Called only by the Dispatcher |
| `setStatus(int $code)` | Sets the HTTP status |
| `setHeader(string $name, string $value)` | Sets a header |
| `debug(mixed $content)` (static) | Records a debug entry (§5.6.3) |

A Response is created either by the Form, which returns it when it needs to control the output, or by the Dispatcher, which wraps an array result as JSON. In both cases only the Dispatcher emits it.

In scope `request`, the body SHALL be JSON or `application/problem+json`. In scope `session`, it MAY be HTML with `Content-Type: text/html`. A Response that does not match its scope SHALL raise `response-type-invalid`.

### 5.6.2 Output Guard

The Dispatcher SHALL detect any output that bypasses Response, with three native mechanisms:

1. **Buffer.** Forms and Filters run inside `ob_start()` with a callback that discards everything it receives and counts the bytes. If any byte was received, the Dispatcher SHALL raise `direct-output`, and nothing reaches the client. This covers `echo`, `print`, `printf`, `var_dump`, `print_r`, `readfile`, and writes to `php://output`. Because the callback discards the content, nothing escapes even if the code calls `ob_flush()`, `ob_end_flush()`, or `exit`. If the buffer level (`ob_get_level()`) differs before and after, the same rule applies.
2. **Headers.** The Dispatcher compares `headers_list()` before and after the Form and Filters. A header sent without Response SHALL raise `direct-header`.
3. **Early output.** Before emitting, `Response::pull()` checks `headers_sent($file, $line)`. If output was sent before the Dispatcher (a BOM or whitespace before `<?php`, an `echo` in `index.php`), it SHALL raise `output-before-dispatch` naming the file and line.

The same rules apply in every mode. A program that works in development behaves the same in production.

### 5.6.3 Debug

`Response::debug(mixed $content)` is the sanctioned way to inspect values while developing. It is static, so it can also be called as `$Response->debug($x)`, from any class.

- It SHALL NOT write output immediately. Each call is recorded with its content, its type, and the file and line of the caller (`debug_backtrace()`), and is also logged at DEBUG.
- In `development`, `pull()` adds the entries to the output according to the response:

| Response | Where the entries appear |
|---|---|
| HTML (scope `session`) | At the end of the body, one block per call |
| `303` forward | The Dispatcher does not redirect: it shows a page with the entries and a link to the destination |
| JSON | Under the key `_debug` |
| MCP | Only in the log; the tool result stays valid for the protocol |

- Each block shows the location and type, then the value rendered with `print_r()` inside `<pre>`, escaped with `htmlspecialchars()`, followed by `<hr>`.
- In `production`, `debug()` SHALL NOT show anything. Each call is reported with the warning `debug-in-production`, with its location, so that it can be found and removed.

### 5.6.4 Reset

When a call ends — after the response is emitted, for HTTP and for every MCP tool call — the Dispatcher SHALL empty every request-scoped state of the framework: slots that were not consumed, debug entries, the identity resolved by Onion, the output guard, and the annotation cache. This holds for every call, not only for long-running processes such as `bin/whir mcp:serve`.

---

# 6. Configuration Architecture

## 6.1 Files

Configuration lives in `web-inf/`, in JSON.

| File | Content |
|---|---|
| `web-inf/manifest.json` | Name, version, author, mode, watch interval, web origins, MCP settings |
| `web-inf/action/dispatch_config.json` | Actions, each with its scope |
| `web-inf/action/filter_config.json` | Filters |
| `web-inf/action/onion_config.json` | Token settings and roles |
| `web-inf/logger.json` | Log sink and level |
| `web-inf/system.json` | Application properties |

Values MAY reference environment variables with `${env:NAME}`. References are resolved with `getenv()` when the value is read, not when the cache is generated, so a change in the environment takes effect without running `config:cache`.

```json
{
  "name": "whir-demo",
  "version": "1.0.0",
  "author": "Pablo Albarrán",
  "mode": "production",
  "watch": { "interval": 60 },
  "web": { "origins": ["https://www.example.cl"] },
  "mcp": { "enabled": true, "path": "/mcp" }
}
```

## 6.2 Configuration Cache

`bin/whir config:cache` SHALL:

1. Read every configuration file.
2. Validate each file against Whir's structural rules for that file.
3. Verify cross-file rules, at minimum:
   - every action in `dispatch_config.json` is granted by at least one role;
   - every action named in a role or a filter exists;
   - every class and method referenced exists;
   - every action declares `scope`, with value `request` or `session`;
   - `forward` appears only in `session` actions, and `mcp` only in `request` actions;
   - `web.origins` is declared if any `session` action exists.
4. Compute the SHA-256 hash of each file (`hash_file('sha256', …)`).
5. Write `web-inf/cache/whir.php` atomically (write to a temporary file, then `rename`), containing the merged configuration and the hashes.

If any rule fails, the command SHALL exit non-zero, list every violation with its rule identifier and subject (§5.5), and leave the previous cache untouched.

The cache is plain PHP (`return [...]`). Its only "compilation" is the one PHP performs itself; with OPcache enabled the file is served from memory.

## 6.3 Modes

| Mode | Cache absent | Configuration changed |
|---|---|---|
| `development` | Generated automatically on the first request | Regenerated automatically by the watch (§6.4) |
| `production` | Request fails with 503 (rule `cache-missing`); generation only through `config:cache` | Alert only; the running cache stays in force |

In production, a configuration change SHALL NOT take effect until `config:cache` is run. This is intentional: deployment is the control point.

## 6.4 Deferred Watch (pseudo-cron)

Whir SHALL detect configuration drift without a scheduler and without cost on the transactional path:

1. Each request compares the current time with the time of the last check. The last-check time is the modification time of `web-inf/cache/watch.stamp`, or an APCu entry when APCu is available.
2. If more than `watch.interval` seconds have passed — whether one minute or two hours — that request performs the check, regardless of how long the system was idle.
3. The check runs after the response has been delivered (`register_shutdown_function`, preceded by `fastcgi_finish_request()` where available).
4. Only one request performs the check: it SHALL acquire `File::lock()` on `web-inf/cache/watch.lock`; requests that cannot acquire it skip the check.
5. The check recomputes the hashes of the configuration files and compares them with those stored in the cache. On mismatch: `development` regenerates; `production` logs an ERROR naming the changed files.

## 6.5 Secrets

**Whir does not handle secrets.** Storing, protecting, rotating, and auditing secrets are responsibilities of the application and of whoever operates it. Whir is a framework for building APIs and integrations quickly; secret management is outside its scope.

---

# 7. Security Architecture: Onion

Onion is Whir's own authorization model and a defining part of the framework. Its contract is: **identity comes from outside; policy comes only from Onion.**

## 7.1 Policy Model

```json
{
  "token": {
    "audience": "api",
    "ttl": 900,
    "leeway": 30,
    "keys": {
      "k1":   { "alg": "HS256", "secret": "${env:ONION_KEY}" },
      "corp": { "alg": "RS256", "jwks": "https://login.example.cl/.well-known/jwks.json" }
    }
  },
  "roles": {
    "none":     ["home"],
    "operador": ["home", "clienteVer"],
    "admin":    ["home", "clienteVer", "clienteCrear"]
  }
}
```

- Each role SHALL list explicitly every action it grants (allow list).
- Role inheritance SHALL NOT exist. A role's permissions are exactly the list written on its line; no other line can extend them.
- Wildcards SHALL NOT exist.
- The role `none` SHALL be declared; it represents a caller without identity.
- With several roles, an action is allowed if at least one of the caller's roles grants it.
- Policy changes take effect at the next request after `config:cache`, independently of issued tokens.

## 7.2 Identity

`Onion::identify()` SHALL resolve the caller's identity in this order:

1. A token in `Authorization: Bearer`, verified by Onion (§7.3).
2. `$_SESSION['role']`, only for an action with scope `session`, where the Dispatcher has started the session (§5.1). Actions with scope `request` never read the session.
3. Otherwise, role `none`.

## 7.3 Tokens

Onion issues and verifies tokens in the JWT compact format (RFC 7519), implemented with native primitives. The token carries identity only.

| Claim | Meaning | Rule |
|---|---|---|
| `iss` | Issuer | SHALL equal `manifest.name` (or the issuer configured for an external key) |
| `aud` | Audience | SHALL equal `token.audience` |
| `sub` | Subject | Required |
| `roles` | Role names | Required; unknown roles are ignored |
| `iat`, `nbf`, `exp` | Validity | `exp` required; `leeway` seconds of clock tolerance |
| `jti` | Token identifier | Required on issued tokens |

Verification rules:

- The algorithm SHALL be taken from the key selected by `kid`, never from the token header.
- `alg: none` SHALL be rejected.
- Supported algorithms: HS256 (`hash_hmac`) and RS256 (`openssl_verify`). Any other SHALL be rejected.
- Signatures SHALL be compared with `hash_equals`.
- A token that fails any rule yields role `none`; the reason is logged at DEBUG.

## 7.4 Interface

| Method | Behavior |
|---|---|
| `isNotExecute(string $action): bool` | `true` if no role of the caller grants the action |
| `isUserInRole(): string` | Primary role of the caller, `none` if none |
| `getRoles(): array` | Roles declared in configuration |
| `identify(): void` | Resolves identity for the current request (§7.2) |
| `issue(string $sub, array $roles, ?int $ttl = null): string` | Issues a signed token with an HS key |
| `getSubject(): ?string` | Subject of the caller |
| `getClaims(): array` | Verified claims, read-only |

---

# 8. Data Contract

## 8.1 PDO and PDOType

The input of an action is described by a PDO class whose properties carry `#[PDOType]`.

```php
final class ClientePDO
{
    #[PDOType(type: 'email', required: true, unique: true,
              label: 'Correo', alert: 'Correo inválido')]
    public string $email;

    #[PDOType(type: 'alpha[80]', required: true, mutate: 'orderedphrase',
              label: 'Nombre completo', alert: 'Nombre inválido')]
    public string $nombre;
}
```

A property typed as non-nullable without a default value is required, in addition to `required: true`.

## 8.1.1 Uniqueness

`unique` is **informative metadata**. Whir SHALL NOT verify uniqueness, because doing so requires access to a data store, which is outside the framework's scope (§1.2).

- `Validator::getUnique(): array` SHALL return the names of the properties declared `unique: true`.
- The application decides whether and how to enforce uniqueness, against its own storage.
- `Validator::toSchema()` SHALL NOT express `unique` in the generated JSON Schema, since JSON Schema cannot describe uniqueness across stored records.

**Rationale.** Verifying uniqueness requires a data store, and Whir does not access databases. The metadata is kept so that the application can enforce it; the persistence layer is not part of Whir. A project that needs a database selects its own library and adds it as a plugin (§9.1).

## 8.2 Annotated Classes

`AnnotatedClass`, `AnnotatedProperty`, and `AnnotatedMethod` read the Whir annotations of a class, a property, and a method. They extend `Annotation` (base of every Whir annotation) through the `Annotated` trait. They compose native reflection instead of extending it, so they do not carry the `Reflection` prefix.

Methods: `getName()`, `getProperties()`, `getProperty()`, `getMethods()`, `getMethod()`, `getConstructor()`, `getParentClass()`, `hasAnnotation()`, `getAnnotation()`, `getAnnotations()`, `getAllAnnotations()`.

These classes SHALL compose the native reflection objects, not extend them, and SHALL NOT parse docblocks. `getAnnotation()` returns the last annotation of the requested class. Attributes that do not extend `Annotation` are ignored.

## 8.3 Validation and Normalization

| `type` | Server-side rule | JSON Schema |
|---|---|---|
| `alpha[n]`, `alphanumeric[n]` | Character class + `mb_strlen` ≤ n | `string`, `maxLength`, `pattern` |
| `numeric[n]` | `filter_var(FILTER_VALIDATE_INT)` + length | `integer` |
| `nozero` | `FILTER_VALIDATE_INT` with `min_range: 1` | `integer`, `minimum: 1` |
| `email` | `FILTER_VALIDATE_EMAIL` | `string`, `format: email` |
| `url` | `FILTER_VALIDATE_URL` | `string`, `format: uri` |
| `date` | `DateTime::createFromFormat('d/m/Y')` + `checkdate` | `string`, `pattern` |
| `password` | Minimum length 8 | `string`, `minLength: 8` |
| `year` | 1900 ≤ value ≤ current year | `integer`, `minimum`, `maximum` |

`Validator::doValidate()` SHALL return field-level errors. `Validator::toSchema(string $pdo): array` SHALL return the JSON Schema used for MCP `inputSchema` and OpenAPI export. A schema describes form only; server-side validation SHALL run on every call.

Mutator has no hashing mutation. Country-specific identifiers belong to the application or to a plugin. Mutator SHALL NOT escape values for SQL or HTML storage.

---

# 9. Class Construction

Whir instantiates Forms and Filters with `new $class()`. There is no dependency injection.

- A Form or Filter SHALL have a constructor without required parameters. `config:cache` SHALL reject any class referenced in configuration that does not meet this rule.
- A Form method receives only the values of the invocation: `method(array $__form): array|Response`. It SHALL NOT receive objects, services, or construction instructions through its parameters.
- A Form creates whatever it needs (connections, clients, plugin objects) inside its own code, taking configuration from `Properties` or from the environment.

```php
final class ClienteForm
{
    public function create(array $__form): array
    {
        $db = DriverManager::getConnection(['url' => getenv('DATABASE_URL')]);
        // ...
    }
}
```

**Rationale.** Construction stays visible in the code that uses it. Whir does not own a container, a service registry, or construction rules, and no configuration file describes how application objects are built.

## 9.1 Plugins

Applications extend their environment with plugins installed through Composer. Whir SHALL NOT define a plugin API, a plugin registry, or plugin hooks: Composer is the single mechanism.

- If `vendor/autoload.php` exists, Whir SHALL load it during bootstrap, before its own autoload. Every installed package is then available to Forms and Filters across the whole application.
- How a plugin's objects are created is the application's decision (§9).
- Plugins SHALL NOT be listed in Whir's own `composer.json`. They belong to the application's `composer.json`.
- Whir's core rules (Native First, zero dependencies) apply to the framework, not to applications. An application MAY use any plugin it chooses.

---

# 10. MCP Integration

MCP support is optional and lives in `Whir\Wrapper\Mcp`, installed with `mcp/sdk` and `nyholm/psr7`.

- Only actions with scope `request` MAY declare an `mcp` block. Every such action SHALL be registered as a tool, named after the action id, with `description` from the block and `inputSchema` from `Validator::toSchema()`.
- The tool handler SHALL call `Dispatcher::call()`, which runs steps 4 to 10 of §5.2. Onion and Filter therefore apply to tools exactly as to HTTP calls.
- Transports: Streamable HTTP at `manifest.mcp.path`, and stdio through `bin/whir mcp:serve`.
- PSR-7 objects SHALL exist only inside the wrapper. Its HTTP output SHALL be emitted with native functions, headers before body, reading the body in chunks.
- Whir SHALL NOT implement the MCP protocol. Protocol conformance is the SDK's responsibility; the wrapper SHALL be tested with MCP Inspector and at least one real client before each release.

---

# 11. Platform and Portability

## 11.1 PHP Support Policy

The minimum PHP version of a Whir release SHALL be the oldest PHP branch that receives security fixes from the PHP project on the release date. When a branch reaches end of life, the next Whir minor release SHALL drop it.

As of this revision, PHP 8.2 receives security fixes until 31 December 2026. Releases from 1 January 2027 therefore require **PHP 8.3** or later.

## 11.2 Requirements

| Requirement | Status |
|---|---|
| PHP (per §11.1) | Required |
| ext-json, ext-ctype, ext-filter, ext-hash, ext-reflection, ext-spl | Required (bundled with PHP) |
| ext-curl | Required for `Request` |
| ext-mbstring | Required for `Validator` and `Mutator` |
| ext-openssl | Optional: RS256 tokens |
| ext-apcu | Optional: watch timestamp in memory |
| OPcache | Recommended |
| Composer | Optional for Whir itself, which registers its own PSR-4 autoload through `Whir::import()`. Required by applications that add plugins (§9.1) |

## 11.3 Servers and Operating Systems

Whir SHALL run under any SAPI (Apache module, CGI/FastCGI, PHP-FPM, IIS FastCGI, built-in server, CLI) and on Unix-like and Windows systems. Paths SHALL be built from `__DIR__` with `/`. OS-specific behavior SHALL be confined to `File::lock()` and `File::unlock()`:

| OS family (`PHP_OS_FAMILY`) | `lock()` | Orphan handling |
|---|---|---|
| Unix-like | `SplFileObject::flock(LOCK_EX \| LOCK_NB)` | Released by the OS when the process ends |
| Windows | Exclusive create, `fopen(…, 'x')` | Lock older than a configured age is removed |

## 11.4 Installation

Installation SHALL consist of copying the Whir directory and granting the web server user write permission on `web-inf/cache/`. No other directory SHALL require write access.

Whir does not protect its own directories. Whoever installs it SHALL configure the web server or the container so that only `index.php` and the files of the static site are reachable, and `web-inf/`, `src/`, `app/`, `bin/`, and `vendor/` are not. WHR-003 §11 describes how, for each environment.

---

# 12. Versioning and Release

## 12.1 Versioning

- Whir follows Semantic Versioning 2.0.0.
- Within a major version, public class, method, configuration, and rule names SHALL NOT change.
- A breaking change SHALL require a major version and a documented migration path.

## 12.2 License

Whir is distributed under the **Apache License 2.0**.

## 12.3 Repository and Release

Whir is developed, released, and documented on GitHub using GitHub's own features. Where GitHub provides a mechanism, the project SHALL use it instead of a script or tool of its own. Whir SHALL NOT validate, package, or publish itself, and no local release script SHALL exist.

### 12.3.1 Repository Files

| Path | Standard purpose |
|---|---|
| `README.md` | Entry page: what Whir is, installation, link to `docs/DOCUMENTATION.md` |
| `LICENSE` | Apache License 2.0, detected by GitHub |
| `CONTRIBUTING.md` | How to contribute; refers to WHR-002 |
| `SECURITY.md` | How to report a vulnerability, through GitHub private vulnerability reporting |
| `CODE_OF_CONDUCT.md` | Contributor Covenant |
| `docs/` | WHR-001, WHR-002, WHR-003, and the documentation index `DOCUMENTATION.md` |
| `docs/api/` | API reference, generated (§12.3.5) |
| `.github/workflows/` | `ci.yml`, `docs.yml`, `release.yml` |
| `.github/ISSUE_TEMPLATE/`, `.github/PULL_REQUEST_TEMPLATE.md` | Issue and pull request forms |
| `.github/release.yml` | Categories of the generated release notes, by pull request label |
| `.github/dependabot.yml` | Version updates of the GitHub Actions used by the workflows |
| `.github/CODEOWNERS` | Required reviewers |
| `.gitattributes` | `export-ignore` rules for the package (§12.3.4) |

### 12.3.2 Repository Settings

| Setting | Value |
|---|---|
| Ruleset on the default branch | Changes only through pull requests; `ci.yml` required to pass; no force push |
| Immutable releases | Enabled: tags and assets of a published release cannot change, and every release receives a signed attestation |
| Secret scanning and push protection | Enabled. This replaces any secret scan of the project's own |
| Private vulnerability reporting | Enabled |
| Actions on pull requests from first-time contributors | Require approval |
| Allow GitHub Actions to create pull requests | Enabled, for `docs.yml` |
| Packagist | GitHub integration, configured once |

### 12.3.3 Workflows

| Workflow | Trigger | Responsibility |
|---|---|---|
| `ci.yml` | Every push and every pull request | `composer validate --strict`; `php -l`; PER Coding Style; PHPStan level 8; PHPUnit with `E_ALL`, where a deprecation fails the build; phpDocumentor without warnings; rejects `Response::debug()` in `src/` and `bin/`. Matrix: every supported PHP version (§11.1) × Linux and Windows |
| `docs.yml` | Push to the default branch that changes `src/` | Regenerates the API reference (§12.3.5); if it changed, opens or updates a pull request with it and dispatches `ci.yml` on that branch |
| `release.yml` | Push of a tag matching `v*` | Runs `ci.yml`; verifies that the API reference matches the tagged code; creates a draft release with notes generated by GitHub; attaches the package (§12.3.4); publishes the release |

- Workflows SHALL run on standard GitHub-hosted runners and use only official or verified actions, kept up to date by Dependabot.
- `ci.yml` SHALL run with read-only token permissions. `docs.yml` MAY declare `contents: write`, `pull-requests: write`, and `actions: write`; `release.yml` MAY declare `contents: write`. No other write permission SHALL be declared.
- Pull requests opened with the workflow token do not trigger other workflows. `docs.yml` SHALL therefore start `ci.yml` with `workflow_dispatch` on the documentation branch, so that the checks required by the ruleset run.
- A release SHALL NOT be published if any job fails.

### 12.3.4 Package

- The package `whir-<version>.zip` SHALL be built with `git archive` from the tagged commit. Its contents SHALL be governed only by `export-ignore` in `.gitattributes`, the same rules GitHub applies to the source archives it attaches to every release.
- The package SHALL contain `LICENSE`, `src/`, `bin/`, and `web-inf/` with an empty `web-inf/cache/` (kept with `.gitkeep`). It SHALL NOT contain `tests/`, `docs/`, `.github/`, development configuration, or any `.env` file.
- Integrity is provided by GitHub: the SHA-256 digest of every release asset is shown by GitHub, and the release attestation is verified with `gh release verify` and `gh release verify-asset`. No checksum file of the project's own SHALL be published.

### 12.3.5 Documentation

All documentation is Markdown, kept in the repository and rendered by GitHub:

```text
docs/
├── DOCUMENTATION.md     Index: WHR documents and every page of the API reference (generated)
├── SPECS.md             WHR-001 (written)
├── DEVELOPMENT.md       WHR-002 (written)
├── ARCHITECTURE.md      WHR-003 (written)
└── api/                 API reference (generated), one page per element, all at this level
    ├── Response.md
    ├── Forward.md
    └── …
```

- The API reference SHALL be generated with phpDocumentor and a Markdown template from the PHPDoc of `src/`, only for elements tagged `@api` (WHR-002 §6). Its pages SHALL link to each other.
- `docs/api/` SHALL contain one page per class, interface, trait, or attribute, directly in the folder, named after the short name of the element.
- `docs/DOCUMENTATION.md` SHALL list the WHR documents and link to every page in `docs/api/`.
- `docs.yml` is the only writer of `docs/api/` and `docs/DOCUMENTATION.md`. It replaces both completely on each run. Nobody edits them by hand, and the WHR documents are never touched by the workflow.
- `README.md` SHALL link to `docs/DOCUMENTATION.md`.

**Rationale.** Code and documentation are reviewed separately: code can be correct while its documentation comment is not. The documentation pull request is where the reference is reviewed as a reader will see it. If the reference is wrong, the fix is made in the PHPDoc of `src/`, through a regular pull request; `docs.yml` then updates the documentation pull request. The generated files are never corrected by hand.

### 12.3.6 Release Notes

Release notes SHALL be generated by GitHub from the merged pull requests, grouped by the labels declared in `.github/release.yml`. Every pull request that changes behavior SHALL carry one of those labels. The project SHALL NOT keep a separate `CHANGELOG.md`.

### 12.3.7 Distribution Channels

| Channel | Mechanism | Audience |
|---|---|---|
| Composer (Packagist) | Packagist's GitHub integration; every new tag becomes an installable version | Projects that use Composer |
| GitHub Releases | `whir-<version>.zip`, with GitHub's digest and attestation | Direct installation by copying the directory (§11.4) |

### 12.3.8 Manual Steps

Publishing a release SHALL require only: merge the pending documentation pull request, if any; create the tag `v<version>` on the commit to release; and push it. Every other step is automatic. A maintainer SHALL NOT upload assets or edit releases by hand.

---

# 13. Public Interfaces and Contracts

| Contract | Purpose | Owner |
|---|---|---|
| **Configuration** | The six files of §6.1 and their structural rules | Whir |
| **Action** | Declared `scope`; Form constructor without required parameters; method signature `method(array $__form): array\|Response` | Application |
| **PDO** | `#[PDOType]` fields of §8.1 and types of §8.3 | Application |
| **Policy** | `onion_config.json` roles and token settings | Application, enforced by Onion |
| **HTTP** | Scope `request`: JSON responses, errors as `application/problem+json`. Scope `session`: `303` to `forward` destinations, or JSON | Response, Forward |
| **MCP** | One tool per `request` action with an `mcp` block | Mcp wrapper |
| **CLI** | `bin/whir config:cache`, `mcp:serve`, `routes:list` | Whir |
| **Release** | Tag `v<version>`, generated release notes, package with digest and attestation on GitHub Releases (§12.3) | Project |

Contracts evolve more slowly than implementations. Consumers rely only on documented contracts. Unknown configuration keys SHALL produce the warning `key-unknown` in `config:cache`, not an error (§5.5.3).

## Final Statement

Whir is a small, declarative, native-first framework. It keeps the names and the ideas of its first five versions — Dispatcher, Filter, Forward, Onion, PDOType — and places them on top of what PHP already provides. Each action declares its scope: a web action gives a static site behavior; an API action, written once, obeys the same rules whether it is called by a service or by an AI agent.
