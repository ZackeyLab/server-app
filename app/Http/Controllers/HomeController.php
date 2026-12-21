<?php

namespace App\Http\Controllers;

use App\Models\Server;
use App\Services\ServerManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $servers = Server::all();

        return view('home', compact('servers'));
    }

    public function metrics(Server $server, ServerManagerService $manager): array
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

        // Storage
        $storage_usage = $data['storage']['total'] > 0
            ? round($data['storage']['used'] / $data['storage']['total'] * 100, 2)
            : 0;

        // Network (Mbps)
        $download = round($data['network']['rx_rate'] * 8 / 1000000, 2);
        $upload = round($data['network']['tx_rate'] * 8 / 1000000, 2);

        return [
            'uptime' => $uptime_str,
            'cpu' => $cpu_usage,
            'memory' => $memory_usage,
            'storage' => $storage_usage,
            'download' => $download,
            'upload' => $upload,
        ];
    }
}
