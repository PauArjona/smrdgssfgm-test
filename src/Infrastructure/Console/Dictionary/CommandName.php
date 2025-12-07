<?php

namespace VendingMachine\Infrastructure\Console\Dictionary;

enum CommandName: string
{
    case INSERT = 'INSERT';
    case GET = 'GET';
    case RETURN_COIN = 'RETURN-COIN';
    case BALANCE = 'BALANCE';
    case SERVICE = 'SERVICE';
    case STOCK = 'STOCK';
    case COINS = 'COINS';
    case EXIT_SERVICE = 'EXIT-SERVICE';
    case HELP = 'HELP';
}
