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

    public function metrics(Server $server, ServerManagerService $manager): JsonResponse
    {
        return response()->json([
            $manager->status($server)
        ]);
    }
}
