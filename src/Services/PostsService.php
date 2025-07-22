<?php

declare(strict_types=1);

namespace Drewcauchi77\TinyPhp\Services;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;

final readonly class PostsService
{
    public function __construct(private ClientInterface $client = new Client()) {}

    /**
     * @return list<array{userId: int, id: int, title: string, body: string}>
     * @throws GuzzleException
     * @throws JsonException
     */
    public function getPosts(): array
    {
        $response = $this->client->request('GET', 'https://jsonplaceholder.typicode.com/posts');

        /** @var list<array{userId: int, id: int, title: string, body: string}> */
        return json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
    }
}