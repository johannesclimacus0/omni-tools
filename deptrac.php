<?php

declare(strict_types=1);

use Deptrac\Deptrac\Contract\Config\Collector\ClassLikeConfig;
use Deptrac\Deptrac\Contract\Config\Collector\DirectoryConfig;
use Deptrac\Deptrac\Contract\Config\DeptracConfig;
use Deptrac\Deptrac\Contract\Config\Layer;
use Deptrac\Deptrac\Contract\Config\Ruleset;

return static function (DeptracConfig $config): void {
    $config
        ->paths('./src')
        ->excludeFiles('#.*test.*#')
        ->layers(
            $laravel = Layer::withName('Laravel')->collectors(
                DirectoryConfig::create('app/.*'),
            ),
            $domain = Layer::withName('Domain')->collectors(
                DirectoryConfig::create('src/.*/Domain/.*'),
            ),
            $application = Layer::withName('Application')->collectors(
                DirectoryConfig::create('src/.*/Application/.*'),
            ),
            $infrastructure = Layer::withName('Infrastructure')->collectors(
                DirectoryConfig::create('src/.*/Infrastructure/.*'),
            ),
            $sharedSupport = Layer::withName('SharedSupport')->collectors(
                DirectoryConfig::create('src/Shared/Support/.*'),
            ),
            $framework = Layer::withName('Framework')->collectors(
                ClassLikeConfig::create('^(Illuminate|Laravel|Symfony|GuzzleHttp|Psr|Carbon).*'),
            ),
        )
        ->rulesets(
            Ruleset::forLayer($sharedSupport),
            Ruleset::forLayer($domain)->accesses(
                $sharedSupport,
            ),
            Ruleset::forLayer($application)->accesses(
                $sharedSupport,
                $domain
            ),
            Ruleset::forLayer($infrastructure)->accesses(
                $domain,
                $sharedSupport,
                $application,
                $framework,
            ),
            Ruleset::forLayer($laravel)->accesses(
                $domain,
                $application,
                $infrastructure,
                $sharedSupport,
                $framework,
            ),
            Ruleset::forLayer($framework),
        );
};
