# 🎯 WHR-003 — Whir Architecture Model Explained

| Field | Value |
|-------|-------|
| **Document ID** | WHR-003 |
| **Version** | 0.1 |
| **Status** | Draft |
| **Authors** | Pablo Albarrán |
| **Audience** | Application developers, infrastructure engineers, contributors, AI coding agents |
| **Last Updated** | 2026-12-03 |
| **Related** | WHR-001 Whir Architecture Specification, WHR-002 Coding Standards |

---

## Important notice

A Whir application is one directory. Its root holds `index.php`, the files of the static site, and the directories of the framework and of the application. Everything enters through `index.php`.

> ⚠️ **WARNING — Whir does not protect its own directories.**
>
> `web-inf/` holds configuration, the configuration cache, and the watch files; `src/`, `app/`, `bin/`, and `vendor/` hold code. **None of them may be reachable from the web.** Closing them is the job of whoever installs Whir, through the web server or the container that runs it. An installation is not finished until the check in §11.7 passes.

This document explains how Whir is laid out and how a call moves through it. Rules are defined in WHR-001 and referenced, not repeated.

---

# 1. Directory Layout

```text
<project>/
├── index.php                  Front controller: the only PHP file the web server executes
├── *.html, css/, js/, img/    Static site (public)
├── app/                       Application code (protected)
│   ├── Form/                  App\Form\…    actions
│   ├── Pdo/                   App\Pdo\…     input contracts
│   └── Filter/                App\Filter\…  entry/exit filters
├── src/                       Whir framework (protected)
│   ├── Core/                  Whir\Core\…
│   └── Wrapper/               Whir\Wrapper\Mcp, Whir\Wrapper\Hawk
├── bin/whir                   CLI (protected)
├── web-inf/                   Configuration (protected)
│   ├── manifest.json
│   ├── system.json
│   ├── logger.json
│   ├── action/
│   │   ├── dispatch_config.json
│   │   ├── filter_config.json
│   │   └── onion_config.json
│   └── cache/                 The only directory Whir writes at runtime
│       ├── whir.php           Configuration cache
│       ├── watch.stamp        Time of the last watch check
│       └── watch.lock         Lock of the watch check
├── vendor/                    Composer packages, if any (protected)
└── composer.json              Application dependencies, if any (protected)
```

| Path | Public | Written at runtime |
|---|:---:|:---:|
| `index.php` and the static site | ✅ | — |
| `app/`, `src/`, `bin/`, `vendor/` | — | — |
| `web-inf/` | — | only `web-inf/cache/` |
| `composer.json`, `composer.lock`, `.env*`, `.git/` | — | — |

---

# 2. Component Map

```text
                         index.php
                             │
                             ▼
     ┌──────────────────── Whir ─────────────────────┐
     │  cache (whir.php) · manifest · autoload       │
     └───────────────────────┬───────────────────────┘
                             ▼
                        Dispatcher ─────────────► Forward (scope session)
                             │
     ┌──────────┬────────────┼────────────┬─────────────┐
     ▼          ▼            ▼            ▼             ▼
   Onion      Filter     Validator     Mutator      Response
     │          │            │            │
     │          │      AnnotatedClass · AnnotatedProperty
     │          │            │
     │          │         PDOType
     │          ▼
     │      App\Filter\…
     ▼
  roles · tokens                 Form::method($__form)  ← App\Form\…

  Shared services: Logger · Properties · Request · File
  Optional:        Whir\Wrapper\Mcp → Dispatcher::call()
```

| Visible to application code | Not visible |
|---|---|
| `$__form`, `Response`, `Forward` and `push*`/`pop*` (scope `session`), `Properties`, `Request`, `Logger`, `File`, `Onion::getSubject()`/`getClaims()`, `Response::debug()` | `Dispatcher` internals, the output guard, the configuration cache, `AnnotatedClass` |

---

# 3. Bootstrap

