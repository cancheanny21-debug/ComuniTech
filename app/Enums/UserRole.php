<?php

namespace App\Enums;

enum UserRole: string
{
    case CIUDADANO = 'ciudadano';
    case REPRESENTANTE = 'representante';
    case ADMINISTRADOR = 'administrador';

    public function label(): string
    {
        return match ($this) {
            self::CIUDADANO => 'Ciudadano',
            self::REPRESENTANTE => 'Representante comunitario',
            self::ADMINISTRADOR => 'Administrador',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
