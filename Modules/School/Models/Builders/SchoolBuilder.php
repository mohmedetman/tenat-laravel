<?php
namespace Modules\School\Models\Builders;

use Illuminate\Database\Eloquent\Builder;

class SchoolBuilder extends Builder
{
    public function adminIndex()
    {
        return $this->select([
            'id',
            'name',
            'email',
            'status',
            'admin_phone',
        ])->with('image');
    }

    public function showDetails()
    {
        return $this->select([
            'id',
            'name',
            'email',
            'offcial_name',
            'type',
            'education_level',
            'license_number',
            'curriculum',
            'admin_name',
            'admin_email',
            'admin_phone',
            'number_of_students',
            'number_of_teachers',
            'address',
            'government',
            'city',
            'status',
            'location_title',
            'location',
        ])->with(['image', 'countryGovernment', 'countryCity']);
    }

    public function whereSchool($status , $is_external) :SchoolBuilder
    {
        return $this->where('status' , $status)
            ->where('is_external' , $is_external);
    }
}
