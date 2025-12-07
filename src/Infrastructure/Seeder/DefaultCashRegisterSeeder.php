<?php

namespace VendingMachine\Infrastructure\Seeder;

use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

class DefaultCashRegisterSeeder
{
    public function seed(CashRegister $cashRegister): void
    {
        $cashRegister->addCoin(new Coin(CoinType::FIVE_CENTS), 20);
        $cashRegister->addCoin(new Coin(CoinType::TEN_CENTS), 20);
        $cashRegister->addCoin(new Coin(CoinType::TWENTY_FIVE_CENTS), 20);
        $cashRegister->addCoin(new Coin(CoinType::ONE_EURO), 5);
    }
}
