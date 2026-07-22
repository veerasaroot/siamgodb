<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PlayerController extends Controller
{
    /**
     * รายชื่อนักเล่นทั้งหมด พร้อมจำนวนเกม (สาธารณะ).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $players = $this->aggregateAll();

        if ($search !== '') {
            $players = $players->filter(fn ($p) => mb_stripos($p['name'], $search) !== false);
        }

        $players = $players->sortByDesc('games')->values();

        $data = [
            'players' => $players,
            'search' => $search,
            'totalPlayers' => $players->count(),
        ];

        if ($request->ajax()) {
            return view('players._results', $data);
        }

        return view('players.index', $data);
    }

    /**
     * ค้นหาผู้เล่นที่มีอยู่ในระบบ (JSON) สำหรับ autocomplete หน้าลงเกม.
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $players = $this->aggregateAll()
            ->filter(fn ($p) => mb_stripos($p['name'], $q) !== false)
            ->sortByDesc('games')
            ->take(8)
            ->map(fn ($p) => [
                'name' => $p['name'],
                'rank' => $p['rank'],
                'games' => $p['games'],
            ])
            ->values();

        return response()->json($players);
    }

    /**
     * โปรไฟล์นักเล่นรายบุคคล พร้อมสถิติและรายการเกม.
     */
    public function show(string $name)
    {
        $games = Game::query()
            ->where('black_player', $name)
            ->orWhere('white_player', $name)
            ->with('user')
            ->latest('played_on')
            ->latest('id')
            ->get();

        abort_if($games->isEmpty(), 404);

        return view('players.show', [
            'name' => $name,
            'games' => $games,
            'stats' => $this->statsFor($games, $name),
            'opponents' => $this->opponentsOf($games, $name),
        ]);
    }

    /**
     * สรุปสถิติของนักเล่นหนึ่งคนจากชุดเกมที่เกี่ยวข้อง.
     */
    protected function statsFor(Collection $games, string $name): array
    {
        $wins = $losses = $asBlack = $asWhite = 0;
        $ranks = [];

        foreach ($games as $g) {
            $isBlack = $g->black_player === $name;
            $isWhite = $g->white_player === $name;

            if ($isBlack) { $asBlack++; if ($g->black_rank) $ranks[] = $g->black_rank; }
            if ($isWhite) { $asWhite++; if ($g->white_rank) $ranks[] = $g->white_rank; }

            $r = strtoupper((string) $g->result);
            $blackWon = str_starts_with($r, 'B+');
            $whiteWon = str_starts_with($r, 'W+');

            if (($isBlack && $blackWon) || ($isWhite && $whiteWon)) {
                $wins++;
            } elseif (($isBlack && $whiteWon) || ($isWhite && $blackWon)) {
                $losses++;
            }
        }

        $decided = $wins + $losses;

        return [
            'total' => $games->count(),
            'wins' => $wins,
            'losses' => $losses,
            'asBlack' => $asBlack,
            'asWhite' => $asWhite,
            'winRate' => $decided > 0 ? round($wins / $decided * 100) : null,
            'rank' => $this->mostCommon($ranks),
        ];
    }

    /**
     * คู่แข่งที่พบบ่อยของนักเล่น (สูงสุด 5 คน).
     */
    protected function opponentsOf(Collection $games, string $name): array
    {
        $counts = [];
        foreach ($games as $g) {
            $opp = $g->black_player === $name ? $g->white_player : $g->black_player;
            if ($opp === $name) continue;
            $counts[$opp] = ($counts[$opp] ?? 0) + 1;
        }
        arsort($counts);

        return array_slice($counts, 0, 5, true);
    }

    /**
     * รวบรวมสถิติของนักเล่นทุกคนในระบบ.
     */
    protected function aggregateAll(): Collection
    {
        $players = [];

        Game::query()
            ->get(['black_player', 'black_rank', 'white_player', 'white_rank', 'result'])
            ->each(function ($g) use (&$players) {
                $r = strtoupper((string) $g->result);
                $blackWon = str_starts_with($r, 'B+');
                $whiteWon = str_starts_with($r, 'W+');

                foreach ([
                    [$g->black_player, $g->black_rank, $blackWon, $whiteWon],
                    [$g->white_player, $g->white_rank, $whiteWon, $blackWon],
                ] as [$pname, $rank, $won, $lost]) {
                    if (blank($pname)) continue;
                    $p = $players[$pname] ??= ['name' => $pname, 'games' => 0, 'wins' => 0, 'ranks' => []];
                    $p['games']++;
                    if ($won) $p['wins']++;
                    if ($rank) $p['ranks'][] = $rank;
                    $players[$pname] = $p;
                }
            });

        return collect($players)->map(function ($p) {
            $p['rank'] = $this->mostCommon($p['ranks']);
            unset($p['ranks']);
            return $p;
        })->values();
    }

    /** ค่าที่พบบ่อยที่สุดในอาเรย์ (สำหรับหาเรตติ้งตัวแทน) */
    protected function mostCommon(array $items): ?string
    {
        if (empty($items)) return null;
        $counts = array_count_values($items);
        arsort($counts);

        return (string) array_key_first($counts);
    }
}
