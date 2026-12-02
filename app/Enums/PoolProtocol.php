<?php

declare(strict_types=1);

namespace App\Enums;

enum PoolProtocol: string
{
    case Tcp = 'stratum+tcp';
    case Ssl = 'stratum+ssl';
}
