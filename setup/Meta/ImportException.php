<?php

declare(strict_types=1);

namespace Tokei\Setup\Meta;

use Exception;
use Throwable;
use Tokei\Setup\Database\DataImporter;

final class ImportException extends Exception
{
    public const int IMPORTED_HASH = 1;
    public const int MISSING_FILE = 2;
    public const int COMPLEX_PARENT = 3;
    public const int COMPLEX_FIELD = 4;
    public const int COMPLEX_NOT_FOUND = 5;
    public const int CORRUPTED_FILE = 6;
    public const int INVALID_DATA = 7;

    public function __construct(int $code, DataImporter $dataImporter, ?string $hash = null, ?Importer $importerModel = null, ?Throwable $previous = null)
    {
        parent::__construct(message: self::buildMessage($code, $dataImporter, $hash, $importerModel), previous: $previous);
    }

    public static function buildMessage(int $code, DataImporter $dataImporter, ?string $hash = null, ?Importer $importerModel = null): string
    {
        return match($code) {
            self::IMPORTED_HASH =>
                sprintf(
                    '%s importer is modified - imported hash "%s", data file hash "%s"',
                    $dataImporter->name,
                    $importerModel->hash,
                    $hash
                ),
            self::MISSING_FILE =>
                sprintf(
                    '%s importer data file "%s" is missing',
                    $dataImporter->name,
                    $dataImporter->dataFile
                ),
            self::COMPLEX_PARENT =>
                sprintf(
                    '%s importer is complex. Parent model class not defined.',
                    $dataImporter->name,
                ),
            self::COMPLEX_FIELD =>
                sprintf(
                    '%s importer is complex. Search or id field not defined.',
                    $dataImporter->name,
                ),
            self::COMPLEX_NOT_FOUND =>
                sprintf(
                    '%s importer is complex. Parent model not found.',
                    $dataImporter->name,
                ),
            self::CORRUPTED_FILE =>
                sprintf(
                    '%s importer data file "%s" is corrupted.',
                    $dataImporter->name,
                    $dataImporter->dataFile
                ),
            self::INVALID_DATA =>
                sprintf(
                    '%s importer data file "%s" contains invalid data.',
                    $dataImporter->name,
                    $dataImporter->dataFile
                ),
            default => 'Unknown importer error'
        };
    }
}
