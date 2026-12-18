<?php

declare(strict_types=1);

namespace Tokei\Model\User\Meta;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;

#[Table('meta_permission')]
class Permission
{
    use IsDatabaseModel;

    public string $name;
    public int $position;
    public int $group_id;
}
