<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;

class InMemoryCashRegisterTest extends TestCase
{
    private InMemoryCashRegister $register;

    protected function setUp(): void
    {
        $this->register = new InMemoryCashRegister();
    }

    public function testItStartsEmpty(): void
    {
        $this->assertEquals(0, $this->register->getCount(new Coin(CoinType::FIVE_CENTS)));
        $this->assertEquals(0, $this->register->getCount(new Coin(CoinType::ONE_EURO)));
    }

    public function testItCanAddCoins(): void
    {
        $coin = new Coin(CoinType::FIVE_CENTS);
        $this->register->addCoin($coin, 5);

        $this->assertEquals(5, $this->register->getCount($coin));
    }

    public function testItCanCalculateExactChange(): void
    {
        // Add coins to register
        $this->register->addCoin(new Coin(CoinType::TWENTY_FIVE_CENTS), 4); // 1.00
        $this->register->addCoin(new Coin(CoinType::TEN_CENTS), 10); // 1.00

        // Need 0.35 change
        $change = $this->register->calculateChange(35);

        $this->assertCount(2, $change);
        // Should prioritize larger coins: 1x0.25 + 1x0.10
        $this->assertEquals(25, $change[0]->valueInCents());
        $this->assertEquals(10, $change[1]->valueInCents());
    }

    public function testItThrowsExceptionIfCannotMakeChange(): void
    {
        // Only have 1x0.25
        $this->register->addCoin(new Coin(CoinType::TWENTY_FIVE_CENTS), 1);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Cannot make exact change");

        // Try to get 0.10 change
        $this->register->calculateChange(10);
    }

    public function testItDispensesChange(): void
    {
        $this->register->addCoin(new Coin(CoinType::TEN_CENTS), 2);

        $coinsToDispense = [new Coin(CoinType::TEN_CENTS)];

        $this->register->dispenseChange($coinsToDispense);

        $this->assertEquals(1, $this->register->getCount(new Coin(CoinType::TEN_CENTS)));
    }
}
