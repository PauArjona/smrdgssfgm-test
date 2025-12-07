<?php

namespace Tests\Contract;

use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;

class InMemoryCatalogContractTest extends CatalogContractTest
{
    protected function createCatalog(): Catalog
    {
        return new InMemoryCatalog();
    }
}
