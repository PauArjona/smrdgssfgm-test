<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;
use VendingMachine\Infrastructure\Console\Command\AddCoinsCommand;

class AddCoinsCommandTest extends TestCase
{
    public function testExecuteWithValidInput(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('addCoins')
            ->with($this->callback(function (Coin $coin) {
                return $coin->valueInCents() === 25;
            }), 20);

        $command = new AddCoinsCommand();
        $response = $command->execute('COINS 0.25 20', $vendingMachine);

        $this->assertEquals("Added 20 coins of 0.25€ to cash register", $response);
    }

    public function testExecuteWithMissingParameters(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddCoinsCommand();
        $response = $command->execute('COINS 0.25', $vendingMachine);

        $this->assertEquals("Usage: COINS <value> <number>", $response);
    }

    public function testExecuteWithInvalidCoinValue(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddCoinsCommand();
        $response = $command->execute('COINS 0.15 10', $vendingMachine);

        $this->assertEquals("Invalid coin value. Valid values: 0.05, 0.10, 0.25, 1.00", $response);
    }

    public function testExecuteWithInvalidQuantity(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddCoinsCommand();
        $response = $command->execute('COINS 0.25 abc', $vendingMachine);

        $this->assertEquals("Invalid quantity. Must be a positive number.", $response);
    }

    public function testExecuteWithNegativeQuantity(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new AddCoinsCommand();
        $response = $command->execute('COINS 0.25 -10', $vendingMachine);

        $this->assertEquals("Invalid quantity. Must be a positive number.", $response);
    }
}
