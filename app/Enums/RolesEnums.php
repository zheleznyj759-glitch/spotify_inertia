<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Str;

enum RolesEnums: string implements HasLabel
{
    case ADMIN = 'admin';
    case DISTRIBUTOR = 'distributor';
    case ARTIST = 'artist';
    case USER = 'user';

    public function getLabel(): ?string
    {
        return Str::title(preg_replace('/[^a-z]+/i', ' ', $this->name));
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
