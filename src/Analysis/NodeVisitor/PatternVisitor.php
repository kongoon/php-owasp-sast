<?php

namespace Kongoon\PhpOwaspSast\Analysis\NodeVisitor;

use Kongoon\PhpOwaspSast\Analysis\Engine;
use Kongoon\PhpOwaspSast\Analysis\Finding;
use Kongoon\PhpOwaspSast\Analysis\Location;
use Kongoon\PhpOwaspSast\Rules\RuleSet;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\NodeVisitorAbstract;

class PatternVisitor extends NodeVisitorAbstract
{
    private string $currentFile;

    public function __construct(
        private RuleSet $ruleSet,
        private Engine $engine,
        string $currentFile
    ) {
        $this->currentFile = $currentFile;
    }

    public function enterNode(Node $node)
    {
        foreach ($this->ruleSet->getRules() as $rule) {
            if ($rule->pattern['type'] === 'taint') {
                continue;
            }

            if ($this->matchPattern($node, $rule->pattern)) {
                $this->reportFinding($rule->id, $node, $rule->name);
            }
        }

        return null;
    }

    private function matchPattern(Node $node, array $pattern): bool
    {
        $nodeType = $pattern['type'] ?? null;
        if (!$nodeType) {
            return false;
        }

        // Simple check for FuncCall by name
        if ($nodeType === 'FuncCall' && $node instanceof FuncCall && $node->name instanceof Node\Name) {
            return $node->name->toString() === ($pattern['name'] ?? '');
        }

        // Could be extended for other node types as needed
        return false;
    }

    private function reportFinding(string $ruleId, Node $node, string $message): void
    {
        $location = new Location(
            $this->currentFile,
            $node->getStartLine(),
            $node->getEndLine()
        );

        $this->engine->addFinding(new Finding($ruleId, $location, $message));
    }
}
