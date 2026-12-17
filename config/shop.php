<?php

return [

    'supported_locales' => ['de', 'it', 'fr', 'es'],

    'company' => [
        'legal_name' => 'Abruzzo Macchine SRL',
        'country' => 'Italien',
        'market' => 'Deutschland',
        'phone' => env('SHOP_PHONE'),
        'email' => env('SHOP_EMAIL'),
        'street' => env('SHOP_STREET'),
        'postal_code' => env('SHOP_POSTAL_CODE'),
        'city' => env('SHOP_CITY'),
        'vat_id' => env('SHOP_VAT_ID'),
        'registration' => env('SHOP_REGISTRATION'),
    ],

    /*
    | Statements shown on the homepage. Disable any line that is not yet confirmed.
    */
    'advantages' => [
        ['key' => 'machines', 'enabled' => true],
        ['key' => 'delivery', 'enabled' => true],
        ['key' => 'advice', 'enabled' => true],
        ['key' => 'service', 'enabled' => true],
        ['key' => 'parts', 'enabled' => true],
    ],

    'pages' => [
        'impressum' => 'Impressum',
        'datenschutz' => 'Datenschutzerklärung',
        'agb' => 'AGB und Kundeninformationen',
        'widerruf' => 'Widerrufsbelehrung',
        'versand' => 'Versand und Lieferung',
        'rueckgabe' => 'Rückgabe und Erstattung',
    ],

];
