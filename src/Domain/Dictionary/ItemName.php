<?php

namespace VendingMachine\Domain\Dictionary;

enum ItemName: string
{
    case WATER = 'Water';
    case JUICE = 'Juice';
    case SODA = 'Soda';
}
