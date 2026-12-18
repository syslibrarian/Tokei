<?php

declare(strict_types=1);

namespace Tokei\Setup\Database\Table;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;
use Tokei\Model\User\Meta\PermissionGroup;

class CreatePermissionGroupTable implements MigratesUp
{

    public string $name = '2026-11-10-11_create_permission_group_table';

    public function up(): QueryStatement
    {
        return CreateTableStatement::forModel(PermissionGroup::class)
            ->primary('id')
            ->varchar('name', 255)
            ->integer('position', nullable: false, default: 0);
    }
}
