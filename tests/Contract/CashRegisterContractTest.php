<?php

namespace Tests\Contract;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

abstract class CashRegisterContractTest extends TestCase
{
    abstract protected function createCashRegister(): CashRegister;

    public function testAddCoinAndGetCount(): void
    {
        $cashRegister = $this->createCashRegister();
        $coin = new Coin(CoinType::TWENTY_FIVE_CENTS);

        $cashRegister->addCoin($coin, 5);

        $this->assertEquals(5, $cashRegister->getCount($coin));
    }

    public function testAddCoinMultipleTimes(): void
    {
        $cashRegister = $this->createCashRegister();
        $coin = new Coin(CoinType::TEN_CENTS);

        $cashRegister->addCoin($coin, 3);
        $cashRegister->addCoin($coin, 2);

        $this->assertEquals(5, $cashRegister->getCount($coin));
    }

    public function testGetCountReturnsZeroForUnknownCoin(): void
    {
        $cashRegister = $this->createCashRegister();
        $coin = new Coin(CoinType::FIVE_CENTS);

        $this->assertEquals(0, $cashRegister->getCount($coin));
    }

    public function testCalculateChangeSuccess(): void
    {
        $cashRegister = $this->createCashRegister();

        // Add coins to register
        $cashRegister->addCoin(new Coin(CoinType::TWENTY_FIVE_CENTS), 10);
        $cashRegister->addCoin(new Coin(CoinType::TEN_CENTS), 10);

        $change = $cashRegister->calculateChange(35);

        $this->assertCount(2, $change);
        $this->assertEquals(25, $change[0]->valueInCents());
        $this->assertEquals(10, $change[1]->valueInCents());
    }

    public function testCalculateChangeThrowsWhenCannotMakeChange(): void
    {
        $this->expectException(\RuntimeException::class);

        $cashRegister = $this->createCashRegister();

        // Only have 1€ coins, cannot make 0.35€ change
        $cashRegister->addCoin(new Coin(CoinType::ONE_EURO), 5);

        $cashRegister->calculateChange(35);
    }

    public function testDispenseChangeReducesCount(): void
    {
        $cashRegister = $this->createCashRegister();

        $coin = new Coin(CoinType::TWENTY_FIVE_CENTS);
        $cashRegister->addCoin($coin, 10);

        $cashRegister->dispenseChange([$coin, $coin]);

        $this->assertEquals(8, $cashRegister->getCount($coin));
    }
}
