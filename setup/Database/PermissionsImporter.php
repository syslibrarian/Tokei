<?php

declare(strict_types=1);

namespace Tokei\Setup\Database;

use Tokei\Model\User\Meta\Permission;

final class PermissionsImporter implements DataImporter
{
    public string $name = '2026-11-10-03_Permissions';
    public string $modelClass = Permission::class;
    public string $dataFile = __DIR__ . '/raw/permissions.json';
}
