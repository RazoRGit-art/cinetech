<?php

namespace App\Enum;

enum WatchStatus: string
{
    case ToWatch = 'a_voir';
    case Watching = 'en_cours';
    case Watched = 'vu';

    public function label(): string
    {
        return match ($this) {
            self::ToWatch => 'À voir',
            self::Watching => 'En cours',
            self::Watched => 'Vu',
        };
    }
}
