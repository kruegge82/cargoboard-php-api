<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use kruegge82\cargoboard\Api\OrdersApi;

/**
 * Die Tests laufen in der Reihenfolge der Datei. Die Auftrags-ID wird aus der rohen Antwort
 * gemerkt, damit die Folgetests auch dann laufen, wenn testPlaceAnOrder Abweichungen meldet.
 */
final class OrdersTest extends SandboxTestCase
{
    private static ?string $orderId = null;

    private function api(): OrdersApi
    {
        return new OrdersApi(self::client(), self::config());
    }

    private static function orderId(): string
    {
        if (self::$orderId === null) {
            self::markTestSkipped('Kein Auftrag vorhanden, testPlaceAnOrder hat keinen angelegt.');
        }

        return self::$orderId;
    }

    public function testPlaceAnOrder(): void
    {
        $order = self::model('CreateOrder', Shipment::payload(self::pickupDate()));

        $response = $this->callJson(
            fn () => $this->api()->placeAnOrder($order),
            'ResponseCreateOrder',
            remember: static function (\stdClass $json): void {
                self::$orderId = $json->data->id ?? null;
            }
        );

        self::assertNotEmpty($response->getData()->getId());
    }

    public function testGetOrders(): void
    {
        $response = $this->callJson(
            fn () => $this->api()->getOrders(5, null, ['-sequence'], ['product=STANDARD'], 'AND', true),
            'ResponseGetOrdersForCustomer'
        );

        self::assertLessThanOrEqual(5, count($response->getData()));
    }

    public function testGetAnOrder(): void
    {
        $orderId = self::orderId();

        $this->callJson(fn () => $this->api()->getAnOrder($orderId), 'ResponseGetOrder');
    }

    public function testGetTrackingInformationForAnOrder(): void
    {
        $orderId = self::orderId();

        $this->callJson(fn () => $this->api()->getTrackingInformationForAnOrder($orderId), 'ResponseGetTrackingData');
    }

    public function testPrintConfirmationForAnOrder(): void
    {
        $orderId = self::orderId();

        $this->callPdf(fn () => $this->api()->printConfirmationForAnOrder($orderId));
    }

    public function testPrintShipmentLabelForAnOrder(): void
    {
        $orderId = self::orderId();

        $this->callPdf(
            fn () => $this->api()->printShipmentLabelForAnOrder($orderId, 'A6'),
            [409 => 'Labels für den frischen Auftrag noch nicht verfügbar.']
        );
    }

    /** Steht am Ende, weil die übrigen Tests den Auftrag noch brauchen. */
    public function testCancelAnOrder(): void
    {
        $orderId = self::orderId();

        $this->callJson(fn () => $this->api()->cancelAnOrder($orderId), 'ResponseCancelOrder');
    }
}
