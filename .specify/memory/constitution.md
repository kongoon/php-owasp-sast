<!--
Sync Impact Report:
- Version change: none → 1.0.0
- List of modified principles: none → initial set (AST-Based, Taint Analysis, OWASP Compliance, SARIF, CI/CD)
- Added sections: Core Principles, Technical Constraints, Development Workflow, Governance
- Removed sections: none
- Templates requiring updates: ✅ updated / ⚠ pending (N/A - templates are generic)
- Follow-up TODOs: none
-->

# PHP SAST Scanner (OWASP Standard) Constitution

## Core Principles

### I. AST-Based Logic Analysis
The scanner MUST transform PHP source code into an Abstract Syntax Tree (AST) using a robust parser (e.g., `nikic/php-parser`). Analysis MUST be performed on the logical structure of the code rather than using regular expressions for vulnerability detection.

**Rationale**: AST-based analysis provides high precision, understands language semantics, and significantly reduces false positives/negatives compared to pattern matching.

### II. Rigorous Taint & Data Flow Analysis
The system MUST implement Taint Analysis by tracking data from untrusted Sources (e.g., `$_GET`, `$_POST`, `$_COOKIE`) to dangerous Sinks (e.g., `mysqli_query`, `eval`, `echo`). It MUST utilize Control Flow Graphs (CFG) to account for branches and loops.

**Rationale**: Accurate detection of Injection and XSS vulnerabilities requires understanding how data flows and changes throughout the application lifecycle.

### III. OWASP & CWE Compliance
Every detection rule MUST be mapped to the OWASP Top 10 categories and specific Common Weakness Enumeration (CWE) identifiers. The Rule Engine MUST be YAML-based to allow for easy extension and auditing.

**Rationale**: Alignment with industry standards ensures the scanner provides actionable and recognized security insights for developers and auditors.

### IV. SARIF-Standard Interoperability
All analysis results MUST be exportable in the Static Analysis Results Interchange Format (SARIF). Reports MUST include severity levels (Critical, High, Medium, Low, Info), precise file locations (line/column), and remediation guidance.

**Rationale**: Standardized output ensures the tool can be integrated into modern IDEs, CI/CD dashboards, and vulnerability management systems.

### V. CI/CD Native & False Positive Mitigation
The scanner MUST be optimized for CLI execution within CI/CD pipelines. It MUST provide a non-negotiable mechanism for developers to mark and ignore false positives (e.g., via `@psalm-ignore` style comments or a configuration file) to maintain pipeline velocity.

**Rationale**: Security tools must be "developer-friendly" and integrate seamlessly into automated workflows without becoming a bottleneck.

## Technical Constraints

### Support & Performance
- **Language Support**: MUST support PHP 7.4 through 8.x, including modern syntax (Attributes, Union Types, etc.).
- **Pure Static Analysis**: The scanner MUST NOT execute the target code. All analysis is performed on the source or intermediate representation.
- **Dependency Management**: Security rules for "Vulnerable and Outdated Components" MUST analyze `composer.json` and `composer.lock` against known CVE databases.

## Development Workflow

### Quality Gates
- **Rule Verification**: Every new or updated rule MUST include a test suite containing both "Positive" (vulnerability detected) and "Negative" (safe code ignored) test cases.
- **Regression Testing**: All core analysis engine changes MUST pass the full suite of OWASP-benchmark tests to ensure no detection regressions.

## Governance

### Amendment & Versioning
- This constitution is the foundational document for the project. All architectural and implementation decisions MUST align with these principles.
- Amendments require a version increment:
  - **MAJOR**: For removal or fundamental redefinition of a core principle.
  - **MINOR**: For adding new principles or expanding technical constraints.
  - **PATCH**: For clarifications, wording improvements, or non-semantic refinements.
- **Review**: Compliance with the constitution MUST be verified during every Pull Request review.

**Version**: 1.0.0 | **Ratified**: 2026-02-24 | **Last Amended**: 2026-02-24
