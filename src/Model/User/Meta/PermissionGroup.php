<?php

declare(strict_types=1);

namespace Tokei\Model\User\Meta;

use Tempest\Database\HasMany;
use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;

#[Table('meta_permission_group')]
class PermissionGroup
{
    use IsDatabaseModel;

    public string $name;
    public int $position;

    #[HasMany('meta_permission.group_id', 'meta_permission_group.id')]
    public array $permissions;
}
