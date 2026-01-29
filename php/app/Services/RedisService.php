<?php

namespace App\Services;

use Predis\Client;
use Config\Redis as RedisConfig;

class RedisService
{
    protected Client $client;

    public function __construct()
    {
        $config = new RedisConfig();

        $this->client = new Client([
            'scheme'   => 'tcp',
            'host'     => $config->host,
            'port'     => $config->port,
            'password' => $config->password,
            'database' => $config->database,
            'timeout'  => $config->TTL,
        ]);
    }

    public function publish(string $channel, array $payload): void
    {
        $this->client->publish($channel, json_encode($payload));
    }

    public function set(string $key, mixed $value, int $ttl = 60): void
    {
        $this->client->setex($key, $ttl, json_encode($value));
    }

    public function get(string $key): mixed
    {
        $data = $this->client->get($key);
        return $data ? json_decode($data, true) : null;
    }
}
