# CLI Contract: PHP SAST Scanner

## Command Overview
The scanner is invoked via a single binary/script entry point.

**Usage**: `php-sast scan [options] <path>`

## Arguments
- `<path>`: The directory or file to scan. (Required)

## Options
- `--format`: Output format. Options: `sarif` (default), `json`, `text`.
- `--output`: File path to write the report. If omitted, writes to `stdout`.
- `--rules`: Path to a custom YAML rules directory.
- `--ignore`: Path to a configuration file containing ignore patterns.
- `--no-progress`: Disable the progress bar (useful for CI).
- `--severity`: Minimum severity to report (e.g., `--severity=high`).

## Exit Codes
- `0`: Scan completed successfully, no vulnerabilities found.
- `1`: Scan completed successfully, vulnerabilities found (configurable behavior).
- `2`: Scan failed due to error (e.g., invalid path, malformed rules).

## Example Invocation
```bash
php-sast scan ./src --format=sarif --output=report.sarif --severity=medium
```
