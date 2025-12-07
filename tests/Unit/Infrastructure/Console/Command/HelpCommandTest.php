<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\HelpCommand;

class HelpCommandTest extends TestCase
{
    public function testExecuteReturnsHelpTextInNormalMode(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('isInServiceMode')
            ->willReturn(false);

        $command = new HelpCommand();

        $response = $command->execute('HELP', $vendingMachine);

        $this->assertStringContainsString("Normal mode", $response);
        $this->assertStringContainsString("INSERT <amount>", $response);
        $this->assertStringContainsString("GET <item_name>", $response);
        $this->assertStringContainsString("RETURN-COIN", $response);
        $this->assertStringContainsString("SERVICE", $response);
        $this->assertStringContainsString("HELP", $response);
        $this->assertStringContainsString("EXIT", $response);

        // Should NOT contain service mode commands
        $this->assertStringNotContainsString("STOCK", $response);
        $this->assertStringNotContainsString("COINS", $response);
        $this->assertStringNotContainsString("EXIT-SERVICE", $response);
    }

    public function testExecuteReturnsHelpTextInServiceMode(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        $vendingMachine->expects($this->once())
            ->method('isInServiceMode')
            ->willReturn(true);

        $command = new HelpCommand();

        $response = $command->execute('HELP', $vendingMachine);

        $this->assertStringContainsString("Service mode", $response);
        $this->assertStringContainsString("STOCK <item> <n>", $response);
        $this->assertStringContainsString("COINS <value> <n>", $response);
        $this->assertStringContainsString("EXIT-SERVICE", $response);
        $this->assertStringContainsString("HELP", $response);
        $this->assertStringContainsString("EXIT", $response);

        // Should NOT contain normal mode commands
        $this->assertStringNotContainsString("INSERT", $response);
        $this->assertStringNotContainsString("GET", $response);
        $this->assertStringNotContainsString("RETURN-COIN", $response);
    }
}
