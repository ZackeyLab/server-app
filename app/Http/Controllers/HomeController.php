<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $servers = Server::all();

        return view('home', compact('servers'));
    }


}
