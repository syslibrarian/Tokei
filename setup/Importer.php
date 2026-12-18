<?php

declare(strict_types=1);

namespace Tokei\Setup;

use Tempest\Container\Singleton;
use Tempest\Database\Transactions\TransactionManager;
use Tokei\Setup\Database\DataImporter;
use Tokei\Setup\Meta\Importer as ImporterModel;
use Tokei\Setup\Meta\ImportException;

use Tempest\Support\Json\Exception\JsonCouldNotBeDecoded;
use function Tempest\Support\Arr\sort_keys;
use function Tempest\Support\Json\decode;

#[Singleton]
final class Importer {
    protected(set) array $importers = [];
    protected(set) array $executedImporters = [];
    protected(set) array $importersForExecute = [];
    protected(set) array $failedImporters = [];

    public function __construct(protected TransactionManager $transactionManager)
    {}

    public function addImporters(array $importers): self
    {
        $this->importers = $importers;
        return $this;
    }

    public function import(): self
    {
        $this->loadExecutedImporters();
        $this->cleanUpImporters();

        foreach ($this->importersForExecute as $importer) {
            $this->executeImporter($importer);
        }

        return $this;
    }

    protected function loadExecutedImporters(): void
    {
        $importers = ImporterModel::select()->all();
        foreach ($importers as $importer) {
            $this->executedImporters[$importer->name] = $importer;
        }
    }

    protected function cleanUpImporters(): void
    {
        foreach ($this->importers as $importer) {
            $obj = new $importer;

            // check and load file
            if (!file_exists($obj->dataFile)) {
                $this->failedImporters[$obj->name] = ImportException::buildMessage(ImportException::MISSING_FILE, $obj);
                continue;
            }

            if (isset($this->executedImporters[$obj->name])) {
                $hash = $this->buildHash($obj->name, $obj->modelClass, $obj->dataFile);
                if (hash_equals($this->executedImporters[$obj->name]->hash, $hash) === false) {
                    $this->failedImporters[$obj->name] =
                        ImportException::buildMessage(ImportException::IMPORTED_HASH, $obj, $hash, $this->executedImporters[$obj->name]);
                }
                continue;
            }

            $this->importersForExecute[$obj->name] = $obj;
        }

        $this->importersForExecute = sort_keys($this->importersForExecute);
    }

    protected function executeImporter(DataImporter $importer): void
    {
        try {
            $data = decode(file_get_contents($importer->dataFile));
        } catch (JsonCouldNotBeDecoded $e) {
            $this->failedImporters[$importer->name] = ImportException::buildMessage(ImportException::CORRUPTED_FILE, $importer);
            return;
        }

        if (isset($data['insert'])) {
            try {
                $this->transactionManager->begin();
                foreach ($data['insert'] as $item) {
                    // simple import
                    if (!isset($item['parentModel'])) {
                        $importer->modelClass::create(...$item);
                        continue;
                    }

                    $this->complexImport($importer, $item);
                }

                ImporterModel::create(name: $importer->name, hash: $this->buildHash($importer->name, $importer->modelClass, $importer->dataFile));

                $this->transactionManager->commit();
            } catch (\Throwable $e) {
                $this->failedImporters[$importer->name] = ($e instanceof ImportException) ? $e->getMessage() :ImportException::buildMessage(ImportException::INVALID_DATA, $importer);
                $this->transactionManager->rollBack();
            }
        }
    }

    protected function buildHash(string $name, string $modelClass, string $file): string
    {
        return hash('sha256', $name . $modelClass) . '-' . hash_file('sha256', $file);
    }

    protected function complexImport(DataImporter $importer, array $data): void
    {
        $modelClass = $importer->modelClass;
        $parentClass = $data['parentModel'] ?? '';
        $field = $data['field'] ?? '';
        $value = $data['value'] ?? '';
        $idField = $data['id'] ?? '';

        if ($parentClass === '') {
            throw new ImportException(ImportException::COMPLEX_PARENT, $importer);
        }

        if ($field === '' || $idField === '') {
            throw new ImportException(ImportException::COMPLEX_FIELD, $importer);
        }

        if (!isset($data['items']) || count($data['items']) <= 0) {
            return;
        }

        $parentModel = $parentClass::select()->where($field . ' = ?', $value)->first();
        if ($parentModel === null) {
            throw new ImportException(ImportException::COMPLEX_NOT_FOUND, $importer);
        }

        foreach ($data['items'] as $item) {
            $item[$idField] = $parentModel->id->value;
            $model = $modelClass::create(...$item);
       }
    }
}
