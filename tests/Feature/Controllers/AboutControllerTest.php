<?php

declare(strict_types=1);

use Drewcauchi77\TinyPhp\Controllers\AboutController;

test('about controller can be instantiated', function (): void {
    $controller = new AboutController();

    expect($controller)->toBeInstanceOf(AboutController::class);
});

test('about controller index renders view', function (): void {
    $controller = new AboutController();

    ob_start();
    $controller->index();
    $output = ob_get_clean();

    expect($output)->toBeString();
});
