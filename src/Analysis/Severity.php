<?php

namespace Kongoon\PhpOwaspSast\Analysis;

enum Severity: string
{
    case CRITICAL = 'CRITICAL';
    case HIGH = 'HIGH';
    case MEDIUM = 'MEDIUM';
    case LOW = 'LOW';
    case INFO = 'INFO';
}
