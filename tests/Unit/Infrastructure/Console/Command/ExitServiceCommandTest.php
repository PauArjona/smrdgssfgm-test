<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\ExitServiceCommand;

class ExitServiceCommandTest extends TestCase
{
    public function testExecuteExitService(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('exitServiceMode');

        $command = new ExitServiceCommand();
        $response = $command->execute('EXIT-SERVICE', $vendingMachine);

        $this->assertEquals("Service mode deactivated. Machine is now in normal mode.", $response);
    }
}
