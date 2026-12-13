<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\Support\Str;
use App\Services\ServerManagerService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, ServerManagerService $manager): View
    {
        $servers = Server::all();
        $resources = [];

        // 接続可能なサーバーのリソース情報を取得
        foreach ($servers as $server) {

            if (!$manager->health($server)) {
                continue;
            }

            try {
                $resources[$server->id] = [
                    'cpu' => $manager->cpu($server),
                    'memory' => $manager->memory($server),
                    'storage' => $manager->storage($server),
                    'containers' => collect($manager->containers($server))
                        ->where('state', 'running')
                        ->map(function ($container) {
                            $name = ltrim($container['names'][0], '/');
                            $project = $container['labels']['com.docker.compose.project'] ?? null;

                            return [
                                'id' => $container['id'],
                                'name' => $project
                                    ? Str::after($name, $project . '-')
                                    : $name,
                                'image' => $container['image'],
                                'state' => $container['state'],
                                'project' => $project ?? 'その他',
                                'ports' => $container['ports'] ?? [],
                            ];
                        })
                        ->sortBy('name')
                        ->groupBy('project')
                        ->sortKeys()
                        ->toArray(),
                ];
            } catch (ConnectionException | RequestException $e) {
                report($e);
                continue;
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