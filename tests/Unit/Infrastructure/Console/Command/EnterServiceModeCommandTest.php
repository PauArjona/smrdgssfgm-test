<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\EnterServiceModeCommand;

class EnterServiceModeCommandTest extends TestCase
{
    public function testExecuteService(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('enterServiceMode');

        $command = new EnterServiceModeCommand();
        $response = $command->execute('SERVICE', $vendingMachine);

        $this->assertEquals("Service mode activated. Use STOCK and COINS commands.", $response);
    }
}
