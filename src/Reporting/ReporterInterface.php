<?php

namespace Kongoon\PhpOwaspSast\Reporting;

use Kongoon\PhpOwaspSast\Analysis\Finding;

interface ReporterInterface
{
    /**
     * @param Finding[] $findings
     * @return string
     */
    public function report(array $findings): string;
}