```text
index.php
  └─ require src/Core/Whir.php
       ├─ load vendor/autoload.php          if it exists (WHR-001 §9.1)
       ├─ Whir::import()                    PSR-4 for Whir\ and App\
       ├─ load web-inf/cache/whir.php       OPcache serves it from memory
       │     absent → development: generate · production: 503 cache-missing
       └─ Dispatcher::run()
```

`index.php` contains only these lines. Any byte before `<?php` (a BOM, a blank line) is reported as `output-before-dispatch`.

---

# 4. Flow of a `request` Action (API)

```mermaid
sequenceDiagram
    autonumber
    participant C as HTTP client
    participant D as Dispatcher
    participant O as Onion
    participant F as Filter
    participant V as Validator and Mutator
    participant A as ClienteForm
    participant R as Response
    C->>D: POST /clientes (JSON, Bearer token)
    D->>D: Resolve route to clienteCrear, scope request
    Note over D: No session is started
    D->>D: buildForm() merges route, query and body into $__form
    D->>O: identify()
    O-->>D: Subject and roles from the token
    D->>O: isNotExecute(clienteCrear)
    alt No role grants the action
        D->>R: 403 problem+json
    else Granted
        D->>F: Entry filters
        D->>V: Validate against ClientePDO, then mutate
        alt Invalid input
            D->>R: 400 problem+json with field errors
        else Valid
            D->>A: create($__form) inside the output guard
            A-->>D: array or Response
            D->>F: Exit filters
            D->>R: 200 or 201 JSON
        end
    end
    R-->>C: pull()
    D->>D: Reset
```

---

# 5. Flow of a `session` Action (Web)

```mermaid
sequenceDiagram
    autonumber
    participant B as Browser
    participant D as Dispatcher
    participant A as ContactoForm
    participant S as $_SESSION _whir
    B->>D: POST /contacto from contacto.html
    D->>D: Resolve contactoEnviar, scope session
    D->>D: Origin check against manifest.web.origins
    D->>D: session_start() and buildForm()
    D->>D: Onion, Filter, Validator, Mutator
    D->>A: send($__form)
    A->>S: pushMessage(json_encode(...))
    D->>D: Exit filters
    alt Success
        D-->>B: 303 to forward.success /gracias.html
    else Validation, authorization or pushed error
        D-->>B: 303 to forward.error /contacto.html
    end
    D->>D: Reset
    B->>B: Load the static page gracias.html
    B->>D: fetch /contacto/resultado (session action without forward)
    D->>S: buildForm() moves the slots and empties them
    S-->>D: _message, _error
    D-->>B: JSON
    B->>B: Bind the values with JavaScript
```

The site stays static: Whir never writes its HTML. A slot lives for one request only.

---

# 6. MCP Flow

```mermaid
flowchart LR
    AH[AI agent over HTTP] --> IX[index.php at manifest.mcp.path]
    AS[AI agent over stdio] --> CLI[bin/whir mcp:serve]
    IX --> W[Whir Wrapper Mcp]
    CLI --> W
    W -->|tools/list| L[One tool per request action with an mcp block<br/>inputSchema from Validator::toSchema]
    W -->|tools/call| DC[Dispatcher::call]
    DC --> P[Onion, Filter, Validator, Mutator, Form]
    P --> RS[Tool result]
    RS --> W
```

The tool and the HTTP endpoint are the same action. There is no MCP-specific authorization or validation. `mcp:serve` is a long-running process; the reset after each tool call keeps one call from leaking into the next.

---

# 7. Configuration Flow

```mermaid
flowchart TD
    E[Edit web-inf JSON files] --> CC[bin/whir config:cache]
    CC --> VAL{Files and cross-file rules valid?}
    VAL -->|No| ERR[List of rule violations<br/>previous cache untouched]
    VAL -->|Yes| CACHE[web-inf/cache/whir.php<br/>merged configuration and SHA-256 per file]
    CACHE --> REQ[Requests read only whir.php]
    REQ --> T{watch.interval elapsed?}
    T -->|No| REQ
    T -->|Yes| LOCK{watch.lock acquired?}
    LOCK -->|No| REQ
    LOCK -->|Yes, after the response| H{Hashes equal?}
    H -->|Yes| REQ
    H -->|No| MODE{Mode}
    MODE -->|development| CC
    MODE -->|production| DRIFT[ERROR config-drift<br/>running cache stays in force]
```

