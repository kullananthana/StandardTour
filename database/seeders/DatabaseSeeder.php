<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $thailandId = DB::table('countries')->insertGetId([
            'name' => 'Thailand',
            'code' => 'TH',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $japanId = DB::table('countries')->insertGetId([
            'name' => 'Japan',
            'code' => 'JP',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $koreaId = DB::table('countries')->insertGetId([
            'name' => 'South Korea',
            'code' => 'KR',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tokyoTourId = DB::table('tours')->insertGetId([
            'country_id' => $japanId,
            'title' => 'Tokyo Sakura Festival 6D5N',
            'cover_image' => 'images/tours/japan-sakura.jpg',
            'banner_image' => 'images/tours/japan-sakura-banner.jpg',
            'airline' => 'Thai Airways',
            'duration' => '6 วัน 5 คืน',
            'price' => 45900,
            'program_pdf' => 'programs/tokyo_sakura.pdf',
            'description' => 'เที่ยวชมซากุระสุดอลังการ ช้อปปิ้งย่านชินจูกุ และสัมผัสวัฒนธรรมญี่ปุ่น',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $seoulTourId = DB::table('tours')->insertGetId([
            'country_id' => $koreaId,
            'title' => 'Seoul Autumn Leaves 5D4N',
            'cover_image' => 'images/tours/korea-autumn.jpg',
            'banner_image' => 'images/tours/korea-autumn-banner.jpg',
            'airline' => 'Korean Air',
            'duration' => '5 วัน 4 คืน',
            'price' => 37900,
            'program_pdf' => 'programs/seoul_autumn.pdf',
            'description' => 'ทัวร์โซลฤดูใบไม้ร่วง ชมพระราชวังเคียงบกกุง และช้อปปิ้งเมียงดง',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tour_images')->insert([
            ['tour_id' => $tokyoTourId, 'path' => 'images/tours/japan1.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $tokyoTourId, 'path' => 'images/tours/japan2.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $seoulTourId, 'path' => 'images/tours/korea1.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('tour_schedules')->insert([
            [
                'tour_id' => $tokyoTourId,
                'date_range' => '10-15 ตุลาคม 2568',
                'price_adult' => 45900,
                'price_child' => 38900,
                'seats_available' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tour_id' => $tokyoTourId,
                'date_range' => '20-25 ตุลาคม 2568',
                'price_adult' => 46900,
                'price_child' => 39900,
                'seats_available' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tour_id' => $seoulTourId,
                'date_range' => '5-9 พฤศจิกายน 2568',
                'price_adult' => 37900,
                'price_child' => 32900,
                'seats_available' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('tour_services')->insert([
            ['tour_id' => $tokyoTourId, 'type' => 'include', 'description' => 'ตั๋วเครื่องบินไป-กลับ', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $tokyoTourId, 'type' => 'include', 'description' => 'ที่พักโรงแรม 4 ดาว', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $tokyoTourId, 'type' => 'exclude', 'description' => 'ทิปไกด์และคนขับรถ', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $seoulTourId, 'type' => 'include', 'description' => 'อาหารครบทุกมื้อ', 'created_at' => now(), 'updated_at' => now()],
            ['tour_id' => $seoulTourId, 'type' => 'exclude', 'description' => 'ค่าใช้จ่ายส่วนตัว', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
