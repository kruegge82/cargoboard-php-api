<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use kruegge82\cargoboard\Api\InvoicesApi;

final class InvoicesTest extends SandboxTestCase
{
    private static ?string $invoiceId = null;

    private function api(): InvoicesApi
    {
        return new InvoicesApi(self::client(), self::config());
    }

    public function testGetInvoices(): void
    {
        $response = $this->callJson(
            fn () => $this->api()->getInvoices(5, null, ['-sequence'], null, true),
            'ResponseGetInvoices',
            [403 => 'Der API-Key hat in der Sandbox keinen Zugriff auf Rechnungen.'],
            remember: static function (\stdClass $json): void {
                self::$invoiceId = $json->data[0]->id ?? null;
            }
        );

        self::assertLessThanOrEqual(5, count($response->getData()));
    }

    public function testPrintsInvoicePdfDocument(): void
    {
        if (self::$invoiceId === null) {
            self::markTestSkipped('Keine Rechnung vorhanden: Das Sandbox-Konto hat keine oder testGetInvoices hat keine geliefert.');
        }
        $invoiceId = self::$invoiceId;

        $this->callPdf(
            fn () => $this->api()->printsInvoicePdfDocument($invoiceId),
            [409 => 'Rechnungs-PDF noch nicht verfügbar.']
        );
    }
}
