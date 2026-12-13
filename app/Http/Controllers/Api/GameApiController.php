<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlayerScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameApiController extends Controller
{
    // GET /api/stories — Mengembalikan daftar bab buku sesuai format StoryDto di Unity
    public function stories()
    {
        $stories = [
            [
                'id'         => 'bab-1',
                'title'      => 'Bab 1: Otot Bisep & Trisep',
                'synopsis'   => 'Pelajari cara kerja otot lengan atas saat menekuk siku dan mengangkat barang!',
                'origin'     => 'Lengan Atas',
                'markerCode' => 'MARK_BISEP_TRISEP',
                'maxPoints'  => 300,
            ],
            [
                'id'         => 'bab-2',
                'title'      => 'Bab 2: Otot Paha & Kaki',
                'synopsis'   => 'Temukan rahasia kekuatan otot paha dan betis yang membuat kita bisa berlari kencang!',
                'origin'     => 'Tungkai & Kaki',
                'markerCode' => 'MARK_PAHA_KAKI',
                'maxPoints'  => 300,
            ],
            [
                'id'         => 'bab-3',
                'title'      => 'Bab 3: Di Balik Setiap Gerakan',
                'synopsis'   => 'Kenali kerja sama seluruh otot tubuh Raka & Naya dalam aktivitas sehari-hari!',
                'origin'     => 'Seluruh Tubuh',
                'markerCode' => 'MARK_GERAKAN_TUBUH',
                'maxPoints'  => 300,
            ],
        ];

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar cerita berhasil dimuat.',
            'data'    => $stories,
        ]);
    }

    // POST /api/scores — Menerima ScoreSubmission dari Unity (camelCase)
    public function storeScore(Request $request)
    {
        $playerName = trim((string) ($request->input('playerName') ?? $request->input('player_name') ?? 'Penjelajah'));
        if ($playerName === '') {
            $playerName = 'Penjelajah';
        }

        // Ambil chapter_id dari storyId ("bab-1" -> 1, "bab-2" -> 2, dst.)
        $rawStoryId = (string) ($request->input('storyId') ?? $request->input('chapter_id') ?? '1');
        preg_match('/\d+/', $rawStoryId, $matches);
        $chapterId = isset($matches[0]) ? max(1, min(3, (int) $matches[0])) : 1;

        $points = (int) ($request->input('points') ?? $request->input('score') ?? 0);
        $objectives = (int) ($request->input('objectivesCompleted') ?? $request->input('muscles_learned') ?? 1);
        $stars = $request->has('stars')
            ? (int) $request->input('stars')
            : ($points >= 200 ? 3 : ($points >= 100 ? 2 : 1));

        $record = PlayerScore::create([
            'player_name'     => $playerName,
            'chapter_id'      => $chapterId,
            'score'           => max(0, $points),
            'stars'           => max(0, min(3, $stars)),
            'muscles_learned' => max(0, $objectives),
        ]);

        // Hitung total poin kumulatif & peringkat pemain
        $ranking = PlayerScore::select('player_name', DB::raw('SUM(score) as total_score'))
            ->groupBy('player_name')
            ->orderByDesc('total_score')
            ->get();

        $playerRow = $ranking->first(fn($row) => strcasecmp($row->player_name, $record->player_name) === 0);
        $rankIndex = $ranking->search(fn($row) => strcasecmp($row->player_name, $record->player_name) === 0);

        // Format balasan sesuai ScoreResponse di Unity (status, message, totalPoints, rank)
        return response()->json([
            'status'      => 'success',
            'message'     => 'Skor berhasil disimpan ke server!',
            'totalPoints' => (int) ($playerRow->total_score ?? $record->score),
            'rank'        => ($rankIndex !== false) ? $rankIndex + 1 : 1,
        ], 201);
    }

    // GET /api/player/progress?name=...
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

    // GET /api/leaderboard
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