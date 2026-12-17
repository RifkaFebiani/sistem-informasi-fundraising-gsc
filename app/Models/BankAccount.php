<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'account_number',
        'account_name',
        'branch',
        'logo',
        'instructions',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }

        $name = strtolower($this->bank_name);
        if (str_contains($name, 'bri') || str_contains($name, 'rakyat indonesia')) {
            return asset('images/banks/bri.svg');
        }
        if (str_contains($name, 'bsi') || str_contains($name, 'syariah indonesia')) {
            return asset('images/banks/bsi.svg');
        }
        if (str_contains($name, 'mandiri')) {
            return asset('images/banks/mandiri.svg');
        }
        if (str_contains($name, 'muamalat')) {
            return asset('images/banks/muamalat.png');
        }
        return null;
    }

    public function getHasCustomLogoAttribute(): bool
    {
        return !empty($this->logo);
    }

    public function getShortNameAttribute(): string
    {
        $name = strtolower($this->bank_name);
        if (str_contains($name, 'bri') || str_contains($name, 'rakyat indonesia')) {
            return 'BRI';
        }
        if (str_contains($name, 'bsi') || str_contains($name, 'syariah indonesia')) {
            return 'BSI';
        }
        if (str_contains($name, 'mandiri')) {
            return 'Mandiri';
        }
        if (str_contains($name, 'muamalat')) {
            return 'Muamalat';
        }
        return $this->bank_name;
    }
}
