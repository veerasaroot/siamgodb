<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::firstOrCreate(
            ['email' => 'demo@siamgo.test'],
            ['name' => 'ทีมงาน SiamGoDB', 'password' => Hash::make('password')]
        );

        $somchai = User::firstOrCreate(
            ['email' => 'somchai@siamgo.test'],
            ['name' => 'สมชาย รักหมากล้อม', 'password' => Hash::make('password')]
        );

        $games = [
            [
                'user_id' => $demo->id,
                'title' => 'รอบชิงชนะเลิศ ชิงแชมป์หมากล้อมประเทศไทย 2567',
                'black_player' => 'ธนกร วงศ์สว่าง', 'black_rank' => '6d',
                'white_player' => 'ปิยะพงษ์ ศรีสุข', 'white_rank' => '5d',
                'result' => 'B+R', 'board_size' => 19, 'komi' => 6.5, 'handicap' => 0,
                'event' => 'ชิงแชมป์หมากล้อมประเทศไทย', 'round' => 'รอบชิงชนะเลิศ',
                'location' => 'กรุงเทพมหานคร', 'played_on' => '2024-08-17',
                'sgf' => '(;GM[1]FF[4]SZ[19]KM[6.5]PB[ธนกร วงศ์สว่าง]PW[ปิยะพงษ์ ศรีสุข]RE[B+R]'
                    .';B[pd];W[dp];B[pp];W[dd];B[fq];W[cn];B[jp];W[qn];B[ql];W[qq];B[pq];W[qp]'
                    .';B[po];W[rn];B[qf]C[ดำวางแผนสร้างกรอบทางขวา];W[nc];B[pb];W[qc];B[qd];W[jc])',
                'description' => "เกมสำคัญในรอบชิงชนะเลิศ ทั้งสองฝ่ายเลือกเปิดหมากแบบมาตรฐาน\nดำเลือกกลยุทธ์สร้างอิทธิพลด้านขวาของกระดาน ก่อนบุกเข้ากลางกระดานในช่วงกลางเกม",
            ],
            [
                'user_id' => $somchai->id,
                'title' => 'เกมกระดาน 9x9 ฝึกซ้อม — เปิดโจ่งกลาง',
                'black_player' => 'สมชาย รักหมากล้อม', 'black_rank' => '2k',
                'white_player' => 'AI ฝึกซ้อม', 'white_rank' => '1d',
                'result' => 'W+5.5', 'board_size' => 9, 'komi' => 5.5, 'handicap' => 0,
                'event' => 'ซ้อมส่วนตัว', 'played_on' => '2025-01-12',
                'sgf' => '(;GM[1]FF[4]SZ[9]KM[5.5]RE[W+5.5]'
                    .';B[ee];W[cc];B[gg];W[cg];B[gc];W[ge];B[fe];W[gd];B[fd];W[gf];B[ff];W[hg]'
                    .';B[gh];W[hh];B[eg];W[ch];B[eh])',
                'description' => 'เกมฝึกซ้อมบนกระดาน 9x9 เหมาะสำหรับผู้เริ่มต้นในการเรียนรู้การต่อสู้ระยะประชิด',
            ],
            [
                'user_id' => $somchai->id,
                'title' => 'มิตรภาพนัดพิเศษ ไทย–ญี่ปุ่น',
                'black_player' => 'Kenji Yamamoto', 'black_rank' => '4d',
                'white_player' => 'วีรภัทร ทองดี', 'white_rank' => '4d',
                'result' => 'W+2.5', 'board_size' => 19, 'komi' => 6.5, 'handicap' => 0,
                'event' => 'Friendship Match', 'round' => 'นัดที่ 1',
                'location' => 'เชียงใหม่', 'played_on' => '2025-03-02',
                'sgf' => '(;GM[1]FF[4]SZ[19]KM[6.5]RE[W+2.5]'
                    .';B[qd];W[dd];B[pq];W[dp];B[oc];W[qo];B[qp];W[po];B[np];W[qj];B[cf];W[fd]'
                    .';B[dj];W[cc];B[cn];W[cl])',
                'description' => 'เกมกระชับมิตรระหว่างนักหมากล้อมไทยและญี่ปุ่น จบลงด้วยผลต่างเพียง 2.5 แต้ม',
            ],
            [
                'user_id' => $demo->id,
                'title' => 'รอบรองชนะเลิศ เยาวชนหมากล้อมชิงแชมป์',
                'black_player' => 'ณัฐวุฒิ พงศ์พัฒน์', 'black_rank' => '3d',
                'white_player' => 'กิตติพงษ์ ใจงาม', 'white_rank' => '3d',
                'result' => 'B+7.5', 'board_size' => 19, 'komi' => 6.5, 'handicap' => 0,
                'event' => 'เยาวชนหมากล้อมชิงแชมป์', 'round' => 'รอบรองชนะเลิศ',
                'location' => 'ขอนแก่น', 'played_on' => '2025-05-25',
                'sgf' => '(;GM[1]FF[4]SZ[19]KM[6.5]RE[B+7.5]'
                    .';B[pd];W[dd];B[dp];W[pp];B[nq];W[qn];B[pr];W[qq];B[cf];W[fc];B[bd];W[cc]'
                    .';B[ci];W[nc];B[qf];W[pb])',
                'description' => 'ผู้เล่นดำเก็บดินแดนได้อย่างมั่นคง ชนะไปด้วยผลต่าง 7.5 แต้ม',
            ],
        ];

        foreach ($games as $g) {
            Game::create($g);
        }
    }
}
