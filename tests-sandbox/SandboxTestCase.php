<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use kruegge82\cargoboard\ApiException;
use kruegge82\cargoboard\Configuration;
use kruegge82\cargoboard\ObjectSerializer;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Basis für Tests, die den generierten Client gegen die Cargoboard-Sandbox ausführen.
 *
 * API-Key: Umgebungsvariable CARGOBOARD_API_KEY oder Datei tests-sandbox/.api-key
 * (steht in tests-sandbox/.gitignore). Ohne Key werden alle Tests übersprungen.
 *
 * Aufruf: vendor/bin/phpunit -c tests-sandbox/phpunit.xml --testdox
 */
abstract class SandboxTestCase extends TestCase
{
    private const SANDBOX_HOST = 'api-sandbox.cargoboard.com';
    private const MODEL_NAMESPACE = '\kruegge82\cargoboard\Model\\';

    /** @var array<int, array{request: RequestInterface, response: ?ResponseInterface}> */
    private static array $history = [];
    private static ?Client $client = null;
    private static ?Configuration $config = null;

    /** @var array<string, array<string, array<string, true>>> Hinweise des Abgleichs je Modell und Art, lassen keinen Test scheitern */
    private static array $hints = [];

    protected function setUp(): void
    {
        if (self::apiKey() === '') {
            self::markTestSkipped('Kein API-Key: CARGOBOARD_API_KEY setzen oder tests-sandbox/.api-key anlegen.');
        }
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$hints === []) {
            return;
        }
        $labels = ['unknown' => 'Felder fehlen in der Spezifikation', 'null' => 'Felder liefern null, sind aber nicht nullable'];
        $out = "\nHinweise aus " . static::class . " (kein Testfehler):\n";
        foreach (self::$hints as $model => $kinds) {
            foreach ($kinds as $kind => $paths) {
                $out .= sprintf(" - %s: %d %s: %s\n", $model, count($paths), $labels[$kind], implode(', ', array_keys($paths)));
            }
        }
        fwrite(STDOUT, $out);
        self::$hints = [];
    }

    protected static function config(): Configuration
    {
        return self::$config ??= (new Configuration())
            ->setHost('https://' . self::SANDBOX_HOST)
            ->setApiKey('X-API-KEY', self::apiKey());
    }

    protected static function client(): Client
    {
        if (self::$client === null) {
            $stack = HandlerStack::create();
            // Sicherung: Diese Tests buchen Aufträge und dürfen nie die Produktion erreichen.
            $stack->push(Middleware::mapRequest(static function (RequestInterface $request): RequestInterface {
                if ($request->getUri()->getHost() !== self::SANDBOX_HOST) {
                    throw new \LogicException('Sandbox-Tests dürfen nur ' . self::SANDBOX_HOST . ' aufrufen, nicht ' . $request->getUri()->getHost());
                }
                return $request;
            }));
            $stack->push(Middleware::history(self::$history));
            self::$client = new Client(['handler' => $stack, 'timeout' => 60]);
        }

        return self::$client;
    }

    /**
     * Baut ein Anfrage-Modell aus einem Array in der JSON-Schreibweise der API.
     * Läuft durch die Setter des Modells und prüft damit auch dessen Enums.
     */
    protected static function model(string $name, array $payload): object
    {
        return ObjectSerializer::deserialize(json_decode(json_encode($payload)), self::MODEL_NAMESPACE . $name);
    }

    /** Nächster Werktag in frühestens $daysAhead Tagen, als Y-m-d. */
    protected static function pickupDate(int $daysAhead = 10): string
    {
        $date = new \DateTimeImmutable('+' . $daysAhead . ' days');
        while ((int) $date->format('N') >= 6) {
            $date = $date->modify('+1 day');
        }

        return $date->format('Y-m-d');
    }

    /**
     * Führt einen Client-Aufruf aus und prüft die JSON-Antwort gegen die Modelle.
     *
     * @param callable(): mixed              $request  Aufruf einer API-Methode
     * @param string|array<int, string>      $expected Modellname oder Modellname je HTTP-Status
     * @param array<int, string>             $skipOn   HTTP-Status => Grund, bei dem der Test übersprungen wird
     * @param null|callable(\stdClass): void $remember bekommt die rohe Antwort vor allen Prüfungen, etwa um eine ID
     *                                                 für Folgetests zu merken, auch wenn dieser Test scheitert
     */
    protected function callJson(callable $request, string|array $expected, array $skipOn = [], ?callable $remember = null): object
    {
        [$result, $response, $error] = $this->send($request, $skipOn);

        $status = $response->getStatusCode();
        $expectedName = is_array($expected) ? ($expected[$status] ?? null) : $expected;
        self::assertNotNull($expectedName, $this->lastCall() . ': unerwarteter HTTP-Status ' . $status);
        $class = self::MODEL_NAMESPACE . $expectedName;

        $body = (string) $response->getBody();
        $json = json_decode($body);
        self::assertSame(JSON_ERROR_NONE, json_last_error(), $this->lastCall() . ': Antwort ist kein JSON: ' . substr($body, 0, 300));

        if ($remember !== null && $json instanceof \stdClass) {
            $remember($json);
        }

        $drift = SpecDrift::check($json, $class);
        foreach (['unknown', 'null'] as $kind) {
            foreach ($drift[$kind] as $path) {
                self::$hints[$expectedName][$kind][$path] = true;
            }
        }
        $problems = $drift['errors'];
        if ($error !== null) {
            $problems[] = 'Client konnte die Antwort nicht verarbeiten: ' . get_class($error) . ': ' . $error->getMessage();
        }
        if ($problems !== []) {
            self::fail(sprintf("%s → HTTP %d weicht von %s ab:\n - %s", $this->lastCall(), $status, $expectedName, implode("\n - ", $problems)));
        }
        self::assertInstanceOf($class, $result);

        return $result;
    }

    /**
     * Führt einen Client-Aufruf aus, der ein PDF liefert.
     *
     * @param callable(): mixed  $request
     * @param array<int, string> $skipOn
     */
    protected function callPdf(callable $request, array $skipOn = []): void
    {
        [$result, $response, $error] = $this->send($request, $skipOn);

        self::assertNull($error, $this->lastCall() . ': Client konnte die Antwort nicht verarbeiten: ' . ($error ? $error->getMessage() : ''));
        self::assertStringContainsString('application/pdf', $response->getHeaderLine('Content-Type'), $this->lastCall());
        self::assertStringStartsWith('%PDF-', (string) $response->getBody(), $this->lastCall() . ': Antwort ist kein PDF');
        // Die Spezifikation deklariert PDFs als string, der Client gibt deshalb den Dateiinhalt selbst zurück.
        self::assertSame((string) $response->getBody(), $result, $this->lastCall() . ': Client liefert nicht den unveränderten PDF-Inhalt');
    }

    /**
     * @param callable(): mixed  $request
     * @param array<int, string> $skipOn
     *
     * @return array{0: mixed, 1: ResponseInterface, 2: ?\Throwable}
     */
    private function send(callable $request, array $skipOn): array
    {
        $callsBefore = count(self::$history);
        $result = null;
        $error = null;

        try {
            $result = $request();
        } catch (ApiException $e) {
            if (isset($skipOn[$e->getCode()])) {
                self::markTestSkipped(sprintf('%s → HTTP %d: %s', $this->lastCall(), $e->getCode(), $skipOn[$e->getCode()]));
            }
            $responseBody = $e->getResponseBody();
            self::fail(sprintf(
                "%s → HTTP %d\n%s",
                $callsBefore < count(self::$history) ? $this->lastCall() : 'Aufruf',
                $e->getCode(),
                is_string($responseBody) ? $responseBody : (json_encode($responseBody, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: $e->getMessage())
            ));
        } catch (\InvalidArgumentException | \TypeError | \UnexpectedValueException $e) {
            // Antwort kam an, passt aber nicht zum Modell. Wird zusammen mit dem Abgleich gemeldet.
            $error = $e;
        }

        self::assertGreaterThan($callsBefore, count(self::$history), 'Es wurde keine Anfrage gesendet: ' . ($error ? $error->getMessage() : ''));
        $response = self::$history[array_key_last(self::$history)]['response'];
        self::assertNotNull($response, $this->lastCall() . ': keine Antwort erhalten');

        return [$result, $response, $error];
    }

    /** Methode und Pfad der zuletzt gesendeten Anfrage, für Fehlermeldungen. */
    private function lastCall(): string
    {
        $last = self::$history[array_key_last(self::$history)] ?? null;
        if ($last === null) {
            return 'Aufruf';
        }
        $uri = $last['request']->getUri();

        return $last['request']->getMethod() . ' ' . $uri->getPath() . ($uri->getQuery() !== '' ? '?' . urldecode($uri->getQuery()) : '');
    }

    private static function apiKey(): string
    {
        $key = getenv('CARGOBOARD_API_KEY');
        if ($key === false || trim($key) === '') {
            $file = __DIR__ . '/.api-key';
            $key = is_file($file) ? (string) file_get_contents($file) : '';
        }

        return trim($key);
    }
}
