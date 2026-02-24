# Tasks: PHP SAST Scanner (OWASP Standard)

**Input**: Design documents from `/specs/001-php-sast-scanner/`
**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Tests are included as per the scanner requirements (Rule Verification, Regression Testing).

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- Paths assume single project structure as defined in plan.md.

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Project initialization and basic structure

- [x] T001 Create project structure per implementation plan (src/Analysis, src/Rules, src/Reporting, src/CLI, tests/Unit, tests/Integration, tests/Fixtures)
- [x] T002 Initialize PHP project with `composer init` and install dependencies: `nikic/php-parser`, `symfony/yaml`, `symfony/console`, `phpunit/phpunit`
- [x] T003 [P] Configure PHPUnit in `phpunit.xml` and linting tools

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure that MUST be complete before ANY user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [x] T004 Define core data entities in `src/Analysis/TaintTracker.php` and DTOs (Finding, Rule, Location)
- [x] T005 Implement Rule Loader logic in `src/Rules/RuleLoader.php` to parse YAML definitions
- [x] T006 [P] Implement basic Scan Engine orchestration in `src/Analysis/Engine.php`
- [x] T007 [P] Create base CLI command structure in `src/CLI/ScanCommand.php`
- [x] T008 Setup error handling and logging in `src/Analysis/Engine.php`

**Checkpoint**: Foundation ready - user story implementation can now begin in parallel

---

## Phase 3: User Story 1 - Security Vulnerability Detection (Priority: P1) 🎯 MVP

**Goal**: Detect common PHP vulnerabilities (SQLi, XSS) using AST-based logic and Taint Analysis.

**Independent Test**: Run scanner against `tests/Fixtures/vulnerable.php` and verify detection of SQLi and XSS.

### Tests for User Story 1

- [x] T009 [P] [US1] Create unit tests for Taint Analysis logic in `tests/Unit/Analysis/TaintTrackerTest.php`
- [x] T010 [P] [US1] Create integration tests with vulnerable fixtures in `tests/Integration/VulnerabilityDetectionTest.php`

### Implementation for User Story 1

- [x] T011 [P] [US1] Implement Taint Visitor in `src/Analysis/NodeVisitor/TaintVisitor.php` using `nikic/php-parser`
- [x] T012 [P] [US1] Implement Taint Tracker logic in `src/Analysis/TaintTracker.php`
- [x] T013 [US1] Add core rule set for SQL Injection and XSS in `rules/core.yaml`
- [x] T014 [US1] Integrate Taint Tracker into the main Scan Engine in `src/Analysis/Engine.php`

**Checkpoint**: At this point, the scanner should detect basic SQLi and XSS independently.

---

## Phase 4: User Story 2 - Automated CI/CD Reporting (Priority: P2)

**Goal**: Output results in SARIF format and integrate with CLI/CI pipelines.

**Independent Test**: Verify generated `report.sarif` against official SARIF validator.

### Tests for User Story 2

- [x] T015 [P] [US2] Create unit tests for SARIF generation in `tests/Unit/Reporting/SarifReporterTest.php`

### Implementation for User Story 2

- [x] T016 [P] [US2] Implement SARIF Reporter in `src/Reporting/SarifReporter.php`
- [x] T017 [P] [US2] Implement Console Reporter in `src/Reporting/ConsoleReporter.php`
- [x] T018 [US2] Update `src/CLI/ScanCommand.php` to support `--format` and `--output` options
- [x] T019 [US2] Implement exit code logic for CI/CD in `src/CLI/ScanCommand.php`

**Checkpoint**: Scanner now supports standard reporting formats and CI/CD integration.

---

## Phase 5: User Story 3 - Custom Security Policies (Priority: P3)

**Goal**: Allow users to define custom detection rules via YAML files.

**Independent Test**: Run scanner with `--rules=custom.yaml` and verify detection of custom defined patterns.

### Tests for User Story 3

- [x] T020 [P] [US3] Create integration tests for custom rule loading in `tests/Integration/CustomRuleTest.php`

### Implementation for User Story 3

- [x] T021 [P] [US3] Extend `src/Rules/RuleLoader.php` to support pattern-based matching (non-taint rules)
- [x] T022 [P] [US3] Implement Pattern Visitor in `src/Analysis/NodeVisitor/PatternVisitor.php`
- [x] T023 [US3] Update `src/CLI/ScanCommand.php` to support `--rules` flag

**Checkpoint**: Users can now extend scanner capabilities with custom YAML rules.

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [x] T024 [P] Implement ignore mechanism (comments/config) in `src/Analysis/Engine.php`
- [ ] T025 [P] Implement `composer.json` vulnerability check in `src/Rules/DependencyChecker.php`
- [x] T026 Finalize documentation in `README.md` and update `quickstart.md`
- [x] T027 Performance optimization for large codebases in `src/Analysis/Engine.php`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies.
- **Foundational (Phase 2)**: Depends on Phase 1 completion.
- **User Stories (Phase 3+)**: All depend on Phase 2 completion.
- **Polish (Final Phase)**: Depends on all user stories.

### User Story Dependencies

- **US1 (P1)**: Independent after Phase 2.
- **US2 (P2)**: Independent but relies on US1 findings to report.
- **US3 (P3)**: Independent after Phase 2.

### Implementation Strategy

- **MVP First**: Focus on Phase 1, 2, and 3 (US1).
- **Incremental Delivery**: Add US2 (Reporting) followed by US3 (Custom Rules).

---

## Parallel Opportunities

- T003, T006, T007 can be done in parallel during Setup/Foundational.
- US1, US2, and US3 implementation tasks marked with [P] can run in parallel once Phase 2 is done.
- All testing tasks marked with [P] can be developed alongside implementation.
