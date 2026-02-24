# Feature Specification: PHP SAST Scanner (OWASP Standard)

**Feature Branch**: `001-php-sast-scanner`  
**Created**: 2026-02-24  
**Status**: Draft  
**Input**: User description: "PHP SAST Scanner (OWASP Standard) - AST-based analysis, Taint analysis, OWASP Top 10 coverage, SARIF output, Custom rules, CI/CD integration."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Security Vulnerability Detection (Priority: P1)

As a security engineer, I want the scanner to detect common PHP vulnerabilities (like SQL Injection and XSS) using AST-based logic so that I can identify security flaws without executing the code.

**Why this priority**: Core value proposition. Without accurate detection, the scanner has no utility.

**Independent Test**: Can be tested by running the scanner against a known vulnerable PHP file and verifying that the specific vulnerabilities are correctly identified with correct line numbers.

**Acceptance Scenarios**:

1. **Given** a PHP file containing a classic SQL Injection (e.g., `$_GET` used directly in a query), **When** the scanner is run, **Then** it must report an "Injection" vulnerability.
2. **Given** a PHP file where user input is correctly sanitized/encoded before use, **When** the scanner is run, **Then** it must NOT report a vulnerability for that specific path.

---

### User Story 2 - Automated CI/CD Reporting (Priority: P2)

As a DevOps engineer, I want the scanner to output results in SARIF format and integrate with my CI/CD pipeline so that security checks are automated and standardized across tools.

**Why this priority**: Essential for modern development workflows. Enables adoption within organizations.

**Independent Test**: Can be tested by running the scanner in a CLI environment and verifying the generated `.sarif` file against the SARIF schema.

**Acceptance Scenarios**:

1. **Given** a codebase with known issues, **When** the scanner is run via CLI with SARIF output enabled, **Then** a valid SARIF file is produced containing all findings.
2. **Given** the scanner is integrated into a GitHub Action, **When** a PR is created with vulnerable code, **Then** the scanner exit code or report triggers a failure/warning in the CI environment.

---

### User Story 3 - Custom Security Policies (Priority: P3)

As a lead developer, I want to define custom rules for my organization's specific coding standards and dangerous functions so that I can enforce local security policies.

**Why this priority**: High value for advanced users and organizations with specific security needs.

**Independent Test**: Can be tested by providing a custom YAML rule file to the scanner and verifying it detects a non-standard pattern defined in that file.

**Acceptance Scenarios**:

1. **Given** a custom YAML rule targeting a specific internal function, **When** code using that function is scanned, **Then** the custom rule violation is reported.

---

### Edge Cases

- **Circular Dependencies**: How does the engine handle code that has complex circular references during AST traversal?
- **Highly Obfuscated Code**: Can the scanner handle or at least report its inability to analyze heavily obfuscated or dynamic PHP (e.g., variable variables `$$var`)?
- **Malformed PHP**: How does the system handle files with syntax errors? It MUST report the error but continue scanning other files.
- **Large Codebases**: How does the scanner perform with 100k+ LOC? It must not crash or consume excessive memory.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST parse PHP 7.4+ source code into an Abstract Syntax Tree (AST).
- **FR-002**: System MUST perform Taint Analysis tracking data from Sources to Sinks.
- **FR-003**: System MUST provide a predefined Rule Set for OWASP Top 10 (Injection, XSS, Broken Access Control, etc.).
- **FR-004**: System MUST allow users to define custom detection rules via YAML files.
- **FR-005**: System MUST support ignoring specific findings via code comments or configuration.
- **FR-006**: System MUST output results in SARIF, JSON, and Human-readable (CLI) formats.
- **FR-007**: System MUST map every finding to a CWE identifier.
- **FR-008**: System MUST analyze `composer.json` for known vulnerable dependencies.

### Key Entities *(include if feature involves data)*

- **Finding**: Represents a detected vulnerability. Attributes: ID, Rule ID, Severity, File Path, Line Range, Message, CWE.
- **Rule**: A definition of a security flaw. Attributes: ID, Name, Pattern/Logic, Severity, Rationale, CWE.
- **Source**: A point where untrusted data enters the system (e.g., superglobals).
- **Sink**: A dangerous function or operation where untrusted data could cause harm.
- **Taint Path**: The sequence of assignments and operations a piece of data takes from Source to Sink.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Scanner achieves >90% detection rate on a standardized PHP vulnerability benchmark (e.g., OWASP Benchmark for PHP if available).
- **SC-002**: False positive rate is kept below 15% on non-vulnerable open-source PHP projects.
- **SC-003**: Scanning speed of at least 1,000 lines of code per second on modern hardware.
- **SC-004**: Generated SARIF output passes official SARIF validation tools without errors.
- **SC-005**: Users can add a custom rule and see it take effect in under 5 minutes of effort.
