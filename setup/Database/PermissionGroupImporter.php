<?php

declare(strict_types=1);

namespace Tokei\Setup\Database;

use Tokei\Model\User\Meta\PermissionGroup;

final class PermissionGroupImporter implements DataImporter
{
    public string $name = '2026-11-10-03_Permission_Groups';
    public string $modelClass = PermissionGroup::class;
    public string $dataFile = __DIR__ . '/raw/permission_groups.json';
}
