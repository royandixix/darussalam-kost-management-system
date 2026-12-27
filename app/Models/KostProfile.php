<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KostProfile extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'province',
        'postal_code',
        'maps_url',
        'latitude',
        'longitude',
        'phone',
        'whatsapp',
        'email',
        'background_image',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public static function current(): self
    {
        return static::query()->findOrFail(1);
    }

    public function mapDestination(): string
    {
        if (
            $this->latitude !== null
            && $this->longitude !== null
        ) {
            return $this->latitude . ',' . $this->longitude;
        }

        return $this->address;
    }

    public function googleMapsUrl(): string
    {
        if (filled($this->maps_url)) {
            $parts = parse_url($this->maps_url);

            if (
                ($parts['scheme'] ?? '') === 'https'
                && in_array(
                    strtolower($parts['host'] ?? ''),
                    [
                        'google.com',
                        'www.google.com',
                        'maps.google.com',
                        'maps.app.goo.gl',
                    ],
                    true
                )
            ) {
                return $this->maps_url;
            }
        }

        return 'https://www.google.com/maps/search/?api=1&query='
            . rawurlencode($this->mapDestination());
    }

    public function directionsUrl(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='
            . rawurlencode($this->mapDestination());
    }

    public function embedUrl(): string
    {
        return 'https://www.google.com/maps?q='
            . rawurlencode($this->mapDestination())
            . '&z=17&output=embed';
    }

    public function whatsappUrl(): ?string
    {
        if (blank($this->whatsapp)) {
            return null;
        }

        $number = preg_replace(
            '/[^0-9]/',
            '',
            $this->whatsapp
        );

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return preg_match('/^62[0-9]{8,13}$/', $number)
            ? 'https://wa.me/' . $number
            : null;
    }
}
