<?php

namespace App\Http\Controllers;

use App\Models\PlayerScore;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $leaderboard = PlayerScore::select(
                'player_name',
                DB::raw('SUM(score) as total_score'),
                DB::raw('MAX(stars) as best_stars'),
                DB::raw('SUM(muscles_learned) as total_muscles'),
                DB::raw('COUNT(id) as sessions_played')
            )
            ->groupBy('player_name')
            ->orderByDesc('total_score')
            ->get();

        $recentHistories = PlayerScore::latest()->take(12)->get();

        $stats = [
            'total_players'  => PlayerScore::distinct('player_name')->count('player_name'),
            'total_sessions' => PlayerScore::count(),
            'highest_score'  => (int) ($leaderboard->first()->total_score ?? 0),
        ];

        return view('welcome', compact('leaderboard', 'recentHistories', 'stats'));
    }
}