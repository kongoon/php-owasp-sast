<?php

namespace Kongoon\PhpOwaspSast\Analysis\NodeVisitor;

use Kongoon\PhpOwaspSast\Analysis\Engine;
use Kongoon\PhpOwaspSast\Analysis\Finding;
use Kongoon\PhpOwaspSast\Analysis\Location;
use Kongoon\PhpOwaspSast\Rules\RuleSet;
use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Stmt\Echo_;
use PhpParser\NodeVisitorAbstract;

class TaintVisitor extends NodeVisitorAbstract
{
    private array $taintedVariables = [];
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
        // Taint Propagation: $query = "..." . $user
        if ($node instanceof Assign && $node->var instanceof Variable) {
            if ($this->isTainted($node->expr)) {
                $this->taintedVariables[$node->var->name] = true;
            } else {
                // If assigned something not tainted, it's no longer tainted
                unset($this->taintedVariables[$node->var->name]);
            }
        }

        // Sink Detection: mysqli_query($conn, $query)
        if ($node instanceof FuncCall && $node->name instanceof Node\Name) {
            $funcName = $node->name->toString();
            foreach ($this->ruleSet->getRules() as $rule) {
                if (isset($rule->pattern['type']) && $rule->pattern['type'] === 'taint' && in_array($funcName, $rule->pattern['sinks'])) {
                    foreach ($node->args as $arg) {
                        if ($arg instanceof Node\Arg && $this->isTainted($arg->value)) {
                            // Check for sanitizers
                            if (!$this->isSanitized($arg->value, $rule->pattern['sanitizers'])) {
                                $this->reportFinding($rule->id, $node, $rule->name);
                            }
                        }
                    }
                }
            }
        }

        // Sink Detection: echo $xss
        if ($node instanceof Echo_) {
            foreach ($this->ruleSet->getRules() as $rule) {
                if (isset($rule->pattern['type']) && $rule->pattern['type'] === 'taint' && in_array('echo', $rule->pattern['sinks'])) {
                    foreach ($node->exprs as $expr) {
                        if ($this->isTainted($expr) && !$this->isSanitized($expr, $rule->pattern['sanitizers'])) {
                            $this->reportFinding($rule->id, $node, $rule->name);
                        }
                    }
                }
            }
        }

        return null;
    }

    private function isTainted(Node $node): bool
    {
        if ($node instanceof Variable) {
            return isset($this->taintedVariables[$node->name]);
        }

        if ($node instanceof ArrayDimFetch) {
            $var = $node->var;
            if ($var instanceof Variable && in_array($var->name, ['_GET', '_POST', '_COOKIE', '_REQUEST'])) {
                return true;
            }
        }

        if ($node instanceof Node\Expr\BinaryOp\Concat) {
            return $this->isTainted($node->left) || $this->isTainted($node->right);
        }

        return false;
    }

    private function isSanitized(Node $node, array $sanitizers): bool
    {
        if ($node instanceof FuncCall) {
            $funcName = $node->name->toString();
            return in_array($funcName, $sanitizers);
        }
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
