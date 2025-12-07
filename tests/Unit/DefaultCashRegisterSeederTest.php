<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Infrastructure\Seeder\DefaultCashRegisterSeeder;

class DefaultCashRegisterSeederTest extends TestCase
{
    public function testItSeedsCashRegister(): void
    {
        $cashRegister = $this->createMock(CashRegister::class);

        // Expect 4 types of coins to be added
        $cashRegister->expects($this->exactly(4))
            ->method('addCoin')
            ->with($this->isInstanceOf(Coin::class), $this->isType('int'));

        $seeder = new DefaultCashRegisterSeeder();
        $seeder->seed($cashRegister);
    }
}
