<?php

declare(strict_types=1);

namespace Tokei\Setup\Meta;

use Tempest\Container\Container;
use Tempest\Discovery\Discovery;
use Tempest\Discovery\DiscoveryLocation;
use Tempest\Discovery\IsDiscovery;
use Tempest\Reflection\ClassReflector;
use Tokei\Setup\Database\DataImporter;
use Tokei\Setup\Importer;

final class ImporterDiscovery implements Discovery
{
    use IsDiscovery;

    public function __construct(protected Container $container)
    {}

    public function discover(DiscoveryLocation $location, ClassReflector $class): void
    {
        if ($class->implements(DataImporter::class)) {
            $this->discoveryItems->add($location, $class->getName());
        }
    }

    public function apply(): void
    {
        $importers = [];

        foreach ($this->discoveryItems as $item) {
            $importers[] = $item;
        }

        $this->container->get(Importer::class)->addImporters($importers);
    }
}
