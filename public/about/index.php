<?php

declare(strict_types=1);

require __DIR__.'/../../vendor/autoload.php';

use Drewcauchi77\TinyPhp\Controllers\AboutController;

$controller = new AboutController();
$controller->index();
