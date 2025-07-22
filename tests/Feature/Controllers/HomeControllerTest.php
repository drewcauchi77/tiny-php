<?php

declare(strict_types=1);

use Drewcauchi77\TinyPhp\Controllers\HomeController;
use Drewcauchi77\TinyPhp\Services\PostsService;

test('home controller can be instantiated', function (): void {
    $controller = new HomeController(new PostsService());

    expect($controller)->toBeInstanceOf(HomeController::class);
});

test('home controller index renders view', function (): void {
    $controller = new HomeController(new PostsService());

    ob_start();
    $controller->index();
    $output = ob_get_clean();

    expect($output)->toBeString();
});
