<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\Player;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * ตัวอย่างการใช้งาน:
 *   php artisan players:backfill                 # สร้างโปรไฟล์ให้ผู้เล่นที่ยังไม่มี
 *   php artisan players:backfill --update-rank   # เติมระดับให้ผู้เล่นเดิมที่ยังไม่ได้ตั้งระดับด้วย
 *   php artisan players:backfill --dry-run       # ทดลองดูผลโดยยังไม่บันทึก
 */
#[Signature('players:backfill {--update-rank : เติมระดับฝีมือให้ผู้เล่นเดิมที่ยังไม่มีระดับ} {--dry-run : แสดงผลลัพธ์โดยไม่บันทึกลงฐานข้อมูล}')]
#[Description('ย้ายชื่อผู้เล่นจากตาราง games ไปสร้างโปรไฟล์ในตาราง players (รันซ้ำได้อย่างปลอดภัย)')]
class BackfillPlayers extends Command
{
    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $updateRank = (bool) $this->option('update-rank');

        // 1) รวบรวมชื่อผู้เล่นทั้งหมด (ทั้งฝ่ายดำและขาว) พร้อมระดับที่พบ
        $names = [];        // name => true
        $ranksByName = [];  // name => [rank, ...]

        Game::query()
            ->select('black_player', 'black_rank', 'white_player', 'white_rank')
            ->orderBy('id')
            ->chunk(500, function ($games) use (&$names, &$ranksByName) {
                foreach ($games as $g) {
                    foreach ([[$g->black_player, $g->black_rank], [$g->white_player, $g->white_rank]] as [$name, $rank]) {
                        $name = trim((string) $name);
                        if ($name === '') {
                            continue;
                        }
                        $names[$name] = true;
                        if (! empty($rank)) {
                            $ranksByName[$name][] = $rank;
                        }
                    }
                }
            });

        if (empty($names)) {
            $this->warn('ไม่พบชื่อผู้เล่นในตาราง games — ยังไม่มีข้อมูลให้ย้าย');

            return self::SUCCESS;
        }

        $this->info('พบผู้เล่นทั้งหมด '.count($names).' คนจากตาราง games');
        if ($dry) {
            $this->comment('** โหมดทดลอง (dry-run) — จะไม่บันทึกอะไรลงฐานข้อมูล **');
        }

        $created = $updated = $skipped = 0;

        foreach (array_keys($names) as $name) {
            $rank = $this->mostCommon($ranksByName[$name] ?? []);
            $player = Player::firstOrNew(['name' => $name]);

            if (! $player->exists) {
                // สร้างโปรไฟล์ใหม่
                if (! $dry) {
                    $player->rank = $rank;
                    $player->save();
                }
                $created++;
                $this->line("  + สร้าง: {$name}".($rank ? " (ระดับ {$rank})" : ''));
            } elseif ($updateRank && blank($player->rank) && $rank) {
                // เติมระดับให้ผู้เล่นเดิมที่ยังไม่มีระดับ
                if (! $dry) {
                    $player->rank = $rank;
                    $player->save();
                }
                $updated++;
                $this->line("  ~ เติมระดับ: {$name} -> {$rank}");
            } else {
                $skipped++;
            }
        }

        $this->newLine();
        $this->info("สร้างโปรไฟล์ใหม่ : {$created}");
        if ($updateRank) {
            $this->info("เติมระดับให้เดิม : {$updated}");
        }
        $this->line("ข้าม (มีอยู่แล้ว): {$skipped}");
        $this->info($dry ? 'ทดลองเสร็จสิ้น (ยังไม่บันทึก)' : 'ย้ายข้อมูลเสร็จสิ้น ✔');

        return self::SUCCESS;
    }

    /** หาค่าระดับที่พบบ่อยที่สุด เพื่อใช้เป็นระดับตัวแทน */
    protected function mostCommon(array $items): ?string
    {
        if (empty($items)) {
            return null;
        }
        $counts = array_count_values($items);
        arsort($counts);

        return (string) array_key_first($counts);
    }
}
