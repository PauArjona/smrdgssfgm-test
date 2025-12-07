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
        $this->assertStringContainsString("Available commands (Normal mode):", $process->getOutput());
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

    public function testConsoleScriptServiceModeFlow(): void
    {
        $input = "SERVICE 1234\nSTOCK WATER 50\nCOINS 0.25 100\nEXIT-SERVICE\nEXIT\n";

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

        $this->assertStringContainsString("Service mode activated", $output);
        $this->assertStringContainsString("Added 50 units of WATER to inventory", $output);
        $this->assertStringContainsString("Added 100 coins of 0.25€ to cash register", $output);
        $this->assertStringContainsString("Service mode deactivated", $output);
    }

    public function testConsoleScriptCannotUseServiceCommandsInNormalMode(): void
    {
        $input = "STOCK WATER 10\nEXIT\n";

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
        $this->assertStringContainsString("Stock management only available in Service mode", $output);
    }
}
