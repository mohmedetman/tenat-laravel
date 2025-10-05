<?php

namespace App\Helpers;

use Modules\Country\Enums\CountryEnum;

class SaudiDataHelper
{
    public static function getSaudiCities()
    {
        return [
            // Riyadh Region Cities
            ['id' => 101, 'name' => ['ar' => 'الرياض', 'en' => 'Riyadh'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 102, 'name' => ['ar' => 'الدرعية', 'en' => 'Ad Diriyah'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 103, 'name' => ['ar' => 'الخرج', 'en' => 'Al Kharj'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 104, 'name' => ['ar' => 'الدوادمي', 'en' => 'Ad Duwadimi'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 105, 'name' => ['ar' => 'المجمعة', 'en' => 'Al Majmaah'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 106, 'name' => ['ar' => 'القويعية', 'en' => 'Quwayiyah'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 107, 'name' => ['ar' => 'الأفلاج', 'en' => 'Al Aflaj'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 108, 'name' => ['ar' => 'وادي الدواسر', 'en' => 'Wadi Ad Dawasir'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 109, 'name' => ['ar' => 'الزلفي', 'en' => 'Az Zulfi'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 110, 'name' => ['ar' => 'شقراء', 'en' => 'Shaqra'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 111, 'name' => ['ar' => 'حوطة بني تميم', 'en' => 'Hotat Bani Tamim'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 112, 'name' => ['ar' => 'عفيف', 'en' => 'Afif'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 113, 'name' => ['ar' => 'السليل', 'en' => 'As Sulayyil'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 114, 'name' => ['ar' => 'ضرما', 'en' => 'Durma'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 115, 'name' => ['ar' => 'المزاحمية', 'en' => 'Al Muzahimiyah'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 116, 'name' => ['ar' => 'رماح', 'en' => 'Rumah'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 117, 'name' => ['ar' => 'ثادق', 'en' => 'Thadiq'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 118, 'name' => ['ar' => 'حريملاء', 'en' => 'Huraymila'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 119, 'name' => ['ar' => 'الحريق', 'en' => 'Al Hariq'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 120, 'name' => ['ar' => 'مرات', 'en' => 'Marat'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 121, 'name' => ['ar' => 'الغاط', 'en' => 'Al Ghat'], 'parent_id' => 1, 'type' => CountryEnum::CITY],
            ['id' => 122, 'name' => ['ar' => 'ساجر', 'en' => 'Sajir'], 'parent_id' => 1, 'type' => CountryEnum::CITY],

            // Makkah Region Cities
            ['id' => 201, 'name' => ['ar' => 'مكة المكرمة', 'en' => 'Makkah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 202, 'name' => ['ar' => 'جدة', 'en' => 'Jeddah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 203, 'name' => ['ar' => 'الطائف', 'en' => 'At Taif'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 204, 'name' => ['ar' => 'القنفذة', 'en' => 'Al Qunfudhah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 205, 'name' => ['ar' => 'الليث', 'en' => 'Al Lith'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 206, 'name' => ['ar' => 'رابغ', 'en' => 'Rabigh'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 207, 'name' => ['ar' => 'خليص', 'en' => 'Khulays'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 208, 'name' => ['ar' => 'الخرمة', 'en' => 'Al Khurmah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 209, 'name' => ['ar' => 'رنية', 'en' => 'Ranyah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 210, 'name' => ['ar' => 'تربة', 'en' => 'Turbah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 211, 'name' => ['ar' => 'الكامل', 'en' => 'Al Kamil'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 212, 'name' => ['ar' => 'الجموم', 'en' => 'Al Jumum'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 213, 'name' => ['ar' => 'خيبر', 'en' => 'Khaybar'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 214, 'name' => ['ar' => 'المويه', 'en' => 'Al Muwayh'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 215, 'name' => ['ar' => 'مستورة', 'en' => 'Masturah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],
            ['id' => 216, 'name' => ['ar' => 'عدن', 'en' => 'Adnah'], 'parent_id' => 2, 'type' => CountryEnum::CITY],

            // Al Madinah Region Cities
            ['id' => 301, 'name' => ['ar' => 'المدينة المنورة', 'en' => 'Medina'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 302, 'name' => ['ar' => 'ينبع', 'en' => 'Yanbu'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 303, 'name' => ['ar' => 'العلا', 'en' => 'Al Ula'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 304, 'name' => ['ar' => 'المهد', 'en' => 'Al Mahd'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 305, 'name' => ['ar' => 'الحناكية', 'en' => 'Al Hanakiyah'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 306, 'name' => ['ar' => 'بدر', 'en' => 'Badr'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 307, 'name' => ['ar' => 'خيبر', 'en' => 'Khaybar'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 308, 'name' => ['ar' => 'العيص', 'en' => 'Al Is'], 'parent_id' => 3, 'type' => CountryEnum::CITY],
            ['id' => 309, 'name' => ['ar' => 'وادي الفرع', 'en' => 'Wadi Al Faraa'], 'parent_id' => 3, 'type' => CountryEnum::CITY],

            // Al Qassim Region Cities
            ['id' => 401, 'name' => ['ar' => 'بريدة', 'en' => 'Buraidah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 402, 'name' => ['ar' => 'عنيزة', 'en' => 'Unaizah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 403, 'name' => ['ar' => 'الرس', 'en' => 'Ar Rass'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 404, 'name' => ['ar' => 'المذنب', 'en' => 'Al Mithnab'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 405, 'name' => ['ar' => 'البكيرية', 'en' => 'Al Bukayriyah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 406, 'name' => ['ar' => 'البدائع', 'en' => 'Al Badayi'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 407, 'name' => ['ar' => 'الأسياح', 'en' => 'Al Asyah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 408, 'name' => ['ar' => 'النبهانية', 'en' => 'An Nabhaniyah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 409, 'name' => ['ar' => 'الشماسية', 'en' => 'Ash Shimasiyah'], 'parent_id' => 4, 'type' => CountryEnum::CITY],
            ['id' => 410, 'name' => ['ar' => 'عيون الجواء', 'en' => 'Uyun Al Jiwa'], 'parent_id' => 4, 'type' => CountryEnum::CITY],

            // Eastern Region Cities
            ['id' => 501, 'name' => ['ar' => 'الدمام', 'en' => 'Dammam'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 502, 'name' => ['ar' => 'الخبر', 'en' => 'Al Khobar'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 503, 'name' => ['ar' => 'الظهران', 'en' => 'Dhahran'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 504, 'name' => ['ar' => 'القطيف', 'en' => 'Al Qatif'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 505, 'name' => ['ar' => 'جبيل', 'en' => 'Jubail'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 506, 'name' => ['ar' => 'الأحساء', 'en' => 'Al Ahsa'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 507, 'name' => ['ar' => 'حفر الباطن', 'en' => 'Hafr Al Batin'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 508, 'name' => ['ar' => 'الخفجي', 'en' => 'Al Khafji'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 509, 'name' => ['ar' => 'رأس تنورة', 'en' => 'Ras Tanura'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 510, 'name' => ['ar' => 'بقيق', 'en' => 'Abqaiq'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 511, 'name' => ['ar' => 'النعيرية', 'en' => 'An Nuayriyah'], 'parent_id' => 5, 'type' => CountryEnum::CITY],
            ['id' => 512, 'name' => ['ar' => 'قرية العليا', 'en' => 'Qaryat Al Ulya'], 'parent_id' => 5, 'type' => CountryEnum::CITY],

            // Asir Region Cities
            ['id' => 601, 'name' => ['ar' => 'أبها', 'en' => 'Abha'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 602, 'name' => ['ar' => 'خميس مشيط', 'en' => 'Khamis Mushait'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 603, 'name' => ['ar' => 'بيشة', 'en' => 'Bisha'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 604, 'name' => ['ar' => 'النماص', 'en' => 'An Namas'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 605, 'name' => ['ar' => 'محايل عسير', 'en' => 'Muhayil Asir'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 606, 'name' => ['ar' => 'ظهران الجنوب', 'en' => 'Dhahran Al Janub'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 607, 'name' => ['ar' => 'تثليث', 'en' => 'Tathlith'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 608, 'name' => ['ar' => 'سراة عبيدة', 'en' => 'Sarat Abidah'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 609, 'name' => ['ar' => 'احد رفيدة', 'en' => 'Ahad Rifaydah'], 'parent_id' => 6, 'type' => CountryEnum::CITY],
            ['id' => 610, 'name' => ['ar' => 'بلقرن', 'en' => 'Balqarn'], 'parent_id' => 6, 'type' => CountryEnum::CITY],

            // Tabuk Region Cities
            ['id' => 701, 'name' => ['ar' => 'تبوك', 'en' => 'Tabuk'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 702, 'name' => ['ar' => 'الوجه', 'en' => 'Al Wajh'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 703, 'name' => ['ar' => 'ضباء', 'en' => 'Duba'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 704, 'name' => ['ar' => 'تيماء', 'en' => 'Tayma'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 705, 'name' => ['ar' => 'حقل', 'en' => 'Haqel'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 706, 'name' => ['ar' => 'البدع', 'en' => 'Al Bad'], 'parent_id' => 7, 'type' => CountryEnum::CITY],
            ['id' => 707, 'name' => ['ar' => 'أملج', 'en' => 'Umluj'], 'parent_id' => 7, 'type' => CountryEnum::CITY],

            // Hail Region Cities
            ['id' => 801, 'name' => ['ar' => 'حائل', 'en' => 'Hail'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 802, 'name' => ['ar' => 'بقعاء', 'en' => 'Baqaa'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 803, 'name' => ['ar' => 'الغزالة', 'en' => 'Al Ghazalah'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 804, 'name' => ['ar' => 'الشنان', 'en' => 'Ash Shinan'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 805, 'name' => ['ar' => 'موقق', 'en' => 'Mawqaq'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 806, 'name' => ['ar' => 'الحائط', 'en' => 'Al Hait'], 'parent_id' => 8, 'type' => CountryEnum::CITY],
            ['id' => 807, 'name' => ['ar' => 'السليمي', 'en' => 'As Sulaimi'], 'parent_id' => 8, 'type' => CountryEnum::CITY],

            // Northern Borders Region Cities
            ['id' => 901, 'name' => ['ar' => 'عرعر', 'en' => 'Arar'], 'parent_id' => 9, 'type' => CountryEnum::CITY],
            ['id' => 902, 'name' => ['ar' => 'رفحاء', 'en' => 'Rafha'], 'parent_id' => 9, 'type' => CountryEnum::CITY],
            ['id' => 903, 'name' => ['ar' => 'طريف', 'en' => 'Turaif'], 'parent_id' => 9, 'type' => CountryEnum::CITY],
            ['id' => 904, 'name' => ['ar' => 'العويقيلة', 'en' => 'Al Uwayqilah'], 'parent_id' => 9, 'type' => CountryEnum::CITY],

            // Jazan Region Cities
            ['id' => 1001, 'name' => ['ar' => 'جازان', 'en' => 'Jazan'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1002, 'name' => ['ar' => 'صبيا', 'en' => 'Sabya'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1003, 'name' => ['ar' => 'أبو عريش', 'en' => 'Abu Arish'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1004, 'name' => ['ar' => 'صامطة', 'en' => 'Samtah'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1005, 'name' => ['ar' => 'بيش', 'en' => 'Baysh'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1006, 'name' => ['ar' => 'ضمد', 'en' => 'Dhamad'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1007, 'name' => ['ar' => 'الحرث', 'en' => 'Al Harth'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1008, 'name' => ['ar' => 'فيفاء', 'en' => 'Fifa'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1009, 'name' => ['ar' => 'الداير', 'en' => 'Ad Dayer'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1010, 'name' => ['ar' => 'الريث', 'en' => 'Ar Rith'], 'parent_id' => 10, 'type' => CountryEnum::CITY],
            ['id' => 1011, 'name' => ['ar' => 'أحد المسارحة', 'en' => 'Ahad Al Masarihah'], 'parent_id' => 10, 'type' => CountryEnum::CITY],

            // Najran Region Cities
            ['id' => 1101, 'name' => ['ar' => 'نجران', 'en' => 'Najran'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1102, 'name' => ['ar' => 'شرورة', 'en' => 'Sharurah'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1103, 'name' => ['ar' => 'حبونا', 'en' => 'Hubuna'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1104, 'name' => ['ar' => 'بدر الجنوب', 'en' => 'Badr Al Janub'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1105, 'name' => ['ar' => 'يدمة', 'en' => 'Yadamah'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1106, 'name' => ['ar' => 'ثار', 'en' => 'Thar'], 'parent_id' => 11, 'type' => CountryEnum::CITY],
            ['id' => 1107, 'name' => ['ar' => 'خباش', 'en' => 'Khabash'], 'parent_id' => 11, 'type' => CountryEnum::CITY],

            // Al Bahah Region Cities
            ['id' => 1201, 'name' => ['ar' => 'الباحة', 'en' => 'Al Baha'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1202, 'name' => ['ar' => 'بلجرشي', 'en' => 'Balgarshi'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1203, 'name' => ['ar' => 'المندق', 'en' => 'Al Mandaq'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1204, 'name' => ['ar' => 'المخواة', 'en' => 'Al Makhwah'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1205, 'name' => ['ar' => 'قلوة', 'en' => 'Qilwah'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1206, 'name' => ['ar' => 'العقيق', 'en' => 'Al Aqiq'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1207, 'name' => ['ar' => 'القرى', 'en' => 'Al Qara'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1208, 'name' => ['ar' => 'غامد الزناد', 'en' => 'Ghamid Al Zinad'], 'parent_id' => 12, 'type' => CountryEnum::CITY],
            ['id' => 1209, 'name' => ['ar' => 'الحجرة', 'en' => 'Al Hajrah'], 'parent_id' => 12, 'type' => CountryEnum::CITY],

            // Al Jawf Region Cities
            ['id' => 1301, 'name' => ['ar' => 'سكاكا', 'en' => 'Sakaka'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1302, 'name' => ['ar' => 'القريات', 'en' => 'Qurayyat'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1303, 'name' => ['ar' => 'دومة الجندل', 'en' => 'Dawmat Al Jandal'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1304, 'name' => ['ar' => 'طبرجل', 'en' => 'Tabarjal'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1305, 'name' => ['ar' => 'الحديثة', 'en' => 'Al Hadithah'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1306, 'name' => ['ar' => 'صوير', 'en' => 'Suwayr'], 'parent_id' => 13, 'type' => CountryEnum::CITY],
            ['id' => 1307, 'name' => ['ar' => 'زعبل', 'en' => 'Zabal'], 'parent_id' => 13, 'type' => CountryEnum::CITY]
        ];
    }
    public static function getSaudiGovernates()
    {
        return [
            ['id' => 1, 'name' => ['ar' => 'الرياض', 'en' => 'Riyadh Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 2, 'name' => ['ar' => 'مكة المكرمة', 'en' => 'Makkah Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 3, 'name' => ['ar' => 'المدينة المنورة', 'en' => 'Al Madinah Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 4, 'name' => ['ar' => 'القصيم', 'en' => 'Al Qassim Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 5, 'name' => ['ar' => 'الشرقية', 'en' => 'Eastern Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 6, 'name' => ['ar' => 'عسير', 'en' => 'Asir Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 7, 'name' => ['ar' => 'تبوك', 'en' => 'Tabuk Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 8, 'name' => ['ar' => 'حائل', 'en' => 'Hail Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 9, 'name' => ['ar' => 'الحدود الشمالية', 'en' => 'Northern Borders Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 10, 'name' => ['ar' => 'جازان', 'en' => 'Jazan Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 11, 'name' => ['ar' => 'نجران', 'en' => 'Najran Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 12, 'name' => ['ar' => 'الباحة', 'en' => 'Al Bahah Region'], 'type' => CountryEnum::GOVERNATE],
            ['id' => 13, 'name' => ['ar' => 'الجوف', 'en' => 'Al Jawf Region'], 'type' => CountryEnum::GOVERNATE]
        ];
    }
}
