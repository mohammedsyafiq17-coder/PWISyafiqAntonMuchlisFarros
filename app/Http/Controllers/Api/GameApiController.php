<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlayerScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameApiController extends Controller
{
    // POST /api/scores — Menyimpan skor setiap kali user selesai scan di Unity
    public function storeScore(Request $request)
    {
        $validated = $request->validate([
            'player_name'     => 'required|string|max:100',
            'chapter_id'      => 'nullable|integer|min:1|max:3',
            'score'           => 'required|integer|min:0',
            'stars'           => 'nullable|integer|min:0|max:3',
            'muscles_learned' => 'nullable|integer|min:0',
        ]);

        $score = (int) $validated['score'];
        $stars = $validated['stars'] ?? ($score >= 200 ? 3 : ($score >= 100 ? 2 : 1));

        $record = PlayerScore::create([
            'player_name'     => trim($validated['player_name']),
            'chapter_id'      => $validated['chapter_id'] ?? 1,
            'score'           => $score,
            'stars'           => $stars,
            'muscles_learned' => $validated['muscles_learned'] ?? 1,
        ]);

        $ranking = PlayerScore::select('player_name', DB::raw('SUM(score) as total_score'))
            ->groupBy('player_name')
            ->orderByDesc('total_score')
            ->get();

        $rankIndex = $ranking->search(
            fn($row) => strcasecmp($row->player_name, $record->player_name) === 0
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Skor pemain berhasil disimpan ke database.',
            'rank'    => ($rankIndex !== false) ? $rankIndex + 1 : 1,
            'data'    => $record,
        ], 201);
    }

    // GET /api/player/progress?name=Anton — Sinkronisasi progres bab ke Unity
    public function playerProgress(Request $request)
    {
        $name = trim($request->query('name', 'Penjelajah'));
        $records = PlayerScore::where('player_name', $name)->get();

        $chapters = [];
        for ($i = 1; $i <= 3; $i++) {
            $bestStars = (int) $records->where('chapter_id', $i)->max('stars');
            $chapters[] = [
                'chapter_id' => $i,
                'stars'      => $bestStars,
                'completed'  => $bestStars > 0,
            ];
        }

        return response()->json([
            'status'      => 'success',
            'player_name' => $name,
            'total_score' => (int) $records->sum('score'),
            'chapters'    => $chapters,
        ]);
    }

    // GET /api/leaderboard — Mengambil daftar seluruh peringkat skor user
    public function leaderboard()
    {
        $leaders = PlayerScore::select(
                'player_name',
                DB::raw('SUM(score) as total_score'),
                DB::raw('MAX(stars) as max_stars'),
                DB::raw('SUM(muscles_learned) as total_muscles'),
                DB::raw('COUNT(id) as total_sessions')
            )
            ->groupBy('player_name')
            ->orderByDesc('total_score')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $leaders,
        ]);
    }
}