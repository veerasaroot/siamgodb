<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Player extends Model
{
    protected $fillable = [
        'name', 'rank', 'country', 'affiliation', 'birth_year', 'bio', 'avatar_path',
    ];

    /** URL รูปโปรไฟล์ (ถ้ามี) */
    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::url($this->avatar_path) : null;
    }
}
