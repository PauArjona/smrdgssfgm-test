<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\EnterServiceModeCommand;

class EnterServiceModeCommandTest extends TestCase
{
    public function testExecuteServiceWithCorrectPin(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('enterServiceMode');

        $command = new EnterServiceModeCommand();
        $response = $command->execute('SERVICE 1234', $vendingMachine);

        $this->assertEquals("Service mode activated. Use STOCK and COINS commands.", $response);
    }

    public function testExecuteServiceWithIncorrectPin(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->never())
            ->method('enterServiceMode');

        $command = new EnterServiceModeCommand();
        $response = $command->execute('SERVICE 9999', $vendingMachine);

        $this->assertEquals("Error: Invalid PIN", $response);
    }

    public function testExecuteServiceWithoutPin(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->never())
            ->method('enterServiceMode');

        $command = new EnterServiceModeCommand();
        $response = $command->execute('SERVICE', $vendingMachine);

        $this->assertEquals("Usage: SERVICE <pin>", $response);
    }
}
