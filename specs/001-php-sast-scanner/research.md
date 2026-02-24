# Research: PHP SAST Scanner (OWASP Standard)

## Decision: Language & Core Parser
- **Decision**: PHP 8.3 with `nikic/php-parser`.
- **Rationale**: Using the target language (PHP) for the scanner allows for easier integration with the PHP ecosystem and leverages the most mature PHP parsing library available. PHP 8.3 provides performance improvements and modern features.
- **Alternatives considered**: Go (high performance but harder to maintain PHP-specific AST logic), Python (good libraries but slower execution).

## Decision: Rule Engine
- **Decision**: YAML-based rules using `symfony/yaml`.
- **Rationale**: YAML is human-readable and standard for security tools (like Semgrep). `symfony/yaml` is the standard parser in the PHP ecosystem.
- **Alternatives considered**: Custom JSON format, PHP-based rules.

## Decision: Output Format
- **Decision**: SARIF (via a dedicated mapper) and JSON.
- **Rationale**: SARIF is the industry standard for static analysis results, enabling integration with GitHub Security and other platforms.
- **Alternatives considered**: Plain text, HTML only.

## Research Task: Taint Analysis implementation with AST
- **Findings**: Taint analysis requires tracking "tainted" variables from sources (e.g., `Expr\Variable` matching `$_GET`) through assignments (`Expr\Assign`) to sinks (e.g., `Expr\FuncCall` for `mysqli_query`).
- **Best Practices**: Use a `NodeVisitor` to traverse the AST. Maintain a state map of tainted variables. Handle branching by merging state or using a CFG (Control Flow Graph).
- **Resources**: Psalm and PHPStan source code provide excellent reference implementations for data flow analysis in PHP.

## Research Task: SARIF Schema for PHP
- **Findings**: SARIF requires specific fields like `version`, `runs`, `tool`, and `results`. Each result must map to a `ruleId` and a `location` (physicalLocation with file/line/column).
- **Best Practices**: Use a dedicated library or a well-defined DTO (Data Transfer Object) to ensure the generated JSON strictly follows the SARIF v2.1.0 schema.

## Research Task: Vulnerable Dependencies (Composer)
- **Findings**: The `composer.lock` file contains exact versions. These can be checked against the "FriendsOfPHP/security-advisories" database or the GitHub Advisory Database.
- **Best Practices**: Fetch the advisory database locally or use an API to avoid network overhead during every scan.
