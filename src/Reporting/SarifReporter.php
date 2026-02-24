<?php

namespace Kongoon\PhpOwaspSast\Reporting;

class SarifReporter implements ReporterInterface
{
    public function report(array $findings): string
    {
        $results = [];
        foreach ($findings as $finding) {
            $results[] = [
                'ruleId' => $finding->ruleId,
                'message' => [
                    'text' => $finding->message,
                ],
                'locations' => [
                    [
                        'physicalLocation' => [
                            'artifactLocation' => [
                                'uri' => $this->getRelativePath($finding->location->filePath),
                            ],
                            'region' => [
                                'startLine' => $finding->location->startLine,
                                'endLine' => $finding->location->endLine,
                            ],
                        ],
                    ],
                ],
            ];
        }

        $sarif = [
            '$schema' => 'https://schemastore.azurewebsites.net/schemas/json/sarif-2.1.0-rtm.5.json',
            'version' => '2.1.0',
            'runs' => [
                [
                    'tool' => [
                        'driver' => [
                            'name' => 'PHP SAST Scanner',
                            'version' => '1.0.0',
                            'informationUri' => 'https://github.com/kongoon/php-owasp-sast',
                        ],
                    ],
                    'results' => $results,
                ],
            ],
        ];

        return json_encode($sarif, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    private function getRelativePath(string $path): string
    {
        $cwd = getcwd();
        if (str_starts_with($path, $cwd)) {
            return ltrim(substr($path, strlen($cwd)), DIRECTORY_SEPARATOR);
        }
        return $path;
    }
}
