<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\AddStockCommand;

class AddStockCommandTest extends TestCase
{
    public function testExecuteWithValidInput(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('addStock')
            ->with('WATER', 10);

        $command = new AddStockCommand();
        $response = $command->execute('STOCK WATER 10', $vendingMachine);

        $this->assertEquals("Added 10 units of WATER to inventory", $response);
    }

    public function testExecuteWithMissingParameters(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddStockCommand();
        $response = $command->execute('STOCK WATER', $vendingMachine);

        $this->assertEquals("Usage: STOCK <item_name> <number>", $response);
    }

    public function testExecuteWithInvalidQuantity(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddStockCommand();
        $response = $command->execute('STOCK WATER abc', $vendingMachine);

        $this->assertEquals("Invalid quantity. Must be a positive number.", $response);
    }

    public function testExecuteWithNegativeQuantity(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddStockCommand();
        $response = $command->execute('STOCK WATER -5', $vendingMachine);

        $this->assertEquals("Invalid quantity. Must be a positive number.", $response);
    }
}
