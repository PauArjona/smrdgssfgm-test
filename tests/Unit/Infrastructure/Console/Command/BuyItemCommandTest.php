<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;
use VendingMachine\Domain\ValueObject\Item;
use VendingMachine\Infrastructure\Console\Command\BuyItemCommand;

class BuyItemCommandTest extends TestCase
{
    public function testExecuteBuyItemWithExactChange(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $item = new Item('Water', 65);

        $vendingMachine->expects($this->once())
            ->method('buyItem')
            ->with('Water')
            ->willReturn([
                'item' => $item,
                'change' => []
            ]);

        $command = new BuyItemCommand();
        $response = $command->execute('GET WATER', $vendingMachine);

        $this->assertEquals("WATER", $response);
    }

    public function testExecuteBuyItemWithChange(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $item = new Item('Soda', 150);

        $vendingMachine->expects($this->once())
            ->method('buyItem')
            ->with('Soda')
            ->willReturn([
                'item' => $item,
                'change' => [
                    new Coin(CoinType::TWENTY_FIVE_CENTS),
                    new Coin(CoinType::TEN_CENTS)
                ]
            ]);

        $command = new BuyItemCommand();
        $response = $command->execute('GET SODA', $vendingMachine);

        $this->assertEquals("SODA, 0.25, 0.10", $response);
    }

    public function testExecuteMissingItemName(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->never())
            ->method('buyItem');

        $command = new BuyItemCommand();
        $response = $command->execute('GET', $vendingMachine);

        $this->assertEquals("Please specify an item name (e.g. GET WATER or GET-WATER)", $response);
    }

    public function testExecutePropagatesExceptions(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Item not found");

        $vendingMachine = $this->createMock(VendingMachine::class);
        $vendingMachine->expects($this->once())
            ->method('buyItem')
            ->with('Unknown')
            ->willThrowException(new \RuntimeException("Item not found"));

        $command = new BuyItemCommand();
        $command->execute('GET UNKNOWN', $vendingMachine);
    }
}
