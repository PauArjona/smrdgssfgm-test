<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;
use VendingMachine\Infrastructure\Console\Command\ReturnCoinCommand;

class ReturnCoinCommandTest extends TestCase
{
    public function testExecuteReturnsCoins(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('returnCoins')
            ->willReturn([
                new Coin(CoinType::TWENTY_FIVE_CENTS),
                new Coin(CoinType::TEN_CENTS)
            ]);

        $command = new ReturnCoinCommand();
        $response = $command->execute('RETURN-COIN', $vendingMachine);

        $this->assertEquals("0.25, 0.10", $response);
    }

    public function testExecuteReturnsNoCoins(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('returnCoins')
            ->willReturn([]);

        $command = new ReturnCoinCommand();
        $response = $command->execute('RETURN-COIN', $vendingMachine);

        $this->assertEquals("No coins to return", $response);
    }
}
