<?php

namespace VendingMachine\Domain\ValueObject;

readonly class Item
{
    public function __construct(
        public string $name,
        public int $priceInCents
    ) {
    }
}
