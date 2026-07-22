<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    /**
     * รายการเกมทั้งหมด พร้อมการค้นหาและกรอง (สาธารณะ).
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $size = $request->query('size');

        $games = Game::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('black_player', 'like', "%{$search}%")
                        ->orWhere('white_player', 'like', "%{$search}%")
                        ->orWhere('event', 'like', "%{$search}%");
                });
            })
            ->when($size, fn ($q) => $q->where('board_size', (int) $size))
            ->latest('played_on')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return view('games._results', compact('games', 'search', 'size'));
        }

        return view('games.index', compact('games', 'search', 'size'));
    }

    public function create()
    {
        return view('games.create', ['game' => new Game(['board_size' => 19, 'komi' => 6.5, 'handicap' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $game = $request->user()->games()->create($data);

        return redirect()->route('games.show', $game)
            ->with('status', 'บันทึกเกมเรียบร้อยแล้ว');
    }

    public function show(Game $game)
    {
        $game->loadMissing('user');
        $game->increment('views');

        return view('games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        $this->authorize('update', $game);

        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $this->authorize('update', $game);

        $game->update($this->validated($request));

        return redirect()->route('games.show', $game)
            ->with('status', 'แก้ไขข้อมูลเกมเรียบร้อยแล้ว');
    }

    public function destroy(Game $game)
    {
        $this->authorize('delete', $game);

        $game->delete();

        return redirect()->route('games.index')
            ->with('status', 'ลบเกมเรียบร้อยแล้ว');
    }

    /**
     * ตรวจสอบข้อมูลนำเข้า.
     */
    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'black_player' => ['required', 'string', 'max:120'],
            'black_rank' => ['nullable', 'string', 'max:20'],
            'white_player' => ['required', 'string', 'max:120'],
            'white_rank' => ['nullable', 'string', 'max:20'],
            'result' => ['nullable', 'string', 'max:40'],
            'board_size' => ['required', Rule::in([9, 13, 19])],
            'komi' => ['nullable', 'numeric', 'between:-50,150'],
            'handicap' => ['nullable', 'integer', 'between:0,9'],
            'event' => ['nullable', 'string', 'max:160'],
            'round' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:120'],
            'played_on' => ['nullable', 'date'],
            'sgf' => ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], [], [
            'title' => 'ชื่อเกม',
            'black_player' => 'ผู้เล่นดำ',
            'white_player' => 'ผู้เล่นขาว',
            'board_size' => 'ขนาดกระดาน',
        ]);
    }
}
