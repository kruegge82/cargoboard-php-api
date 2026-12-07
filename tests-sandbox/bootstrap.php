<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// Die Hilfsklassen liegen bewusst außerhalb von composer.json: Der Generator überschreibt
// composer.json bei jedem Lauf, und generate.sh löscht das Verzeichnis test/.
require __DIR__ . '/SpecDrift.php';
require __DIR__ . '/Shipment.php';
require __DIR__ . '/SandboxTestCase.php';
