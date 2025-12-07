<?php

namespace Tests\Unit\Infrastructure\Console\Command;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\Command\HelpCommand;

class HelpCommandTest extends TestCase
{
    public function testExecuteReturnsHelpText(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);
        $command = new HelpCommand();

        $response = $command->execute('HELP', $vendingMachine);

        $this->assertStringContainsString("Available commands:", $response);
        $this->assertStringContainsString("INSERT <amount>", $response);
        $this->assertStringContainsString("GET <item_name>", $response);
        $this->assertStringContainsString("RETURN-COIN", $response);
        $this->assertStringContainsString("HELP", $response);
        $this->assertStringContainsString("EXIT", $response);
    }
}
