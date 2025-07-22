<?php

declare(strict_types=1);

namespace Drewcauchi77\TinyPhp\Controllers;

use Drewcauchi77\TinyPhp\Services\PostsService;
use GuzzleHttp\Exception\GuzzleException;

final readonly class HomeController
{
    public function __construct(private PostsService $postsService) {}

    /**
     * @throws GuzzleException
     * @throws \JsonException
     */
    public function index(): void
    {
        $posts = $this->postsService->getPosts();

        $data = [
            'title' => 'Welcome',
            'users' => ['Alice', 'Bob', 'Charlie'],
            'posts' => $posts,
        ];

        require __DIR__.'/../../views/home.php';
    }
}