<?php

declare(strict_types=1);

namespace Tokei\Setup\Database\Table;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;
use Tempest\Database\QueryStatements\OnDelete;
use Tokei\Model\User\Meta\Permission;
use Tokei\Model\User\Meta\PermissionGroup;

class CreatePermissionTable implements MigratesUp
{
    public string $name = '2026-11-10-11_create_permission_table';

    public function up(): QueryStatement
    {
        return CreateTableStatement::forModel(Permission::class)
            ->primary('id')
            ->varchar('name', 255)
            ->integer('position', nullable: false, default: 0)
            ->belongsTo('meta_permission.group_id', foreign: 'meta_permission_group.group_id', onDelete: OnDelete::CASCADE);
    }
}
