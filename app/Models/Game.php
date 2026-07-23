<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'black_player', 'black_rank', 'white_player', 'white_rank',
        'result', 'board_size', 'komi', 'handicap', 'event', 'round',
        'location', 'played_on', 'sgf', 'description',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'played_on' => 'date',
            'komi' => 'decimal:1',
        ];
    }

    protected static function booted(): void
    {
        // ตั้ง slug ชั่วคราวที่ไม่ซ้ำก่อนบันทึก (กันคอลัมน์ unique ว่าง)
        static::creating(function (Game $game) {
            if (blank($game->slug)) {
                $game->slug = 'g-'.Str::lower(Str::random(12));
            }
        });

        // เมื่อได้ id แล้ว จึงสร้าง slug ที่อ่านง่ายและไม่ซ้ำ เช่น 12-thailand-open
        // ภาษาไทยจะถอดเป็นละตินไม่ได้ จึงใช้แค่ id ซึ่งสั้นและคงที่
        static::created(function (Game $game) {
            $base = Str::slug($game->title);
            $slug = $base !== '' ? $game->id.'-'.Str::limit($base, 60, '') : (string) $game->id;

            if ($game->slug !== $slug) {
                $game->slug = $slug;
                $game->saveQuietly();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** ป้ายผลการแข่งขันแบบอ่านง่าย */
    public function winnerLabel(): string
    {
        $r = strtoupper(trim((string) $this->result));
        if (str_starts_with($r, 'B+')) {
            return 'ดำชนะ';
        }
        if (str_starts_with($r, 'W+')) {
            return 'ขาวชนะ';
        }

        return $this->result ?: 'ไม่ระบุ';
    }
}
