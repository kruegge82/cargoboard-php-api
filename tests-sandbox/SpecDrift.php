<?php

declare(strict_types=1);

namespace kruegge82\cargoboard\SandboxTest;

/**
 * Vergleicht eine rohe JSON-Antwort der API mit den generierten Modellklassen
 * und meldet jede Abweichung.
 *
 * Fehler (errors): unbekannte Enum-Werte, falsche Typen und fehlende Pflichtfelder.
 * Daran bricht der Client ab oder er liefert ein leeres Modell.
 *
 * Hinweise, an denen der Client nicht scheitert:
 * - unknown: Felder der Antwort, die in der Spezifikation fehlen. Der Client verwirft sie.
 *   Die API liefert viele interne Felder (id, sequence, …), deshalb kein Testfehler.
 * - null: null in einem Feld, das nicht als nullable deklariert ist. Der Client liefert null.
 *
 * Der Vergleich läuft unabhängig vom Deserialisierer, damit eine Antwort alle
 * Abweichungen auf einmal liefert und nicht bei der ersten abbricht.
 */
final class SpecDrift
{
    private const SCALAR_CHECKS = [
        'string' => 'is_string',
        'bool' => 'is_bool',
        'boolean' => 'is_bool',
        'int' => 'is_int',
        'integer' => 'is_int',
    ];

    /** @var array<string, string> Meldung je Fundstelle, Array-Indizes zusammengefasst */
    private array $errors = [];

    /** @var array<string, true> Pfade ohne Array-Indizes */
    private array $unknown = [];

    /** @var array<string, true> Pfade ohne Array-Indizes */
    private array $null = [];

    /**
     * @param mixed  $json mit json_decode() ohne assoc dekodierte Antwort
     * @param string $type Typ wie in openAPITypes(), z. B. '\…\Model\ResponseGetOrder'
     *
     * @return array{errors: string[], unknown: string[], null: string[]}
     */
    public static function check(mixed $json, string $type): array
    {
        $drift = new self();
        $drift->walk($json, $type, '$');

        return [
            'errors' => array_values($drift->errors),
            'unknown' => array_keys($drift->unknown),
            'null' => array_keys($drift->null),
        ];
    }

    private function walk(mixed $value, string $type, string $path): void
    {
        if (str_ends_with($type, '[]')) {
            if (!is_array($value)) {
                $this->report($path, 'Liste erwartet, erhalten: ' . get_debug_type($value));
                return;
            }
            foreach ($value as $i => $item) {
                $this->walk($item, substr($type, 0, -2), $path . '[' . $i . ']');
            }
            return;
        }

        if (preg_match('/^array<[^,]+,(.+)>$/', $type, $m)) {
            foreach ((array) $value as $key => $item) {
                $this->walk($item, trim($m[1]), $path . '.' . $key);
            }
            return;
        }

        if (class_exists($type) && method_exists($type, 'openAPITypes')) {
            $this->walkModel($value, $type, $path);
            return;
        }

        $this->checkScalar($value, $type, $path);
    }

    private function walkModel(mixed $value, string $class, string $path): void
    {
        if (!$value instanceof \stdClass) {
            $this->report($path, 'Objekt erwartet, erhalten: ' . get_debug_type($value));
            return;
        }

        $jsonNames = $class::attributeMap();
        $types = $class::openAPITypes();
        $getters = $class::getters();
        $required = self::requiredProperties($class);
        $model = new $class();

        foreach (array_diff(array_keys(get_object_vars($value)), $jsonNames) as $unknown) {
            $this->unknown[self::withoutIndices($path . '.' . $unknown)] = true;
        }

        foreach ($jsonNames as $property => $jsonName) {
            $propertyPath = $path . '.' . $jsonName;

            if (!property_exists($value, $jsonName)) {
                if (in_array($property, $required, true)) {
                    $this->report($propertyPath, 'Pflichtfeld fehlt in der Antwort');
                }
                continue;
            }

            $item = $value->{$jsonName};
            if ($item === null) {
                if (!$class::isNullable($property)) {
                    $this->null[self::withoutIndices($propertyPath)] = true;
                }
                continue;
            }

            $allowableValues = $getters[$property] . 'AllowableValues';
            if (method_exists($model, $allowableValues)) {
                foreach ((array) $item as $enumValue) {
                    if (!in_array($enumValue, $model->{$allowableValues}(), true)) {
                        $this->report($propertyPath, 'Enum-Wert fehlt in der Spezifikation: ' . self::preview($enumValue));
                    }
                }
            }

            $this->walk($item, $types[$property], $propertyPath);
        }
    }

    private function checkScalar(mixed $value, string $type, string $path): void
    {
        if (isset(self::SCALAR_CHECKS[$type])) {
            $ok = (self::SCALAR_CHECKS[$type])($value);
        } elseif (in_array($type, ['float', 'number', 'double'], true)) {
            $ok = is_int($value) || is_float($value);
        } elseif ($type === '\DateTime') {
            $ok = is_string($value) && strtotime($value) !== false;
        } else {
            return; // mixed, object, array, \SplFileObject: nichts zu prüfen
        }

        if (!$ok) {
            $this->report($path, sprintf('Typ %s erwartet, erhalten: %s (%s)', $type, get_debug_type($value), self::preview($value)));
        }
    }

    /**
     * Pflichtfelder eines Modells. Der Generator legt sie nicht als Liste ab,
     * meldet sie aber an einer leeren Instanz als "can't be null".
     *
     * @return string[]
     */
    private static function requiredProperties(string $class): array
    {
        $required = [];
        foreach ((new $class())->listInvalidProperties() as $message) {
            if (preg_match("/^'([^']+)' can't be null$/", $message, $m)) {
                $required[] = $m[1];
            }
        }

        return $required;
    }

    private function report(string $path, string $message): void
    {
        // Gleiche Abweichung in vielen Listeneinträgen nur einmal melden.
        $this->errors[self::withoutIndices($path) . ' ' . $message] ??= $path . ': ' . $message;
    }

    private static function withoutIndices(string $path): string
    {
        return preg_replace('/\[\d+\]/', '[]', $path);
    }

    private static function preview(mixed $value): string
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return mb_strlen($json) > 80 ? mb_substr($json, 0, 80) . '…' : $json;
    }
}
