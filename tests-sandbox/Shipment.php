<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

/**
 * Testsendung für Angebot und Auftrag: eine Europalette von Halver nach Walting,
 * angelehnt an das Beispiel „Booking with minimum details“ der Cargoboard-Doku.
 */
final class Shipment
{
    /** Anfragekörper für CreateQuotation und CreateOrder (beide teilen sich diese Felder). */
    public static function payload(string $pickupOn): array
    {
        return [
            'product' => 'STANDARD',
            'shipper' => [
                'name' => 'Sandbox Test Versender GmbH',
                'address' => [
                    'street' => 'Examplestreet 12a',
                    'countryCode' => 'DE',
                    'postCode' => '58553',
                    'city' => 'Halver',
                ],
                'pickupOn' => $pickupOn,
            ],
            'consignee' => [
                'name' => 'Sandbox Test Empfänger AG',
                'address' => [
                    'street' => 'Examplestreet 5',
                    'countryCode' => 'DE',
                    'postCode' => '85137',
                    'city' => 'Walting',
                ],
            ],
            'lines' => [
                [
                    'unitQuantity' => 1,
                    'unitPackageType' => 'FP',
                    'unitLength' => 120,
                    'unitWidth' => 80,
                    'unitHeight' => 120,
                    'unitWeight' => 200,
                    'content' => 'Machine tool',
                ],
            ],
            'customerOrderCode' => 'SANDBOX-TEST-' . date('Ymd-His'),
        ];
    }
}
