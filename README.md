# PHP SAST Scanner (OWASP Standard)

A static analysis security testing tool for PHP designed to detect OWASP Top 10 vulnerabilities using AST-based logic and Taint Analysis.

## Features
- **AST-Based Analysis**: Uses `nikic/php-parser` for high-precision logic analysis.
- **Taint Analysis**: Tracks untrusted data from Sources to Sinks.
- **OWASP Coverage**: Predefined rules for SQL Injection, XSS, and more.
- **SARIF Reporting**: Standardized output for CI/CD integration.
- **Custom Rules**: Extend the scanner with your own YAML rules.
- **Ignore Mechanism**: Suppress false positives using `@sast-ignore` comments.

## Installation
```bash
composer install
```

## Usage
```bash
# Basic scan
bin/php-sast scan src/

# Export to SARIF
bin/php-sast scan src/ --format=sarif --output=report.sarif
```

## Custom Rules
Create a YAML file:
```yaml
rules:
  - id: CUSTOM-001
    name: "Dangerous Function"
    severity: HIGH
    pattern:
      type: FuncCall
      name: eval
```
Run with custom rules:
```bash
bin/php-sast scan src/ --rules=custom.yaml
```
