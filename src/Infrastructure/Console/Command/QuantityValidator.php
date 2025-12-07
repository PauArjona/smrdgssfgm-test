<?php

namespace VendingMachine\Infrastructure\Console\Command;

trait QuantityValidator
{
    protected function validateQuantity(string $quantity): ?string
    {
        if (!is_numeric($quantity) || (int) $quantity <= 0) {
            return "Invalid quantity. Must be a positive number.";
        }

        return null; // Valid quantity
    }
}
