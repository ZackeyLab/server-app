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
use Illuminate\Http\JsonResponse;

class ServerController extends Controller
{
    public function index(): View
    {
        $servers = Server::query()->paginate(10);

        return view('servers.index', compact('servers'));
    }

    public function show(Server $server): View
    {
        return view('servers.show', compact('server'));
    }

    public function store(StoreRequest $request) : RedirectResponse
    {
        $validated = $request->validated();
        Server::create($validated);
        return redirect()->route('servers.index')
            ->with('success', 'サーバーを作成しました。');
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

    // サーバーの接続状況を取得するAPIエンドポイント
    public function health(Server $server, ServerManagerService $manager): JsonResponse
    {
        return response()->json([
            'status' => $manager->health($server),
        ]);
    }

    public function system(Server $server, ServerManagerService $manager): JsonResponse
    {
        try {
            return response()->json(
                $manager->system($server)
            );
        } catch (ConnectionException | RequestException $e) {
            report($e);

            return response()->json([
                'message' => '接続できませんでした。',
            ], 503);
        }
    }

    public function containers(Server $server, ServerManagerService $manager): JsonResponse
    {
        try {
            $containers = collect($manager->containers($server))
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
                ->map(fn ($items) => $items->values())
                ->toArray();

            return response()->json($containers);

        } catch (ConnectionException | RequestException $e) {
            report($e);

            return response()->json([
                'message' => '接続できませんでした。',
            ], 503);
        }
    }

    public function metrics(Server $server, ServerManagerService $manager): JsonResponse
    {
        $data = $manager->status($server);

        //稼働時間
        $uptime_second = $data['system']['uptime'];
        $uptime_str = sprintf('%d d %d h %d m',
            intdiv($uptime_second, 86400),
            intdiv($uptime_second % 86400, 3600),
            intdiv($uptime_second % 3600, 60)
        );

        // CPU
        $cpu_usage = round($data['cpu']['usage'], 2);
        // Memory
        $memory_usage = $data['memory']['total'] > 0
            ? round($data['memory']['used'] / $data['memory']['total'] * 100, 2)
            : 0;
        // Disk I/O (MB/s)
        $read = round($data['storage']['read_rate'] / 1000000, 2);
        $write = round($data['storage']['write_rate'] / 1000000, 2);
        // Network (Mbps)
        $download = round($data['network']['rx_rate'] * 8 / 1000000, 2);
        $upload = round($data['network']['tx_rate'] * 8 / 1000000, 2);
        // Storage
        $storage_usage = $data['storage']['total'] > 0
            ? round($data['storage']['used'] / $data['storage']['total'] * 100, 2) : 0;

        $containers = collect($manager->containers($server));
        $running = $containers->where('state', 'running')->count();
        $total = $containers->count();

        return response()->json([
            'uptime' => $uptime_str,
            'cpu' => $cpu_usage,
            'memory' => $memory_usage,
            'read' => $read,
            'write' => $write,
            'download' => $download,
            'upload' => $upload,
            'storage' => $storage_usage,
            'containers' => [
                'running' => $running,
                'total' => $total,
            ],
        ]);
    }
}
