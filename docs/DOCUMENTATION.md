# Whir Documentation

## Specifications

| Document | Content |
|---|---|
| [WHR-001 — Architecture Specification](SPECS.md) | What Whir is and the rules it follows |
| [WHR-002 — Coding Standards](DEVELOPMENT.md) | Coding rules specific to Whir |
| [WHR-003 — Architecture Model Explained](ARCHITECTURE.md) | How Whir is laid out, how a call flows, and how to install it |

## API Reference

Generated from the PHPDoc of `src/`. Only classes tagged `@api` are listed.

| Class                                                                     | Description                                                                       |
|---------------------------------------------------------------------------|-----------------------------------------------------------------------------------|
| [`Annotation`](./api/Annotation.md)                                   | Base class of every annotation.                                                   |
| [`ReflectionAnnotatedClass`](./api/ReflectionAnnotatedClass.md)       | Reflects a class and gives access to its annotations and to those of its members. |
| [`ReflectionAnnotatedMethod`](./api/ReflectionAnnotatedMethod.md)     | Reflects a method and gives access to its annotations.                            |
| [`ReflectionAnnotatedProperty`](./api/ReflectionAnnotatedProperty.md) | Reflects a property and gives access to its annotations.                          |
| [`Dispatcher`](./api/Dispatcher.md)                                   | Runs actions and carries values between requests.                                 |
| [`Forward`](./api/Forward.md)                                         | Holds the action to run after the current one.                                    |
| [`Logger`](./api/Logger.md)                                           | Writes log messages as configured in a logger file.                               |
| [`Mutator`](./api/Mutator.md)                                         | Normalizes the input of an action according to the `@PDOType` of each field.      |
| [`Onion`](./api/Onion.md)                                             | Decides which actions a role may not run.                                         |
| [`Properties`](./api/Properties.md)                                   | Reads `name=value` settings from a properties file.                               |
| [`Request`](./api/Request.md)                                         | Sends HTTP requests with cURL and inspects the incoming request.                  |
| [`Response`](./api/Response.md)                                       | Holds the content an action sends to the client.                                  |
| [`Validator`](./api/Validator.md)                                     | Validates the input of an action against the `@PDOType` of each field.            |
| [`Whir`](./api/Whir.md)                                               | Loads application classes and reads the application manifest.                     |
| [`PDOType`](./api/PDOType.md)                                         | Describes one input field of an action.                                           |
| [`File`](./api/File.md)                                               | Reads and writes a text file.                                                     |
| [`Hawk`](./api/Hawk.md)                                               | Builds Hawk authorization headers for outgoing requests.                          |
