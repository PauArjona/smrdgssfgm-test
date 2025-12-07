<?php

namespace VendingMachine\Infrastructure\Console\Dictionary;

enum CommandName: string
{
    case INSERT = 'INSERT';
    case GET = 'GET';
    case RETURN_COIN = 'RETURN-COIN';
    case SERVICE = 'SERVICE';
    case HELP = 'HELP';
}
