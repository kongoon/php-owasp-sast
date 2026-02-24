<?php

namespace Kongoon\PhpOwaspSast\CLI;

use Kongoon\PhpOwaspSast\Analysis\Engine;
use Kongoon\PhpOwaspSast\Reporting\ConsoleReporter;
use Kongoon\PhpOwaspSast\Reporting\SarifReporter;
use Kongoon\PhpOwaspSast\Rules\RuleLoader;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class ScanCommand extends Command
{
    protected static $defaultName = 'scan';

    protected function configure(): void
    {
        $this
            ->setName('scan')
            ->setDescription('Scan PHP code for security vulnerabilities')
            ->addArgument('path', InputArgument::REQUIRED, 'The path to scan')
            ->addOption('format', 'f', InputOption::VALUE_REQUIRED, 'Output format (text, json, sarif)', 'text')
            ->addOption('output', 'o', InputOption::VALUE_REQUIRED, 'Output file path')
            ->addOption('rules', 'r', InputOption::VALUE_REQUIRED, 'Custom rules path')
            ->addOption('severity', 's', InputOption::VALUE_REQUIRED, 'Minimum severity to report', 'LOW');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getArgument('path');
        $rulesPath = $input->getOption('rules') ?? __DIR__ . '/../../rules';
        $format = $input->getOption('format');
        $outputPath = $input->getOption('output');

        if (!file_exists($path)) {
            $io->error("Path does not exist: {$path}");
            return Command::FAILURE;
        }

        $loader = new RuleLoader();
        $ruleSet = $loader->load($rulesPath);
        
        $engine = new Engine($ruleSet);
        if ($output->getVerbosity() >= OutputInterface::VERBOSITY_NORMAL) {
            $io->note("Scanning path: {$path}...");
        }
        
        $findings = $engine->scan($path);
        
        $reporter = match ($format) {
            'sarif' => new SarifReporter(),
            'json' => new class implements \Kongoon\PhpOwaspSast\Reporting\ReporterInterface {
                public function report(array $findings): string {
                    return json_encode($findings, JSON_PRETTY_PRINT);
                }
            },
            default => new ConsoleReporter(),
        };

        $reportContent = $reporter->report($findings);

        if ($outputPath) {
            file_put_contents($outputPath, $reportContent);
            $io->success("Report saved to {$outputPath}");
        } else {
            $output->writeln($reportContent);
        }

        return count($findings) > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
