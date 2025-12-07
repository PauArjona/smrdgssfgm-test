<?php

namespace VendingMachine\Infrastructure\Seeder;

use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Domain\ValueObject\Coin;
use VendingMachine\Domain\ValueObject\CoinType;

class DefaultCashRegisterSeeder
{
    public function seed(CashRegister $cashRegister): void
    {
        foreach ($this->getCoins() as $coinData) {
            $cashRegister->addCoin($coinData['coin'], $coinData['count']);
        }
    }

    public function getCoins(): array
    {
        return [
            ['coin' => new Coin(CoinType::FIVE_CENTS), 'count' => 20],
            ['coin' => new Coin(CoinType::TEN_CENTS), 'count' => 20],
            ['coin' => new Coin(CoinType::TWENTY_FIVE_CENTS), 'count' => 20],
            ['coin' => new Coin(CoinType::ONE_EURO), 'count' => 5],
        ];
    }
}
