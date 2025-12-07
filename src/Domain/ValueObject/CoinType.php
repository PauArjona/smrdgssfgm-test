<?php

namespace VendingMachine\Domain\ValueObject;

enum CoinType: int
{
    case FIVE_CENTS = 5;
    case TEN_CENTS = 10;
    case TWENTY_FIVE_CENTS = 25;
    case ONE_EURO = 100;
    public static function casesSortedByValueDesc(): array
    {
        $cases = self::cases();
        usort($cases, fn(self $a, self $b) => $b->value <=> $a->value);

        return $cases;
    }
}
