<?php

declare(strict_types=1);

namespace Tokei\Setup\Database\Table;

use Tokei\Setup\Meta\Importer;
use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateSetupImporterTable implements MigratesUp
{

    public string $name = '0000-00-00_create_importer_table';

    public function up(): QueryStatement
    {
        return CreateTableStatement::forModel(Importer::class)
            ->primary()
            ->varchar('name', 255, false, '')
            ->varchar('hash', 255, false, '');
    }
}
