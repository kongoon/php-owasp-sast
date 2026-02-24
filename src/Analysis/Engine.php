<?php

namespace Kongoon\PhpOwaspSast\Analysis;

use Kongoon\PhpOwaspSast\Rules\RuleSet;
use PhpParser\Error;
use PhpParser\ParserFactory;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;

class Engine
{
    private array $findings = [];

    public function __construct(
        private RuleSet $ruleSet
    ) {}

    public function scan(string $path): array
    {
        $this->findings = [];
        $parser = (new ParserFactory())->createForNewestSupportedVersion();

        if (is_dir($path)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path)
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $this->scanFile($file->getPathname(), $parser);
                }
            }
        } elseif (is_file($path)) {
            $this->scanFile($path, $parser);
        }

        return $this->findings;
    }

    private function scanFile(string $filePath, $parser): void
    {
        try {
            $code = file_get_contents($filePath);
            $stmts = $parser->parse($code);

            if ($stmts === null) {
                return;
            }

            $traverser = new NodeTraverser();
            $traverser->addVisitor(new NameResolver());
            $traverser->addVisitor(new NodeVisitor\TaintVisitor($this->ruleSet, $this, $filePath));
            $traverser->addVisitor(new NodeVisitor\PatternVisitor($this->ruleSet, $this, $filePath));
            
            $traverser->traverse($stmts);

        } catch (Error $error) {
            // T008: Handle parsing errors
            error_log("Parse error in {$filePath}: {$error->getMessage()}");
        }
    }

    public function addFinding(Finding $finding): void
    {
        if ($this->isIgnored($finding)) {
            return;
        }
        $this->findings[] = $finding;
    }

    private function isIgnored(Finding $finding): bool
    {
        $filePath = $finding->location->filePath;
        $lineNum = $finding->location->startLine;

        if (!file_exists($filePath)) {
            return false;
        }

        $lines = file($filePath);
        // Check current line and previous line for @sast-ignore
        for ($i = max(0, $lineNum - 2); $i < $lineNum; $i++) {
            if (isset($lines[$i]) && str_contains($lines[$i], '@sast-ignore')) {
                return true;
            }
        }

        return false;
    }
}
