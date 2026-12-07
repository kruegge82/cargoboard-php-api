<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use kruegge82\cargoboard\Api\OrdersApi;
use kruegge82\cargoboard\Api\QuotationsApi;

/**
 * Die Tests laufen in der Reihenfolge der Datei. Die Angebots-ID wird aus der rohen Antwort
 * gemerkt, damit die Folgetests auch dann laufen, wenn testPlaceAQuotation Abweichungen meldet.
 */
final class QuotationsTest extends SandboxTestCase
{
    private static ?string $quotationId = null;

    private function api(): QuotationsApi
    {
        return new QuotationsApi(self::client(), self::config());
    }

    private static function quotationId(): string
    {
        if (self::$quotationId === null) {
            self::markTestSkipped('Kein Angebot vorhanden, testPlaceAQuotation hat keines angelegt.');
        }

        return self::$quotationId;
    }

    public function testPlaceAQuotation(): void
    {
        $quotation = self::model('CreateQuotation', Shipment::payload(self::pickupDate()));

        $response = $this->callJson(
            fn () => $this->api()->placeAQuotation($quotation),
            'ResponseCreateQuotation',
            remember: static function (\stdClass $json): void {
                self::$quotationId = $json->data->id ?? null;
            }
        );

        self::assertNotEmpty($response->getData()->getId());
    }

    public function testGetQuotations(): void
    {
        $response = $this->callJson(
            fn () => $this->api()->getQuotations(5, null, ['-sequence'], ['product=STANDARD'], 'AND', true),
            'ResponseGetQuotations'
        );

        self::assertLessThanOrEqual(5, count($response->getData()));
    }

    public function testGetAQuotation(): void
    {
        $quotationId = self::quotationId();

        $this->callJson(fn () => $this->api()->getAQuotation($quotationId), 'ResponseGetQuotation');
    }

    public function testBookAnOrderBasedOnAQuotation(): void
    {
        $quotationId = self::quotationId();
        $order = self::model('CreateOrder', Shipment::payload(self::pickupDate()));
        $orderId = null;

        try {
            $this->callJson(
                fn () => $this->api()->bookAnOrderBasedOnAQuotation($quotationId, $order),
                'ResponseCreateOrder',
                remember: static function (\stdClass $json) use (&$orderId): void {
                    $orderId = $json->data->id ?? null;
                }
            );
            self::assertNotEmpty($orderId, 'Die Antwort enthält keine Auftrags-ID.');
        } finally {
            // Aufräumen: Der gebuchte Auftrag wird nicht weiter gebraucht. Das Stornieren selbst prüft OrdersTest.
            if ($orderId !== null) {
                try {
                    (new OrdersApi(self::client(), self::config()))->cancelAnOrder($orderId);
                } catch (\Throwable) {
                }
            }
        }
    }
}
