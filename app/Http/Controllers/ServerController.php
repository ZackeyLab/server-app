<?php

namespace App\Http\Controllers;
use App\Http\Requests\Server\StoreRequest;
use App\Http\Requests\Server\UpdateRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Server;
use App\Services\ServerManagerService;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectionException;
use GuzzleHttp\Exception\RequestException;

class ServerController extends Controller
{
    public function index(ServerManagerService $manager) : View
    {
        $servers = Server::all();
        // サーバーのステータスを取得
        $statuses = $servers->mapWithKeys(fn ($server) => [
            $server->id => $manager->health($server),
        ]);
        return view('servers.index', compact('servers', 'statuses'));
    }

    public function show(Server $server, ServerManagerService $manager): View
    {
        $resources = [
            'system' => null,
            'cpu' => null,
            'memory' => null,
            'swap' => null,
            'storage' => null,
            'containers' => [],
        ];

        // システム構成情報を取得
        try {
            $resources = array_replace(
                $resources,
                $manager->system($server),
            );
        } catch (ConnectionException | RequestException $e) {
            report($e);
        }

        // コンテナ情報を取得
        try {
            $resources['containers'] = collect($manager->containers($server))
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
                ->toArray();
        } catch (ConnectionException | RequestException $e) {
            report($e);
        }

        // 接続状況を取得
        $status = $manager->health($server);

        return view('servers.show', compact(
            'server',
            'resources',
            'status',
        ));
    }

    public function create() : View
    {
        return view('servers.create');
    }

    public function store(StoreRequest $request) : RedirectResponse
    {
        $validated = $request->validated();
        Server::create($validated);
        return redirect()->route('servers.index')
            ->with('success', 'サーバーを作成しました。');
    }

    public function edit(Server $server) : View
    {
        return view('servers.edit', compact('server'));
    }

    public function update(UpdateRequest $request, Server $server) : RedirectResponse
    {
        $validated = $request->validated();
        $server->update($validated);
        return redirect()->route('servers.show', $server)
            ->with('success', 'サーバーを更新しました。');
    }

    public function destroy(Server $server) : RedirectResponse
    {
        $server->delete();
        return redirect()->route('servers.index')
            ->with('success', 'サーバーを削除しました。');
    }

}
