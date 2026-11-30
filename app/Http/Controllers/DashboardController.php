<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Player;
use App\Models\Tournament;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'players'     => Player::count(),
                'tournaments' => Tournament::count(),
                'news'        => News::count(),
                'users'       => User::count(),
                'coaches'     => User::role('coach')->count(),
                'playersRole' => User::role('player')->count(),
            ]);
        }

        if ($user->hasRole('coach')) {
            return view('cabinet.coach', [
                'players'     => Player::count(),
                'tournaments' => Tournament::count(),
                'news'        => News::count(),
                'mine'        => Player::where('user_id', $user->id)->count(),
            ]);
        }

        if ($user->hasRole('player')) {
            $players = Player::query()
                ->where('user_id', $user->id)
                ->with('country')
                ->withCount('tournaments')
                ->orderByDesc('created_at')
                ->get();

            return view('dashboard', compact('user', 'players'));
        }

        abort(403);
    }
}
