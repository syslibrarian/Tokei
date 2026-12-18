<?php

declare(strict_types=1);

namespace Tokei\Setup\Database;

use Tokei\Model\Navigation\Navigation;

final class NavigationImporter implements DataImporter
{
    public string $name = '2026-11-10-01_Navigations';
    public string $modelClass = Navigation::class;
    public string $dataFile = __DIR__ . '/raw/navigations.json';
}
