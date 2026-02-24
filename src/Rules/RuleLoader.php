<?php

namespace Kongoon\PhpOwaspSast\Rules;

use Kongoon\PhpOwaspSast\Analysis\Rule;
use Kongoon\PhpOwaspSast\Analysis\Severity;
use Symfony\Component\Yaml\Yaml;

class RuleSet
{
    /** @var Rule[] */
    private array $rules = [];

    public function addRule(Rule $rule): void
    {
        $this->rules[$rule->id] = $rule;
    }

    /** @return Rule[] */
    public function getRules(): array
    {
        return $this->rules;
    }
}

class RuleLoader
{
    public function load(string $path): RuleSet
    {
        $ruleSet = new RuleSet();

        if (is_dir($path)) {
            $files = glob($path . '/*.yaml');
            foreach ($files as $file) {
                $this->loadFile($file, $ruleSet);
            }
        } elseif (is_file($path)) {
            $this->loadFile($path, $ruleSet);
        }

        return $ruleSet;
    }

    private function loadFile(string $file, RuleSet $ruleSet): void
    {
        $config = Yaml::parseFile($file);
        
        if (!isset($config['rules']) || !is_array($config['rules'])) {
            return;
        }

        foreach ($config['rules'] as $ruleData) {
            $ruleSet->addRule(new Rule(
                $ruleData['id'],
                $ruleData['name'],
                Severity::from($ruleData['severity']),
                $ruleData['rationale'] ?? '',
                (int)($ruleData['cwe'] ?? 0),
                $ruleData['pattern'] ?? []
            ));
        }
    }
}
