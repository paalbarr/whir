# Security Policy

## Supported Versions

Only the latest release receives security fixes. Fixes are published as a new release; published releases are immutable and are never modified.

Whir runs only on PHP branches that receive security fixes from the PHP project ([WHR-001 §11.1](docs/SPECS.md)). A vulnerability that depends on an unsupported PHP version is out of scope.

## Reporting a Vulnerability

Do not open a public issue, discussion, or pull request.

Report it privately through GitHub: **Security → Report a vulnerability** in this repository. Include:

- the affected version and PHP version;
- the component (`Dispatcher`, `Onion`, `Forward`, `Response`, `Validator`, the MCP wrapper, `bin/whir`…);
- steps to reproduce, or a proof of concept;
- the impact you observed.

The report stays private between you and the maintainers until a fix is released. The fix is announced in the release notes and, when applicable, in a GitHub Security Advisory that credits the reporter unless they ask otherwise.

## Scope

In scope: the code of this repository — the framework in `src/`, the CLI in `bin/`, and the behavior defined in [WHR-001](docs/SPECS.md).

Out of scope, because Whir does not cover them by design:

| Topic | Reason |
|---|---|
| `web-inf/`, `src/`, `app/`, `bin/`, or `vendor/` reachable from the web | Protecting them is part of the installation ([WHR-003 §11](docs/ARCHITECTURE.md)) |
| Storage, rotation, or leakage of secrets | Whir does not handle secrets ([WHR-001 §6.5](docs/SPECS.md)) |
| Vulnerabilities in application code, plugins, or Composer packages added by an application | They belong to the application |
| Debug output exposed by running in `development` mode on a public server | `development` is not a production mode ([WHR-001 §6.3](docs/SPECS.md)) |
