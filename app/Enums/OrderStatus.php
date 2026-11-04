<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    /**
     * Human-friendly label for display.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * Tailwind badge classes for admin badges.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 border border-amber-300',
            self::Confirmed => 'bg-blue-100 text-blue-800 border border-blue-300',
            self::Delivered => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
            self::Cancelled => 'bg-rose-100 text-rose-800 border border-rose-300',
        };
    }
}
