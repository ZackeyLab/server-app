<?php

namespace App\Http\Controllers;

use App\Models\Server;
use App\Services\ServerManagerService;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\View\View;

class ContainerController extends Controller
{
    public function index(ServerManagerService $manager): View
    {
        $servers = Server::all();
        $containers = [];

        foreach ($servers as $server) {
            try {
                $containers[$server->id] = collect(
                    $manager->containers($server)
                )
                    ->map(function ($container) {
                        $name = ltrim($container['names'][0] ?? '', '/');
                        $project = $container['labels']['com.docker.compose.project'] ?? null;

                        return [
                            'id' => $container['id'],
                            'name' => $project
                                ? Str::after($name, $project . '-')
                                : $name,
                            'image' => $container['image'],
                            'state' => $container['state'],
                            'status' => $container['status'],
                            'project' => $project ?? 'その他',
                            'ports' => $container['ports'] ?? [],
                        ];
                    })
                    ->sortBy('name')
                    ->groupBy('project')
                    ->sortKeys()
                    ->sortByDesc(fn ($items) => $items->contains('state', 'running'))
                    ->toArray();

            } catch (ConnectionException | RequestException $e) {
                report($e);

                $containers[$server->id] = null;
            }
        }

        return view('container.index', compact(
            'servers',
            'containers',
        ));
    }
}
