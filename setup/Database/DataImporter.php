<?php

declare(strict_types=1);

namespace Tokei\Setup\Database;

interface DataImporter
{
    public string $name { get;}
    public string $modelClass { get; }
    public string $dataFile { get; }
}
