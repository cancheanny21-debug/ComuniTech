<?php

namespace App\Enums;

enum AnnouncementType: string
{
    case CORTE_AGUA = 'corte_agua';
    case CORTE_ENERGIA = 'corte_energia';
    case REUNION = 'reunion';
    case LIMPIEZA = 'limpieza';
    case MANTENIMIENTO = 'mantenimiento';
    case COMUNICADO = 'comunicado';
    case ACTIVIDAD = 'actividad';

    public function label(): string
    {
        return match ($this) {
            self::CORTE_AGUA => 'Corte programado de agua',
            self::CORTE_ENERGIA => 'Corte programado de electricidad',
            self::REUNION => 'Reunión comunitaria',
            self::LIMPIEZA => 'Jornada de limpieza',
            self::MANTENIMIENTO => 'Trabajos de mantenimiento',
            self::COMUNICADO => 'Comunicado importante',
            self::ACTIVIDAD => 'Actividad comunitaria',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::CORTE_AGUA => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-300',
            self::CORTE_ENERGIA => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
            self::REUNION => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
            self::LIMPIEZA => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
            self::MANTENIMIENTO => 'bg-orange-100 text-orange-800 dark:bg-orange-900/40 dark:text-orange-300',
            self::COMUNICADO => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300',
            self::ACTIVIDAD => 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
