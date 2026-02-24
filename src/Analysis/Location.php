<?php

namespace Kongoon\PhpOwaspSast\Analysis;

class Location
{
    public function __construct(
        public string $filePath,
        public int $startLine,
        public int $endLine,
        public int $startColumn = -1,
        public int $endColumn = -1
    ) {}
}
