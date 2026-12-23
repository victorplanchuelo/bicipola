<?php

declare(strict_types=1);

use BiciPola\Ecs\CqrsHandlerNamingSniff;
use PhpCsFixer\Fixer\Operator\ConcatSpaceFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\ValueObject\Option;

require_once __DIR__ . '/ecs/CqrsHandlerNamingSniff.php';

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withRules([
        CqrsHandlerNamingSniff::class,
    ])
    ->withSpacing(indentation: Option::INDENTATION_TAB)
    ->withConfiguredRule(ConcatSpaceFixer::class, [
        'spacing' => 'one',
    ]);