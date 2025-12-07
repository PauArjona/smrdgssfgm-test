<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\ServiceCommand;

class ServiceCommandTest extends TestCase
{
    public function testExecuteService(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $command = new ServiceCommand();
        $response = $command->execute('SERVICE', $vendingMachine);

        $this->assertEquals("SERVICE-MODE-NOT-IMPLEMENTED-YET", $response);
    }
}
