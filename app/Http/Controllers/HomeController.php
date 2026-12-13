<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use App\Models\Server;
use Illuminate\View\View;
use App\Services\ServerManagerService;


class HomeController extends Controller
{
    public function index(Request $request, ServerManagerService $manager) :View
    {
        $servers = Server::all();
        $resources = [];

        // 接続可能なサーバーのリソース情報を取得
        foreach ($servers as $server) {

            $health = $manager->health($server);
            if (!$health) {
                $resources[$server->id] = [
                    'cpu' => null,
                    'memory' => null,
                ];
                continue;
            }

            try {
                $cpu = $manager->cpu($server);
                

                $memory = $manager->memory($server);


                $resources[$server->id] = [
                    'cpu' => $cpu,
                    'memory' => $memory,
                ];
            } catch (ConnectionException | RequestException $e) {
                dd($e->getMessage());
            }
        }

        // リソース情報を取得できたサーバーに絞り込む
        $servers = $servers->whereIn('id', array_keys($resources));

        return view(
            $request->boolean('partial')
                ? 'partials.server-resources'
                : 'home',
            compact('servers', 'resources')
        );
    }
}
