<?php

namespace App\Models;

use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'phone', 'status'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Client $client): void {
            $registrationDate = $client->created_at ?? now();
            $client->created_at = $registrationDate;

            do {
                $clientCode = 'CLI-'.strtoupper(bin2hex(random_bytes(3))).'-'.$registrationDate->format('y');
            } while (static::query()->where('client_code', $clientCode)->exists());

            $client->client_code = $clientCode;
        });
    }
}
