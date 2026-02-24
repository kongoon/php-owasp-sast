# Data Model: PHP SAST Scanner

## Entities

### Rule
Defines a security vulnerability pattern or logic.
- **id**: `string` (e.g., "PHP-OWASP-001")
- **name**: `string`
- **category**: `string` (e.g., "Injection", "XSS")
- **severity**: `enum` (CRITICAL, HIGH, MEDIUM, LOW, INFO)
- **rationale**: `string`
- **cwe**: `int` (CWE identifier)
- **pattern**: `object` (YAML-defined logic for AST matching)

### Finding
An occurrence of a vulnerability in the source code.
- **ruleId**: `string`
- **filePath**: `string`
- **lineRange**: `object` (start, end)
- **columnRange**: `object` (start, end)
- **message**: `string`
- **taintPath**: `array<Location>` (optional, for taint-related findings)
- **snippet**: `string` (the offending code line)

### TaintState
Tracks the "tainted" status of variables during traversal.
- **variableName**: `string`
- **isTainted**: `boolean`
- **sourceLocation**: `Location`
- **sanitizersApplied**: `array<string>`

### ScanContext
Internal state of the current scan run.
- **filesScanned**: `int`
- **findingsFound**: `int`
- **startTime**: `DateTime`
- **config**: `ScanConfig`

## Relationships
- **Rule** 1:N **Finding**: One rule can generate many findings across the codebase.
- **Finding** 1:1 **TaintPath**: Taint-based findings contain the data flow path.

## Validation Rules
- **Rule ID**: Must follow `PHP-OWASP-\d{3}` format for core rules.
- **Severity**: Must be one of the defined enum values.
- **CWE**: Must be a valid identifier from the MITRE CWE list.
