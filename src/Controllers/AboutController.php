<?php

declare(strict_types=1);

namespace Drewcauchi77\TinyPhp\Controllers;

final class AboutController
{
    public function index(): void
    {
        $data = [
            'title' => 'About',
        ];

        require __DIR__.'/../../views/about.php';
    }
}
