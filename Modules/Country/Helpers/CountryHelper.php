<?php
namespace Modules\Country\Helpers;

use Modules\Country\Enums\CountryEnum;
use Modules\Country\Models\Country;

class CountryHelper
{
    public static function getGovernates()
    {
        return Country::where('type', CountryEnum::GOVERNATE);
    }

    public static function getCitiesByGovernate($id)
    {
        return Country::where('type', CountryEnum::CITY)->where('parent_id', $id);
    }
}
