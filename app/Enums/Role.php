<?php

declare(strict_types=1);

namespace App\Enums;

enum Role: string
{
    case User = 'USER';
    case AdminPakar = 'ADMIN_PAKAR';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Pengguna',
            self::AdminPakar => 'Admin / Pakar Medis',
        };
    }

    public function isAdminPakar(): bool
    {
        return $this === self::AdminPakar;
    }
}
