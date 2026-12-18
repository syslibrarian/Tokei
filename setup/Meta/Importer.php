<?php

declare(strict_types=1);

namespace Tokei\Setup\Meta;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;

#[Table('importers')]
class Importer
{
    use IsDatabaseModel;

    public string $name;
    public string $hash;
}
