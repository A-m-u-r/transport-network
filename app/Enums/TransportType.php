<?php

namespace App\Enums;

enum TransportType: string
{
    case Tram = 'Tram';
    case Bus = 'Bus';
    case Nightliner = 'Nightliner';

    public function label(): string
    {
        return match ($this) {
            self::Tram => 'Трамвай',
            self::Bus => 'Автобус',
            self::Nightliner => 'Маршрутное такси',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type): array => [$type->value => $type->label()])
            ->all();
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
