<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

class CoinTest extends TestCase
{
    public function testItCanBeCreatedFromEnum(): void
    {
        $coin = new Coin(CoinType::FIVE_CENTS);
        $this->assertEquals(5, $coin->valueInCents());
        $this->assertEquals(0.05, $coin->valueInFloat());
    }

    public function testItCanBeCreatedFromFloat(): void
    {
        $coin = Coin::fromFloat(0.05);
        $this->assertNotNull($coin);
        $this->assertEquals(5, $coin->valueInCents());

        $coin = Coin::fromFloat(1.00);
        $this->assertNotNull($coin);
        $this->assertEquals(100, $coin->valueInCents());
    }

    public function testItReturnsNullForInvalidFloat(): void
    {
        $coin = Coin::fromFloat(0.03);
        $this->assertNull($coin);
    }

    public function testCoinTypeEnumValues(): void
    {
        $this->assertEquals(5, CoinType::FIVE_CENTS->value);
        $this->assertEquals(10, CoinType::TEN_CENTS->value);
        $this->assertEquals(25, CoinType::TWENTY_FIVE_CENTS->value);
        $this->assertEquals(100, CoinType::ONE_EURO->value);
    }
}
