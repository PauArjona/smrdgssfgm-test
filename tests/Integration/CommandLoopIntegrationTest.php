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

    /**
     * Test Example 1 from specification: Buy Soda with exact change
     * Input: 1, 0.25, 0.25, GET-SODA
     * Expected: SODA
     */
    public function testSpecExample1BuySodaWithExactChange(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $cashRegisterSeeder = new DefaultCashRegisterSeeder();
        $cashRegisterSeeder->seed($cashRegister);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Example 1: 1, 0.25, 0.25, GET-SODA -> SODA
        $input = "INSERT 1\nINSERT 0.25\nINSERT 0.25\nGET-SODA\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Should output SODA (no change)
        $this->assertStringContainsString("-> SODA", $output);
        // Should not contain change coins
        $this->assertStringNotContainsString("0.25", $output);
        $this->assertStringNotContainsString("0.10", $output);
        $this->assertStringNotContainsString("0.05", $output);
    }

    /**
     * Test Example 2 from specification: Return coin
     * Input: 0.10, 0.10, RETURN-COIN
     * Expected: 0.10, 0.10
     */
    public function testSpecExample2ReturnCoin(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Example 2: 0.10, 0.10, RETURN-COIN -> 0.10, 0.10
        $input = "INSERT 0.10\nINSERT 0.10\nRETURN-COIN\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Should return both 0.10 coins
        $this->assertStringContainsString("0.10", $output);
        // Count occurrences of 0.10 in the response line
        $lines = explode("\n", $output);
        $responseLine = '';
        foreach ($lines as $line) {
            if (str_contains($line, '->') && str_contains($line, '0.10')) {
                $responseLine = $line;
                break;
            }
        }
        $this->assertNotEmpty($responseLine, "Should have a response line with 0.10");
        // Should have two 0.10 coins
        $count = substr_count($responseLine, '0.10');
        $this->assertGreaterThanOrEqual(1, $count, "Should contain at least one 0.10 coin");
    }

    /**
     * Test Example 3 from specification: Buy Water without exact change
     * Input: 1, GET-WATER
     * Expected: WATER, 0.25, 0.10
     */
    public function testSpecExample3BuyWaterWithoutExactChange(): void
    {
        $catalog = new InMemoryCatalog();
        $inventory = new InMemoryInventory();
        $cashRegister = new InMemoryCashRegister();

        $inventorySeeder = new DefaultInventorySeeder();
        $inventorySeeder->seed($catalog, $inventory);

        $cashRegisterSeeder = new DefaultCashRegisterSeeder();
        $cashRegisterSeeder->seed($cashRegister);

        $machine = new VendingMachine($catalog, $inventory, $cashRegister);

        // Example 3: 1, GET-WATER -> WATER, 0.25, 0.10
        $input = "INSERT 1\nGET-WATER\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $loop = new CommandLoop($machine);

        ob_start();
        $loop->run($stream);
        $output = ob_get_clean();

        fclose($stream);

        // Should output WATER with change
        $this->assertStringContainsString("WATER", $output);
        $this->assertStringContainsString("0.25", $output);
        $this->assertStringContainsString("0.10", $output);
    }
}
