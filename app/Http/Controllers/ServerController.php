<?php

namespace App\Http\Controllers;
use App\Http\Requests\Server\StoreRequest;
use App\Http\Requests\Server\UpdateRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Server;
use App\Services\ServerManagerService;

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
        return redirect()->route('servers.index')
            ->with('success', 'サーバーを更新しました。');
    }

    public function destroy(Server $server) : RedirectResponse
    {
        $server->delete();
        return redirect()->route('servers.index')
            ->with('success', 'サーバーを削除しました。');
    }

}