In production, deployment is the control point: a change takes effect only after `config:cache`.

---

# 8. Identity and Authorization

```mermaid
flowchart TD
    START[Incoming call] --> BT{Authorization Bearer token?}
    BT -->|Yes| VER{Verify with the key and algorithm of its kid}
    VER -->|Valid| ID[Subject and roles]
    VER -->|Invalid| NONE[Role none]
    BT -->|No| SS{Scope session and $_SESSION role?}
    SS -->|Yes| ID2[Role from the session]
    SS -->|No| NONE
    ID --> POL{Does a role of the caller list the action in onion_config.json?}
    ID2 --> POL
    NONE --> POL
    POL -->|Yes| RUN[Execute]
    POL -->|No| DENY[403 or forward.error]
```

Identity comes from the token or the session; permissions come only from `onion_config.json`.

---

# 9. Output Path

```text
Dispatcher
  ├─ snapshot headers_list(), ob_start(discarding callback)
  │     Filter entry · Form · Filter exit
  ├─ bytes received?        → direct-output
  ├─ new headers?           → direct-header
  ├─ ob_end_clean()
  └─ Response::pull()
        ├─ headers_sent()?  → output-before-dispatch
        ├─ type matches scope?  else response-type-invalid
        ├─ development: append Response::debug() entries
        └─ status · headers · body
  Reset: slots · debug entries · identity · guard · annotation cache
```

---

# 10. Generated Files and Responsibilities

| File | Created by | Read by | Notes |
|---|---|---|---|
| `web-inf/cache/whir.php` | `config:cache`; the Dispatcher in `development` | Every request | Never edited by hand |
| `web-inf/cache/watch.stamp` | Watch check | Every request (mtime) | Replaced by APCu when available |
| `web-inf/cache/watch.lock` | Watch check | Watch check | Removed when the check ends |
| Log output | `Logger` | Operator | Sink and path in `logger.json` |
| Session data | PHP | PHP | Native session storage; Whir writes only `_whir` |

---

# 11. Installation by Environment

Every environment must meet the same four conditions:

1. Only `index.php` is executed as PHP.
2. Requests for anything that is not a file of the static site are sent to `index.php`.
3. `web-inf/`, `src/`, `app/`, `bin/`, `vendor/`, `composer.*`, `.env*`, and dot-directories return 404.
4. The web server user can write only to `web-inf/cache/`.

## 11.1 Apache

In the virtual host (preferred) or in `.htaccess` at the root, with `AllowOverride All`:

```apache
FallbackResource /index.php
RedirectMatch 404 ^/(web-inf|src|app|bin|vendor)(/|$)
RedirectMatch 404 ^/(composer\.(json|lock)|\.env.*|\..*)$
```

> ⚠️ If `AllowOverride` is `None`, `.htaccess` is ignored silently and every directory is public. Put the rules in the virtual host.

## 11.2 Nginx + PHP-FPM

```nginx
root /var/www/<project>;

location ~ ^/(web-inf|src|app|bin|vendor)(/|$)      { return 404; }
location ~ ^/(composer\.(json|lock)|\.env.*)$       { return 404; }
location ~ /\.                                      { return 404; }

location / { try_files $uri /index.php$is_args$args; }

location = /index.php {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root/index.php;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}

location ~ \.php$ { return 404; }
```

Nginx does not read `.htaccess`.

## 11.3 IIS

`web.config` at the root, with the URL Rewrite module installed:

