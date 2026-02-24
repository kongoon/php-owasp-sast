# Implementation Plan: PHP SAST Scanner (OWASP Standard)

**Branch**: `001-php-sast-scanner` | **Date**: 2026-02-24 | **Spec**: [specs/001-php-sast-scanner/spec.md](specs/001-php-sast-scanner/spec.md)
**Input**: Feature specification for a PHP Static Analysis Security Testing tool.

## Summary
The goal is to build a CLI-based PHP SAST scanner that identifies OWASP Top 10 vulnerabilities using AST-based analysis and Taint tracking. It will leverage `nikic/php-parser` and output results in SARIF format.

## Technical Context

**Language/Version**: PHP 8.3  
**Primary Dependencies**: `nikic/php-parser`, `symfony/yaml`, `symfony/console`  
**Storage**: Files (YAML for rules, SARIF/JSON for reports)  
**Testing**: `phpunit` (Unit/Integration), OWASP Benchmark for PHP  
**Target Platform**: CLI (Linux/macOS/Windows)
**Project Type**: CLI tool  
**Performance Goals**: 1,000 LOC per second  
**Constraints**: Pure static analysis (no code execution)  
**Scale/Scope**: Support PHP 7.4 through 8.x

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

- **AST-Based Logic Analysis**: ✅ Pass (Using `nikic/php-parser`)
- **Rigorous Taint & Data Flow Analysis**: ✅ Pass (Planned implementation with NodeVisitors)
- **OWASP & CWE Compliance**: ✅ Pass (Rules mapped to CWE/OWASP)
- **SARIF-Standard Interoperability**: ✅ Pass (Native SARIF support planned)
- **CI/CD Native**: ✅ Pass (CLI focus with standard exit codes)

## Project Structure

### Documentation (this feature)

```text
specs/001-php-sast-scanner/
├── plan.md              # This file
├── research.md          # Technology decisions and findings
├── data-model.md        # Entity definitions
├── quickstart.md        # Usage guide
├── contracts/
│   └── cli.md           # CLI interface contract
└── tasks.md             # (To be generated)
```

### Source Code (repository root)

```text
src/
├── Analysis/
│   ├── Engine.php       # Main orchestration
│   ├── NodeVisitor/     # Taint and pattern visitors
│   └── TaintTracker.php # Data flow logic
├── Rules/
│   ├── RuleLoader.php   # YAML rule loading
│   └── RuleSet.php      # Rule collection
├── Reporting/
│   ├── SarifReporter.php
│   └── ConsoleReporter.php
└── CLI/
    └── ScanCommand.php  # Symfony console command

tests/
├── Unit/
├── Integration/
└── Fixtures/            # Vulnerable PHP files for testing
```

**Structure Decision**: Single project structure focused on clear separation between analysis logic, rule management, and reporting.

## Complexity Tracking

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| None      | N/A        | N/A                                 |
