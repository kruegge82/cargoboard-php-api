<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use PHPUnit\Framework\TestCase;

/**
 * Stellt sicher, dass jede Funktion des generierten Clients einen Sandbox-Test hat.
 * Schlägt an, sobald eine Neugenerierung einen Endpunkt hinzufügt oder umbenennt.
 */
final class CoverageTest extends TestCase
{
    public function testEveryApiOperationHasASandboxTest(): void
    {
        $missing = [];

        foreach (glob(__DIR__ . '/../lib/Api/*Api.php') as $file) {
            $api = basename($file, '.php');
            $apiClass = 'kruegge82\cargoboard\Api\\' . $api;
            $testClass = __NAMESPACE__ . '\\' . substr($api, 0, -3) . 'Test';

            foreach (get_class_methods($apiClass) as $method) {
                // Eine Operation erkennt man daran, dass der Generator dazu eine …WithHttpInfo-Variante anlegt.
                if (str_ends_with($method, 'Async') || !method_exists($apiClass, $method . 'WithHttpInfo')) {
                    continue;
                }
                if (!class_exists($testClass) || !method_exists($testClass, 'test' . ucfirst($method))) {
                    $missing[] = $api . '::' . $method;
                }
            }
        }

        self::assertSame([], $missing, 'Für diese Funktionen fehlt ein Sandbox-Test: ' . implode(', ', $missing));
    }
}
