<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
                'avatar' => $p['avatar'] ?? null,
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
            'profile' => Player::firstWhere('name', $name),
        ]);
    }

    /**
     * ฟอร์มแก้ไขข้อมูลนักเล่น (ต้องเข้าสู่ระบบ).
     */
    public function editProfile(string $name)
    {
        $games = Game::where('black_player', $name)->orWhere('white_player', $name)->get();
        abort_if($games->isEmpty(), 404);

        $player = Player::firstOrNew(['name' => $name]);
        if (blank($player->rank)) {
            $player->rank = $this->statsFor($games, $name)['rank'];
        }

        return view('players.edit', ['player' => $player, 'name' => $name]);
    }

    /**
     * บันทึกข้อมูลนักเล่น — รองรับอัปโหลดรูป และเปลี่ยนชื่อ (อัปเดตในทุกเกมด้วย).
     */
    public function updateProfile(Request $request, string $name)
    {
        abort_unless(
            Game::where('black_player', $name)->orWhere('white_player', $name)->exists(),
            404
        );

        $player = Player::firstOrNew(['name' => $name]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('players', 'name')->ignore($player->id)],
            'rank' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:60'],
            'affiliation' => ['nullable', 'string', 'max:120'],
            'birth_year' => ['nullable', 'integer', 'between:1900,'.date('Y')],
            'bio' => ['nullable', 'string', 'max:3000'],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'name' => 'ชื่อ', 'avatar' => 'รูปโปรไฟล์', 'birth_year' => 'ปีเกิด',
        ]);

        // รูปโปรไฟล์
        if ($request->hasFile('avatar')) {
            if ($player->avatar_path) {
                Storage::disk('public')->delete($player->avatar_path);
            }
            $player->avatar_path = $request->file('avatar')->store('players', 'public');
        } elseif ($request->boolean('remove_avatar') && $player->avatar_path) {
            Storage::disk('public')->delete($player->avatar_path);
            $player->avatar_path = null;
        }

        $newName = trim($data['name']);
        $oldName = $name;

        $player->fill([
            'name' => $newName,
            'rank' => $data['rank'] ?? null,
            'country' => $data['country'] ?? null,
            'affiliation' => $data['affiliation'] ?? null,
            'birth_year' => $data['birth_year'] ?? null,
            'bio' => $data['bio'] ?? null,
        ])->save();

        // เปลี่ยนชื่อ → อัปเดตในทุกเกมเพื่อคงการเชื่อมโยงสถิติ
        if ($newName !== $oldName) {
            Game::where('black_player', $oldName)->update(['black_player' => $newName]);
            Game::where('white_player', $oldName)->update(['white_player' => $newName]);
        }

        return redirect()->route('players.show', $newName)
            ->with('status', 'อัปเดตข้อมูลนักเล่นเรียบร้อยแล้ว');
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

        $profiles = Player::all()->keyBy('name');

        return collect($players)->map(function ($p) use ($profiles) {
            $p['rank'] = $this->mostCommon($p['ranks']);
            unset($p['ranks']);

            $prof = $profiles->get($p['name']);
            $p['rank'] = $prof && $prof->rank ? $prof->rank : $p['rank']; // ระดับที่ตั้งเองมาก่อน
            $p['avatar'] = $prof ? $prof->avatarUrl() : null;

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
