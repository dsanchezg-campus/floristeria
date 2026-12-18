<?php

namespace App\Enums;

enum Temporadas: string
{
    case PRIMAVERA = 'Primavera';
    case VERANO = 'Verano';
    case OTONO = 'Otoño';
    case INVIERNO = 'Invierno';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

