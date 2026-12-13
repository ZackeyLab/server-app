<?php

namespace App\Services;

use App\Models\Server;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ServerManagerService
{
    /**
     * Get an HTTP client configured for the given server.
     */
    private function client(Server $server): PendingRequest
    {
        return Http::baseUrl("http://{$server->host}:{$server->port}")
            ->acceptJson()
            ->withHeaders([
                'X-API-Key' => config('services.manager.api_key'),
            ])
            ->connectTimeout(1)
            ->timeout(3);
    }

    public function health(Server $server): bool
    {
        try {
            return $this->client($server)
                ->get('/health')
                ->successful();
        } catch (ConnectionException) {
            return false;
        }
    }

    public function cpu(Server $server): array
    {
        return $this->client($server)
            ->get('/api/cpu')
            ->throw()
            ->json();
    }

    public function memory(Server $server): array
    {
        return $this->client($server)
            ->get('/api/memory')
            ->throw()
            ->json();
    }

}
