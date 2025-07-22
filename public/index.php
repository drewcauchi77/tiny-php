<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

use Drewcauchi77\TinyPhp\Controllers\HomeController;
use Drewcauchi77\TinyPhp\Services\PostsService;

$controller = new HomeController(new PostsService());
$controller->index();
