<?php

declare(strict_types=1);

namespace App\Enums;

enum DiagnosisStatus: string
{
    case MatchSingle = 'MATCH_SINGLE';
    case MatchMultiple = 'MATCH_MULTIPLE';
    case NoMatch = 'NO_MATCH';

    public function label(): string
    {
        return match ($this) {
            self::MatchSingle => 'Indikasi Ditemukan (Tunggal)',
            self::MatchMultiple => 'Beberapa Indikasi Ditemukan',
            self::NoMatch => 'Tidak Ditemukan Indikasi Cocok',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::MatchSingle => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            self::MatchMultiple => 'bg-amber-100 text-amber-800 border-amber-300',
            self::NoMatch => 'bg-slate-100 text-slate-700 border-slate-300',
        };
    }
}
