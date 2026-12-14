<?php

namespace App\Services;

use App\Models\Server;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ServerManagerService
{
    /**
     * HTTPクライアントの生成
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

    /**
     * 死活確認
     */
    public function health(Server $server): bool
    {
        try {
            $response = $this->client($server)->get('/health');

            return $response->successful()
                && $response->json('service') === 'server-manager'
                && $response->json('status') === 'ok';
        } catch (ConnectionException) {
            return false;
        }
    }

    /**
     * 稼働情報の取得
     */
    public function status(Server $server): array
    {
        return $this->client($server)
            ->get('/api/status')
            ->throw()
            ->json();
    }

    /**
     * 構成情報の取得
     */
    public function system(Server $server): array
    {
        return $this->client($server)
            ->get('/api/system')
            ->throw()
            ->json();
    }

    /**
     * コンテナ一覧の取得
     */
    public function containers(Server $server): array
    {
        return $this->client($server)
            ->get('/api/containers')
            ->throw()
            ->json();
    }
}
