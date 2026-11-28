<?php

namespace App\Http\Controllers;

use App\Models\Player;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $players = Player::query()
            ->where('user_id', $user->id)
            ->with('country')
            ->withCount('tournaments')
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard', compact('user', 'players'));
    }
}
