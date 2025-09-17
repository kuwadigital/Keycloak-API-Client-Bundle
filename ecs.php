<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ArrayNotation\ArraySyntaxFixer;
use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])

    ->withSkip([
        __DIR__ . '/tests/_output/*',
        __DIR__ . '/tests/Support/_generated/*',
        __DIR__ . '/tests/Support/Data/*',
    ])

    // add a single rule
    ->withRules([
        ArraySyntaxFixer::class,
        NoUnusedImportsFixer::class,
    ])

    // add sets - group of rules
    ->withPreparedSets(psr12: true);
   // ->withPreparedSets(
        // arrays: true,
        // namespaces: true,
        // spaces: true,
        // docblocks: true,
        // comments: true,
    // )

     ;
