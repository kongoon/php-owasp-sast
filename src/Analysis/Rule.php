<?php

namespace Kongoon\PhpOwaspSast\Analysis;

class Rule
{
    public function __construct(
        public string $id,
        public string $name,
        public Severity $severity,
        public string $rationale,
        public int $cwe,
        public array $pattern = []
    ) {}
}
