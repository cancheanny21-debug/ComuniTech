<?php

namespace App\Enums;

enum ReportStatus: string
{
    case PENDIENTE = 'pendiente';
    case EN_REVISION = 'en_revision';
    case VALIDADO = 'validado';
    case REMITIDO = 'remitido';
    case EN_PROCESO = 'en_proceso';
    case RESUELTO = 'resuelto';
    case RECHAZADO = 'rechazado';

    public function label(): string
    {
        return match ($this) {
            self::PENDIENTE => 'Pendiente',
            self::EN_REVISION => 'En revisión',
            self::VALIDADO => 'Validado',
            self::REMITIDO => 'Remitido a la entidad responsable',
            self::EN_PROCESO => 'En proceso',
            self::RESUELTO => 'Resuelto',
            self::RECHAZADO => 'Rechazado',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::PENDIENTE => 'Pendiente',
            self::EN_REVISION => 'En revisión',
            self::VALIDADO => 'Validado',
            self::REMITIDO => 'Remitido',
            self::EN_PROCESO => 'En proceso',
            self::RESUELTO => 'Resuelto',
            self::RECHAZADO => 'Rechazado',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDIENTE => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
            self::EN_REVISION => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300 border-sky-200 dark:border-sky-800',
            self::VALIDADO => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800',
            self::REMITIDO => 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300 border-purple-200 dark:border-purple-800',
            self::EN_PROCESO => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 border-blue-200 dark:border-blue-800',
            self::RESUELTO => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300 border-green-200 dark:border-green-800',
            self::RECHAZADO => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300 border-red-200 dark:border-red-800',
        };
    }

    public function hexColor(): string
    {
        return match ($this) {
            self::PENDIENTE => '#D97706',
            self::EN_REVISION => '#0284C7',
            self::VALIDADO => '#4F46E5',
            self::REMITIDO => '#9333EA',
            self::EN_PROCESO => '#2563EB',
            self::RESUELTO => '#16A34A',
            self::RECHAZADO => '#DC2626',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
