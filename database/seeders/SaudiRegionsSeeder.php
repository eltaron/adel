<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use Illuminate\Support\Facades\DB;

class SaudiRegionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // التأكد من تفريغ جدول المناطق قبل إضافة البيانات الجديدة
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('regions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // المناطق الإدارية في المملكة العربية السعودية
        $regions = [
            ['name_ar' => 'منطقة الرياض', 'name_en' => 'Riyadh Region'],
            ['name_ar' => 'منطقة مكة المكرمة', 'name_en' => 'Makkah Region'],
            ['name_ar' => 'منطقة المدينة المنورة', 'name_en' => 'Madinah Region'],
            ['name_ar' => 'منطقة القصيم', 'name_en' => 'Qassim Region'],
            ['name_ar' => 'المنطقة الشرقية', 'name_en' => 'Eastern Region'],
            ['name_ar' => 'منطقة عسير', 'name_en' => 'Asir Region'],
            ['name_ar' => 'منطقة تبوك', 'name_en' => 'Tabuk Region'],
            ['name_ar' => 'منطقة حائل', 'name_en' => 'Hail Region'],
            ['name_ar' => 'منطقة الحدود الشمالية', 'name_en' => 'Northern Borders Region'],
            ['name_ar' => 'منطقة جازان', 'name_en' => 'Jazan Region'],
            ['name_ar' => 'منطقة نجران', 'name_en' => 'Najran Region'],
            ['name_ar' => 'منطقة الباحة', 'name_en' => 'Al Bahah Region'],
            ['name_ar' => 'منطقة الجوف', 'name_en' => 'Al Jawf Region'],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }

        $this->command->info('Saudi regions seeded successfully.');
    }
}
