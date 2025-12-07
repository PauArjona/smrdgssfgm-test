<?php

namespace VendingMachine\Domain\Dictionary;

enum OperationalMode: string
{
    case NORMAL = 'NORMAL';
    case SERVICE = 'SERVICE';
}
