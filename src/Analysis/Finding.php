<?php

namespace Kongoon\PhpOwaspSast\Analysis;

class Finding
{
    public function __construct(
        public string $ruleId,
        public Location $location,
        public string $message,
        public array $taintPath = [],
        public ?string $snippet = null
    ) {}
}
