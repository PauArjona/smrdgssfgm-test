<?php

namespace VendingMachine\Domain\ValueObject;

readonly class Coin
{
    public function __construct(
        public CoinType $type
    ) {
    }

    public function valueInCents(): int
    {
        return $this->type->value;
    }

    public function valueInFloat(): float
    {
        return $this->type->value / 100;
    }

    public static function fromFloat(float $amount): ?self
    {
        $cents = (int) round($amount * 100);
        $type = CoinType::tryFrom($cents);

        return $type ? new self($type) : null;
    }
}