```xml
<configuration>
  <system.webServer>
    <security>
      <requestFiltering>
        <hiddenSegments>
          <add segment="web-inf" /><add segment="src" /><add segment="app" />
          <add segment="bin" /><add segment="vendor" />
          <add segment="composer.json" /><add segment="composer.lock" /><add segment=".env" />
        </hiddenSegments>
      </requestFiltering>
    </security>
    <rewrite>
      <rules>
        <rule name="Whir" stopProcessing="true">
          <match url=".*" />
          <conditions>
            <add input="{REQUEST_FILENAME}" matchType="IsFile" negate="true" />
          </conditions>
          <action type="Rewrite" url="index.php" />
        </rule>
      </rules>
    </rewrite>
  </system.webServer>
</configuration>
```

The application pool identity needs write permission on `web-inf\cache\` only.

## 11.4 Container

Configuration, code, and the configuration cache are part of the image. The container writes only to `web-inf/cache/`.

```dockerfile
FROM php:8.3-apache
RUN a2enmod rewrite
COPY . /var/www/html/
COPY docker/whir.conf /etc/apache2/conf-enabled/whir.conf   # rules of §11.1
RUN php bin/whir config:cache \
 && chown -R www-data:www-data web-inf/cache
```

- Generate the cache in the build (`config:cache`), with `mode: production`. A new configuration is a new image.
- Pass secrets as environment variables, referenced with `${env:NAME}`.
- Send logs to `stderr` in `logger.json`; the container platform collects them.
- Mount the filesystem read-only, except `web-inf/cache/`.
- With more than one replica, `session` actions need shared session storage (for example `session.save_handler` on Redis) or sticky sessions. Actions with scope `request` need nothing.
- The PHP-FPM + Nginx variant uses the rules of §11.2.

## 11.5 Shared Hosting

Usually Apache with `.htaccess`. Upload the project to the site root, keep the `.htaccess` of §11.1, and run the check of §11.7 before publishing the site. If the provider ignores `.htaccess` and offers no other control, the provider cannot host Whir safely.

## 11.6 PHP Built-in Server

For development only, bound to `127.0.0.1`:

```bash
php -S 127.0.0.1:8000 index.php
```

> ⚠️ The built-in server does not protect directories. Never expose it outside the local machine.

## 11.7 Check

The installation is complete only when every request below returns 404 (or 403):

```bash
curl -I https://<site>/web-inf/manifest.json
curl -I https://<site>/web-inf/cache/whir.php
curl -I https://<site>/src/Core/Whir.php
curl -I https://<site>/app/
curl -I https://<site>/vendor/autoload.php
curl -I https://<site>/composer.json
```

---

# 12. Command Reference

| Command | Purpose |
|---|---|
| `bin/whir config:cache` | Validates configuration and writes `web-inf/cache/whir.php` (§7) |
| `bin/whir routes:list` | Lists actions with route, scope, roles, and MCP exposure |
| `bin/whir mcp:serve` | Serves the MCP tools over stdio (§6) |

---

# 13. Persistent State

| State | Lives | Survives the call |
|---|---|---|
| Configuration cache | `web-inf/cache/whir.php` | ✅ until the next `config:cache` |
| Watch stamp and lock | `web-inf/cache/` or APCu | ✅ |
| Slots | `$_SESSION['_whir']` | ✅ one request, then emptied |
| Logs | Configured sink | ✅ outside Whir |
| `$__form`, identity, debug entries, guard, annotation cache | Memory | ❌ emptied by the reset |

---

# 14. Extension Points

| Point | How | Example |
|---|---|---|
| Action | A Form method declared in `dispatch_config.json` | `App\Form\ContactoForm::send` |
| Input contract | A PDO class with `#[PDOType]` | `App\Pdo\ContactoPDO` |
| Cross-cutting logic | A Filter in `filter_config.json` | `App\Filter\AuditFilter` |
| Any other capability | A Composer package, created inside the Form | Database driver, SDK, template engine |

Whir has no other extension mechanism.
