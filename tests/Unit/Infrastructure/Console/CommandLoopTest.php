<?php

namespace Tests\Unit\Infrastructure\Console;

use PHPUnit\Framework\TestCase;
use VendingMachine\Domain\Model\VendingMachine;
use VendingMachine\Infrastructure\Console\CommandLoop;

class CommandLoopTest extends TestCase
{
    public function testRunExecutesCommands(): void
    {
        $vendingMachine = $this->createMock(VendingMachine::class);

        // Prepare input stream with commands
        $input = "HELP\nUNKNOWN\nEXIT\n";
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $commandLoop = new CommandLoop($vendingMachine);

        // Capture output
        ob_start();
        $commandLoop->run($stream);
        $output = ob_get_clean();

        // Assertions
        $this->assertStringContainsString("Available commands (Normal mode):", $output); // HELP output
        $this->assertStringContainsString("Unknown command", $output);     // UNKNOWN output
        $this->assertStringContainsString("Type 'EXIT' to quit.", $output); // Welcome message
    }
}
