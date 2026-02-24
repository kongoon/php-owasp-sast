# Quickstart: PHP SAST Scanner

## Installation
Ensure you have PHP 8.3+ installed.

1. Clone the repository.
2. Install dependencies:
   ```bash
   composer install
   ```

## Running Your First Scan
Scan the `examples/` directory:
```bash
php bin/php-sast scan examples/
```

## Viewing Results
The default output is text-based to the console. To generate a SARIF report for GitHub Security:
```bash
php bin/php-sast scan src/ --format=sarif --output=results.sarif
```

## Custom Rules
Create a `my-rules.yaml`:
```yaml
rules:
  - id: MY-CUSTOM-RULE
    name: "Dangerous Internal Function"
    severity: HIGH
    pattern:
      type: FuncCall
      name: my_dangerous_func
```
Run with custom rules:
```bash
php bin/php-sast scan src/ --rules=my-rules.yaml
```
