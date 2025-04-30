<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Region;
use Illuminate\Support\Facades\DB;

class SaudiCitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // التأكد من تفريغ جدول المدن قبل إضافة البيانات الجديدة
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('cities')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // جلب المناطق حسب الأسماء العربية للمطابقة
        $riyadhRegionId = Region::where('name_ar', 'منطقة الرياض')->first()->id;
        $makkahRegionId = Region::where('name_ar', 'منطقة مكة المكرمة')->first()->id;
        $madinahRegionId = Region::where('name_ar', 'منطقة المدينة المنورة')->first()->id;
        $qassimRegionId = Region::where('name_ar', 'منطقة القصيم')->first()->id;
        $easternRegionId = Region::where('name_ar', 'المنطقة الشرقية')->first()->id;
        $asirRegionId = Region::where('name_ar', 'منطقة عسير')->first()->id;
        $tabukRegionId = Region::where('name_ar', 'منطقة تبوك')->first()->id;
        $hailRegionId = Region::where('name_ar', 'منطقة حائل')->first()->id;
        $northernBordersRegionId = Region::where('name_ar', 'منطقة الحدود الشمالية')->first()->id;
        $jazanRegionId = Region::where('name_ar', 'منطقة جازان')->first()->id;
        $najranRegionId = Region::where('name_ar', 'منطقة نجران')->first()->id;
        $bahahRegionId = Region::where('name_ar', 'منطقة الباحة')->first()->id;
        $jawfRegionId = Region::where('name_ar', 'منطقة الجوف')->first()->id;

        // قائمة المدن السعودية مع ربطها بالمناطق
        $cities = [
            // منطقة الرياض
            ['name_ar' => 'الرياض', 'name_en' => 'Riyadh', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الدرعية', 'name_en' => 'Diriyah', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الخرج', 'name_en' => 'Al Kharj', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الدوادمي', 'name_en' => 'Dawadmi', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'المجمعة', 'name_en' => 'Al Majmaah', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'القويعية', 'name_en' => 'Al Quway\'iyah', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'وادي الدواسر', 'name_en' => 'Wadi ad-Dawasir', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الأفلاج', 'name_en' => 'Al Aflaj', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الزلفي', 'name_en' => 'Zulfi', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'شقراء', 'name_en' => 'Shaqra', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'حوطة بني تميم', 'name_en' => 'Howtat Bani Tamim', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'عفيف', 'name_en' => 'Afif', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'السليل', 'name_en' => 'As Sulayyil', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'ضرما', 'name_en' => 'Dhurma', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'المزاحمية', 'name_en' => 'Muzahmiyah', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'رماح', 'name_en' => 'Rimah', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'ثادق', 'name_en' => 'Thadiq', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'حريملاء', 'name_en' => 'Huraymila', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الحريق', 'name_en' => 'Al Hariq', 'region_id' => $riyadhRegionId],
            ['name_ar' => 'الغاط', 'name_en' => 'Al Ghat', 'region_id' => $riyadhRegionId],

            // منطقة مكة المكرمة
            ['name_ar' => 'مكة المكرمة', 'name_en' => 'Makkah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'جدة', 'name_en' => 'Jeddah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'الطائف', 'name_en' => 'Taif', 'region_id' => $makkahRegionId],
            ['name_ar' => 'القنفذة', 'name_en' => 'Al Qunfudhah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'الليث', 'name_en' => 'Al Lith', 'region_id' => $makkahRegionId],
            ['name_ar' => 'رابغ', 'name_en' => 'Rabigh', 'region_id' => $makkahRegionId],
            ['name_ar' => 'خليص', 'name_en' => 'Khulais', 'region_id' => $makkahRegionId],
            ['name_ar' => 'الخرمة', 'name_en' => 'Al Khurmah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'رنية', 'name_en' => 'Ranyah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'تربة', 'name_en' => 'Turbah', 'region_id' => $makkahRegionId],
            ['name_ar' => 'الجموم', 'name_en' => 'Al Jumum', 'region_id' => $makkahRegionId],
            ['name_ar' => 'ميسان', 'name_en' => 'Maysaan', 'region_id' => $makkahRegionId],
            ['name_ar' => 'أضم', 'name_en' => 'Adham', 'region_id' => $makkahRegionId],
            ['name_ar' => 'العرضيات', 'name_en' => 'Al Ardiyat', 'region_id' => $makkahRegionId],
            ['name_ar' => 'بحرة', 'name_en' => 'Bahrah', 'region_id' => $makkahRegionId],

            // منطقة المدينة المنورة
            ['name_ar' => 'المدينة المنورة', 'name_en' => 'Madinah', 'region_id' => $madinahRegionId],
            ['name_ar' => 'ينبع', 'name_en' => 'Yanbu', 'region_id' => $madinahRegionId],
            ['name_ar' => 'العلا', 'name_en' => 'Al Ula', 'region_id' => $madinahRegionId],
            ['name_ar' => 'المهد', 'name_en' => 'Mahd', 'region_id' => $madinahRegionId],
            ['name_ar' => 'بدر', 'name_en' => 'Badr', 'region_id' => $madinahRegionId],
            ['name_ar' => 'خيبر', 'name_en' => 'Khaybar', 'region_id' => $madinahRegionId],
            ['name_ar' => 'العيص', 'name_en' => 'Al Ais', 'region_id' => $madinahRegionId],
            ['name_ar' => 'الحناكية', 'name_en' => 'Hanakiyah', 'region_id' => $madinahRegionId],

            // منطقة القصيم
            ['name_ar' => 'بريدة', 'name_en' => 'Buraidah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'عنيزة', 'name_en' => 'Unaizah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'الرس', 'name_en' => 'Ar Rass', 'region_id' => $qassimRegionId],
            ['name_ar' => 'المذنب', 'name_en' => 'Al Midhnab', 'region_id' => $qassimRegionId],
            ['name_ar' => 'البكيرية', 'name_en' => 'Al Bukayriyah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'البدائع', 'name_en' => 'Al Badayea', 'region_id' => $qassimRegionId],
            ['name_ar' => 'الأسياح', 'name_en' => 'Al Asyah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'النبهانية', 'name_en' => 'An Nabhaniyah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'عيون الجواء', 'name_en' => 'Uyun Al Jiwa', 'region_id' => $qassimRegionId],
            ['name_ar' => 'الشماسية', 'name_en' => 'Ash Shimasiyah', 'region_id' => $qassimRegionId],
            ['name_ar' => 'عقلة الصقور', 'name_en' => 'Uqlat As Suqur', 'region_id' => $qassimRegionId],
            ['name_ar' => 'ضرية', 'name_en' => 'Dariyah', 'region_id' => $qassimRegionId],

            // المنطقة الشرقية
            ['name_ar' => 'الدمام', 'name_en' => 'Dammam', 'region_id' => $easternRegionId],
            ['name_ar' => 'الأحساء', 'name_en' => 'Al Ahsa', 'region_id' => $easternRegionId],
            ['name_ar' => 'حفر الباطن', 'name_en' => 'Hafar Al Batin', 'region_id' => $easternRegionId],
            ['name_ar' => 'الجبيل', 'name_en' => 'Jubail', 'region_id' => $easternRegionId],
            ['name_ar' => 'القطيف', 'name_en' => 'Qatif', 'region_id' => $easternRegionId],
            ['name_ar' => 'الخبر', 'name_en' => 'Khobar', 'region_id' => $easternRegionId],
            ['name_ar' => 'الخفجي', 'name_en' => 'Khafji', 'region_id' => $easternRegionId],
            ['name_ar' => 'رأس تنورة', 'name_en' => 'Ras Tanura', 'region_id' => $easternRegionId],
            ['name_ar' => 'بقيق', 'name_en' => 'Abqaiq', 'region_id' => $easternRegionId],
            ['name_ar' => 'النعيرية', 'name_en' => 'Nairyah', 'region_id' => $easternRegionId],
            ['name_ar' => 'قرية العليا', 'name_en' => 'Qaryat al-Ulya', 'region_id' => $easternRegionId],
            ['name_ar' => 'العديد', 'name_en' => 'Al Adeed', 'region_id' => $easternRegionId],
            ['name_ar' => 'الظهران', 'name_en' => 'Dhahran', 'region_id' => $easternRegionId],

            // منطقة عسير
            ['name_ar' => 'أبها', 'name_en' => 'Abha', 'region_id' => $asirRegionId],
            ['name_ar' => 'خميس مشيط', 'name_en' => 'Khamis Mushait', 'region_id' => $asirRegionId],
            ['name_ar' => 'بيشة', 'name_en' => 'Bisha', 'region_id' => $asirRegionId],
            ['name_ar' => 'النماص', 'name_en' => 'An Namas', 'region_id' => $asirRegionId],
            ['name_ar' => 'محايل', 'name_en' => 'Muhayil', 'region_id' => $asirRegionId],
            ['name_ar' => 'ظهران الجنوب', 'name_en' => 'Dhahran Al Janub', 'region_id' => $asirRegionId],
            ['name_ar' => 'تثليث', 'name_en' => 'Tathlith', 'region_id' => $asirRegionId],
            ['name_ar' => 'سراة عبيدة', 'name_en' => 'Sarat Abidah', 'region_id' => $asirRegionId],
            ['name_ar' => 'رجال ألمع', 'name_en' => 'Rijal Almaa', 'region_id' => $asirRegionId],
            ['name_ar' => 'بلقرن', 'name_en' => 'Balqarn', 'region_id' => $asirRegionId],
            ['name_ar' => 'أحد رفيدة', 'name_en' => 'Ahad Rifaydah', 'region_id' => $asirRegionId],

            // منطقة تبوك
            ['name_ar' => 'تبوك', 'name_en' => 'Tabuk', 'region_id' => $tabukRegionId],
            ['name_ar' => 'الوجه', 'name_en' => 'Al Wajh', 'region_id' => $tabukRegionId],
            ['name_ar' => 'ضباء', 'name_en' => 'Duba', 'region_id' => $tabukRegionId],
            ['name_ar' => 'تيماء', 'name_en' => 'Tayma', 'region_id' => $tabukRegionId],
            ['name_ar' => 'أملج', 'name_en' => 'Umluj', 'region_id' => $tabukRegionId],
            ['name_ar' => 'حقل', 'name_en' => 'Haql', 'region_id' => $tabukRegionId],

            // منطقة حائل
            ['name_ar' => 'حائل', 'name_en' => 'Hail', 'region_id' => $hailRegionId],
            ['name_ar' => 'بقعاء', 'name_en' => 'Baqaa', 'region_id' => $hailRegionId],
            ['name_ar' => 'الغزالة', 'name_en' => 'Al Ghazalah', 'region_id' => $hailRegionId],
            ['name_ar' => 'الشنان', 'name_en' => 'Ash Shinan', 'region_id' => $hailRegionId],
            ['name_ar' => 'الحائط', 'name_en' => 'Al Hait', 'region_id' => $hailRegionId],
            ['name_ar' => 'السليمي', 'name_en' => 'As Sulaimi', 'region_id' => $hailRegionId],
            ['name_ar' => 'الشملي', 'name_en' => 'Ash Shamli', 'region_id' => $hailRegionId],
            ['name_ar' => 'موقق', 'name_en' => 'Mawqaq', 'region_id' => $hailRegionId],

            // منطقة الحدود الشمالية
            ['name_ar' => 'عرعر', 'name_en' => 'Arar', 'region_id' => $northernBordersRegionId],
            ['name_ar' => 'رفحاء', 'name_en' => 'Rafha', 'region_id' => $northernBordersRegionId],
            ['name_ar' => 'طريف', 'name_en' => 'Turaif', 'region_id' => $northernBordersRegionId],
            ['name_ar' => 'العويقيلة', 'name_en' => 'Al Uwayqilah', 'region_id' => $northernBordersRegionId],

            // منطقة جازان
            ['name_ar' => 'جازان', 'name_en' => 'Jazan', 'region_id' => $jazanRegionId],
            ['name_ar' => 'صبيا', 'name_en' => 'Sabya', 'region_id' => $jazanRegionId],
            ['name_ar' => 'أبو عريش', 'name_en' => 'Abu Arish', 'region_id' => $jazanRegionId],
            ['name_ar' => 'صامطة', 'name_en' => 'Samtah', 'region_id' => $jazanRegionId],
            ['name_ar' => 'الدرب', 'name_en' => 'Ad Darb', 'region_id' => $jazanRegionId],
            ['name_ar' => 'أحد المسارحة', 'name_en' => 'Ahad al Masarihah', 'region_id' => $jazanRegionId],
            ['name_ar' => 'العارضة', 'name_en' => 'Al Ardah', 'region_id' => $jazanRegionId],
            ['name_ar' => 'العيدابي', 'name_en' => 'Al Edabi', 'region_id' => $jazanRegionId],
            ['name_ar' => 'فرسان', 'name_en' => 'Farasan', 'region_id' => $jazanRegionId],
            ['name_ar' => 'الدائر', 'name_en' => 'Ad Dair', 'region_id' => $jazanRegionId],
            ['name_ar' => 'ضمد', 'name_en' => 'Damad', 'region_id' => $jazanRegionId],
            ['name_ar' => 'الريث', 'name_en' => 'Ar Rayth', 'region_id' => $jazanRegionId],
            ['name_ar' => 'هروب', 'name_en' => 'Harub', 'region_id' => $jazanRegionId],
            ['name_ar' => 'بيش', 'name_en' => 'Baish', 'region_id' => $jazanRegionId],
            ['name_ar' => 'فيفاء', 'name_en' => 'Fifa', 'region_id' => $jazanRegionId],
            ['name_ar' => 'الطوال', 'name_en' => 'At Tuwal', 'region_id' => $jazanRegionId],

            // منطقة نجران
            ['name_ar' => 'نجران', 'name_en' => 'Najran', 'region_id' => $najranRegionId],
            ['name_ar' => 'شرورة', 'name_en' => 'Sharurah', 'region_id' => $najranRegionId],
            ['name_ar' => 'حبونا', 'name_en' => 'Hubuna', 'region_id' => $najranRegionId],
            ['name_ar' => 'بدر الجنوب', 'name_en' => 'Badr Al Janub', 'region_id' => $najranRegionId],
            ['name_ar' => 'يدمة', 'name_en' => 'Yadamah', 'region_id' => $najranRegionId],
            ['name_ar' => 'ثار', 'name_en' => 'Thar', 'region_id' => $najranRegionId],
            ['name_ar' => 'خباش', 'name_en' => 'Khubash', 'region_id' => $najranRegionId],

            // منطقة الباحة
            ['name_ar' => 'الباحة', 'name_en' => 'Al Bahah', 'region_id' => $bahahRegionId],
            ['name_ar' => 'بلجرشي', 'name_en' => 'Baljurashi', 'region_id' => $bahahRegionId],
            ['name_ar' => 'المخواة', 'name_en' => 'Al Makhwah', 'region_id' => $bahahRegionId],
            ['name_ar' => 'المندق', 'name_en' => 'Al Mandaq', 'region_id' => $bahahRegionId],
            ['name_ar' => 'قلوة', 'name_en' => 'Qilwah', 'region_id' => $bahahRegionId],
            ['name_ar' => 'العقيق', 'name_en' => 'Al Aqiq', 'region_id' => $bahahRegionId],
            ['name_ar' => 'القرى', 'name_en' => 'Al Qara', 'region_id' => $bahahRegionId],
            ['name_ar' => 'غامد الزناد', 'name_en' => 'Ghamid Az Zinad', 'region_id' => $bahahRegionId],
            ['name_ar' => 'الحجرة', 'name_en' => 'Al Hajrah', 'region_id' => $bahahRegionId],
            ['name_ar' => 'بني حسن', 'name_en' => 'Bani Hassan', 'region_id' => $bahahRegionId],

            // منطقة الجوف
            ['name_ar' => 'سكاكا', 'name_en' => 'Sakaka', 'region_id' => $jawfRegionId],
            ['name_ar' => 'القريات', 'name_en' => 'Qurayyat', 'region_id' => $jawfRegionId],
            ['name_ar' => 'دومة الجندل', 'name_en' => 'Dumat Al Jandal', 'region_id' => $jawfRegionId],
            ['name_ar' => 'طبرجل', 'name_en' => 'Tabarjal', 'region_id' => $jawfRegionId],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }

        $this->command->info('Saudi cities seeded successfully.');
    }
}
