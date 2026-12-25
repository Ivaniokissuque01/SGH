<?php

namespace App\Models;

use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'document_type',
    'document_number',
    'phone',
    'email',
    'birth_date',
    'nationality',
])]
class Guest extends Model
{
    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    public const DOCUMENT_BI = 'Bilhete de Identidade';

    public const DOCUMENT_PASSPORT = 'Passaporte';

    public const DOCUMENT_RESIDENCE = 'Cartão de Residência';

    public const DOCUMENT_OTHER = 'Outro';

    /**
     * @var list<string>
     */
    public const DOCUMENT_TYPES = [
        self::DOCUMENT_BI,
        self::DOCUMENT_PASSPORT,
        self::DOCUMENT_RESIDENCE,
        self::DOCUMENT_OTHER,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }
}
