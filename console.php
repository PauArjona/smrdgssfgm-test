<?php

require __DIR__ . '/vendor/autoload.php';

use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\CommandLoop;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;
use VendingMachine\Infrastructure\Seeder\DefaultInventorySeeder;
use VendingMachine\Infrastructure\Seeder\DefaultCashRegisterSeeder;

// Initialize State
$catalog = new InMemoryCatalog();
$inventory = new InMemoryInventory();
$cashRegister = new InMemoryCashRegister();

// NOTE: Seeders are used here ONLY for demonstration purposes.
// They provide an initial state (items in catalog, stock in inventory, coins for change)
// to allow immediate interaction with the vending machine.
// In a real-world application, these seeders would NOT be present.
// Instead, the machine would start empty and be populated via Service Mode commands.
$inventorySeeder = new DefaultInventorySeeder();
$inventorySeeder->seed($catalog, $inventory);

$cashRegisterSeeder = new DefaultCashRegisterSeeder();
$cashRegisterSeeder->seed($cashRegister);

$vendingMachine = new VendingMachine($catalog, $inventory, $cashRegister);

$app = new CommandLoop($vendingMachine);
$app->run();
