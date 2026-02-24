<?php

namespace Kongoon\PhpOwaspSast\Analysis;

class TaintState
{
    public function __construct(
        public string $variableName,
        public bool $isTainted,
        public ?Location $sourceLocation = null,
        public array $sanitizersApplied = []
    ) {}
}

class TaintTracker
{
    // Will implement detailed tracking logic here if needed beyond TaintVisitor
}
