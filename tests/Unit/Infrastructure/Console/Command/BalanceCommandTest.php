<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\BalanceCommand;

class BalanceCommandTest extends TestCase
{
    public function testExecuteWithNoCoins(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('getInsertedAmount')
            ->willReturn(0.0);

        $command = new BalanceCommand();
        $response = $command->execute('BALANCE', $vendingMachine);

        $this->assertEquals("Current balance: 0.00€", $response);
    }

    public function testExecuteWithCoins(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('getInsertedAmount')
            ->willReturn(1.35);

        $command = new BalanceCommand();
        $response = $command->execute('BALANCE', $vendingMachine);

        $this->assertEquals("Current balance: 1.35€", $response);
    }
}
