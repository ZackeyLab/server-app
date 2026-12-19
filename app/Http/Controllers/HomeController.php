<?php

namespace App\Http\Controllers;

use App\Models\Server;
use App\Services\ServerManagerService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        Request $request,
        ServerManagerService $manager
    ): View|JsonResponse {
        if (!$request->boolean('partial')) {
            return view('home');
        }

        $servers = Server::all()->map(function ($server) use ($manager) {
            try {
                $status = $manager->status($server);
            } catch (ConnectionException | RequestException $e) {
                $status = null;
            }

            return [
                'id' => $server->id,
                'name' => $server->name,
                'status' => $status,
            ];
        });

        return response()->json($servers);
    }
}
