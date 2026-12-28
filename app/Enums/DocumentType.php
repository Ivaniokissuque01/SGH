<?php

namespace App\Enums;

enum DocumentType: string
{
    case Bi = 'Bilhete de Identidade';
    case Passport = 'Passaporte';
    case ResidenceCard = 'Cartão de Residência';
    case Other = 'Outro';

    public function label(): string
    {
        return $this->value;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
