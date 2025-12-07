<?php

namespace VendingMachine\Infrastructure\Seeder;

use VendingMachine\Domain\Dictionary\ItemName;
use VendingMachine\Domain\Port\Catalog;
use VendingMachine\Domain\Port\Inventory;
use VendingMachine\Domain\ValueObject\Item;

class DefaultInventorySeeder
{
    public function seed(Catalog $catalog, Inventory $inventory): void
    {
        $items = [
            new Item(ItemName::WATER->value, 65),
            new Item(ItemName::JUICE->value, 100),
            new Item(ItemName::SODA->value, 150),
        ];

        foreach ($items as $item) {
            $catalog->addItem($item);
            $inventory->addStock($item->name, 10);
        }
    }
}
