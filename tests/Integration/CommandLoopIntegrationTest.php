<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\CommandLoop;
use VendingMachine\Infrastructure\Persistence\InMemoryCatalog;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;
use VendingMachine\Infrastructure\Persistence\InMemoryInventory;
use VendingMachine\Infrastructure\Seeder\DefaultCashRegisterSeeder;
use VendingMachine\Infrastructure\Seeder\DefaultInventorySeeder;

class CommandLoopIntegrationTest extends TestCase
{
    public function testCompleteUserFlowBuyItemWithChange(): void
    {
        // Setup real dependencies
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $cashRegisterSeeder = new DefaultCashRegisterSeeder();
        $cashRegisterSeeder->seed($cashRegister);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Insert 1€, buy Water (0.65€), expect 0.35€ change
        $input = "INSERT 1\nGET WATER\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Current amount: 1.00€", $output);
        $this->assertStringContainsString("WATER", $output);
        $this->assertStringContainsString("0.25", $output); // Change coins
        $this->assertStringContainsString("0.10", $output);
    }

    public function testCompleteUserFlowReturnCoins(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Insert coins and return them
        $input = "INSERT 0.25\nINSERT 0.10\nRETURN-COIN\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("0.25", $output);
        $this->assertStringContainsString("0.10", $output);
    }

    public function testCompleteUserFlowInsufficientFunds(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate user input: Try to buy without enough money
        $input = "INSERT 0.25\nGET SODA\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Error:", $output);
        $this->assertStringContainsString("Insufficient funds", $output);
    }

    public function testHelpCommand(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        $input = "HELP\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Available commands (Normal mode):", $output);
        $this->assertStringContainsString("INSERT", $output);
        $this->assertStringContainsString("GET", $output);
        $this->assertStringContainsString("RETURN-COIN", $output);
    }

    public function testServiceModeCompleteFlow(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Simulate: Enter service mode, add stock, add coins, exit service mode
        $input = "SERVICE 1234\nSTOCK WATER 50\nCOINS 0.25 100\nEXIT-SERVICE\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Service mode activated", $output);
        $this->assertStringContainsString("Added 50 units of WATER to inventory", $output);
        $this->assertStringContainsString("Added 100 coins of 0.25€ to cash register", $output);
        $this->assertStringContainsString("Service mode deactivated", $output);
    }

    public function testCannotUseNormalCommandsInServiceMode(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Try to use INSERT, GET, RETURN-COIN in service mode
        $input = "SERVICE 1234\nINSERT 1\nGET WATER\nRETURN-COIN\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions - should see errors
        $this->assertStringContainsString("Service mode activated", $output);
        $this->assertStringContainsString("Error:", $output);
        $this->assertStringContainsString("Cannot insert coins in Service mode", $output);
    }

    public function testCannotUseServiceCommandsInNormalMode(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Try to use STOCK and COINS in normal mode
        $input = "STOCK WATER 10\nCOINS 0.25 20\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions - should see errors
        $this->assertStringContainsString("Error:", $output);
        $this->assertStringContainsString("Stock management only available in Service mode", $output);
    }

    public function testHelpCommandInServiceMode(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        $input = "SERVICE 1234\nHELP\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions - should show service mode help
        $this->assertStringContainsString("Available commands (Service mode):", $output);
        $this->assertStringContainsString("STOCK", $output);
        $this->assertStringContainsString("COINS", $output);
        $this->assertStringContainsString("EXIT-SERVICE", $output);
        // Should NOT contain normal mode commands
        $this->assertStringNotContainsString("INSERT", $output);
        $this->assertStringNotContainsString("GET", $output);
    }

    public function testMultipleModeChanges(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Enter service, add stock, exit, enter again, add more stock
        $input = "SERVICE 1234\nSTOCK WATER 10\nEXIT-SERVICE\nSERVICE 1234\nSTOCK JUICE 20\nEXIT-SERVICE\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Assertions
        $this->assertStringContainsString("Added 10 units of WATER to inventory", $output);
        $this->assertStringContainsString("Added 20 units of JUICE to inventory", $output);
        // Should see mode changes twice
        $activationCount = substr_count($output, "Service mode activated");
        $deactivationCount = substr_count($output, "Service mode deactivated");
        $this->assertEquals(2, $activationCount);
        $this->assertEquals(2, $deactivationCount);
    }
}
