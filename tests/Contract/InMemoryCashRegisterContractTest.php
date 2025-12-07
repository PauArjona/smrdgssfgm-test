<?php

namespace Tests\Contract;

use VendingMachine\Domain\Port\CashRegister;
use VendingMachine\Infrastructure\Persistence\InMemoryCashRegister;

class InMemoryCashRegisterContractTest extends CashRegisterContractTest
{
    protected function createCashRegister(): CashRegister
    {
        return new InMemoryCashRegister();
    }
}
