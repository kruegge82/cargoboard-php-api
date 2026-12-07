<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use kruegge82\cargoboard\Api\DangerousGoodsApi;
use kruegge82\cargoboard\Model\ResponseGetDangerousGoodAdrData;

final class DangerousGoodsTest extends SandboxTestCase
{
    /**
     * @dataProvider unNumbers
     */
    public function testGetDangerousGoodAdrDataByUnNumber(string $unNumber): void
    {
        $api = new DangerousGoodsApi(self::client(), self::config());

        // 202 heißt: Cargoboard lädt die Daten noch nach, die Antwort hat dann eine andere Form.
        $response = $this->callJson(
            fn () => $api->getDangerousGoodAdrDataByUnNumber($unNumber),
            [200 => 'ResponseGetDangerousGoodAdrData', 202 => 'ResponseDangerousGoodsPending']
        );

        if ($response instanceof ResponseGetDangerousGoodAdrData) {
            self::assertNotEmpty($response->getEntries(), 'Keine ADR-Einträge für UN ' . $unNumber);
        }
    }

    /** @return array<string, array{string}> */
    public static function unNumbers(): array
    {
        return [
            'UN 3480 Lithium-Ionen-Batterien' => ['3480'],
            'UN 1203 Benzin' => ['1203'],
        ];
    }
}
