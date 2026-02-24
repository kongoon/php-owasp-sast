<?php

namespace Kongoon\PhpOwaspSast\Reporting;

class ConsoleReporter implements ReporterInterface
{
    public function report(array $findings): string
    {
        if (empty($findings)) {
            return "No vulnerabilities found.
";
        }

        $output = sprintf("Found %d vulnerabilities:

", count($findings));

        foreach ($findings as $finding) {
            $output .= sprintf(
                "[%s] %s
File: %s:%d

",
                $finding->ruleId,
                $finding->message,
                $finding->location->filePath,
                $finding->location->startLine
            );
        }

        return $output;
    }
}
