<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Redis extends BaseConfig
{
    public string $host;
    public int $port;
    public ?string $password;
    public int $database;
    public int $TTL;

    public function __construct()
    {
        $this->host = env('REDIS_HOST', '127.0.0.1');
        $this->port = (int) env('REDIS_PORT', 6379);
        $this->password = env('REDIS_PASSWORD') !== 'null'
            ? env('REDIS_PASSWORD')
            : null;
        $this->database = (int) env('REDIS_DATABASE', 0);
        $this->TTL = (int) env('REDIS_TTL', 3600);
    }
}
