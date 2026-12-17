<?php

namespace App\Support;

final class ShopInfo
{
    /**
     * @return array<string, string|null>
     */
    public static function company(): array
    {
        return config('shop.company');
    }

    public static function orderRecipient(): ?string
    {
        foreach ([config('shop.company.email'), config('mail.from.address')] as $address) {
            if (is_string($address) && trim($address) !== '') {
                return trim($address);
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function missingLegalFields(): array
    {
        $labels = [
            'phone' => 'Telefon',
            'email' => 'E-Mail',
            'street' => 'Straße',
            'postal_code' => 'Postleitzahl',
            'city' => 'Ort',
            'vat_id' => 'USt-IdNr.',
            'registration' => 'Handelsregister',
        ];

        $missing = [];

        foreach ($labels as $key => $label) {
            $value = config('shop.company.'.$key);

            if (! is_string($value) || trim($value) === '') {
                $missing[] = $label;
            }
        }

        return $missing;
    }

    /**
     * @return array<string, mixed>
     */
    public static function organizationSchema(): array
    {
        $company = config('shop.company');

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $company['legal_name'],
            'url' => route('home'),
        ];

        if (filled($company['email'])) {
            $data['email'] = $company['email'];
        }

        if (filled($company['phone'])) {
            $data['telephone'] = $company['phone'];
        }

        if (filled($company['street']) && filled($company['city'])) {
            $data['address'] = array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $company['street'],
                'postalCode' => filled($company['postal_code']) ? $company['postal_code'] : null,
                'addressLocality' => $company['city'],
                'addressCountry' => 'IT',
            ]);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function jsonLd(array $data): string
    {
        return json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR,
        );
    }
}
