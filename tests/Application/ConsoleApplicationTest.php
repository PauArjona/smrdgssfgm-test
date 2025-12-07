<?php

namespace Tests\Application;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

class ConsoleApplicationTest extends TestCase
{
    public function testConsoleScriptExecutesSuccessfully(): void
    {
        $input = "HELP\nEXIT\n";

        $process = new Process(
            ['php', 'console.php'],
            getcwd(),
            null,
            $input,
            10 // timeout
        );

        $process->run();

        $this->assertTrue($process->isSuccessful(), "Process failed with: " . $process->getErrorOutput());
        $this->assertStringContainsString("VENDING MACHINE APPLICATION", $process->getOutput());
        $this->assertStringContainsString("Available commands:", $process->getOutput());
    }

    public function testConsoleScriptBuyItemFlow(): void
    {
        $input = "INSERT 1\nGET WATER\nEXIT\n";

        $process = new Process(
            ['php', 'console.php'],
            getcwd(),
            null,
            $input,
            10
        );

        $process->run();

        $this->assertTrue($process->isSuccessful());
        $output = $process->getOutput();

        $this->assertStringContainsString("Current amount: 1.00€", $output);
        $this->assertStringContainsString("WATER", $output);
        // Should have change
        $this->assertStringContainsString("0.25", $output);
        $this->assertStringContainsString("0.10", $output);
    }

    public function testConsoleScriptReturnCoins(): void
    {
        $input = "INSERT 0.25\nINSERT 0.10\nRETURN-COIN\nEXIT\n";

        $process = new Process(
            ['php', 'console.php'],
            getcwd(),
            null,
            $input,
            10
        );

        $process->run();

        $this->assertTrue($process->isSuccessful());
        $output = $process->getOutput();

        $this->assertStringContainsString("0.25", $output);
        $this->assertStringContainsString("0.10", $output);
    }

    public function testConsoleScriptInsufficientFunds(): void
    {
        $input = "INSERT 0.25\nGET SODA\nEXIT\n";

        $process = new Process(
            ['php', 'console.php'],
            getcwd(),
            null,
            $input,
            10
        );

        $process->run();

        $this->assertTrue($process->isSuccessful());
        $output = $process->getOutput();

        $this->assertStringContainsString("Error:", $output);
        $this->assertStringContainsString("Insufficient funds", $output);
    }

    public function testConsoleScriptUnknownCommand(): void
    {
        $input = "INVALID\nEXIT\n";

        $process = new Process(
            ['php', 'console.php'],
            getcwd(),
            null,
            $input,
            10
        );

        $process->run();

        $this->assertTrue($process->isSuccessful());
        $output = $process->getOutput();

        $this->assertStringContainsString("Unknown command", $output);
    }
}
