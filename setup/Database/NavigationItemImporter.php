<?php

declare(strict_types=1);

namespace Tokei\Setup\Database;

use Tokei\Model\Navigation\Item;

final class NavigationItemImporter implements DataImporter
{
    public string $name = '2026-11-10-02_Navigation_Items';
    public string $modelClass = Item::class;
    public string $dataFile = __DIR__ . '/raw/navigation_items.json';
}
