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
(new DefaultInventorySeeder())->seed($catalog, $inventory);

$cashRegister = new InMemoryCashRegister();
(new DefaultCashRegisterSeeder())->seed($cashRegister);


$cashRegister = new InMemoryCashRegister();
(new DefaultCashRegisterSeeder())->seed($cashRegister);

$vendingMachine = new VendingMachine($catalog, $inventory, $cashRegister);

$app = new CommandLoop($vendingMachine);
$app->run();
