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
        foreach ($this->getItems() as $itemData) {
            $catalog->addItem($itemData['item']);
            $inventory->addStock($itemData['item']->name, $itemData['count']);
        }
    }

    public function getItems(): array
    {
        return [
            ['item' => new Item(ItemName::WATER->value, 65), 'count' => 10],
            ['item' => new Item(ItemName::JUICE->value, 100), 'count' => 10],
            ['item' => new Item(ItemName::SODA->value, 150), 'count' => 10],
        ];
    }
}
