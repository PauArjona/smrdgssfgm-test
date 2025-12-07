<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Infrastructure\Console\Command\InsertCoinCommand;

class InsertCoinCommandTest extends TestCase
{
    public function testExecuteWithValidCoin(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('insertCoin')
            ->with($this->callback(function (Coin $coin) {
                return $coin->valueInCents() === 25;
            }));

        $vendingMachine->method('getInsertedAmount')
            ->willReturn(0.25);

        $command = new InsertCoinCommand();
        $response = $command->execute('INSERT 0.25', $vendingMachine);

        $this->assertEquals("Current amount: 0.25€", $response);
    }

    public function testExecuteWithValidCoinOneEuroAsOne(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('insertCoin')
            ->with($this->callback(function (Coin $coin) {
                return $coin->valueInCents() === 100;
            }));

        $vendingMachine->method('getInsertedAmount')
            ->willReturn(1.00);

        $command = new InsertCoinCommand();
        $response = $command->execute('INSERT 1', $vendingMachine);

        $this->assertEquals("Current amount: 1.00€", $response);
    }

    public function testExecuteWithInvalidCoin(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->never())
            ->method('insertCoin');

        $command = new InsertCoinCommand();
        $response = $command->execute('INSERT 0.33', $vendingMachine);

        $this->assertEquals("Invalid coin value. Valid values: 0.05, 0.10, 0.25, 1.00", $response);
    }

    public function testExecuteWithoutAmount(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->never())
            ->method('insertCoin');

        $command = new InsertCoinCommand();
        $response = $command->execute('INSERT', $vendingMachine);

        $this->assertEquals("Please specify an amount (e.g. INSERT 0.25)", $response);
    }
}
